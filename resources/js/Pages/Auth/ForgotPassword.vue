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
    });

    defineProps({
        status: String,
    })

    const submit = () =>{
        form.post(route('password.email'), {
        });
    }
</script>

<template>
    <Head title=" | Forgot Password" />
    <Container class="max-w-md mx-auto mt-10">
        <div class="mb-8 text-center">
            <p>
                Forgot your password? No problem.
                Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
            </p>
        </div>
        <!-- Errors messages -->
         <ErrorMessage :errors="form.errors" />

         <SessionMessage :status="form.status" />


        <!-- Registration form will go here -->
        <form @submit.prevent="submit" class="space-y-6">
            <InputField label="Email" type="email" name="email" icon="at" v-model="form.email"  required />

        <div>
            <PrimaryBtn :disable="form.processing">
                Send Password Reset Link
            </PrimaryBtn>
        </div>

         </form>
    </Container>
</template>

