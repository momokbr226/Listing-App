<script setup>
import { Link, router } from '@inertiajs/vue3';

const params = route().params;


defineProps({
    listing: Object,
});

const selectUser = (id) => {
    router.get(route('home'), {
        user_id: id,
        search: params.search,
        tag: params.tag,

    });
}

const selectTag = (tag) => {
    router.get(route('home'), {
        user_id: params.user_id,
        search: params.search,
        tag : tag,

    });
}


</script>

<template>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden dark:bg-slate-800 h-full flex flex-col justify-between">
        <div>
            <!----Image-->
            <Link class="m-1"
                :href="route('listing.show', listing.id)" >
                <img :src="listing.image ?
                `/storage/${listing.image}`
                : '/storage/images/listing/default.jpg'
                "
                alt="Listing Image"
                class="w-55 h-55 object-cover object-center bg-slate-300" />
            </Link>

            <!----Title & user ----->
            <div class="p-4">
                <h3 class="font-bold text-xl mb-2">
                    {{ listing.title.substring(0, 40) }}......
                </h3>
                <p class="text-gray-600">
                    Listed on {{ new Date(listing.created_at).toLocaleDateString() }}
                    by
                    <button
                    class="text-link"
                    @click="selectUser(listing.user.id)"
                    >
                     {{ listing.user.name }}
                    </button>
                </p>

            </div>
        </div>

        <div>
            <!----tags----->
            <div
            class="flex items-center gap-3 px-4"
            v-if="listing.tags">
                <div v-for="tag in listing.tags.split(',')" :key="tag">
                    <button
                    @click="selectTag(tag)"
                    class="bg-slate-500 text-white px-2 py-px rounded-full mb-2
                    hover:bg-slate-700 dark:hover:bg-slate-900">
                        {{ tag }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
