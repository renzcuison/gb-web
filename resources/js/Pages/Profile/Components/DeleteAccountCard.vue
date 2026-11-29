<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/Components/ui/dialog'
import { ImsTrashIcon } from '@/Components/Icons/ImsIcons.vue'

defineProps({
  email: { type: String, required: true },
})

const isDeleteModalOpen = ref(false)
const deleteForm = useForm({
  password: '',
})

const openDeleteModal = () => {
  deleteForm.reset()
  deleteForm.clearErrors()
  isDeleteModalOpen.value = true
}

const closeDeleteModal = () => {
  isDeleteModalOpen.value = false
  deleteForm.reset()
  deleteForm.clearErrors()
}

const submitDeleteAccount = () => {
  deleteForm.delete(route('profile.destroy'), {
    preserveScroll: true,
    onSuccess: () => closeDeleteModal(),
    onFinish: () => deleteForm.reset(),
  })
}
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 flex items-center justify-between gap-4">
    <div class="flex items-center gap-2">
      <ImsTrashIcon class="h-4 w-4 text-rose-600 dark:text-rose-400 shrink-0" />
      <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Delete Account</h2>
    </div>

    <Button
      type="button"
      variant="outline"
      size="sm"
      @click="openDeleteModal"
      class="h-8 text-xs font-medium gap-1.5 border-rose-200 dark:border-rose-900/60 bg-white dark:bg-zinc-800 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 shadow-none">
      <ImsTrashIcon class="h-3.5 w-3.5" />
      <span>Delete</span>
    </Button>

    <Dialog :open="isDeleteModalOpen" @update:open="(val) => !val && closeDeleteModal()">
      <DialogContent
        class="sm:max-w-md max-h-[85vh] overflow-y-auto p-5 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
        <DialogHeader class="text-left space-y-0.5 pr-8">
          <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
            Delete Account
          </DialogTitle>
        </DialogHeader>

        <form @submit.prevent="submitDeleteAccount" class="space-y-3 text-xs">
          <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3 space-y-2.5">
            <div class="font-mono text-slate-500 dark:text-zinc-400">
              {{ email }}
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">
                Password
              </label>
              <Input
                v-model="deleteForm.password"
                type="password"
                required
                class="h-8 text-xs bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 shadow-none" />
              <p v-if="deleteForm.errors.password" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
                {{ deleteForm.errors.password }}
              </p>
            </div>
          </div>

          <DialogFooter class="flex justify-end gap-2">
            <Button
              type="button"
              variant="ghost"
              size="sm"
              @click="closeDeleteModal"
              class="h-8 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:text-zinc-400 dark:hover:bg-zinc-800/60 shadow-none">
              Cancel
            </Button>
            <Button
              type="submit"
              size="sm"
              :disabled="deleteForm.processing"
              class="h-8 text-xs font-medium bg-rose-600 hover:bg-rose-700 text-white shadow-none">
              {{ deleteForm.processing ? 'Deleting...' : 'Delete' }}
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  </div>
</template>