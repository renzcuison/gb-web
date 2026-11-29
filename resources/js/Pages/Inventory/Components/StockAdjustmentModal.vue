<script setup>
import { watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/Components/ui/dialog'

const props = defineProps({
  open: { type: Boolean, default: false },
  variant: { type: Object, default: null },
})

const emit = defineEmits(['update:open', 'adjusted'])

const form = useForm({
  type: 'restock',
  quantity: 1,
  notes: '',
})

watch(
  () => [props.open, props.variant],
  ([isOpen]) => {
    if (!isOpen) return
    form.reset()
    form.clearErrors()
    form.type = 'restock'
    form.quantity = 1
    form.notes = ''
  },
  { immediate: true }
)

const submit = () => {
  if (!props.variant?.id) return

  form.post(route('inventory.variants.adjust', props.variant.id), {
    preserveScroll: true,
    onSuccess: () => {
      emit('update:open', false)
      emit('adjusted')
      router.reload({ only: ['alerts', 'stats'] })
    },
  })
}
</script>

<template>
  <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
    <DialogContent
      class="sm:max-w-md max-h-[85vh] overflow-y-auto p-6 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
      <template v-if="variant">
        <DialogHeader class="text-left space-y-1 pr-8">
          <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
            Adjust Stock
          </DialogTitle>
          <p class="text-xs text-slate-500 dark:text-zinc-400">
            {{ variant.product?.name ?? 'Item' }} · {{ variant.variant_label || 'Standard' }}
          </p>
        </DialogHeader>

        <form @submit.prevent="submit" class="space-y-4 text-xs">
          <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-4 space-y-3.5">
            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
                Type
              </label>
              <div class="grid grid-cols-2 gap-1 rounded-md bg-slate-100/80 dark:bg-zinc-900 p-1">
                <button
                  type="button"
                  @click="form.type = 'restock'"
                  :class="[
                    'h-8 rounded-md text-xs font-medium transition-colors',
                    form.type !== 'damage'
                      ? 'bg-white dark:bg-zinc-800 text-slate-900 dark:text-zinc-100 shadow-xs'
                      : 'text-slate-500 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-zinc-100',
                  ]">
                  + Stock In
                </button>
                <button
                  type="button"
                  @click="form.type = 'damage'"
                  :class="[
                    'h-8 rounded-md text-xs font-medium transition-colors',
                    form.type === 'damage'
                      ? 'bg-white dark:bg-zinc-800 text-slate-900 dark:text-zinc-100 shadow-xs'
                      : 'text-slate-500 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-zinc-100',
                  ]">
                  − Stock Out
                </button>
              </div>
            </div>

            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
                Quantity
              </label>
              <Input
                v-model="form.quantity"
                type="number"
                min="1"
                step="1"
                required
                class="h-9 text-xs font-mono bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 shadow-none" />
              <p v-if="form.errors.quantity" class="mt-1 text-rose-600 dark:text-rose-400">
                {{ form.errors.quantity }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
                Reason
              </label>
              <textarea
                v-model="form.notes"
                rows="3"
                placeholder="e.g., Weekly restock, damaged item"
                class="flex min-h-[76px] w-full rounded-md border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-3 py-2 text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
            </div>
          </div>

          <DialogFooter class="flex items-center justify-end gap-2 pt-1">
            <Button
              type="button"
              variant="ghost"
              size="sm"
              @click="emit('update:open', false)"
              class="h-8 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:text-zinc-400 dark:hover:bg-zinc-800/60 shadow-none">
              Cancel
            </Button>
            <Button
              type="submit"
              size="sm"
              :disabled="form.processing"
              class="h-8 px-3.5 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 shadow-none">
              {{ form.processing ? 'Saving...' : 'Save' }}
            </Button>
          </DialogFooter>
        </form>
      </template>
    </DialogContent>
  </Dialog>
</template>