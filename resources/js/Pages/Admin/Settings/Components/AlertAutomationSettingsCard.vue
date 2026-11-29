<script setup>
import { ImsBellRingIcon } from '@/Components/Icons/ImsIcons.vue'
import SettingToggleRow from './SettingToggleRow.vue'

defineProps({
  form: { type: Object, required: true },
})
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center gap-2">
      <ImsBellRingIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
      <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Alert Automation</h2>
    </div>

    <div class="space-y-2.5">
      <SettingToggleRow
        v-model="form.alert_on_low_stock"
        title="Low-Stock Alerts" />

      <SettingToggleRow
        v-model="form.alert_on_zero_stock"
        title="Out-of-Stock Alerts" />

      <SettingToggleRow
        v-model="form.auto_resolve_alerts_on_restock"
        title="Auto-Resolve on Restock" />
    </div>
  </div>
</template>