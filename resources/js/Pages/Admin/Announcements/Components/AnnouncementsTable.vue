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
  ImsEyeIcon,
  ImsShieldOffIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineProps({
  announcements: { type: Object, required: true },
})

const emit = defineEmits(['toggle-status', 'edit', 'delete'])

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
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Message</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Priority</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Status</TableHead>
            <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Created</TableHead>
            <TableHead class="px-4 text-right text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody class="[&_tr]:border-0">
          <TableRow
            v-for="item in announcements.data"
            :key="item.id"
            class="border-0 hover:bg-slate-100/70 dark:hover:bg-zinc-800/40">
            <TableCell class="px-4 py-2.5 max-w-xl text-[13px] text-slate-900 dark:text-zinc-100 truncate">
              {{ item.content }}
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400">
              {{ item.priority }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-xs font-medium whitespace-nowrap">
              <span
                :class="[
                  item.is_active
                    ? 'text-emerald-600 dark:text-emerald-400'
                    : 'text-slate-500 dark:text-zinc-400',
                ]">
                {{ item.is_active ? 'Active' : 'Inactive' }}
              </span>
            </TableCell>

            <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400 whitespace-nowrap">
              {{ formatDate(item.created_at) }}
            </TableCell>

            <TableCell class="px-4 py-2.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center justify-end gap-1.5">
                <button
                  type="button"
                  @click="emit('toggle-status', item)"
                  :title="item.is_active ? 'Deactivate' : 'Activate'"
                  :aria-label="item.is_active ? 'Deactivate' : 'Activate'"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60">
                  <ImsShieldOffIcon v-if="item.is_active" class="h-3.5 w-3.5" />
                  <ImsEyeIcon v-else class="h-3.5 w-3.5" />
                </button>
                <button
                  type="button"
                  @click="emit('edit', item)"
                  title="Edit"
                  aria-label="Edit"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60">
                  <ImsPencilIcon class="h-3.5 w-3.5" />
                </button>
                <button
                  type="button"
                  @click="emit('delete', item)"
                  title="Delete"
                  aria-label="Delete"
                  class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                  <ImsTrashIcon class="h-3.5 w-3.5" />
                </button>
              </div>
            </TableCell>
          </TableRow>

          <TableRow v-if="!announcements.data || announcements.data.length === 0" class="border-0 hover:bg-transparent">
            <TableCell colspan="5" class="h-28 text-center text-xs text-slate-400 dark:text-zinc-500">
              No announcements found.
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <div
      v-if="(announcements?.total ?? 0) > 0"
      class="flex items-center justify-between px-4 py-3 text-xs text-slate-500 dark:text-zinc-400">
      <span class="font-mono">
        {{ announcements.from }}–{{ announcements.to }} of {{ announcements.total }}
      </span>

      <div v-if="(announcements?.last_page ?? 1) > 1" class="flex items-center gap-4">
        <Link
          v-if="announcements.prev_page_url"
          :href="announcements.prev_page_url"
          preserve-scroll
          preserve-state
          class="hover:text-slate-900 dark:hover:text-zinc-100">
          Previous
        </Link>
        <span v-else class="opacity-40">Previous</span>

        <span class="font-mono">{{ announcements.current_page }} / {{ announcements.last_page }}</span>

        <Link
          v-if="announcements.next_page_url"
          :href="announcements.next_page_url"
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