<script setup>
import { computed } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ProfileInformationCard from './Components/ProfileInformationCard.vue'
import UpdatePasswordCard from './Components/UpdatePasswordCard.vue'
import DeleteAccountCard from './Components/DeleteAccountCard.vue'

defineOptions({ layout: AdminLayout })

defineProps({
  mustVerifyEmail: { type: Boolean, default: false },
  status: { type: String, default: null },
})

const page = usePage()
const user = computed(() => page.props.auth?.user || {})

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
  <div class="w-full space-y-5 pb-10">
    <Head title="Profile Settings" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Profile Settings
        </h1>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
      <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md p-4 flex flex-col justify-between gap-2">
        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Role</span>
        <span class="text-xs font-semibold capitalize text-emerald-600 dark:text-emerald-400">
          {{ user.role || 'Member' }}
        </span>
      </div>

      <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md p-4 flex flex-col justify-between gap-2">
        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Sign-in</span>
        <span class="text-xs font-medium capitalize text-zinc-900 dark:text-zinc-100">
          {{ user.provider || 'Email' }}
        </span>
      </div>

      <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md p-4 flex flex-col justify-between gap-2">
        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Status</span>
        <span
          class="text-xs font-medium"
          :class="user.email_verified_at ? 'text-zinc-900 dark:text-zinc-100' : 'text-amber-600 dark:text-amber-400'">
          {{ user.email_verified_at ? 'Verified' : 'Unverified' }}
        </span>
      </div>

      <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md p-4 flex flex-col justify-between gap-2">
        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Joined</span>
        <span class="font-mono text-xs font-semibold text-zinc-900 dark:text-zinc-100">
          {{ formatDate(user.created_at) }}
        </span>
      </div>
    </div>

    <ProfileInformationCard
      :user="user"
      :must-verify-email="mustVerifyEmail"
      :status="status" />

    <UpdatePasswordCard />

    <DeleteAccountCard :email="user.email || ''" />
  </div>
</template>