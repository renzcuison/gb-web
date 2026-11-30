<?php

namespace App\Jobs;

use App\Imports\ProductsImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ProcessProductsImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 1;

    public function __construct(
        public string $storedPath,
        public float $cadToPhpRate,
        public ?int $userId,
        public ?string $notes = null,
        public bool $replaceExisting = true,
    ) {}

    public function handle(): void
    {
        $fullPath = Storage::path($this->storedPath);

        if (! file_exists($fullPath)) {
            Log::warning('Queued product import file missing', [
                'path' => $this->storedPath,
                'user_id' => $this->userId,
            ]);
            return;
        }

        try {
            $importer = (new ProductsImport($this->cadToPhpRate, $this->userId, $this->replaceExisting))
                ->registerSheetsFromFile($fullPath)
                ->prepareForImport();

            Excel::import($importer, $fullPath);

            $this->syncSequencesAndCaches();

            Log::info('Queued product import completed', [
                'variants_processed' => $importer->variantsProcessed,
                'products_processed' => $importer->productsProcessed,
                'cad_to_php_rate' => $this->cadToPhpRate,
                'replace_existing' => $this->replaceExisting,
                'user_id' => $this->userId,
                'notes' => $this->notes,
            ]);
        } catch (Throwable $e) {
            Log::error('Queued product import failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'path' => $this->storedPath,
                'user_id' => $this->userId,
                'notes' => $this->notes,
            ]);

            throw $e;
        } finally {
            Storage::delete($this->storedPath);
        }
    }

    protected function syncSequencesAndCaches(): void
    {
        Cache::forget('storefront:search:recommendations');

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $tables = [
            'products',
            'product_variants',
            'brands',
            'categories',
            'tags',
            'product_attributes',
            'inventory_movements',
        ];

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $maxId = DB::table($table)->max('id');
            if ($maxId !== null) {
                DB::statement(
                    'SELECT setval(pg_get_serial_sequence(?, ?), ?, true)',
                    [$table, 'id', (int) $maxId]
                );
            }
        }
    }
}