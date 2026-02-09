<script setup>
import Container from '@/Components/Container.vue';
import InputField from '@/Components/InputField.vue';
import PrimaryBtn from '@/Components/PrimaryBtn.vue';
import Title from '@/Components/Title.vue';
import TextArea from '../../Components/TextArea.vue';
import ErrorMessage from '@/Components/ErrorMessage.vue';
import { useForm } from '@inertiajs/vue3';
import ImageUpload from '../../Components/ImageUpload.vue';

const props = defineProps({
    listing: Object,
    user: Object,
})

const form = useForm({
    title: props.listing.title,
    description: props.listing.description,
    tags: props.listing.tags,
    email: props.listing.email,
    link: props.listing.link,
    image: '',
    _method: 'PUT',
});

</script>

<template>
    <div>
        <Head title="Edit Listing"/>
        <Container>
            <div class="mb-6">
                <Title>Edit your listing </Title>
            </div>
            <ErrorMessage :errors="form.errors" />
            <form
                @submit.prevent="form.post(route('listing.update', listing.id))"
                class="grid grid-cols-2 gap-6">
                <div class="space-y-6">
                    <InputField
                        label="Title"
                        icon="heading"
                        placeholder="My new listing"
                        v-model="form.title"
                    />

                     <InputField
                        label="Tag (separate with comma)"
                        icon="tags"
                        placeholder="one, two, three"
                        v-model="form.tags"
                    />

                    <TextArea
                        label="Description"
                        icon="newspaper"
                        placeholder="This is my listing description"
                        v-model="form.description"
                    />

                </div>

                <div class="space-y-6">
                    <InputField
                        label="Email"
                        icon="at"
                        placeholder="example@example.com"
                        v-model="form.email"
                    />

                     <InputField
                        type="url"
                        label="ExternalLink"
                        icon="up-right-from-square"
                        placeholder="https://example.com"
                        v-model="form.link"
                    />
                    <ImageUpload @image="(e) => (form.image = e )"
                    :ListingImage="listing.image"
                        />

                </div>

                <div>
                    <PrimaryBtn :disabled="form.processing">Update</PrimaryBtn>
                </div>
            </form>
        </Container>

    </div>
</template>

