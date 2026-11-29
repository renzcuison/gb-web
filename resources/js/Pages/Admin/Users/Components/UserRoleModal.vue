<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/Components/ui/dialog'

const props = defineProps({
  open: { type: Boolean, required: true },
  user: { type: Object, default: null },
  targetRole: { type: String, required: true },
})

const emit = defineEmits(['close'])
const processing = ref(false)

const submitRoleChange = () => {
  if (!props.user || processing.value) return
  processing.value = true

  router.patch(
    route('users.update-role', props.user.id),
    { role: props.targetRole },
    {
      preserveScroll: true,
      onSuccess: () => emit('close'),
      onFinish: () => {
        processing.value = false
      },
    }
  )
}
</script>

<template>
  <Dialog :open="open" @update:open="(val) => !val && emit('close')">
    <DialogContent
      class="sm:max-w-md max-h-[85vh] overflow-y-auto p-5 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
      <DialogHeader class="text-left space-y-0.5 pr-8">
        <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          {{ targetRole === 'admin' ? 'Make Admin' : 'Revoke Admin' }}
        </DialogTitle>
      </DialogHeader>

      <div class="space-y-3 text-xs">
        <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3 space-y-1">
          <div class="font-medium text-slate-900 dark:text-zinc-100">
            {{ user?.name }}
          </div>
          <div class="font-mono text-slate-500 dark:text-zinc-400">
            {{ user?.email }}
          </div>
        </div>

        <DialogFooter class="flex justify-end gap-2">
          <Button
            type="button"
            variant="ghost"
            size="sm"
            @click="emit('close')"
            class="h-8 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:text-zinc-400 dark:hover:bg-zinc-800/60 shadow-none">
            Cancel
          </Button>
          <Button
            type="button"
            size="sm"
            :disabled="processing"
            @click="submitRoleChange"
            :class="[
              'h-8 text-xs font-medium shadow-none',
              targetRole === 'admin'
                ? 'bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900'
                : 'bg-rose-600 hover:bg-rose-700 text-white',
            ]">
            {{ processing ? 'Saving...' : targetRole === 'admin' ? 'Confirm' : 'Revoke' }}
          </Button>
        </DialogFooter>
      </div>
    </DialogContent>
  </Dialog>
</template>