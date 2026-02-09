<script setup>
    import Container from '@/Components/Container.vue';
    import Title from '@/Components/Title.vue';
    import InputField from '../../Components/InputField.vue';
    import PrimaryBtn from '../../Components/PrimaryBtn.vue';
    import ErrorMessage from '../../Components/ErrorMessage.vue';
    import { Head, useForm } from '@inertiajs/vue3';

    const props = defineProps({
        token: String,
        email: String,
    });


    const form = useForm({
        token: props.token,
        email: props.email,
        password: '',
        password_confirmation: '',
    });

    const submit = () =>{
        form.post(route('password.update'), {
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    }
</script>

<template>
    <Head title=" | Reset Password" />
    <Container class="max-w-md mx-auto mt-10">
        <div class="mb-8 text-center">
            <Title>Enter your new password</Title>
        </div>
        <!-- Errors messages -->
         <ErrorMessage :errors="form.errors" />


        <!-- Registration form will go here -->
         <form @submit.prevent="submit" class="space-y-6">
        <InputField
        label="Email"
        type="email"
        name="email"
        icon="at"
        v-model="form.email"
        required />

        <InputField
        label="Password"
        type="password"
        name="password"
        icon="key"
        v-model="form.password"
        required />

        <InputField
        label="Confirm Password"
        type="password"
        name="password_confirmation"
        icon="key"
        v-model="form.password_confirmation"
        required />

        <div>
            <PrimaryBtn :disable="form.processing">
                Reset Password
            </PrimaryBtn>
        </div>

         </form>
    </Container>
</template>
