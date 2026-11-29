<script setup>
import { Head, useForm, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ProductGeneralForm from './Components/ProductGeneralForm.vue'
import ProductMediaUploader from './Components/ProductMediaUploader.vue'
import ProductVariantBuilder from './Components/ProductVariantBuilder.vue'
import { Button } from '@/Components/ui/button'
import {
  ImsArrowLeftIcon,
  ImsArchiveIcon,
} from '@/Components/Icons/ImsIcons.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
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

const initialPrimaryMedia = props.product.media?.find((m) => m.is_primary) || props.product.media?.[0] || null

const form = useForm({
  name: props.product.name,
  category_id: props.product.category_id,
  brand_id: props.product.brand_id,
  description: props.product.description || '',
  cost_price: props.product.cost_price !== null ? Number(props.product.cost_price) : null,
  price: Number(props.product.price),
  is_active: Boolean(props.product.is_active),
  tags: (props.product.tags || []).map((t) => t.id),
  new_images: [],
  deleted_media_ids: [],
  primary_media_id: initialPrimaryMedia ? initialPrimaryMedia.id : null,
  primary_new_image_index: null,
  variants: (props.product.variants || []).map((v) => ({
    id: v.id,
    variant_label: v.variant_label,
    sku: v.sku,
    price_override: v.price_override !== null ? Number(v.price_override) : null,
    stock_qty: v.stock_qty,
    low_stock_threshold: v.low_stock_threshold,
  })),
})

const handleSubmit = () => {
  form.transform((data) => ({
    ...data,
    _method: 'put',
  })).post(route('products.update', props.product.id))
}

const archiveProduct = () => {
  if (confirm(`Archive "${props.product.name}"? It will be hidden from the storefront and active inventory.`)) {
    router.delete(route('products.destroy', props.product.id))
  }
}
</script>

<template>
  <Head :title="`Edit ${product.name}`" />

  <div class="w-full space-y-5 pb-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div class="space-y-1">
        <Link
          :href="route('inventory.index')"
          class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-zinc-100">
          <ImsArrowLeftIcon class="h-3.5 w-3.5" />
          <span>Back to Inventory</span>
        </Link>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Edit {{ product.name }}
        </h1>
      </div>

      <Button
        type="button"
        variant="outline"
        size="sm"
        @click="archiveProduct"
        class="h-8 text-xs font-medium gap-1.5 text-rose-600 border-rose-200 hover:bg-rose-50 dark:border-rose-900/50 dark:text-rose-400 dark:hover:bg-rose-950/30 shadow-none self-start sm:self-auto"
      >
        <ImsArchiveIcon class="h-3.5 w-3.5" />
        <span>Archive Product</span>
      </Button>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-5">
      <ProductGeneralForm
        :form="form"
        :categories="props.categories"
        :brands="props.brands"
        :tags="props.tags"
      />

      <ProductMediaUploader
        :form="form"
        :is-edit="true"
        :existing-media="product.media || []"
      />

      <ProductVariantBuilder
        :form="form"
        :is-edit="true"
      />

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
          Save Changes
        </Button>
      </div>
    </form>
  </div>
</template>