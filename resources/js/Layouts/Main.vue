<script setup>
import { switchTheme } from '../theme';
import NavLink from '../Components/NavLink.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ref } from 'vue';
import Header from '../Components/Header.vue';


const page = usePage()
const user = computed (() => page.props.auth.user);
const show = ref(false)




</script>

<template>

     <!-- Overlay -->

    <div v-show="show" @click="show = false" class="fixed inset-0 z-40">

    </div>
    <header class="bg-slate-800 text-white">
        <nav
        class="p-6 mx-auto max-w-screen-lg flex justify-between items-center">
            <NavLink routeName="home" label="Home" componentName="Home"></NavLink>

            <!-- Barre de recherche -->
             <input
             class="rounded-full text-black"
             icon="magnifying-glass"
             placeholder="Que cherchez-vous"
             type="search">

            <div class="flex items-center space-x-6">
                <!-- Auth User -->
                <div
                v-if="user"
                class="relative flex items-center gap-4">

                <div
                    @click="show = !show"
                    class="flex items-center gap-2 px-3 py-1 rounded-lg hover:bg-slate-700 cursor-pointer"
                    :class="{'bg-slate-700' : show}">

                    <p>{{user.name}}</p>
                    <i class="fa-solid fa-angle-down"></i>

                </div>
                <Link
                v-if="user.role === 'admin'"
                    :href="route('admin.index')"
                    class="w-8 h-8 grid place-items-center rounded-full
                    hover:bg-slate-200 dark:hover:bg-slate-700
                    outline outline-1 outline-transparent hover:outline-slate-400">
                    <i class="fa-solid fa-lock"></i>

                </Link>

                <Link
                v-if="user.role === 'admin'"
                    :href="route('admin.index')"
                    class="w-8 h-8 grid place-items-center rounded-full
                    hover:bg-slate-200 dark:hover:bg-slate-700
                    outline outline-1 outline-transparent hover:outline-slate-400">
                    <i class="fa-solid fa-bell"></i>

                </Link>

                <Link
                v-if="user.role === 'admin'"
                    :href="route('admin.index')"
                    class="w-8 h-8 grid place-items-center rounded-full
                    hover:bg-slate-200 dark:hover:bg-slate-700
                    outline outline-1 outline-transparent hover:outline-slate-400">
                    <i class="fa-solid fa-cart-shopping"></i>

                </Link>

                    <!-- User dropdown menu -->
                <div
                    v-show="show"
                        @click="show=false"
                        class="absolute z-50 top-16 right-0 bg-slate-800 text-white rounded-lg border-slate border overflow-hidden w-40">

                    <Link
                        :href="route('listing.create')"
                        class="block w-full gx-6 py-3 hover:bg-slate-700 text-center">New Listing
                    </Link>

                    <Link
                        :href="route('profile.edit')"
                        class="block w-full gx-6 py-3 hover:bg-slate-700 text-center">Profile
                    </Link>

                    <Link
                        :href="route('dashboard')"
                        class="block w-full gx-6 py-3 hover:bg-slate-700 text-center">Dashboard
                    </Link>

                    <Link
                        as="button" method="post" :href="route('logout')"
                        class="block w-full gx-6  py-3 hover:bg-slate-700 text-center">Logout
                    </Link>

                </div>
            </div>
            <!-- Guest -->
                <div v-else class="space-x-6">

                    <NavLink routeName="login" label="login" componentName="Auth/Login"></NavLink>

                    <NavLink routeName="register" label="Register" componentName="Auth/Register"></NavLink>
                </div>

                <button
                    @click="switchTheme"
                    class="w-8 h-8 grid place-items-center rounded-full
                    hover:bg-slate-200 dark:hover:bg-slate-700
                    outline outline-1 outline-transparent hover:outline-slate-400">
                    <i class="fa-solid fa-circle-half-stroke"></i>

                </button>
            </div>
        </nav>
    </header>


    <main class="p-6 mx-auto max-w-screen-lg">
        <slot />
    </main>
</template>
