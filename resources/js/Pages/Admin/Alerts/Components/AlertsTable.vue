<script setup>
import { Link } from '@inertiajs/vue3'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/Components/ui/table'
import {
  ImsPackagePlusIcon,
  ImsCheckIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineProps({
  alerts: { type: Object, required: true },
})

const emit = defineEmits(['restock', 'resolve'])

const formatDate = (iso) => {
  if (!iso) return '—'
  return new Intl.DateTimeFormat('en-PH', {
    month: 'short',
    day: 'numeric',
    hour: 'numeric',
    minute: '2-digit',
  }).format(new Date(iso))
}
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 rounded-md border border-slate-200 dark:border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto pt-2 pb-1">
      <Table>
        <TableHeader class="[&_tr]:border-0">
          <TableRow class="border-0 hover:bg-transparent">
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Product / Variant</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">SKU</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Stock</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Threshold</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Status</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Triggered</TableHead>
            <TableHead class="px-4 text-right text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody class="[&_tr]:border-0">
          <TableRow
            v-for="alert in alerts.data"
            :key="alert.id"
            class="border-0 hover:bg-slate-100/70 dark:hover:bg-zinc-800/40">
            <TableCell class="px-4 py-2.5">
              <div class="text-[13px] font-medium text-slate-900 dark:text-zinc-100">
                {{ alert.variant?.product?.name ?? 'Unknown Product' }}
              </div>
              <div class="text-xs text-slate-500 dark:text-zinc-400">
                {{ alert.variant?.variant_label || 'Standard' }}
                <span v-if="alert.variant?.product?.category">
                  · {{ alert.variant.product.category.name }}
                </span>
              </div>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400">
              {{ alert.variant?.sku || '—' }}
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-[13px] font-medium">
              <span
                :class="[
                  (alert.variant?.stock_qty ?? 0) <= 0
                    ? 'text-rose-600 dark:text-rose-400'
                    : (alert.variant?.stock_qty ?? 0) <= (alert.variant?.low_stock_threshold ?? 0)
                      ? 'text-amber-600 dark:text-amber-400'
                      : 'text-slate-900 dark:text-zinc-100',
                ]">
                {{ alert.variant?.stock_qty ?? 0 }}
              </span>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400">
              ≤ {{ alert.variant?.low_stock_threshold ?? alert.threshold_reached }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-xs font-medium whitespace-nowrap">
              <span v-if="alert.is_resolved" class="text-emerald-600 dark:text-emerald-400">
                Resolved
              </span>
              <span v-else-if="(alert.variant?.stock_qty ?? 0) <= 0" class="text-rose-600 dark:text-rose-400">
                Out of Stock
              </span>
              <span v-else class="text-amber-600 dark:text-amber-400">
                Low Stock
              </span>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400 whitespace-nowrap">
              {{ formatDate(alert.created_at) }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center justify-end gap-1.5">
                <button
                  type="button"
                  @click="emit('restock', alert.variant)"
                  title="Restock"
                  aria-label="Restock"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60">
                  <ImsPackagePlusIcon class="h-3.5 w-3.5" />
                </button>
                <button
                  v-if="!alert.is_resolved"
                  type="button"
                  @click="emit('resolve', alert)"
                  title="Resolve"
                  aria-label="Resolve"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 dark:hover:text-emerald-400 dark:hover:bg-emerald-950/30">
                  <ImsCheckIcon class="h-3.5 w-3.5" />
                </button>
              </div>
            </TableCell>
          </TableRow>

          <TableRow v-if="!alerts.data || alerts.data.length === 0" class="border-0 hover:bg-transparent">
            <TableCell colspan="7" class="h-28 text-center text-xs text-slate-400 dark:text-zinc-500">
              No alerts found.
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <div
      v-if="(alerts?.total ?? 0) > 0"
      class="flex items-center justify-between px-4 py-3 text-xs text-slate-500 dark:text-zinc-400">
      <span class="font-mono">
        {{ alerts.from }}–{{ alerts.to }} of {{ alerts.total }}
      </span>

      <div v-if="(alerts?.last_page ?? 1) > 1" class="flex items-center gap-4">
        <Link
          v-if="alerts.prev_page_url"
          :href="alerts.prev_page_url"
          preserve-scroll
          preserve-state
          class="hover:text-slate-900 dark:hover:text-zinc-100">
          Previous
        </Link>
        <span v-else class="opacity-40">Previous</span>

        <span class="font-mono">{{ alerts.current_page }} / {{ alerts.last_page }}</span>

        <Link
          v-if="alerts.next_page_url"
          :href="alerts.next_page_url"
          preserve-scroll
          preserve-state
          class="hover:text-slate-900 dark:hover:text-zinc-100">
          Next
        </Link>
        <span v-else class="opacity-40">Next</span>
      </div>
    </div>
  </div>
</template>