<script setup>
import { Link, router } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from '@/Components/ui/dialog'

defineProps({
  open: Boolean,
  variant: Object,
})

const emit = defineEmits(['update:open', 'adjust'])

const formatPrice = (variant) => {
  const raw = variant?.price_override ?? variant?.product?.price ?? variant?.product?.base_price
  if (raw === null || raw === undefined) return '—'
  return new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(raw))
}

const formatDate = (dateStr) => {
  if (!dateStr) return ''
  return new Date(dateStr).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>

<template>
  <Dialog :open="open" @update:open="emit('update:open', $event)">
    <DialogContent
      class="sm:max-w-xl max-h-[85vh] overflow-y-auto p-5 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
      <template v-if="variant">
        <DialogHeader class="text-left space-y-0.5 pr-8">
          <div class="font-mono text-xs text-slate-500 dark:text-zinc-400">
            {{ variant.sku }}
          </div>
          <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
            {{ variant.product?.name }}
          </DialogTitle>
          <DialogDescription class="text-xs text-slate-500 dark:text-zinc-400">
            {{ variant.variant_label || 'Standard' }}
          </DialogDescription>
        </DialogHeader>

        <div class="space-y-4">
          <div
            class="aspect-video w-full rounded-md overflow-hidden bg-slate-100 dark:bg-zinc-900 flex items-center justify-center">
            <img
              v-if="variant.product?.media?.[0]?.url"
              :src="variant.product.media[0].url"
              :alt="variant.product?.name"
              class="h-full w-full object-cover" />
            <span v-else class="text-xs text-slate-400 dark:text-zinc-500">
              No image
            </span>
          </div>

          <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3.5 space-y-2.5 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-zinc-400">On Hand</span>
              <span class="font-mono text-[13px] font-medium text-slate-900 dark:text-zinc-100">
                {{ variant.stock_qty }} units
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-zinc-400">Alert Threshold</span>
              <span class="font-mono text-[13px] font-medium text-slate-700 dark:text-zinc-300">
                {{ variant.low_stock_threshold }} units
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-zinc-400">Unit Price</span>
              <span class="font-mono text-[13px] font-medium text-slate-700 dark:text-zinc-300">
                {{ formatPrice(variant) }}
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-zinc-400">Category</span>
              <span class="text-xs font-medium text-slate-800 dark:text-zinc-200">
                {{ variant.product?.category?.name || '—' }}
              </span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-zinc-400">Brand</span>
              <span class="text-xs font-medium text-slate-800 dark:text-zinc-200">
                {{ variant.product?.brand?.name || '—' }}
              </span>
            </div>
            <div
              v-if="variant.product?.tags && variant.product.tags.length > 0"
              class="flex items-start justify-between gap-4">
              <span class="text-slate-500 dark:text-zinc-400 shrink-0">Tags</span>
              <span class="text-xs text-slate-700 dark:text-zinc-300 text-right">
                {{ variant.product.tags.map((t) => t.name).join(', ') }}
              </span>
            </div>
          </div>

          <div class="flex justify-end">
            <div v-if="!variant.deleted_at" class="flex items-center gap-2">
              <Button
                size="sm"
                variant="outline"
                as-child
                class="h-8 text-xs font-medium border-slate-200 dark:border-zinc-800 bg-white hover:bg-slate-100 dark:bg-zinc-900 dark:hover:bg-zinc-800/80 text-slate-700 dark:text-zinc-300 shadow-none">
                <Link :href="route('products.edit', variant.product_id)">
                  Edit Product
                </Link>
              </Button>
              <Button
                size="sm"
                @click="emit('adjust', variant)"
                class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 shadow-none">
                Adjust Stock
              </Button>
            </div>
            <Button
              v-else
              size="sm"
              variant="outline"
              @click="router.post(route('products.restore', variant.product_id), {}, { preserveScroll: true, onSuccess: () => emit('update:open', false) })"
              class="h-8 text-xs font-medium border-slate-200 text-emerald-700 hover:bg-slate-100 dark:border-zinc-800 dark:text-emerald-400 shadow-none">
              Restore Product
            </Button>
          </div>

          <div class="space-y-2">
            <h3 class="text-xs font-medium text-slate-500 dark:text-zinc-400">
              Recent Movements
            </h3>

            <div
              v-if="variant.inventory_movements && variant.inventory_movements.length > 0"
              class="space-y-1">
              <div
                v-for="move in variant.inventory_movements"
                :key="move.id"
                class="px-2.5 py-2 rounded-md hover:bg-slate-100/70 dark:hover:bg-zinc-800/40 flex items-center justify-between gap-3 text-xs">
                <div class="min-w-0">
                  <div class="text-[13px] text-slate-800 dark:text-zinc-200 truncate">
                    {{ move.reason || (move.type === 'in' ? 'Stock In' : 'Stock Out') }}
                  </div>
                  <div class="font-mono text-xs text-slate-400 dark:text-zinc-500">
                    {{ formatDate(move.created_at) }}
                  </div>
                </div>
                <span
                  :class="[
                    'font-mono text-[13px] font-medium shrink-0',
                    move.type === 'in'
                      ? 'text-emerald-600 dark:text-emerald-400'
                      : 'text-rose-600 dark:text-rose-400',
                  ]">
                  {{ move.type === 'in' ? '+' : '-' }}{{ move.quantity }}
                </span>
              </div>
            </div>

            <p v-else class="text-xs text-slate-400 dark:text-zinc-500 py-2">
              No movements recorded yet.
            </p>
          </div>
        </div>
      </template>
    </DialogContent>
  </Dialog>
</template>