<script setup>
import { ref, watch } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StockAdjustmentModal from '@/Pages/Inventory/Components/StockAdjustmentModal.vue'
import AlertStatsGrid from './Components/AlertStatsGrid.vue'
import AlertsTable from './Components/AlertsTable.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  ImsSearchIcon,
  ImsCloseIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  alerts: { type: Object, required: true },
  stats: {
    type: Object,
    default: () => ({
      unresolved: 0,
      out_of_stock: 0,
      low_stock: 0,
      resolved: 0,
    }),
  },
  filters: {
    type: Object,
    default: () => ({
      search: '',
      status: 'unresolved',
      severity: 'all',
    }),
  },
})

const search = ref(props.filters.search ?? '')
const status = ref(props.filters.status ?? 'unresolved')
const severity = ref(props.filters.severity ?? 'all')

const isAdjustModalOpen = ref(false)
const selectedVariant = ref(null)

let searchTimeout = null
const applyFilters = () => {
  router.get(
    route('inventory.alerts.index'),
    {
      search: search.value || undefined,
      status: status.value !== 'unresolved' ? status.value : undefined,
      severity: severity.value !== 'all' ? severity.value : undefined,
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
  if (val === 'resolved') severity.value = 'all'
  applyFilters()
}

const setSeverity = (val) => {
  status.value = 'unresolved'
  severity.value = val
  applyFilters()
}

const openRestockModal = (variant) => {
  if (!variant) return
  selectedVariant.value = variant
  isAdjustModalOpen.value = true
}

const resolveAlert = (alert) => {
  router.patch(route('inventory.alerts.resolve', alert.id), {}, { preserveScroll: true })
}

const resolveAllAlerts = () => {
  router.post(route('inventory.alerts.resolve-all'), {}, { preserveScroll: true })
}
</script>

<template>
  <div class="w-full space-y-5">
    <Head title="Inventory Alerts" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Inventory Alerts
        </h1>
      </div>

      <Button
        v-if="stats.unresolved > 0"
        size="sm"
        variant="outline"
        @click="resolveAllAlerts"
        class="h-8 text-xs font-medium border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-slate-700 dark:text-zinc-300 hover:bg-slate-100 dark:hover:bg-zinc-800/80 px-3 shadow-none w-fit">
        <span>Resolve All</span>
        <span class="font-mono text-slate-500 dark:text-zinc-400 ml-1">{{ stats.unresolved }}</span>
      </Button>
    </div>

    <AlertStatsGrid
      :stats="stats"
      :status="status"
      :severity="severity"
      @select-severity="setSeverity"
      @select-status="setStatus" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div class="flex flex-wrap items-center gap-1.5 text-xs">
        <button
          v-for="tab in [
            { key: 'unresolved', label: 'Open' },
            { key: 'resolved', label: 'Resolved' },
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
          placeholder="Search item or SKU..."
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

    <AlertsTable
      :alerts="alerts"
      @restock="openRestockModal"
      @resolve="resolveAlert" />

    <StockAdjustmentModal v-model:open="isAdjustModalOpen" :variant="selectedVariant" />
  </div>
</template>