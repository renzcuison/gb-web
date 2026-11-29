<script setup>
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { ImsSpreadsheetIcon } from '@/Components/Icons/ImsIcons.vue'

defineProps({
  form: { type: Object, required: true },
})
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center gap-2">
      <ImsSpreadsheetIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
      <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Formatting</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          SKU Prefix
        </label>
        <Input
          v-model="form.sku_prefix"
          type="text"
          maxlength="20"
          placeholder="SKU-"
          class="h-8 text-xs font-mono bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
        <p v-if="form.errors.sku_prefix" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
          {{ form.errors.sku_prefix }}
        </p>
      </div>

      <div>
        <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
          Export Date Format
        </label>
        <select
          v-model="form.export_date_format"
          class="flex h-8 w-full rounded-md border border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-2.5 font-mono text-xs text-slate-900 dark:text-zinc-100 focus:outline-none focus:ring-1 focus:ring-slate-400">
          <option value="Y-m-d">Y-m-d</option>
          <option value="m/d/Y">m/d/Y</option>
          <option value="d/m/Y">d/m/Y</option>
        </select>
      </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-1">
      <span v-if="form.recentlySuccessful" class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
        Saved
      </span>
      <Button
        type="submit"
        size="sm"
        :disabled="form.processing"
        class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 shadow-none">
        {{ form.processing ? 'Saving...' : 'Save' }}
      </Button>
    </div>
  </div>
</template>