<script setup>
import { Input } from '@/Components/ui/input'
import { ImsPackageCheckIcon } from '@/Components/Icons/ImsIcons.vue'
import SettingToggleRow from './SettingToggleRow.vue'

defineProps({
  form: { type: Object, required: true },
  variantsCount: { type: Number, default: 0 },
})
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center gap-2">
      <ImsPackageCheckIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
      <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Stock Control</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Low-Stock Threshold *
        </label>
        <Input
          v-model.number="form.default_low_stock_threshold"
          type="number"
          min="0"
          max="10000"
          required
          class="h-8 text-xs font-mono bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="form.errors.default_low_stock_threshold" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ form.errors.default_low_stock_threshold }}
        </p>
      </div>

      <div>
        <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Currency Symbol *
        </label>
        <Input
          v-model="form.currency_symbol"
          type="text"
          maxlength="5"
          required
          class="h-8 text-xs font-mono bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="form.errors.currency_symbol" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ form.errors.currency_symbol }}
        </p>
      </div>
    </div>

    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-zinc-300 cursor-pointer select-none">
      <input
        v-model="form.apply_threshold_to_all"
        type="checkbox"
        class="rounded border-slate-300 dark:border-zinc-700 text-slate-900 focus:ring-slate-900 dark:bg-zinc-800" />
      <span>
        Apply threshold to all <span class="font-mono">{{ variantsCount }}</span> variants
      </span>
    </label>

    <div class="space-y-2.5 pt-1">
      <SettingToggleRow
        v-model="form.allow_negative_stock"
        title="Allow Negative Stock" />

      <SettingToggleRow
        v-model="form.require_adjustment_reason"
        title="Require Adjustment Reason" />
    </div>
  </div>
</template>