<script setup>
import { ref } from 'vue';
import SliderArrow from './SliderArrow.vue';
import ProductCard from './ProductCard.vue';

const props = defineProps({
    title: String,
    subtitle: String,
    items: Array,
    viewAllHref: {
        type: String,
        default: '#catalog'
    }
});

const scrollContainer = ref(null);

const scroll = (direction) => {
    if (scrollContainer.value) {
        const scrollAmount = scrollContainer.value.clientWidth * 0.8;
        scrollContainer.value.scrollBy({
            left: direction === 'left' ? -scrollAmount : scrollAmount,
            behavior: 'smooth'
        });
    }
};
</script>

<template>
    <section class="max-w-full mx-auto px-6 lg:px-10 pt-12 pb-10 bg-white">
        <div class="flex flex-col space-y-6">
            <div class="flex flex-col space-y-2">
                <span
                    v-if="subtitle"
                    class="text-[10px] uppercase tracking-[0.35em] text-zinc-400 font-bold leading-none"
                >
                    {{ subtitle }}
                </span>

                <div class="flex items-baseline justify-between gap-4 pt-1">
                    <div class="flex items-baseline space-x-6">
                        <h2 class="text-xl sm:text-2xl uppercase tracking-wide text-zinc-900 font-bold leading-none">
                            {{ title }}
                        </h2>
                        <a
                            :href="viewAllHref"
                            class="hidden md:inline-block text-xs text-zinc-900 font-medium hover:text-zinc-500 transition-colors whitespace-nowrap"
                        >
                            View all
                        </a>
                    </div>

                    <div class="flex items-baseline">
                        <a
                            :href="viewAllHref"
                            class="md:hidden text-xs text-zinc-900 font-medium hover:text-zinc-500 transition-colors whitespace-nowrap"
                        >
                            View all
                        </a>

                        <div class="hidden md:flex items-center space-x-2 ml-6">
                            <SliderArrow direction="left" @click="scroll('left')" />
                            <SliderArrow direction="right" @click="scroll('right')" />
                        </div>
                    </div>
                </div>
            </div>

            <div
                ref="scrollContainer"
                class="flex overflow-x-auto gap-x-1 lg:gap-x-1.5 scrollbar-hide snap-x snap-mandatory pb-2"
            >
                <ProductCard
                    v-for="product in items"
                    :key="product.id || product.name"
                    :product="product"
                    class="flex-none w-[calc(85%-0.125rem)] md:w-[calc(33.333%-0.25rem)] xl:w-[calc(25%-0.28125rem)]"
                />
            </div>
        </div>
    </section>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
