<script setup>
import { ref, computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  ImsShieldCheckIcon,
  ImsMailCheckIcon,
  ImsCameraIcon,
} from '@/Components/Icons/ImsIcons.vue'

const props = defineProps({
  user: { type: Object, required: true },
  mustVerifyEmail: { type: Boolean, default: false },
  status: { type: String, default: null },
})

const fileInputRef = ref(null)
const previewUrl = ref(null)

const profileForm = useForm({
  _method: 'patch',
  name: props.user.name || '',
  email: props.user.email || '',
  avatar: null,
  remove_avatar: false,
})

const displayedAvatar = computed(() => {
  if (previewUrl.value) return previewUrl.value
  if (profileForm.remove_avatar) return null
  return props.user.avatar_url || null
})

const userInitials = computed(() => {
  const name = (profileForm.name || props.user.name || 'A').trim()
  return name
    .split(/\s+/)
    .map((n) => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
})

const avatarBgColor = computed(() => props.user.resolved_avatar_color || '#4f46e5')

const triggerFileSelect = () => {
  fileInputRef.value?.click()
}

const compressAvatar = (file, maxDimension = 1024, quality = 0.82) =>
  new Promise((resolve) => {
    if (file.size <= 1.5 * 1024 * 1024) {
      resolve(file)
      return
    }

    const img = new Image()
    const objectUrl = URL.createObjectURL(file)

    img.onload = () => {
      URL.revokeObjectURL(objectUrl)

      let { width, height } = img
      if (width > maxDimension || height > maxDimension) {
        if (width >= height) {
          height = Math.round((height * maxDimension) / width)
          width = maxDimension
        } else {
          width = Math.round((width * maxDimension) / height)
          height = maxDimension
        }
      }

      const canvas = document.createElement('canvas')
      canvas.width = width
      canvas.height = height

      const ctx = canvas.getContext('2d')
      if (!ctx) {
        resolve(file)
        return
      }

      ctx.drawImage(img, 0, 0, width, height)

      const mimeType = file.type === 'image/webp' ? 'image/webp' : 'image/jpeg'
      const ext = mimeType === 'image/webp' ? 'webp' : 'jpg'
      const baseName = file.name.replace(/\.[^.]+$/, '')

      canvas.toBlob(
        (blob) => {
          if (!blob) {
            resolve(file)
            return
          }
          resolve(new File([blob], `${baseName}.${ext}`, { type: mimeType }))
        },
        mimeType,
        quality
      )
    }

    img.onerror = () => {
      URL.revokeObjectURL(objectUrl)
      resolve(file)
    }

    img.src = objectUrl
  })

const onFileChange = async (event) => {
  const file = event.target.files?.[0]
  if (!file) return

  const processedFile = await compressAvatar(file)
  profileForm.avatar = processedFile
  profileForm.remove_avatar = false

  if (previewUrl.value) {
    URL.revokeObjectURL(previewUrl.value)
  }
  previewUrl.value = URL.createObjectURL(processedFile)
}

const removePhoto = () => {
  profileForm.avatar = null
  profileForm.remove_avatar = true
  if (previewUrl.value) {
    URL.revokeObjectURL(previewUrl.value)
    previewUrl.value = null
  }
  if (fileInputRef.value) {
    fileInputRef.value.value = ''
  }
}

const submitProfile = () => {
  profileForm.post(route('profile.update'), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      profileForm.avatar = null
      profileForm.remove_avatar = false
      if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value)
        previewUrl.value = null
      }
      if (fileInputRef.value) {
        fileInputRef.value.value = ''
      }
    },
  })
}
</script>

<template>
  <form
    @submit.prevent="submitProfile"
    class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <ImsShieldCheckIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
        <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Account</h2>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
      <div class="relative group cursor-pointer" @click="triggerFileSelect">
        <img
          v-if="displayedAvatar"
          :src="displayedAvatar"
          :alt="user.name"
          class="h-12 w-12 rounded-md object-cover border border-slate-200 dark:border-zinc-800" />
        <div
          v-else
          :style="{ backgroundColor: avatarBgColor }"
          class="h-12 w-12 rounded-md text-white font-semibold text-sm flex items-center justify-center shrink-0 select-none">
          {{ userInitials }}
        </div>

        <div
          class="absolute inset-0 rounded-md bg-slate-950/45 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
          <ImsCameraIcon class="h-3.5 w-3.5" />
        </div>
      </div>

      <div class="flex items-center gap-2">
        <input
          ref="fileInputRef"
          type="file"
          accept="image/png,image/jpeg,image/webp"
          class="hidden"
          @change="onFileChange" />

        <Button
          type="button"
          variant="outline"
          size="sm"
          @click="triggerFileSelect"
          class="h-8 text-xs font-medium gap-1.5 border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-slate-700 dark:text-zinc-200 hover:bg-slate-100 dark:hover:bg-zinc-700 shadow-none">
          <ImsCameraIcon class="h-3.5 w-3.5" />
          <span>Upload Photo</span>
        </Button>

        <Button
          v-if="displayedAvatar"
          type="button"
          variant="ghost"
          size="sm"
          @click="removePhoto"
          class="h-8 text-xs font-medium text-rose-600 hover:text-rose-700 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/30 shadow-none">
          Remove
        </Button>
      </div>

      <p v-if="profileForm.errors.avatar" class="text-xs text-rose-600 dark:text-rose-400">
        {{ profileForm.errors.avatar }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label for="name" class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Name *
        </label>
        <Input
          id="name"
          v-model="profileForm.name"
          type="text"
          required
          autocomplete="name"
          class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="profileForm.errors.name" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ profileForm.errors.name }}
        </p>
      </div>

      <div>
        <label for="email" class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Email *
        </label>
        <Input
          id="email"
          v-model="profileForm.email"
          type="email"
          required
          autocomplete="username"
          class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="profileForm.errors.email" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ profileForm.errors.email }}
        </p>
      </div>
    </div>

    <div
      v-if="mustVerifyEmail && user.email_verified_at === null"
      class="rounded-md bg-slate-50 dark:bg-zinc-900/70 px-3 py-2 text-xs text-amber-600 dark:text-amber-400 flex items-center justify-between gap-3">
      <span class="inline-flex items-center gap-1.5 font-medium">
        <ImsMailCheckIcon class="h-3.5 w-3.5 shrink-0" />
        Unverified
      </span>
      <Link
        :href="route('verification.send')"
        method="post"
        as="button"
        class="font-medium text-slate-900 dark:text-zinc-100 underline hover:opacity-80 shrink-0">
        Resend
      </Link>
    </div>

    <p v-if="status === 'verification-link-sent'" class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
      Verification sent.
    </p>

    <div class="flex items-center justify-end gap-2 pt-1">
      <span v-if="profileForm.recentlySuccessful" class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
        Saved
      </span>
      <Button
        type="submit"
        size="sm"
        :disabled="profileForm.processing"
        class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 shadow-none">
        {{ profileForm.processing ? 'Saving...' : 'Save' }}
      </Button>
    </div>
  </form>
</template>
