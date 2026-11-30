<script setup>
import { ref, computed } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import {
  Dialog,
  DialogContent,
} from '@/Components/ui/dialog'

const props = defineProps({
  open: Boolean,
})

const emit = defineEmits(['update:open'])

const fileInput = ref(null)
const dragActive = ref(false)
const fileError = ref('')

const form = useForm({
  file: null,
  notes: '',
})

const selectedFileName = computed(() => form.file?.name || null)
const selectedFileSize = computed(() => {
  if (!form.file) return null
  const bytes = form.file.size
  if (bytes < 1024) return `${bytes} B`
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`
})

const uploadPercent = computed(() => {
  if (!form.processing) return 0
  if (form.progress && typeof form.progress.percentage === 'number') {
    return Math.min(95, Math.max(5, Math.round(form.progress.percentage)))
  }
  return 95
})

const progressLabel = computed(() => {
  if (!form.processing) return ''
  if (form.progress && form.progress.percentage < 100) {
    return `Uploading file... ${uploadPercent.value}%`
  }
  return 'Processing rows and updating inventory...'
})

const allowedTypes = [
  'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
  'application/vnd.ms-excel',
  'text/csv',
]

function validateAndSetFile(file) {
  fileError.value = ''
  if (!file) return

  const ext = file.name.split('.').pop().toLowerCase()
  if (!['xlsx', 'xls', 'csv'].includes(ext) && !allowedTypes.includes(file.type)) {
    fileError.value = 'Please select an Excel (.xlsx, .xls) or CSV (.csv) file.'
    return
  }

  if (file.size > 10 * 1024 * 1024) {
    fileError.value = 'File exceeds the 10 MB maximum size.'
    return
  }

  form.file = file
}

function onFileChange(event) {
  validateAndSetFile(event.target.files?.[0])
}

function onDrop(event) {
  dragActive.value = false
  validateAndSetFile(event.dataTransfer?.files?.[0])
}

function clearFile() {
  form.file = null
  fileError.value = ''
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

function submit() {
  if (!form.file) {
    fileError.value = 'Please choose a spreadsheet to import.'
    return
  }

  fileError.value = ''

  form.post(route('products.import'), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      clearFile()
      form.reset()
      emit('update:open', false)
      router.reload({ preserveScroll: true })
    },
  })
}

function handleOpenChange(nextOpen) {
  if (!nextOpen && form.processing) return
  if (!nextOpen) {
    clearFile()
    form.clearErrors()
  }
  emit('update:open', nextOpen)
}
</script>

<template>
  <Dialog :open="open" @update:open="handleOpenChange">
    <DialogContent
      class="sm:max-w-[440px] p-5 bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg [&_*]:!transition-none [&_*]:!animate-none">
      <div class="pt-2 space-y-4">
        <div @click="!form.processing && fileInput?.click()" @dragover.prevent="dragActive = true"
          @dragleave.prevent="dragActive = false" @drop.prevent="onDrop" :class="[
            'rounded-md border border-dashed px-4 py-6 text-center flex flex-col items-center justify-center gap-1.5',
            form.processing ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer',
            dragActive
              ? 'border-slate-500 bg-slate-100/70 dark:border-zinc-500 dark:bg-zinc-800/60'
              : 'border-slate-300 dark:border-zinc-700 hover:bg-slate-50 dark:hover:bg-zinc-800/40',
          ]">
          <input ref="fileInput" type="file" accept=".xlsx,.xls,.csv" class="hidden" :disabled="form.processing"
            @change="onFileChange" />

          <div class="text-xs font-medium text-slate-800 dark:text-zinc-200">
            {{ selectedFileName || 'Click to upload or drag and drop' }}
          </div>
          <div class="font-mono text-xs text-slate-400 dark:text-zinc-500">
            {{ selectedFileSize ? `${selectedFileSize} · ` : '' }}XLSX, XLS, or CSV up to 10 MB
          </div>
        </div>

        <div v-if="form.processing" class="space-y-1.5">
          <div class="flex items-center justify-between text-xs text-slate-600 dark:text-zinc-400">
            <span>{{ progressLabel }}</span>
            <span class="font-mono">{{ uploadPercent }}%</span>
          </div>
          <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-zinc-800">
            <div class="h-full bg-slate-700 dark:bg-zinc-200" :style="{ width: `${uploadPercent}%` }" />
          </div>
        </div>

        <p v-if="fileError" class="text-xs text-rose-600 dark:text-rose-400">
          {{ fileError }}
        </p>

        <div>
          <label for="import-notes" class="block text-xs font-medium text-slate-700 dark:text-zinc-300 mb-1.5">
            Import Notes
            <span class="font-normal text-slate-400 dark:text-zinc-500">(optional)</span>
          </label>
          <textarea id="import-notes" v-model="form.notes" rows="2" :disabled="form.processing"
            placeholder="e.g., March restock shipment, Perfume stocktake..."
            class="flex min-h-[64px] w-full rounded-md border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-3 py-2 text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none disabled:opacity-60" />
          <p v-if="form.errors.file || form.errors.notes" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
            {{ form.errors.file || form.errors.notes }}
          </p>
        </div>

        <div class="flex justify-end pt-1">
          <Button type="button" size="sm" :disabled="form.processing || !form.file" @click="submit"
            class="h-8 text-xs font-medium bg-slate-600 hover:bg-slate-700 text-white dark:bg-zinc-200 dark:text-zinc-900 dark:hover:bg-zinc-300 px-4 shadow-none">
            {{ form.processing ? 'Importing...' : 'Okay' }}
          </Button>
        </div>
      </div>
    </DialogContent>
  </Dialog>
</template>