<script setup>
import { ImsChevronDownIcon } from '@/Components/Icons/ImsIcons.vue';

defineProps({
    title: { type: String, required: true },
    open: { type: Boolean, default: false },
});

defineEmits(['toggle']);
</script>

<template>
    <div class="space-y-3">
        <button
            type="button"
            @click="$emit('toggle')"
            class="w-full flex items-center justify-between text-left cursor-pointer group"
        >
            <span class="text-[10px] uppercase tracking-[0.3em] text-zinc-400 group-hover:text-zinc-900 font-bold transition-colors">
                {{ title }}
            </span>
            <ImsChevronDownIcon
                :class="[
                    'w-3.5 h-3.5 text-zinc-400 group-hover:text-zinc-900 transition-transform duration-200',
                    open ? 'rotate-180' : '',
                ]"
            />
        </button>

        <div v-show="open" class="pt-0.5">
            <slot />
        </div>
    </div>
</template>