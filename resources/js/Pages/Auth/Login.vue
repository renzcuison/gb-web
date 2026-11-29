<script setup>
import { ref, watch } from 'vue';
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ImsEyeIcon, ImsGoogleIcon } from '@/Components/Icons/ImsIcons.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
    verifiedEmail: { type: String, default: '' },
});

const page = usePage();
const showPassword = ref(false);

const form = useForm({
    email: props.verifiedEmail || '',
    password: '',
    remember: false,
});

watch(
    () => props.verifiedEmail,
    (email) => {
        if (email && !form.email) {
            form.email = email;
        }
    }
);

watch(
    () => page.props.errors?.email,
    (err) => {
        if (err && !form.errors.email) {
            form.setError('email', err);
        }
    },
    { immediate: true }
);

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

const socialLogin = (provider) => {
    window.location.href = `/auth/${provider}/redirect`;
};
</script>

<template>
    <GuestLayout>

        <Head title="Log in" />

        <div class="mb-10 flex flex-col space-y-1 text-center sm:text-left">
            <h2 class="text-xl sm:text-2xl uppercase tracking-wide text-zinc-900 font-bold leading-none">
                LOG IN
            </h2>
            <p class="text-[10px] uppercase tracking-[0.4em] text-zinc-400 font-bold leading-relaxed">
                Access your GreatBuy account
            </p>
        </div>

        <div v-if="status" class="mb-6 text-[13px] text-emerald-700 font-normal leading-relaxed">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div class="relative group">
                <input id="email" type="email" v-model="form.email" required autofocus placeholder=" "
                    class="peer block w-full border border-zinc-200 text-zinc-900 focus:border-zinc-900 focus:ring-0 transition-all duration-500 rounded-none px-4 pt-6 pb-2 bg-transparent text-[14px] font-normal tracking-tight leading-snug outline-none shadow-none" />
                <label for="email"
                    class="absolute left-4 top-[0.85rem] text-zinc-400 text-[14px] font-normal tracking-tight pointer-events-none transition-all duration-300 peer-focus:top-1 peer-[:not(:placeholder-shown)]:top-1">
                    Email Address *
                </label>
                <InputError class="mt-2 text-[10px]" :message="form.errors.email || page.props.errors?.email" />
            </div>

            <div class="relative group">
                <div class="relative">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        v-model="form.password"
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
                <InputError class="mt-2 text-[10px]" :message="form.errors.password || page.props.errors?.password" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label class="flex items-center group cursor-pointer">
                    <Checkbox name="remember" v-model:checked="form.remember"
                        class="border-zinc-300 text-zinc-900 focus:ring-0 rounded-none w-3.5 h-3.5" />
                    <span
                        class="ms-2.5 text-[13px] text-zinc-900 font-medium transition-colors duration-200">
                        Keep me logged in
                    </span>
                </label>
                <Link v-if="canResetPassword" :href="route('password.request')"
                    class="text-[13px] text-zinc-900 font-medium hover:text-zinc-500 transition-colors duration-200">
                    Forgot Password?
                </Link>
            </div>

            <div class="pt-4">
                <PrimaryButton
                    class="w-full justify-center py-4 bg-zinc-100 hover:bg-zinc-200 active:bg-zinc-300 text-zinc-900 rounded-none font-bold uppercase tracking-[0.4em] text-[10px] shadow-none border-none outline-none transition-colors duration-200"
                    :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Sign In
                </PrimaryButton>
            </div>

            <div class="pt-6 flex flex-col items-center space-y-4">
                <p class="text-[9px] uppercase tracking-[0.3em] text-zinc-400 font-bold">Or continue with</p>

                <div class="flex space-x-4 w-full">
                    <button @click.prevent="socialLogin('google')" type="button"
                        class="flex-1 flex justify-center items-center py-3 border border-zinc-200 hover:bg-zinc-50 hover:border-zinc-900 transition-colors duration-200 rounded-none bg-white cursor-pointer">
                        <ImsGoogleIcon :colored="true" class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <div class="text-center pt-10">
                <p class="text-[10px] text-zinc-400 uppercase tracking-[0.4em] font-bold mb-4">
                    New to GreatBuy Originals?
                </p>
                <Link :href="route('register')"
                    class="inline-block text-[13px] text-zinc-900 font-medium hover:text-zinc-500 transition-colors duration-200">
                    Create Account
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>