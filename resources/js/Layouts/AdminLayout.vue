<script setup>
import { ref } from "vue";
import { Link, usePage, router } from "@inertiajs/vue3";

const isSidebarOpen = ref(true);

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

const logout = () => {
    router.post(route("logout"));
};

const navLinks = [
    {
        name: "Dashboard",
        route: "admin.dashboard",
        activePrefix: "/admin/dashboard",
        icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />`,
    },
    {
        name: "Produits",
        route: "admin.products.index",
        activePrefix: "/admin/products",
        icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />`,
    },
    {
        name: "Catégories",
        route: "admin.categories.index",
        activePrefix: "/admin/categories",
        icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h10M7 15h10M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z" />`,
    },
    {
        name: "Stock",
        route: "admin.stock.index",
        activePrefix: "/admin/stock",
        icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />`,
    },
    {
        name: "Clients",
        route: "admin.clients.index",
        activePrefix: "/admin/clients",
        icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />`,
    },
];

const checkActive = (prefix) => {
    const url = usePage().url;
    if (prefix === '/admin/dashboard') return url === prefix;
    return url.startsWith(prefix);
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex">
        <!-- Sidebar -->
        <aside
            :class="[
                'bg-slate-900 text-white w-72 fixed h-full transition-all duration-300 z-50 flex flex-col shadow-2xl',
                isSidebarOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <!-- Branding -->
            <div class="p-8 flex items-center mb-4">
                <div class="bg-blue-600 p-2 rounded-xl mr-3 shadow-lg shadow-blue-900/50">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <span class="text-2xl font-black tracking-tight tracking-tighter">GestionStock</span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-5 space-y-2 overflow-y-auto">
                <Link
                    v-for="link in navLinks"
                    :key="link.route"
                    :href="route(link.route)"
                    :class="[
                        'flex items-center space-x-4 px-5 py-4 rounded-2xl transition-all duration-200 group relative',
                        checkActive(link.activePrefix)
                            ? 'bg-white text-slate-900 shadow-xl shadow-slate-950/20 transform scale-[1.02]'
                            : 'text-slate-400 hover:bg-slate-800/50 hover:text-white',
                    ]"
                >
                    <svg
                        class="w-5 h-5 flex-shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        v-html="link.icon"
                    ></svg>
                    <span class="font-bold text-sm tracking-wide">{{ link.name }}</span>
                    
                    <!-- Active Indicator dot -->
                    <div v-if="checkActive(link.activePrefix)" class="absolute right-4 w-1.5 h-1.5 rounded-full bg-blue-600"></div>
                </Link>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-6 border-t border-slate-800 bg-slate-950/30">
                <div class="flex items-center mb-6 px-2">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-blue-400 font-black border border-slate-700 mr-3 shrink-0 shadow-inner">
                        {{ $page.props.auth.user.name[0] }}
                    </div>
                    <div class="truncate">
                        <p class="text-sm font-bold text-white truncate">{{ $page.props.auth.user.name }}</p>
                        <p class="text-[9px] text-slate-500 uppercase font-black tracking-[0.2em]">Administrateur</p>
                    </div>
                </div>
                <button
                    @click="logout"
                    class="w-full flex items-center justify-center space-x-2 px-4 py-3 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all text-xs font-black uppercase tracking-widest border border-red-500/20 group active:scale-[0.98]"
                >
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Déconnexion</span>
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <div
            :class="[
                'flex-1 flex flex-col min-w-0 transition-all duration-300',
                isSidebarOpen ? 'lg:ml-72' : 'ml-0',
            ]"
        >
            <!-- Mobile Toggle -->
            <header class="bg-white h-20 flex items-center px-8 lg:hidden sticky top-0 z-40 shadow-sm border-b border-gray-100">
                <button @click="toggleSidebar" class="text-gray-500 hover:text-gray-700 p-2 bg-gray-50 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="ml-4 flex items-center">
                    <div class="bg-blue-600 p-1.5 rounded-lg mr-2">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <span class="font-black text-slate-900 uppercase tracking-widest text-sm">GestionStock</span>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="fixed top-8 right-8 z-[60] space-y-4 max-w-sm w-full">
                <Transition
                    enter-active-class="transform transition ease-out duration-300"
                    enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
                    enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
                    leave-active-class="transition ease-in duration-100"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="$page.props.flash.success" class="pointer-events-auto w-full overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black ring-opacity-5 flex p-5 border-l-[6px] border-green-500">
                        <div class="flex-shrink-0 bg-green-50 p-2 rounded-xl"><svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                        <div class="ml-4 flex items-center font-bold text-gray-900 leading-tight"><span>{{ $page.props.flash.success }}</span></div>
                    </div>
                </Transition>

                <Transition
                    enter-active-class="transform transition ease-out duration-300"
                    enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
                    enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
                    leave-active-class="transition ease-in duration-100"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="$page.props.flash.error" class="pointer-events-auto w-full overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black ring-opacity-5 flex p-5 border-l-[6px] border-red-500">
                        <div class="flex-shrink-0 bg-red-50 p-2 rounded-xl"><svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg></div>
                        <div class="ml-4 flex items-center font-bold text-gray-900 leading-tight"><span>{{ $page.props.flash.error }}</span></div>
                    </div>
                </Transition>
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-8 lg:p-14 overflow-x-hidden">
                <slot />
            </main>
        </div>
    </div>
</template>
