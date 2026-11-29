<script setup>
import { ref, watch } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  ImsPlusIcon,
  ImsPencilIcon,
  ImsTrashIcon,
  ImsSearchIcon,
  ImsCloseIcon,
} from '@/Components/Icons/ImsIcons.vue'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/Components/ui/table'
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogFooter,
} from '@/Components/ui/dialog'

defineOptions({ layout: AdminLayout })

const props = defineProps({
  brands: {
    type: Object,
    default: () => ({ data: [], total: 0 }),
  },
  filters: {
    type: Object,
    default: () => ({ search: '' }),
  },
})

const search = ref(props.filters?.search || '')
const isModalOpen = ref(false)
const editingBrand = ref(null)

let timer = null
watch(search, (val) => {
  clearTimeout(timer)
  timer = setTimeout(() => {
    router.get(
      route('brands.index'),
      { search: val || undefined },
      { preserveState: true, preserveScroll: true, replace: true }
    )
  }, 300)
})

const form = useForm({
  name: '',
  description: '',
})

const openModal = (brand = null) => {
  form.clearErrors()
  editingBrand.value = brand
  if (brand) {
    form.name = brand.name
    form.description = brand.description || ''
  } else {
    form.reset()
  }
  isModalOpen.value = true
}

const closeModal = () => {
  isModalOpen.value = false
  editingBrand.value = null
  form.reset()
  form.clearErrors()
}

const handleSubmit = () => {
  if (editingBrand.value) {
    form.put(route('brands.update', editingBrand.value.id), {
      preserveScroll: true,
      onSuccess: () => closeModal(),
    })
  } else {
    form.post(route('brands.store'), {
      preserveScroll: true,
      onSuccess: () => closeModal(),
    })
  }
}

const deleteBrand = (brand) => {
  if (brand.products_count > 0) {
    alert(`Cannot delete ${brand.name} because it is associated with ${brand.products_count} product(s).`)
    return
  }

  if (confirm(`Are you sure you want to delete the brand "${brand.name}"?`)) {
    router.delete(route('brands.destroy', brand.id), {
      preserveScroll: true,
    })
  }
}
</script>

<template>
  <div class="w-full space-y-5">
    <Head title="Brands" />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
          Brands
        </h1>
      </div>

      <div class="flex items-center gap-2">
        <div class="relative w-56 sm:w-64">
          <ImsSearchIcon
            class="h-3.5 w-3.5 text-slate-900 dark:text-zinc-100 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" />
          <Input
            v-model="search"
            type="text"
            placeholder="Search brands..."
            class="h-8 pl-8 pr-7 text-xs bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
          <button
            v-if="search"
            type="button"
            @click="search = ''"
            class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-zinc-300">
            <ImsCloseIcon class="h-3.5 w-3.5" />
          </button>
        </div>

        <Button
          size="sm"
          @click="openModal()"
          class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 gap-1.5 px-3 shadow-none">
          <span>+ Add Brand</span>
        </Button>
      </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-md border border-slate-200 dark:border-zinc-800 overflow-hidden">
      <div class="overflow-x-auto pt-2 pb-1">
        <Table>
          <TableHeader class="[&_tr]:border-0">
            <TableRow class="border-0 hover:bg-transparent">
              <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">
                Brand
              </TableHead>
              <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">
                Slug
              </TableHead>
              <TableHead class="px-4 text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">
                Products
              </TableHead>
              <TableHead class="px-4 text-right text-xs font-medium text-slate-400 dark:text-zinc-500 h-8">
                Actions
              </TableHead>
            </TableRow>
          </TableHeader>
          <TableBody class="[&_tr]:border-0">
            <TableRow
              v-for="brand in (brands?.data || [])"
              :key="brand.id"
              class="border-0 hover:bg-slate-100/70 dark:hover:bg-zinc-800/40">
              <TableCell class="px-4 py-2.5 text-[13px] font-medium text-slate-900 dark:text-zinc-100">
                {{ brand.name }}
              </TableCell>

              <TableCell class="px-4 py-2.5 font-mono text-xs text-slate-500 dark:text-zinc-400">
                {{ brand.slug }}
              </TableCell>

              <TableCell class="px-4 py-2.5 font-mono text-[13px] font-medium text-slate-700 dark:text-zinc-300">
                {{ brand.products_count }}
              </TableCell>

              <TableCell class="px-4 py-2.5 text-right">
                <div class="inline-flex items-center justify-end gap-1.5">
                  <button
                    type="button"
                    @click="openModal(brand)"
                    title="Edit Brand"
                    aria-label="Edit Brand"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-zinc-400 dark:hover:text-zinc-100 dark:hover:bg-zinc-800/60">
                    <ImsPencilIcon class="h-3.5 w-3.5" />
                  </button>
                  <button
                    type="button"
                    @click="deleteBrand(brand)"
                    title="Delete Brand"
                    aria-label="Delete Brand"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                    <ImsTrashIcon class="h-3.5 w-3.5" />
                  </button>
                </div>
              </TableCell>
            </TableRow>

            <TableRow v-if="!brands?.data?.length" class="border-0 hover:bg-transparent">
              <TableCell colspan="4" class="h-28 text-center text-xs text-slate-400 dark:text-zinc-500">
                <div>No brands found.</div>
                <button
                  v-if="search"
                  type="button"
                  @click="search = ''"
                  class="text-xs font-medium text-slate-800 dark:text-zinc-300 underline mt-1">
                  Clear filters
                </button>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>

      <div
        v-if="(brands?.total ?? 0) > 0"
        class="flex items-center justify-between px-4 py-3 text-xs text-slate-500 dark:text-zinc-400">
        <span class="font-mono">
          {{ brands.from }}–{{ brands.to }} of {{ brands.total }}
        </span>

        <div v-if="(brands?.last_page ?? 1) > 1" class="flex items-center gap-4">
          <Link
            v-if="brands.prev_page_url"
            :href="brands.prev_page_url"
            preserve-scroll
            preserve-state
            class="hover:text-slate-900 dark:hover:text-zinc-100">
            Previous
          </Link>
          <span v-else class="opacity-40">Previous</span>

          <span class="font-mono">{{ brands.current_page }} / {{ brands.last_page }}</span>

          <Link
            v-if="brands.next_page_url"
            :href="brands.next_page_url"
            preserve-scroll
            preserve-state
            class="hover:text-slate-900 dark:hover:text-zinc-100">
            Next
          </Link>
          <span v-else class="opacity-40">Next</span>
        </div>
      </div>
    </div>

    <Dialog :open="isModalOpen" @update:open="closeModal">
      <DialogContent
        class="sm:max-w-[380px] p-5 bg-white dark:bg-zinc-950 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 shadow-lg">
        <DialogHeader class="text-left space-y-0.5 pr-8">
          <DialogTitle class="text-base font-semibold tracking-tight text-slate-900 dark:text-zinc-100">
            {{ editingBrand ? 'Edit Brand' : 'Create Brand' }}
          </DialogTitle>
        </DialogHeader>

        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div class="rounded-md bg-slate-50 dark:bg-zinc-900/70 p-3.5 space-y-3 text-xs">
            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
                Brand Name
              </label>
              <Input
                v-model="form.name"
                placeholder="e.g., Michael Kors"
                class="h-8 text-xs bg-white dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 text-slate-900 dark:text-zinc-100 focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
              <p v-if="form.errors.name" class="text-xs text-rose-600 dark:text-rose-400 mt-1">
                {{ form.errors.name }}
              </p>
            </div>

            <div>
              <label class="block text-xs font-medium text-slate-500 dark:text-zinc-400 mb-1.5">
                Description
              </label>
              <textarea
                v-model="form.description"
                rows="2"
                class="flex min-h-[64px] w-full rounded-md border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-2.5 py-1.5 text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-400 shadow-none" />
            </div>
          </div>

          <DialogFooter class="flex justify-end gap-2">
            <Button
              type="button"
              variant="ghost"
              size="sm"
              @click="closeModal"
              class="h-8 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:text-zinc-400 dark:hover:bg-zinc-800/60 shadow-none">
              Cancel
            </Button>
            <Button
              type="submit"
              size="sm"
              :disabled="form.processing"
              class="h-8 text-xs font-medium bg-slate-900 hover:bg-slate-800 text-white dark:bg-zinc-100 dark:text-zinc-900 shadow-none">
              {{ editingBrand ? 'Save' : 'Create' }}
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  </div>
</template>