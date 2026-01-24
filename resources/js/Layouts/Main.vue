<script setup>
import { switchTheme } from '../theme';
import NavLink from '../Components/NavLink.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ref } from 'vue';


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

            <div class="flex items-center space-x-6">
                <!-- Auth -->
                <div
                v-if="user"
                class="relative">


                <div
                @click="show = !show"
                class="flex items-center gap-2 px-3 py-1 rounded-lg hover:bg-slate-700 cursor-pointer"
                :class="{'bg-slate-700' : show}">

                <p>{{user.name}}</p>
                <i class="fa-solid fa-angle-down"></i>

                </div>
                    <!-- User dropdown menu -->
                <div
                     v-show="show"
                     @click="show=false"
                     class="absolute z-50 top-16 right-0 bg-slate-800 text-white rounded-lg border-slate border overflow-hidden w-40">

                    <Link class="block w-full gx-6 py-3 hover:bg-slate-700 text-left">Dashboard
                    </Link>

                    <Link
                     as="button" method="post" :href="route('logout')"
                     class="block w-full gx-6 py-3 hover:bg-slate-700 text-left">Logout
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
