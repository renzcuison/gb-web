<script setup>
import { computed } from 'vue'
import { ImsChevronRightIcon } from '@/Components/Icons/ImsIcons.vue'

const props = defineProps({
  stats: { type: Object, required: true },
  status: { type: String, required: true },
  severity: { type: String, required: true },
})

const emit = defineEmits(['select-severity', 'select-status'])

const cards = computed(() => [
  {
    key: 'unresolved',
    label: 'Open Alerts',
    value: props.stats.unresolved ?? 0,
    active: props.status === 'unresolved' && props.severity === 'all',
    onSelect: () => emit('select-severity', 'all'),
  },
  {
    key: 'out_of_stock',
    label: 'Out of Stock',
    value: props.stats.out_of_stock ?? 0,
    active: props.status === 'unresolved' && props.severity === 'out_of_stock',
    onSelect: () => emit('select-severity', 'out_of_stock'),
  },
  {
    key: 'low_stock',
    label: 'Low Stock',
    value: props.stats.low_stock ?? 0,
    active: props.status === 'unresolved' && props.severity === 'low_stock',
    onSelect: () => emit('select-severity', 'low_stock'),
  },
  {
    key: 'resolved',
    label: 'Resolved',
    value: props.stats.resolved ?? 0,
    active: props.status === 'resolved',
    onSelect: () => emit('select-status', 'resolved'),
  },
])
</script>

<template>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    <button
      v-for="card in cards"
      :key="card.key"
      type="button"
      @click="card.onSelect"
      :class="[
        'group bg-white dark:bg-zinc-900 border rounded-md p-4 flex flex-col justify-between gap-2 text-left',
        card.active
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