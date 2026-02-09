<script setup>
    import Container from '@/Components/Container.vue';
    import Title from '@/Components/Title.vue';
    import TextLink from '../../Components/TextLink.vue';
    import InputField from '../../Components/InputField.vue';
    import PrimaryBtn from '../../Components/PrimaryBtn.vue';
    import ErrorMessage from '../../Components/ErrorMessage.vue';
    import { Head, useForm } from '@inertiajs/vue3';
    import CheckBox from '../../Components/CheckBox.vue';
    import SessionMessage from '../../Components/SessionMessage.vue';

    const form = useForm({
        email: '',
        password: '',
        remember: null,

    });

    defineProps({
        status: String,
    })

    const submit = () =>{
        form.post(route('login'), {
            onFinish: () => form.reset('password'),
        });
    }
</script>

<template>
    <Head title=" | Login" />
    <Container class="max-w-md mx-auto mt-10">
        <div class="mb-8 text-center">
            <Title>Login to your account</Title>
            <p>Don't have an account? <TextLink routeName="register" label="Register" />.
            </p>
        </div>
        <!-- Errors messages -->
         <ErrorMessage :errors="form.errors" />
         <SessionMessage :status="form.status" />


        <!-- Registration form will go here -->
        <form @submit.prevent="submit" class="space-y-6">
            <InputField label="Email" type="email" name="email" icon="at" v-model="form.email"  required />
            <InputField label="Password" type="password" name="password" icon="key" v-model="form.password"  required />

            <div class="flex items-center justify-between">
                <CheckBox name="remember" v-model="form.remember">Remember me</CheckBox>
                <TextLink routeName="password.request" label="Forgot your password?" />
            </div>

        <div>
            <PrimaryBtn :disable="form.processing">Login</PrimaryBtn>
        </div>

         </form>
    </Container>
</template>
