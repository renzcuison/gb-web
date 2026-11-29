<script setup>
import { ref, watch } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InquiryStatsGrid from './Components/InquiryStatsGrid.vue'
import InquiriesTable from './Components/InquiriesTable.vue'
import InquiryDrawer from './Components/InquiryDrawer.vue'
import { Input } from '@/Components/ui/input'
import {
  ImsSearchIcon,
  ImsCloseIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  inquiries: { type: Object, required: true },
  stats: {
    type: Object,
    default: () => ({
      new: 0,
      contacted: 0,
      resolved: 0,
      total: 0,
    }),
  },
  filters: {
    type: Object,
    default: () => ({
      search: '',
      status: 'new',
    }),
  },
})

const search = ref(props.filters.search ?? '')
const status = ref(props.filters.status ?? 'new')
const activeInquiry = ref(null)

let searchTimeout = null
const applyFilters = () => {
  router.get(
    route('inquiries.index'),
    {
      search: search.value || undefined,
      status: status.value,
    },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    }
  )
}

watch(search, () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(applyFilters, 300)
})

const setStatus = (val) => {
  status.value = val
  applyFilters()
}

const openInquiryDrawer = (inquiry) => {
  activeInquiry.value = inquiry
}

const closeDrawer = () => {
  activeInquiry.value = null
}

const quickResolve = (inquiry) => {
  router.patch(
    route('inquiries.update', inquiry.id),
    {
      status: 'resolved',
      admin_notes: inquiry.admin_notes || '',
    },
    { preserveScroll: true }
  )
}

const deleteInquiry = (inquiry) => {
  if (!confirm(`Delete inquiry from ${inquiry.customer_name}?`)) return

  router.delete(route('inquiries.destroy', inquiry.id), {
    preserveScroll: true,
    onSuccess: () => {
      if (activeInquiry.value?.id === inquiry.id) {
        closeDrawer()
      }
    },
  })
}
</script>

<template>
  <div class="w-full space-y-5">
    <Head title="Customer Inquiries" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Customer Inquiries
        </h1>
      </div>
    </div>

    <InquiryStatsGrid
      :stats="stats"
      :status="status"
      @select-status="setStatus" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div class="flex flex-wrap items-center gap-1.5 text-xs">
        <button
          v-for="tab in [
            { key: 'new', label: 'New' },
            { key: 'contacted', label: 'Contacted' },
            { key: 'resolved', label: 'Resolved' },
            { key: 'archived', label: 'Archived' },
            { key: 'all', label: 'All' },
          ]"
          :key="tab.key"
          type="button"
          @click="setStatus(tab.key)"
          :class="[
            'px-2.5 py-1.5 rounded-md flex items-center gap-1.5',
            status === tab.key
              ? 'bg-slate-200 text-slate-900 dark:bg-zinc-800 dark:text-zinc-100 font-medium'
              : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800/60 dark:hover:text-zinc-100 font-normal',
          ]">
          <span>{{ tab.label }}</span>
        </button>
      </div>

      <div class="relative w-full sm:w-64">
        <ImsSearchIcon
          class="h-3.5 w-3.5 text-slate-900 dark:text-zinc-100 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" />
        <Input
          v-model="search"
          type="text"
          placeholder="Search customer, SKU, product..."
          class="h-8 pl-8 pr-7 text-xs bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <button
          v-if="search"
          type="button"
          @click="search = ''"
          class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-zinc-300">
          <ImsCloseIcon class="h-3.5 w-3.5" />
        </button>
      </div>
    </div>

    <InquiriesTable
      :inquiries="inquiries"
      @review="openInquiryDrawer"
      @resolve="quickResolve"
      @delete="deleteInquiry" />

    <InquiryDrawer
      :inquiry="activeInquiry"
      @close="closeDrawer" />
  </div>
</template>