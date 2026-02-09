<script setup>
import Container from '@/Components/Container.vue';
import Title from '@/Components/Title.vue';
import InputField from '../../../Components/InputField.vue';
import PrimaryBtn from '../../../Components/PrimaryBtn.vue';
import { useForm } from '@inertiajs/vue3';
import SessionMessage from '@/Components/SessionMessage.vue';
import ErrorMessage from '@/Components/ErrorMessage.vue';
import { ref } from 'vue';

const showConfirmPassword = ref(false);

const form = useForm({
    password: '',
});

const submit = () => {
     form.delete(
        route('profile.delete'),{
            onFinish: () => form.reset(), 
            preserveScroll: true,
    });
};



</script>



<template>
    <Container class="mb-6">
        <div class="mb-6">
            <Title> Delete Account</Title>
                <p>
                   Delete your account
                   Once you delete your account, all of your data will be permanently lost.
                </p>
        </div>
        <ErrorMessage :errors="form.errors" />
       <div v-if="showConfirmPassword">
         <form
        @submit.prevent="submit"
        class="flex items-end gap-2">
            <InputField
            label="Confirm Password"
            icon="key"
            type="password"
            class="w-1/2"
            v-model="form.password"

            />


            <PrimaryBtn :disable="form.processing">Delete</PrimaryBtn>

            <button
            @click="showConfirmPassword = false"
            class="text-indigo-500 font-medium underline dark:text-indigo-400"
            >Cancel</button>
        </form>
       </div>

       <button
       v-if="!showConfirmPassword"
       @click="showConfirmPassword = true"
       class="px-6 py-y rounded-lg bg-red-500 text-white">
        <i class="fa-solid fa-triangle-exclamation mr-2">
        </i>
        Delete Account
    </button>
        <!-- Section content will go here -->
    </Container>
</template>
