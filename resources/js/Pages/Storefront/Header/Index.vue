<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import SearchBar from '@/Components/SearchBar.vue';
import Logo from '@/Components/Logo.vue';
import Hamburger from '@/Pages/Storefront/Header/Mobile/Hamburger.vue';
import MobileMenu from './Mobile/Index.vue';
import MegaMenu from './MegaMenu.vue';
import { ImsDashboardIcon, ImsSignOutIcon, ImsUserIcon } from '@/Components/Icons/ImsIcons.vue';

const page = usePage();
const headerRef = ref(null);
const isMobileMenuOpen = ref(false);
const isUserMenuOpen = ref(false);
const activeMenuSlug = ref(null);

const currentUser = computed(() => page.props.auth?.user || null);
const isAdmin = computed(() => currentUser.value?.role === 'admin');

const userInitials = computed(() => {
    const name = currentUser.value?.name;
    if (!name) return 'U';
    return name
        .split(' ')
        .filter(Boolean)
        .map((part) => part[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
});

const avatarBgColor = computed(() => currentUser.value?.resolved_avatar_color || '#0f172a');

const navItems = [
    { name: 'New Arrivals', slug: 'new-arrivals' },
    { name: 'Apparel', slug: 'apparel-footwear' },
    { name: 'Accessories', slug: 'bags-accessories' },
    { name: 'Beauty', slug: 'beauty-fragrance' },
    { name: 'Home', slug: 'home-kitchen' },
];

const closeMegaMenu = () => {
    activeMenuSlug.value = null;
};

const closeMenus = () => {
    activeMenuSlug.value = null;
    isUserMenuOpen.value = false;
};

const logout = () => {
    isUserMenuOpen.value = false;
    router.post(route('logout'));
};

const handleClickOutside = (event) => {
    if (headerRef.value && !headerRef.value.contains(event.target)) {
        closeMenus();
    }
};

const handleKeydown = (event) => {
    if (event.key === 'Escape' && isUserMenuOpen.value) {
        isUserMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleKeydown);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <header ref="headerRef" class="sticky top-0 bg-white text-zinc-900 z-50 transition-all duration-300">
        <div class="max-w-full mx-auto px-6 lg:px-10">
            <div class="grid grid-cols-[auto_1fr] md:grid-cols-[1fr_auto_1fr] items-center gap-4 lg:gap-6 h-16">
                <div class="flex justify-start items-center min-w-0">
                    <Logo />
                </div>

                <nav class="hidden md:flex justify-center items-center space-x-1 lg:space-x-3 h-full shrink-0">
                    <div
                        v-for="item in navItems"
                        :key="item.slug"
                        @mouseenter="activeMenuSlug = item.slug"
                        @mouseleave="activeMenuSlug = null"
                        class="h-full flex items-center shrink-0">
                        <button
                            type="button"
                            @click="activeMenuSlug = item.slug"
                            :aria-expanded="activeMenuSlug === item.slug"
                            :class="[
                                'text-xs font-normal tracking-normal whitespace-nowrap transition-colors duration-300 h-full px-2 lg:px-3.5 flex items-center focus:outline-none',
                                activeMenuSlug === item.slug
                                    ? 'text-black'
                                    : 'text-zinc-700 hover:text-black',
                            ]">
                            {{ item.name }}
                        </button>
                        <MegaMenu
                            v-show="activeMenuSlug === item.slug"
                            :item="item"
                            @navigate="closeMegaMenu"
                        />
                    </div>
                </nav>

                <div class="flex items-center justify-end min-w-0">
                    <div class="flex items-center justify-end gap-4 lg:gap-6 w-full md:w-auto min-w-0">
                        <div class="hidden md:block flex-1 md:w-40 lg:w-60 xl:w-80 min-w-0 transition-all duration-300">
                            <SearchBar class="w-full" />
                        </div>

                        <Link
                            v-if="!currentUser"
                            :href="route('login')"
                            title="Sign in"
                            class="hidden md:block shrink-0 text-zinc-700 hover:text-black transition-colors duration-200"
                        >
                            <ImsUserIcon class="w-[18px] h-[18px]" />
                        </Link>

                        <div v-else class="relative hidden md:block shrink-0">
                            <button
                                type="button"
                                @click.stop="isUserMenuOpen = !isUserMenuOpen"
                                :aria-expanded="isUserMenuOpen"
                                title="Account"
                                class="flex items-center text-zinc-700 hover:text-black transition-colors duration-200 cursor-pointer focus:outline-none"
                            >
                                <ImsUserIcon class="w-[18px] h-[18px]" />
                            </button>

                            <div
                                v-if="isUserMenuOpen"
                                class="absolute right-0 mt-3 w-72 rounded-md bg-white border border-zinc-200 shadow-lg py-2 z-50 text-zinc-900"
                            >
                                <div class="px-4 py-2.5">
                                    <div class="flex items-center gap-3">
                                        <img
                                            v-if="currentUser.avatar_url"
                                            :src="currentUser.avatar_url"
                                            :alt="currentUser.name"
                                            class="h-9 w-9 rounded-md object-cover shrink-0"
                                        />
                                        <div
                                            v-else
                                            :style="{ backgroundColor: avatarBgColor }"
                                            class="h-9 w-9 rounded-md text-white font-semibold text-xs flex items-center justify-center shrink-0"
                                        >
                                            {{ userInitials }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-[13px] font-semibold text-zinc-900 truncate">
                                                {{ currentUser.name }}
                                            </p>
                                            <p class="text-xs text-zinc-500 truncate">
                                                {{ currentUser.email }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-1.5 pt-1 space-y-0.5">
                                    <Link
                                        v-if="isAdmin"
                                        :href="route('dashboard')"
                                        @click="closeMenus"
                                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[13px] font-medium text-amber-600 hover:text-amber-700 hover:bg-amber-50/70 transition-colors duration-150"
                                    >
                                        <ImsDashboardIcon class="h-4 w-4 text-amber-600 shrink-0" />
                                        <span>Inventory</span>
                                    </Link>

                                    <button
                                        type="button"
                                        @click="logout"
                                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[13px] font-medium text-rose-600 hover:bg-rose-50/70 transition-colors duration-150 cursor-pointer"
                                    >
                                        <ImsSignOutIcon class="h-4 w-4 shrink-0" />
                                        <span>Log Out</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <Hamburger :is-open="isMobileMenuOpen" @toggle="isMobileMenuOpen = !isMobileMenuOpen"
                        class="md:hidden ml-5 -mr-2 text-zinc-900" />
                </div>
            </div>
        </div>
    </header>

    <MobileMenu v-if="isMobileMenuOpen" :is-open="isMobileMenuOpen" :nav-items="navItems"
        @close="isMobileMenuOpen = false" />
</template>
