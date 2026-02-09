<script setup>
import PaginationLinks from '../../Components/PaginationLinks.vue'
import RoleSelect from '../../Components/RoleSelect.vue';
import SessionMessage from '../../Components/SessionMessage.vue';
import InputField from '../../Components/InputField.vue';
import { router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    users: Object,
    status: String
})

const params = route().params
const form = useForm({
    search: params.search,
    role: params.role,
});

const search = () => {
    router.get(route('admin.index'),{
        search:form.search,
        role: form.role,
    });
}

// this function is use form a select box inside a form the role request is send and in the user model the query is not made  if the form.role = '' or 'all' and it return all the user. But if the form.role is not empty the query is made and compare form.role to the role name in the BD

const filterByRole = () => {
    router.get(route('admin.index',{
        search: form.search,
        role: form.role
    })
    );
}



/*
//THis function can be use if you want to toggle a checkbox (it only compare the user_role to one value i.e 'suspended')
const toggleRole = (e) => {
    if(e.target.checked)
    {
        router.get(route("admin.index",
        {
            search: params.search,
            user_role: params.role,
        }

        ));
    }
    else
    {
        router.get(route("admin.index",
        {
            search: params.search,
            user_role: null,
        }

        ));
    }
}; */

//console.log(params.role)
</script>

<template>
    <Head title="| Admin"/>
    <!---Heading-->
    <div class="flex items-end justify-between mb-4">
        <div class="flex items-end gap-2">
            <!---Search form -->
            <form @submit.prevent="search">
                <InputField
                label=""
                icon="magnify-glass"
                placeholder="Search..."
                v-model="form.search"
                />
            </form>
            <Link
                class="px-2 py-[6px] rounded-md bg-indigo-500 text-white flex items-center gap-2"
                v-if="params.search"
                :href="route('admin.index', { ...params, search: null, page: null })"
            >
                {{ params.search }}
                <i class="fa-solid fa-xmark"></i>
            </Link>

        </div>

        <!---Toggle role btn-->
        <div class="flex items-center gap-1 text-xs hover:bg-slate-300 dark:hover:bg-slate-800 px-2 py-1 rounded-md">
           <!--  <input
            @input="toggleRole"
            :checked="params.user_role"
            type="checkbox"
            id="toggleRole"
            class="rounded-md border-1 outline-0 text-indigo-500 ring-indigo-500 border-slate-700 cursor-pointer">
            <label for="toggleRole"
            class="block text-sm font-medium text-slate-700 dark:text-slate-300 cursor-pointer">
                Show supspended users</label> -->

            <form
                @change="filterByRole"
                class="flex items-center gap-2">
            <label for="roles" class="sr-only">Roles:</label>
            <select
                v-model="form.role"
                name="roles"
                class="text-slate-800 bg-slate-200 text-xs py-1 border-0 outline-0 rounded-lg"
            >
                <option value="">All Roles</option>
                <option value="admin">Admin</option>
                <option value="general">General</option>
                <option value="suspended">Suspended</option>
            </select>
        </form>
        </div>
    </div>
    <SessionMessage :status="status"/>
    <!---Table-->
    <table class="bg-white dark:bg-slate-800 w-full rounded-lg overflow-hidden ring-1 ring-slate-300">
        <thead>
            <tr class="bg-slate-600 text-slate-300 uppercase text-xs text-left">
                <th class="w-3/6 p-3">
                    Name
                </th>
                <th class="w-2/6 p-3">
                    Role
                </th>
                <th class="w-1/6 p-3">
                    Listing
                </th>
                <th class="w-1/6 p-3 text-right">
                    View
                </th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-300 divide-dashed">
            <tr  v-for="user in users.data" :key="user.id">
                <td
                class="w-3/6 py-5 px-3">
                    <p class="font-bold mb-1">
                        {{user.name}}
                    </p>
                    <p class="font-light text-xs">
                        {{user.email}}
                    </p>

                </td>

                <td class="w-2/6 py-5 px-3">
                    <RoleSelect :user="user"/>
                </td>

                <td class="w-1/6 py-5 px-3">
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-1">
                            <p>{{ user.listings.filter(l => l.approved).length }}</p>
                            <i class="fa-solid fa-circle-check text-green-500"></i>
                        </div>
                        <div class="flex items-center gap-1">
                            <p>{{ user.listings.filter(l => !l.approved).length }}</p>
                            <i class="fa-solid fa-circle-xmark text-red-500"></i>
                        </div>
                    </div>
                </td>

                <td class="w-1/6 py-5 px-3 text-right">
                    <Link
                    :href="route('user.show', user.id)"
                    class="fa-solid fa-up-right-from-square px-3 text-indigo-400 ">
                </Link>
                </td>



            </tr>

        </tbody>
    </table>

    <div class="mt-6">
        <PaginationLinks :paginator="users"/>
    </div>
</template>
