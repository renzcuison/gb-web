<script setup>
import { watch } from 'vue'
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

const props = defineProps({
  open: { type: Boolean, required: true },
  announcement: { type: Object, default: null },
})

const emit = defineEmits(['close'])

const form = useForm({
  content: '',
  priority: 0,
  is_active: true,
})

watch(
  () => [props.open, props.announcement],
  ([isOpen]) => {
    if (!isOpen) return
    form.clearErrors()
    if (props.announcement) {
      form.content = props.announcement.content
      form.priority = props.announcement.priority
      form.is_active = Boolean(props.announcement.is_active)
    } else {
      form.reset()
      form.priority = 0
      form.is_active = true
    }
  },
  { immediate: true }
)

const submitForm = () => {
  if (props.announcement) {
    form.patch(route('announcements.update', props.announcement.id), {
      preserveScroll: true,
      onSuccess: () => emit('close'),
    })
  } else {
    form.post(route('announcements.store'), {
      preserveScroll: true,
      onSuccess: () => emit('close'),
    })
  }
}
</script>

<template>
  <Dialog :open="open" @update:open="(val) => !val && emit('close')">
    <DialogContent
      class="sm:max-w-md max-h-[85vh] overflow-y-auto p-5 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
      <DialogHeader class="text-left space-y-0.5 pr-8">
        <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          {{ announcement ? 'Edit Announcement' : 'New Announcement' }}
        </DialogTitle>
      </DialogHeader>

      <form @submit.prevent="submitForm" class="space-y-3 text-xs">
        <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3 space-y-2.5">
          <div>
            <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">
              Message
            </label>
            <textarea
              v-model="form.content"
              rows="3"
              maxlength="255"
              required
              class="flex min-h-[72px] w-full rounded-md border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-2.5 py-1.5 text-xs text-slate-900 dark:text-zinc-100 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
            <p v-if="form.errors.content" class="mt-1 text-rose-600 dark:text-rose-400">
              {{ form.errors.content }}
            </p>
          </div>

          <div class="grid grid-cols-2 gap-2.5 items-end">
            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">
                Priority
              </label>
              <Input
                v-model.number="form.priority"
                type="number"
                min="0"
                max="100"
                required
                class="h-8 text-xs font-mono bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 shadow-none" />
              <p v-if="form.errors.priority" class="mt-1 text-rose-600 dark:text-rose-400">
                {{ form.errors.priority }}
              </p>
            </div>

            <label class="inline-flex items-center gap-2 h-8 cursor-pointer select-none text-slate-700 dark:text-zinc-300">
              <input
                v-model="form.is_active"
                type="checkbox"
                class="h-3.5 w-3.5 rounded border-slate-300 dark:border-zinc-700 text-slate-900 focus:ring-0" />
              <span>Active</span>
            </label>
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
            type="submit"
            size="sm"
            :disabled="form.processing"
            class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 shadow-none">
            {{ form.processing ? 'Saving...' : 'Save' }}
          </Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>