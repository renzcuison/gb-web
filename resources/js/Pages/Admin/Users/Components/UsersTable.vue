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
  ImsShieldCheckIcon,
  ImsShieldOffIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineProps({
  users: { type: Object, required: true },
  currentUserId: { type: Number, required: true },
})

const emit = defineEmits(['change-role'])

const formatDate = (iso) => {
  if (!iso) return '—'
  return new Intl.DateTimeFormat('en-PH', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  }).format(new Date(iso))
}
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 rounded-md border border-slate-200 dark:border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto pt-2 pb-1">
      <Table>
        <TableHeader class="[&_tr]:border-0">
          <TableRow class="border-0 hover:bg-transparent">
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">User</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Provider</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Role</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Joined</TableHead>
            <TableHead class="px-4 text-right text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody class="[&_tr]:border-0">
          <TableRow
            v-for="user in users.data"
            :key="user.id"
            class="border-0 hover:bg-slate-100/70 dark:hover:bg-zinc-800/40">
            <TableCell class="px-4 py-2.5">
              <div class="text-[13px] font-medium text-slate-900 dark:text-zinc-100">
                {{ user.name }}
                <span
                  v-if="user.id === currentUserId"
                  class="ml-1 font-mono text-xs font-normal text-slate-400 dark:text-zinc-500">
                  (you)
                </span>
              </div>
              <div class="text-xs text-slate-500 dark:text-zinc-400">
                {{ user.email }}
              </div>
            </TableCell>

            <TableCell class="px-4 py-2.5 text-xs text-slate-500 dark:text-zinc-400 capitalize">
              {{ user.provider || 'Email' }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-xs font-medium whitespace-nowrap">
              <span
                :class="[
                  user.role === 'admin'
                    ? 'text-emerald-600 dark:text-emerald-400'
                    : 'text-slate-500 dark:text-zinc-400',
                ]">
                {{ user.role === 'admin' ? 'Admin' : 'Member' }}
              </span>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400 whitespace-nowrap">
              {{ formatDate(user.created_at) }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-right whitespace-nowrap">
              <span
                v-if="user.id === currentUserId"
                class="text-xs text-slate-400 dark:text-zinc-500">
                Current
              </span>
              <button
                v-else
                type="button"
                @click="emit('change-role', user)"
                :title="user.role !== 'admin' ? 'Make Admin' : 'Revoke Admin'"
                :aria-label="user.role !== 'admin' ? 'Make Admin' : 'Revoke Admin'"
                class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60">
                <ImsShieldOffIcon v-if="user.role === 'admin'" class="h-3.5 w-3.5 text-rose-600 dark:text-rose-400" />
                <ImsShieldCheckIcon v-else class="h-3.5 w-3.5" />
              </button>
            </TableCell>
          </TableRow>

          <TableRow v-if="!users.data || users.data.length === 0" class="border-0 hover:bg-transparent">
            <TableCell colspan="5" class="h-28 text-center text-xs text-slate-400 dark:text-zinc-500">
              No users found.
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <div
      v-if="(users?.total ?? 0) > 0"
      class="flex items-center justify-between px-4 py-3 text-xs text-slate-500 dark:text-zinc-400">
      <span class="font-mono">
        {{ users.from }}–{{ users.to }} of {{ users.total }}
      </span>

      <div v-if="(users?.last_page ?? 1) > 1" class="flex items-center gap-4">
        <Link
          v-if="users.prev_page_url"
          :href="users.prev_page_url"
          preserve-scroll
          preserve-state
          class="hover:text-slate-900 dark:hover:text-zinc-100">
          Previous
        </Link>
        <span v-else class="opacity-40">Previous</span>

        <span class="font-mono">{{ users.current_page }} / {{ users.last_page }}</span>

        <Link
          v-if="users.next_page_url"
          :href="users.next_page_url"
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