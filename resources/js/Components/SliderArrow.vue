<script setup>
defineProps({
    direction: {
        type: String,
        default: 'right',
        validator: (value) => ['left', 'right'].includes(value),
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['click']);
</script>

<template>
    <button
        type="button"
        :disabled="disabled"
        :aria-label="direction === 'left' ? 'Scroll left' : 'Scroll right'"
        @click="$emit('click')"
        class="w-8 h-8 flex items-center justify-center border border-solid border-zinc-200 rounded-none bg-white text-zinc-700 hover:border-zinc-900 hover:text-zinc-900 disabled:opacity-35 disabled:pointer-events-none transition-colors duration-200 cursor-pointer shrink-0"
    >
        <svg
            class="w-3.5 h-3.5"
            viewBox="0 0 16 16"
            fill="none"
            stroke="currentColor"
            stroke-width="1.4"
            aria-hidden="true"
        >
            <path
                v-if="direction === 'left'"
                d="M10.25 3.5L5.75 8L10.25 12.5"
                stroke-linecap="square"
                stroke-linejoin="miter"
            />
            <path
                v-else
                d="M5.75 3.5L10.25 8L5.75 12.5"
                stroke-linecap="square"
                stroke-linejoin="miter"
            />
        </svg>
    </button>
</template>