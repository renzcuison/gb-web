<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    email: { type: String, required: true },
    expiresInMinutes: { type: Number, default: 15 },
    status: { type: String, default: '' },
});

const verifyForm = useForm({
    code: '',
});

const resendForm = useForm({});

const submit = () => {
    verifyForm.post(route('register.verify.store'));
};

const resendCode = () => {
    resendForm.post(route('register.verify.resend'));
};
</script>

<template>
    <GuestLayout>

        <Head title="Verify Registration Code" />

        <div class="mb-10 flex flex-col space-y-1 text-center sm:text-left">
            <h2 class="text-xl sm:text-2xl uppercase tracking-wide text-zinc-900 font-bold leading-none">
                VERIFY EMAIL
            </h2>
            <p class="text-[10px] uppercase tracking-[0.4em] text-zinc-400 font-bold leading-relaxed">
                Complete account creation
            </p>
        </div>

        <div class="mb-6 text-[13px] text-zinc-600 font-medium leading-relaxed tracking-tight">
            Your account will be created once you verify the 6-digit code sent to
            <span class="text-zinc-900 font-semibold">{{ email }}</span>.
            The code expires in {{ expiresInMinutes }} minutes.
        </div>

        <div v-if="status" class="mb-6 text-[13px] text-emerald-700 font-normal leading-relaxed">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div class="relative group">
                <input
                    id="code"
                    type="text"
                    inputmode="numeric"
                    maxlength="6"
                    v-model="verifyForm.code"
                    required
                    autofocus
                    placeholder=" "
                    class="peer block w-full border border-zinc-200 text-zinc-900 focus:border-zinc-900 focus:ring-0 transition-all duration-500 rounded-none px-4 pt-6 pb-2 bg-transparent text-[16px] font-semibold tracking-[0.35em] leading-snug outline-none shadow-none"
                />
                <label
                    for="code"
                    class="absolute left-4 top-[0.85rem] text-zinc-400 text-[14px] font-normal tracking-tight pointer-events-none transition-all duration-300 peer-focus:top-1 peer-[:not(:placeholder-shown)]:top-1"
                >
                    6-Digit Code *
                </label>
                <InputError class="mt-2 text-[10px]" :message="verifyForm.errors.code" />
            </div>

            <div class="pt-2">
                <PrimaryButton
                    class="w-full justify-center py-4 bg-zinc-100 hover:bg-zinc-200 active:bg-zinc-300 text-zinc-900 rounded-none font-bold uppercase tracking-[0.4em] text-[10px] shadow-none border-none outline-none transition-colors duration-200 cursor-pointer"
                    :class="{ 'opacity-25': verifyForm.processing }"
                    :disabled="verifyForm.processing"
                >
                    Verify &amp; Create Account
                </PrimaryButton>
            </div>
        </form>

        <div class="pt-6 flex flex-col items-center space-y-4">
            <button
                type="button"
                @click="resendCode"
                :disabled="resendForm.processing"
                class="text-[13px] text-zinc-900 font-medium hover:text-zinc-500 transition-colors duration-200 cursor-pointer disabled:opacity-40"
            >
                Resend Verification Code
            </button>

            <Link
                :href="route('register')"
                class="text-[12px] text-zinc-500 hover:text-zinc-900 transition-colors duration-200"
            >
                Use a different email address
            </Link>
        </div>
    </GuestLayout>
</template>