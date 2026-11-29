<script setup>
import { watch } from 'vue'
import {
  ImsLayersIcon,
  ImsPlusIcon,
  ImsTrashIcon,
} from '@/Components/Icons/ImsIcons.vue'
import { Input } from '@/Components/ui/input'
import { Button } from '@/Components/ui/button'

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
  isEdit: {
    type: Boolean,
    default: false,
  },
})

const generateSku = (productName, label) => {
  if (!productName) return ''
  const cleanName = productName.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().substring(0, 4)
  const cleanLabel = label ? label.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().substring(0, 3) : 'STD'
  const randomNum = Math.floor(100 + Math.random() * 900)
  return `${cleanName}-${cleanLabel}-${randomNum}`
}

const addVariant = () => {
  const count = props.form.variants.length + 1
  const label = `Variant ${count}`
  props.form.variants.push({
    id: null,
    variant_label: label,
    sku: generateSku(props.form.name, label),
    price_override: null,
    stock_qty: 0,
    low_stock_threshold: 10,
  })
}

const removeVariant = (index) => {
  if (props.form.variants.length > 1) {
    props.form.variants.splice(index, 1)
  }
}

watch(() => props.form.name, (newName) => {
  if (!props.isEdit && newName && props.form.variants.length > 0) {
    props.form.variants.forEach((variant) => {
      if (!variant.sku) {
        variant.sku = generateSku(newName, variant.variant_label)
      }
    })
  }
})
</script>

<template>
  <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-md p-5 space-y-4">
    <div class="flex items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <ImsLayersIcon class="h-4 w-4 text-slate-500 dark:text-zinc-400 shrink-0" />
        <h2 class="text-sm font-semibold text-slate-900 dark:text-zinc-100">Item Variants &amp; Stock</h2>
      </div>
      <Button
        type="button"
        variant="outline"
        size="sm"
        @click="addVariant"
        class="h-8 text-xs font-medium gap-1.5 border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-slate-700 dark:text-zinc-200 hover:bg-slate-100 dark:hover:bg-zinc-700 shadow-none"
      >
        <ImsPlusIcon class="h-3.5 w-3.5" />
        <span>Add Variant</span>
      </Button>
    </div>

    <div class="space-y-3">
      <div
        v-for="(variant, index) in form.variants"
        :key="index"
        class="p-3.5 border border-slate-200 dark:border-zinc-800 rounded-md bg-slate-50 dark:bg-zinc-900/70 space-y-3"
      >
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-slate-500 dark:text-zinc-400">
            Variant #{{ index + 1 }}
          </span>
          <button
            v-if="form.variants.length > 1"
            type="button"
            @click="removeVariant(index)"
            class="text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 p-1"
          >
            <ImsTrashIcon class="h-3.5 w-3.5" />
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">Variant Name</label>
            <Input
              v-model="variant.variant_label"
              placeholder="e.g., Red / Large"
              class="h-8 text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none"
            />
            <p v-if="form.errors[`variants.${index}.variant_label`]" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
              Required
            </p>
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">SKU Code</label>
            <Input
              v-model="variant.sku"
              placeholder="DESK-RED-001"
              class="h-8 font-mono text-xs bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none"
            />
            <p v-if="form.errors[`variants.${index}.sku`]" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
              {{ form.errors[`variants.${index}.sku`] }}
            </p>
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">Price Override (PHP)</label>
            <Input
              v-model.number="variant.price_override"
              type="number"
              step="0.01"
              min="0"
              placeholder="Optional"
              class="h-8 text-xs font-mono bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">
              {{ isEdit ? 'Current Stock' : 'Opening Stock' }}
            </label>
            <Input
              v-model.number="variant.stock_qty"
              type="number"
              min="0"
              class="h-8 text-xs font-mono font-medium text-emerald-600 dark:text-emerald-400 bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1">Alert Threshold</label>
            <Input
              v-model.number="variant.low_stock_threshold"
              type="number"
              min="0"
              class="h-8 text-xs font-mono bg-white dark:bg-zinc-800 border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>