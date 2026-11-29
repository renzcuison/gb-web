<script setup>
import { computed } from 'vue'
import { ImsChevronRightIcon } from '@/Components/Icons/ImsIcons.vue'

const props = defineProps({
  stats: { type: Object, required: true },
  role: { type: String, required: true },
})

const emit = defineEmits(['select-role'])

const cards = computed(() => [
  {
    key: 'all',
    label: 'Total Users',
    value: props.stats.total ?? 0,
    onSelect: () => emit('select-role', 'all'),
  },
  {
    key: 'admin',
    label: 'Admins',
    value: props.stats.admins ?? 0,
    onSelect: () => emit('select-role', 'admin'),
  },
  {
    key: 'user',
    label: 'Members',
    value: props.stats.members ?? 0,
    onSelect: () => emit('select-role', 'user'),
  },
])
</script>

<template>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <button
      v-for="card in cards"
      :key="card.key"
      type="button"
      @click="card.onSelect"
      :class="[
        'group bg-white dark:bg-zinc-900 border rounded-md p-4 flex flex-col justify-between gap-2 text-left',
        role === card.key
          ? 'border-zinc-400 dark:border-zinc-600'
          : 'border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-600',
      ]">
      <div class="flex items-center justify-between gap-2 w-full">
        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
          {{ card.label }}
        </span>
        <ImsChevronRightIcon
          class="h-3.5 w-3.5 text-zinc-400 group-hover:text-zinc-900 dark:text-zinc-500 dark:group-hover:text-zinc-100 shrink-0" />
      </div>

      <div class="font-mono text-lg font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">
        {{ card.value }}
      </div>
    </button>
  </div>
</template>