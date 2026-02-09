<script setup>
    import Container from '@/Components/Container.vue';
    import InputField from '../../Components/InputField.vue';
    import PrimaryBtn from '../../Components/PrimaryBtn.vue';
    import ErrorMessage from '../../Components/ErrorMessage.vue';
    import { Head, useForm } from '@inertiajs/vue3';

    const form = useForm({
        password: '',

    });

    const submit = () =>{
        form.post(route('password.confirm'), {
            onFinish: () => form.reset(),
        });
    }
</script>

<template>
    <Head title=" | Password Confirmation" />
    <Container class="max-w-md mx-auto mt-10">
        <div class="mb-8 text-center">
            <p> This is a secured area of the application.
                Please confirm your password before continuing
            </p>
        </div>
        <!-- Errors messages -->
         <ErrorMessage :errors="form.errors" />

        <!-- Registration form will go here -->
        <form @submit.prevent="submit" class="space-y-6">
            <InputField
            label="Password"
            type="password"
            name="password"
            icon="key"
            v-model="form.password"
            required />

        <div>
            <PrimaryBtn :disable="form.processing">Confirm</PrimaryBtn>
        </div>

         </form>
    </Container>
</template>
