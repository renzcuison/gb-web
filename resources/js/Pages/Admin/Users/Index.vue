<script setup>
import { ref, watch } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import UserStatsGrid from './Components/UserStatsGrid.vue'
import UsersTable from './Components/UsersTable.vue'
import UserRoleModal from './Components/UserRoleModal.vue'
import { Input } from '@/Components/ui/input'
import {
  ImsSearchIcon,
  ImsCloseIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  users: { type: Object, required: true },
  stats: {
    type: Object,
    default: () => ({
      total: 0,
      admins: 0,
      members: 0,
    }),
  },
  filters: {
    type: Object,
    default: () => ({
      search: '',
      role: 'all',
    }),
  },
})

const page = usePage()
const search = ref(props.filters.search ?? '')
const role = ref(props.filters.role ?? 'all')

const isModalOpen = ref(false)
const selectedUser = ref(null)
const targetRole = ref('admin')

let searchTimeout = null
const applyFilters = () => {
  router.get(
    route('users.index'),
    {
      search: search.value || undefined,
      role: role.value !== 'all' ? role.value : undefined,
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

const setRole = (val) => {
  role.value = val
  applyFilters()
}

const openRoleModal = (user) => {
  if (user.id === page.props.auth.user.id) return
  selectedUser.value = user
  targetRole.value = user.role === 'admin' ? 'user' : 'admin'
  isModalOpen.value = true
}

const closeModal = () => {
  isModalOpen.value = false
  selectedUser.value = null
}
</script>

<template>
  <div class="w-full space-y-5">
    <Head title="Users & Roles" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Users &amp; Roles
        </h1>
      </div>
    </div>

    <UserStatsGrid
      :stats="stats"
      :role="role"
      @select-role="setRole" />

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div class="flex flex-wrap items-center gap-1.5 text-xs">
        <button
          v-for="tab in [
            { key: 'all', label: 'All' },
            { key: 'admin', label: 'Admins' },
            { key: 'user', label: 'Members' },
          ]"
          :key="tab.key"
          type="button"
          @click="setRole(tab.key)"
          :class="[
            'px-2.5 py-1.5 rounded-md flex items-center gap-1.5',
            role === tab.key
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
          placeholder="Search name or email..."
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

    <UsersTable
      :users="users"
      :current-user-id="page.props.auth.user.id"
      @change-role="openRoleModal" />

    <UserRoleModal
      :open="isModalOpen"
      :user="selectedUser"
      :target-role="targetRole"
      @close="closeModal" />
  </div>
</template>