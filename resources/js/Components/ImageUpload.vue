<script setup>
import { ref } from 'vue';

const emit = defineEmits(['image']);

const props = defineProps({
    ListingImage: String
});

const currentImage = props.ListingImage ? `/storage/${props.ListingImage}` : null;

const preview = ref(currentImage);
const overSizeImage = ref(false)
const showRevertBtn = ref(false)

const imageSelected = (e) => {
    preview.value = URL.createObjectURL(e.target.files[0]);
    overSizeImage.value = e.target.files[0].size >3145728;
    showRevertBtn.value = true;
    emit('image', e.target.files[0])

}

const revertImageChange = () => {
    preview.value = currentImage;
    overSizeImage.value = false;
    showRevertBtn.value = false;
    emit('image', null)
}
</script>

<template>
    <div>
        <span class="block text-sm font-medium text-slate-700 dark:text-slate-300"
        :class="{'!text-red-500' : overSizeImage}">
            {{ overSizeImage ? 'The selected image exceed 3MB' : 'Image size must be less than 3MB'}}

        </span>
        <label
            for="image"
            class="block rounded-md mt-1 bg-slate-300 h-[140px] overflow-hidden cursor-pointer border-slate-300 border relative"
            :class="{'!border-red-500' : overSizeImage}">

                <img :src="preview ?? '/storage/images/listing/default.jpg'" class="object-cover object-center w-full h-55" alt=""/>

                <button

                v-if="showRevertBtn"
                @click.prevent="revertImageChange"
                type="button"
                class="absolute top-2 right-2  bg-white/75 w-8 h-8 rounded-full grid place-items-center border text-slate-700 "

                >
                <i class="fa-solid fa-rotate-left"></i>

                </button>

        </label>

        <input
        @input="imageSelected"
        type="file"
        name="image"
        id="image"
        hidden>
    </div>
</template>
