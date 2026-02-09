<script setup>
import Container from '@/Components/Container.vue';
import Title from '@/Components/Title.vue';
import InputField from '../../../Components/InputField.vue';
import PrimaryBtn from '../../../Components/PrimaryBtn.vue';
import { useForm } from '@inertiajs/vue3';
import ErrorMessage from '@/Components/ErrorMessage.vue';



const form = useForm({
    current_password: '',
    new_password: '',
    new_password_confirmation: '',
});

const submit = () => {
    form.put(route('profile.password'),{
        preserveScroll: true,
        onError: () => form.reset(),
        onSuccess: () => form.reset(),
}


);

}



</script>



<template>
    <Container class="mb-6">
        <div class="mb-6">
            <Title> Update your Password</Title>
                <p>
                    Update your account's password
                    Ensure that you are using a long, random password to stay secure.
                </p>
        </div>
        <ErrorMessage :errors="form.errors" />
        <form
        @submit.prevent="submit"
        class="space-y-6">
            <InputField
            label="Current Password"
            icon="key"
            class="w-1/2"
            type="password"
            v-model="form.current_password"

            />

            <InputField
            label="New Password"
            icon="key"
            class="w-1/2"
            type="password"
            v-model="form.new_password"

            />
               <InputField
            label="Confirm Password"
            icon="key"
            class="w-1/2"
            type="password"
            v-model="form.new_password_confirmation"

            />

            <p
            v-if="form.recentlySuccessful"
            class="text-sm text-green-500">
                Saved successfully.
            </p>

            <PrimaryBtn :disable="form.processing">Save</PrimaryBtn>
        </form>
        <!-- Section content will go here -->
    </Container>
</template>
