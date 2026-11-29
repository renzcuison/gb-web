<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ProductGeneralForm from './Components/ProductGeneralForm.vue'
import ProductMediaUploader from './Components/ProductMediaUploader.vue'
import ProductVariantBuilder from './Components/ProductVariantBuilder.vue'
import { Button } from '@/Components/ui/button'
import { ImsArrowLeftIcon } from '@/Components/Icons/ImsIcons.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  categories: {
    type: Array,
    default: () => [],
  },
  brands: {
    type: Array,
    default: () => [],
  },
  tags: {
    type: Array,
    default: () => [],
  },
})

const form = useForm({
  name: '',
  category_id: '',
  brand_id: '',
  description: '',
  cost_price: null,
  price: null,
  is_active: true,
  tags: [],
  images: [],
  primary_image_index: 0,
  variants: [
    {
      variant_label: 'Standard',
      sku: '',
      price_override: null,
      stock_qty: 0,
      low_stock_threshold: 10,
    },
  ],
})

const handleSubmit = () => {
  form.post(route('products.store'))
}
</script>

<template>
  <Head title="Create Product Item Group" />

  <div class="w-full space-y-5 pb-10">
    <div class="space-y-1">
      <Link
        :href="route('inventory.index')"
        class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-zinc-100">
        <ImsArrowLeftIcon class="h-3.5 w-3.5" />
        <span>Back to Inventory</span>
      </Link>
      <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
        New Item Group
      </h1>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-5">
      <ProductGeneralForm
        :form="form"
        :categories="props.categories"
        :brands="props.brands"
        :tags="props.tags"
      />

      <ProductMediaUploader :form="form" />

      <ProductVariantBuilder :form="form" />

      <div class="flex items-center justify-end gap-2 pt-1">
        <Button
          type="button"
          variant="ghost"
          size="sm"
          as-child
          class="h-8 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60 shadow-none">
          <Link :href="route('inventory.index')">Cancel</Link>
        </Button>
        <Button
          type="submit"
          size="sm"
          :disabled="form.processing"
          class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 shadow-none">
          Save Product Group
        </Button>
      </div>
    </form>
  </div>
</template>