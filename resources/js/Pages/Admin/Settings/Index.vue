<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Button } from '@/Components/ui/button'
import StockControlSettingsCard from './Components/StockControlSettingsCard.vue'
import AlertAutomationSettingsCard from './Components/AlertAutomationSettingsCard.vue'
import StorefrontSettingsCard from './Components/StorefrontSettingsCard.vue'
import FormattingSettingsCard from './Components/FormattingSettingsCard.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  settings: { type: Object, required: true },
  variantsCount: { type: Number, default: 0 },
})

const page = usePage()

const form = useForm({
  default_low_stock_threshold: props.settings.default_low_stock_threshold ?? 5,
  allow_negative_stock: Boolean(props.settings.allow_negative_stock),
  require_adjustment_reason: Boolean(props.settings.require_adjustment_reason),
  currency_symbol: props.settings.currency_symbol ?? '₱',

  auto_resolve_alerts_on_restock: Boolean(props.settings.auto_resolve_alerts_on_restock),
  alert_on_zero_stock: Boolean(props.settings.alert_on_zero_stock),
  alert_on_low_stock: Boolean(props.settings.alert_on_low_stock),

  storefront_inquiries_enabled: Boolean(props.settings.storefront_inquiries_enabled),
  auto_deduct_stock_on_fulfill: Boolean(props.settings.auto_deduct_stock_on_fulfill),
  hide_out_of_stock_storefront: Boolean(props.settings.hide_out_of_stock_storefront),
  inquiry_recipient_email: props.settings.inquiry_recipient_email ?? '',

  sku_prefix: props.settings.sku_prefix ?? 'SKU-',
  export_date_format: props.settings.export_date_format ?? 'Y-m-d',
  apply_threshold_to_all: false,
})

const submit = () => {
  form.patch(route('settings.update'), {
    preserveScroll: true,
    onSuccess: () => {
      form.apply_threshold_to_all = false
    },
  })
}
</script>

<template>
  <div class="w-full space-y-5 pb-10">
    <Head title="System Preferences" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          System Preferences
        </h1>
      </div>

      <div class="flex items-center gap-2">
        <span v-if="page.props.flash?.success" class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
          {{ page.props.flash.success }}
        </span>
        <Button
          type="button"
          size="sm"
          :disabled="form.processing"
          @click="submit"
          class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 px-3 shadow-none w-fit">
          {{ form.processing ? 'Saving...' : 'Save' }}
        </Button>
      </div>
    </div>

    <form @submit.prevent="submit" class="space-y-5">
      <StockControlSettingsCard :form="form" :variants-count="variantsCount" />
      <AlertAutomationSettingsCard :form="form" />
      <StorefrontSettingsCard :form="form" />
      <FormattingSettingsCard :form="form" />
    </form>
  </div>
</template>