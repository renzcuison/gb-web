<script setup>
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { ImsKeyIcon } from '@/Components/Icons/ImsIcons.vue'

const passwordForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
})

const submitPassword = () => {
  passwordForm.put(route('password.update'), {
    preserveScroll: true,
    onSuccess: () => passwordForm.reset(),
    onError: () => {
      if (passwordForm.errors.password) {
        passwordForm.reset('password', 'password_confirmation')
      }
      if (passwordForm.errors.current_password) {
        passwordForm.reset('current_password')
      }
    },
  })
}
</script>

<template>
  <form
    @submit.prevent="submitPassword"
    class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center gap-2">
      <ImsKeyIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
      <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Password</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label for="current_password" class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Current Password
        </label>
        <Input
          id="current_password"
          v-model="passwordForm.current_password"
          type="password"
          autocomplete="current-password"
          class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="passwordForm.errors.current_password" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ passwordForm.errors.current_password }}
        </p>
      </div>

      <div>
        <label for="password" class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          New Password
        </label>
        <Input
          id="password"
          v-model="passwordForm.password"
          type="password"
          autocomplete="new-password"
          class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="passwordForm.errors.password" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ passwordForm.errors.password }}
        </p>
      </div>

      <div>
        <label for="password_confirmation" class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Confirm Password
        </label>
        <Input
          id="password_confirmation"
          v-model="passwordForm.password_confirmation"
          type="password"
          autocomplete="new-password"
          class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="passwordForm.errors.password_confirmation" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ passwordForm.errors.password_confirmation }}
        </p>
      </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-1">
      <span v-if="passwordForm.recentlySuccessful" class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
        Saved
      </span>
      <Button
        type="submit"
        size="sm"
        :disabled="passwordForm.processing"
        class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 shadow-none">
        {{ passwordForm.processing ? 'Updating...' : 'Update' }}
      </Button>
    </div>
  </form>
</template>