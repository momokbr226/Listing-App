<script setup>
    import Container from '@/Components/Container.vue';
    import Title from '@/Components/Title.vue';
    import TextLink from '../../Components/TextLink.vue';
    import InputField from '../../Components/InputField.vue';
    import PrimaryBtn from '../../Components/PrimaryBtn.vue';
    import ErrorMessage from '../../Components/ErrorMessage.vue';
import { Head, useForm } from '@inertiajs/vue3';


    const form = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const submit = () =>{
        form.post(route('register'), {
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    }
</script>

<template>
    <Head title=" | Register" />
    <Container class="max-w-md mx-auto mt-10">
        <div class="mb-8 text-center">
            <Title>Register new account</Title>
            <p>Already have an account? <TextLink routeName="login" label="Login" />.
            </p>
        </div>
        <!-- Errors messages -->
         <ErrorMessage :errors="form.errors" />


        <!-- Registration form will go here -->
         <form @submit.prevent="submit" class="space-y-6">
        <InputField label="Name" type="text" name="name" icon="id-badge" v-model="form.name" required />
        <InputField label="Email" type="email" name="email" icon="at" v-model="form.email"  required />
        <InputField label="Password" type="password" name="password" icon="key" v-model="form.password"  required />
        <InputField label="Confirm Password" type="password" name="password_confirmation" icon="key" v-model="form.password_confirmation"  required />
        <p>
            By registering, you agree to our
            <a href="#" class="text-indigo-500 hover:text-indigo-600 underline">Terms of Service</a>
            and
            <a href="#" class="text-indigo-500 hover:text-indigo-600 underline">Privacy Policy</a>.
        </p>
        <div>
            <PrimaryBtn :disable="form.processing">Register</PrimaryBtn>
        </div>

         </form>
    </Container>
</template>
