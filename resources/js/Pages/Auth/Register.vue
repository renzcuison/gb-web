<script setup>
import { computed, ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ImsEyeIcon } from '@/Components/Icons/ImsIcons.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
const passwordError = ref('');

const passwordChecks = computed(() => {
    const pwd = form.password || '';
    return {
        length: pwd.length >= 8,
        mixedCase: /[a-z]/.test(pwd) && /[A-Z]/.test(pwd),
        number: /\d/.test(pwd),
        symbol: /[^A-Za-z0-9]/.test(pwd),
    };
});

const allCriteriaMet = computed(() => {
    const c = passwordChecks.value;
    return c.length && c.mixedCase && c.number && c.symbol;
});

const strengthScore = computed(() => {
    const c = passwordChecks.value;
    return [c.length, c.mixedCase, c.number, c.symbol].filter(Boolean).length;
});

const strengthMeta = computed(() => {
    if (!form.password) {
        return {
            label: 'Required',
            barColor: 'bg-zinc-200',
            textColor: 'text-zinc-400',
        };
    }

    const map = {
        1: { label: 'Weak', barColor: 'bg-rose-500', textColor: 'text-rose-600' },
        2: { label: 'Fair', barColor: 'bg-amber-500', textColor: 'text-amber-600' },
        3: { label: 'Almost there', barColor: 'bg-sky-500', textColor: 'text-sky-600' },
        4: { label: 'Strong', barColor: 'bg-emerald-600', textColor: 'text-emerald-600' },
    };

    return map[strengthScore.value] || map[1];
});

const submit = () => {
    passwordError.value = '';

    if (!allCriteriaMet.value) {
        passwordError.value = 'Password must meet all requirements: 8+ characters, uppercase & lowercase, a number, and a symbol.';
        return;
    }

    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>

        <Head title="Register" />

        <div class="mb-10 flex flex-col space-y-1 text-center sm:text-left">
            <h2 class="text-xl sm:text-2xl uppercase tracking-wide text-zinc-900 font-bold leading-none">
                CREATE ACCOUNT
            </h2>
            <p class="text-[10px] uppercase tracking-[0.4em] text-zinc-400 font-bold leading-relaxed">
                Join GreatBuy Originals
            </p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div class="relative group">
                <input id="name" type="text" v-model="form.name" required autofocus placeholder=" "
                    class="peer block w-full border border-zinc-200 text-zinc-900 focus:border-zinc-900 focus:ring-0 transition-all duration-500 rounded-none px-4 pt-6 pb-2 bg-transparent text-[14px] font-normal tracking-tight leading-snug outline-none shadow-none" />
                <label for="name"
                    class="absolute left-4 top-[0.85rem] text-zinc-400 text-[14px] font-normal tracking-tight pointer-events-none transition-all duration-300 peer-focus:top-1 peer-[:not(:placeholder-shown)]:top-1">
                    Full Name *
                </label>
                <InputError class="mt-2 text-[10px]" :message="form.errors.name" />
            </div>

            <div class="relative group">
                <input id="email" type="email" v-model="form.email" required placeholder=" "
                    class="peer block w-full border border-zinc-200 text-zinc-900 focus:border-zinc-900 focus:ring-0 transition-all duration-500 rounded-none px-4 pt-6 pb-2 bg-transparent text-[14px] font-normal tracking-tight leading-snug outline-none shadow-none" />
                <label for="email"
                    class="absolute left-4 top-[0.85rem] text-zinc-400 text-[14px] font-normal tracking-tight pointer-events-none transition-all duration-300 peer-focus:top-1 peer-[:not(:placeholder-shown)]:top-1">
                    Email Address *
                </label>
                <InputError class="mt-2 text-[10px]" :message="form.errors.email" />
            </div>

            <div class="relative group">
                <div class="relative">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        v-model="form.password"
                        @input="passwordError = ''"
                        required
                        placeholder=" "
                        class="peer block w-full border border-zinc-200 text-zinc-900 focus:border-zinc-900 focus:ring-0 transition-all duration-500 rounded-none pl-4 pr-11 pt-6 pb-2 bg-transparent text-[14px] font-normal tracking-tight leading-snug outline-none shadow-none"
                    />
                    <label for="password"
                        class="absolute left-4 top-[0.85rem] text-zinc-400 text-[14px] font-normal tracking-tight pointer-events-none transition-all duration-300 peer-focus:top-1 peer-[:not(:placeholder-shown)]:top-1">
                        Password *
                    </label>
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-900 transition-colors duration-200 cursor-pointer p-1"
                    >
                        <span class="relative inline-flex items-center justify-center">
                            <ImsEyeIcon class="w-4 h-4" />
                            <span
                                v-if="!showPassword"
                                class="pointer-events-none absolute h-[1.25px] w-4.5 -rotate-45 bg-current"
                            />
                        </span>
                    </button>
                </div>

                <InputError class="mt-2 text-[10px]" :message="form.errors.password || passwordError" />

                <div v-if="form.password" class="mt-2.5 space-y-2">
                    <div class="grid grid-cols-4 gap-1.5">
                        <span
                            v-for="bar in 4"
                            :key="bar"
                            class="h-1 transition-colors duration-200"
                            :class="bar <= strengthScore ? strengthMeta.barColor : 'bg-zinc-100'"
                        />
                    </div>
                    <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.2em] font-bold">
                        <span class="text-zinc-400">Password Strength</span>
                        <span :class="strengthMeta.textColor">{{ strengthMeta.label }}</span>
                    </div>
                    <div class="flex flex-wrap gap-x-3 gap-y-1 text-[11px] text-zinc-500">
                        <span :class="passwordChecks.length ? 'text-zinc-900 font-medium' : ''">8+ chars</span>
                        <span :class="passwordChecks.mixedCase ? 'text-zinc-900 font-medium' : ''">Upper &amp; lower</span>
                        <span :class="passwordChecks.number ? 'text-zinc-900 font-medium' : ''">Number</span>
                        <span :class="passwordChecks.symbol ? 'text-zinc-900 font-medium' : ''">Symbol</span>
                    </div>
                </div>
            </div>

            <div class="relative group">
                <div class="relative">
                    <input
                        id="password_confirmation"
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        v-model="form.password_confirmation"
                        required
                        placeholder=" "
                        class="peer block w-full border border-zinc-200 text-zinc-900 focus:border-zinc-900 focus:ring-0 transition-all duration-500 rounded-none pl-4 pr-11 pt-6 pb-2 bg-transparent text-[14px] font-normal tracking-tight leading-snug outline-none shadow-none"
                    />
                    <label for="password_confirmation"
                        class="absolute left-4 top-[0.85rem] text-zinc-400 text-[14px] font-normal tracking-tight pointer-events-none transition-all duration-300 peer-focus:top-1 peer-[:not(:placeholder-shown)]:top-1">
                        Confirm Password *
                    </label>
                    <button
                        type="button"
                        @click="showPasswordConfirmation = !showPasswordConfirmation"
                        :aria-label="showPasswordConfirmation ? 'Hide confirm password' : 'Show confirm password'"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-900 transition-colors duration-200 cursor-pointer p-1"
                    >
                        <span class="relative inline-flex items-center justify-center">
                            <ImsEyeIcon class="w-4 h-4" />
                            <span
                                v-if="!showPasswordConfirmation"
                                class="pointer-events-none absolute h-[1.25px] w-4.5 -rotate-45 bg-current"
                            />
                        </span>
                    </button>
                </div>
                <InputError class="mt-2 text-[10px]" :message="form.errors.password_confirmation" />
            </div>

            <div class="pt-4">
                <PrimaryButton
                    class="w-full justify-center py-4 bg-zinc-100 hover:bg-zinc-200 active:bg-zinc-300 text-zinc-900 rounded-none font-bold uppercase tracking-[0.4em] text-[10px] shadow-none border-none outline-none transition-colors duration-200"
                    :class="{ 'opacity-40 cursor-not-allowed': form.processing || !allCriteriaMet }"
                    :disabled="form.processing || !allCriteriaMet">
                    Register
                </PrimaryButton>
            </div>

            <div class="text-center pt-10">
                <p class="text-[10px] text-zinc-400 uppercase tracking-[0.4em] font-bold mb-4">
                    Already have an account?
                </p>
                <Link :href="route('login')"
                    class="inline-block text-[13px] text-zinc-900 font-medium hover:text-zinc-500 transition-colors duration-200">
                    Log In
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
