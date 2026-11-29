<script setup>
import ProductSlider from '@/Components/ProductSlider.vue';

defineProps({
    items: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <ProductSlider
        v-if="items.length > 0"
        title="New Arrivals"
        subtitle="Just Dropped"
        :items="items"
        view-all-href="#catalog"
    />
</template>
