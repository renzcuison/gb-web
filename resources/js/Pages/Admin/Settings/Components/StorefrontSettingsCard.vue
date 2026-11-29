<script setup>
import { Input } from '@/Components/ui/input'
import { ImsStoreIcon } from '@/Components/Icons/ImsIcons.vue'
import SettingToggleRow from './SettingToggleRow.vue'

defineProps({
  form: { type: Object, required: true },
})
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center gap-2">
      <ImsStoreIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
      <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Storefront &amp; Inquiries</h2>
    </div>

    <div class="max-w-md">
      <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
        Notification Email *
      </label>
      <Input
        v-model="form.inquiry_recipient_email"
        type="email"
        required
        class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
      <p v-if="form.errors.inquiry_recipient_email" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
        {{ form.errors.inquiry_recipient_email }}
      </p>
    </div>

    <div class="space-y-2.5 pt-1">
      <SettingToggleRow
        v-model="form.auto_deduct_stock_on_fulfill"
        title="Auto-Deduct Stock on Fulfill" />

      <SettingToggleRow
        v-model="form.storefront_inquiries_enabled"
        title="Storefront Inquiries" />

      <SettingToggleRow
        v-model="form.hide_out_of_stock_storefront"
        title="Hide Out-of-Stock Items" />
    </div>
  </div>
</template>