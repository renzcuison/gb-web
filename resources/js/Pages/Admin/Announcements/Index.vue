<script setup>
import { ref, watch } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AnnouncementStatsGrid from './Components/AnnouncementStatsGrid.vue'
import AnnouncementsTable from './Components/AnnouncementsTable.vue'
import AnnouncementFormModal from './Components/AnnouncementFormModal.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  ImsPlusIcon,
  ImsSearchIcon,
  ImsCloseIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  announcements: { type: Object, required: true },
  stats: {
    type: Object,
    default: () => ({
      total: 0,
      active: 0,
      inactive: 0,
      high_priority: 0,
    }),
  },
  filters: {
    type: Object,
    default: () => ({
      search: '',
      status: 'all',
    }),
  },
})

const search = ref(props.filters.search ?? '')
const status = ref(props.filters.status ?? 'all')

const isModalOpen = ref(false)
const editingAnnouncement = ref(null)

let searchTimeout = null
const applyFilters = () => {
  router.get(
    route('announcements.index'),
    {
      search: search.value || undefined,
      status: status.value !== 'all' ? status.value : undefined,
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

const openCreateModal = () => {
  editingAnnouncement.value = null
  isModalOpen.value = true
}

const openEditModal = (item) => {
  editingAnnouncement.value = item
  isModalOpen.value = true
}

const closeModal = () => {
  isModalOpen.value = false
  editingAnnouncement.value = null
}

const toggleStatus = (item) => {
  router.patch(route('announcements.toggle', item.id), {}, { preserveScroll: true })
}

const deleteAnnouncement = (item) => {
  if (!confirm('Delete this announcement?')) return
  router.delete(route('announcements.destroy', item.id), { preserveScroll: true })
}
</script>

<template>
  <div class="w-full space-y-5">
    <Head title="Announcements" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Announcements
        </h1>
      </div>

      <Button
        type="button"
        size="sm"
        @click="openCreateModal"
        class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 px-3 shadow-none w-fit">
        <span>+ Create</span>
      </Button>
    </div>

    <AnnouncementStatsGrid
      :stats="stats"
      :status="status"
      @select-status="setStatus" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div class="flex flex-wrap items-center gap-1.5 text-xs">
        <button
          v-for="tab in [
            { key: 'all', label: 'All' },
            { key: 'active', label: 'Active' },
            { key: 'inactive', label: 'Inactive' },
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
          placeholder="Search announcements..."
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

    <AnnouncementsTable
      :announcements="announcements"
      @toggle-status="toggleStatus"
      @edit="openEditModal"
      @delete="deleteAnnouncement" />

    <AnnouncementFormModal
      :open="isModalOpen"
      :announcement="editingAnnouncement"
      @close="closeModal" />
  </div>
</template>