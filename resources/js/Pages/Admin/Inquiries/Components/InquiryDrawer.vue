<script setup>
import { ref, watch } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/Components/ui/dialog'
import { ImsExternalLinkIcon } from '@/Components/Icons/ImsIcons.vue'

const props = defineProps({
  inquiry: { type: Object, default: null },
})

const emit = defineEmits(['close'])

const fulfilling = ref(false)
const fulfillError = ref('')

const manageForm = useForm({
  status: 'new',
  admin_notes: '',
})

watch(
  () => props.inquiry,
  (val) => {
    if (!val) return
    manageForm.status = val.status
    manageForm.admin_notes = val.admin_notes || ''
    manageForm.clearErrors()
    fulfillError.value = ''
  },
  { immediate: true }
)

const fulfillAndDeduct = () => {
  if (!props.inquiry || fulfilling.value) return
  fulfillError.value = ''
  fulfilling.value = true

  router.post(
    route('inquiries.fulfill', props.inquiry.id),
    { admin_notes: manageForm.admin_notes },
    {
      preserveScroll: true,
      onSuccess: () => {
        fulfilling.value = false
        emit('close')
      },
      onError: (errors) => {
        fulfilling.value = false
        fulfillError.value = errors.fulfill || 'Unable to fulfill inquiry.'
      },
    }
  )
}

const saveInquiryChanges = () => {
  if (!props.inquiry) return

  manageForm.patch(route('inquiries.update', props.inquiry.id), {
    preserveScroll: true,
    onSuccess: () => emit('close'),
  })
}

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
  <Dialog :open="Boolean(inquiry)" @update:open="(val) => !val && emit('close')">
    <DialogContent
      class="sm:max-w-md max-h-[85vh] overflow-y-auto p-5 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
      <template v-if="inquiry">
        <DialogHeader class="text-left space-y-0.5 pr-8">
          <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
            {{ inquiry.customer_name }}
          </DialogTitle>
          <DialogDescription class="text-xs text-slate-500 dark:text-zinc-400">
            {{ inquiry.customer_email }}
            <span v-if="inquiry.customer_phone"> · {{ inquiry.customer_phone }}</span>
            <span> · {{ formatDate(inquiry.created_at) }}</span>
          </DialogDescription>
        </DialogHeader>

        <div class="space-y-3 text-xs">
          <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="font-medium text-slate-900 dark:text-zinc-100">
                {{ inquiry.product?.name ?? 'Deleted Product' }}
              </span>
              <Link
                v-if="inquiry.product?.slug"
                :href="route('products.show', inquiry.product.slug)"
                class="inline-flex items-center gap-1 text-xs text-slate-500 hover:text-slate-900 dark:hover:text-zinc-100">
                <span>Product</span>
                <ImsExternalLinkIcon class="h-3 w-3" />
              </Link>
            </div>

            <div class="grid grid-cols-3 gap-2">
              <div>
                <span class="text-slate-400 dark:text-zinc-500 block">Variant</span>
                <span class="text-slate-700 dark:text-zinc-300">
                  {{ inquiry.variant?.variant_label ?? 'Standard' }}
                </span>
              </div>
              <div>
                <span class="text-slate-400 dark:text-zinc-500 block">Requested</span>
                <span class="font-mono font-medium text-slate-900 dark:text-zinc-100">
                  {{ inquiry.quantity }}
                </span>
              </div>
              <div>
                <span class="text-slate-400 dark:text-zinc-500 block">Stock</span>
                <span
                  :class="[
                    'font-mono font-medium',
                    (inquiry.variant?.stock_qty ?? 0) >= inquiry.quantity
                      ? 'text-emerald-600 dark:text-emerald-400'
                      : 'text-rose-600 dark:text-rose-400',
                  ]">
                  {{ inquiry.variant?.stock_qty ?? 'N/A' }}
                </span>
              </div>
            </div>
          </div>

          <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3 space-y-1">
            <div class="text-slate-400 dark:text-zinc-500 font-medium">Message</div>
            <p class="text-slate-700 dark:text-zinc-200 whitespace-pre-line leading-relaxed">
              {{ inquiry.message }}
            </p>
          </div>

          <form @submit.prevent="saveInquiryChanges" class="space-y-3">
            <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3 space-y-2.5">
              <div>
                <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">
                  Status
                </label>
                <select
                  v-model="manageForm.status"
                  class="flex h-8 w-full rounded-md border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-2.5 text-xs text-slate-900 dark:text-zinc-100 focus:outline-none focus:ring-1 focus:ring-slate-400">
                  <option value="new">New</option>
                  <option value="contacted">Contacted</option>
                  <option value="resolved">Resolved</option>
                  <option value="archived">Archived</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">
                  Notes
                </label>
                <textarea
                  v-model="manageForm.admin_notes"
                  rows="2"
                  class="flex min-h-[60px] w-full rounded-md border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-2.5 py-1.5 text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
              </div>

              <p v-if="fulfillError" class="text-xs text-rose-600 dark:text-rose-400">
                {{ fulfillError }}
              </p>
            </div>

            <DialogFooter class="flex items-center justify-between gap-2 sm:justify-between">
              <Button
                v-if="inquiry.status !== 'resolved' && inquiry.variant"
                type="button"
                variant="outline"
                size="sm"
                @click="fulfillAndDeduct"
                :disabled="fulfilling || (inquiry.variant.stock_qty ?? 0) < inquiry.quantity"
                class="h-8 text-xs font-medium border-slate-200 dark:border-zinc-800 shadow-none">
                <span v-if="(inquiry.variant.stock_qty ?? 0) < inquiry.quantity">
                  No Stock
                </span>
                <span v-else>
                  {{ fulfilling ? 'Fulfilling...' : `Fulfill (-${inquiry.quantity})` }}
                </span>
              </Button>
              <span v-else />

              <div class="flex items-center gap-2">
                <Button
                  type="button"
                  variant="ghost"
                  size="sm"
                  @click="emit('close')"
                  class="h-8 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:text-zinc-400 dark:hover:bg-zinc-800/60 shadow-none">
                  Cancel
                </Button>
                <Button
                  type="submit"
                  size="sm"
                  :disabled="manageForm.processing"
                  class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 shadow-none">
                  Save
                </Button>
              </div>
            </DialogFooter>
          </form>
        </div>
      </template>
    </DialogContent>
  </Dialog>
</template>