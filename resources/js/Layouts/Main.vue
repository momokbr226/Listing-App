<script setup>
import { switchTheme } from '../theme';
import NavLink from '../Components/NavLink.vue';


</script>

<template>
    <header class="bg-slate-800 text-white">
        <nav class="p-6 mx-auto max-w-screen-lg flex justify-between items-center">
            <NavLink routeName="home" label="Home" componentName="Home"></NavLink>

            <div class="flex items-center space-x-6">
            <NavLink routeName="register" label="Register" componentName="Auth/Register"></NavLink>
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
