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
  ImsPencilIcon,
  ImsTrashIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineProps({
  inquiries: { type: Object, required: true },
})

const emit = defineEmits(['review', 'resolve', 'delete'])

const formatDate = (iso) => {
  if (!iso) return '—'
  return new Intl.DateTimeFormat('en-PH', {
    month: 'short',
    day: 'numeric',
    hour: 'numeric',
    minute: '2-digit',
  }).format(new Date(iso))
}

const statusMeta = (val) => {
  switch (val) {
    case 'new':
      return { label: 'New', class: 'text-blue-600 dark:text-blue-400' }
    case 'contacted':
      return { label: 'Contacted', class: 'text-amber-600 dark:text-amber-400' }
    case 'resolved':
      return { label: 'Resolved', class: 'text-emerald-600 dark:text-emerald-400' }
    default:
      return { label: 'Archived', class: 'text-slate-500 dark:text-zinc-400' }
  }
}
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 rounded-md border border-slate-200 dark:border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto pt-2 pb-1">
      <Table>
        <TableHeader class="[&_tr]:border-0">
          <TableRow class="border-0 hover:bg-transparent">
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Customer</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Product / Variant</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Qty</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Message</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Status</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Received</TableHead>
            <TableHead class="px-4 text-right text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody class="[&_tr]:border-0">
          <TableRow
            v-for="item in inquiries.data"
            :key="item.id"
            @click="emit('review', item)"
            class="border-0 hover:bg-slate-100/70 dark:hover:bg-zinc-800/40 cursor-pointer">
            <TableCell class="px-4 py-2.5">
              <div class="text-[13px] font-medium text-slate-900 dark:text-zinc-100">
                {{ item.customer_name }}
              </div>
              <div class="text-xs text-slate-500 dark:text-zinc-400">
                {{ item.customer_email }}
                <span v-if="item.customer_phone"> · {{ item.customer_phone }}</span>
              </div>
            </TableCell>

            <TableCell class="px-4 py-2.5">
              <div class="text-[13px] font-medium text-slate-900 dark:text-zinc-100">
                {{ item.product?.name ?? 'Deleted Product' }}
              </div>
              <div class="text-xs text-slate-500 dark:text-zinc-400 font-mono">
                {{ item.variant?.variant_label ?? 'Standard' }}
                <span v-if="item.variant?.sku"> · {{ item.variant.sku }}</span>
              </div>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-[13px] font-medium text-slate-900 dark:text-zinc-100">
              {{ item.quantity }}
            </TableCell>

            <TableCell class="px-4 py-2.5 max-w-xs text-[13px] text-slate-600 dark:text-zinc-300 truncate">
              {{ item.message }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-xs font-medium whitespace-nowrap">
              <span :class="statusMeta(item.status).class">
                {{ statusMeta(item.status).label }}
              </span>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400 whitespace-nowrap">
              {{ formatDate(item.created_at) }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-right whitespace-nowrap" @click.stop>
              <div class="inline-flex items-center justify-end gap-1.5">
                <button
                  type="button"
                  @click="emit('review', item)"
                  title="Review Inquiry"
                  aria-label="Review Inquiry"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60">
                  <ImsPencilIcon class="h-3.5 w-3.5" />
                </button>
                <button
                  type="button"
                  @click="emit('delete', item)"
                  title="Delete Inquiry"
                  aria-label="Delete Inquiry"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                  <ImsTrashIcon class="h-3.5 w-3.5" />
                </button>
              </div>
            </TableCell>
          </TableRow>

          <TableRow v-if="!inquiries.data || inquiries.data.length === 0" class="border-0 hover:bg-transparent">
            <TableCell colspan="7" class="h-28 text-center text-xs text-slate-400 dark:text-zinc-500">
              No inquiries found.
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <div
      v-if="(inquiries?.total ?? 0) > 0"
      class="flex items-center justify-between px-4 py-3 text-xs text-slate-500 dark:text-zinc-400">
      <span class="font-mono">
        {{ inquiries.from }}–{{ inquiries.to }} of {{ inquiries.total }}
      </span>

      <div v-if="(inquiries?.last_page ?? 1) > 1" class="flex items-center gap-4">
        <Link
          v-if="inquiries.prev_page_url"
          :href="inquiries.prev_page_url"
          preserve-scroll
          preserve-state
          class="hover:text-slate-900 dark:hover:text-zinc-100">
          Previous
        </Link>
        <span v-else class="opacity-40">Previous</span>

        <span class="font-mono">{{ inquiries.current_page }} / {{ inquiries.last_page }}</span>

        <Link
          v-if="inquiries.next_page_url"
          :href="inquiries.next_page_url"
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