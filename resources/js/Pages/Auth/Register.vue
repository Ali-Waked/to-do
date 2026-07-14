<template>
    <AuthLayout>
        <Head title="TaskFlow - Register" />
        <AuthHeader title="Create account" subtitle="Start managing your tasks efficiently" />
        <form @submit.prevent="submit" class="space-y-gutter">
            <AuthInput v-model="form.name" name="name" label="Full Name" placeholder="John Doe" :error="form.errors.name" :disabled="form.processing" />
            <AuthInput v-model="form.email" name="email" type="email" label="Email address" placeholder="name@example.com" :error="form.errors.email" :disabled="form.processing" />
            <PasswordInput v-model="form.password" name="password" label="Password" placeholder="Create a password" :error="form.errors.password" :disabled="form.processing" />
            <PasswordInput v-model="form.password_confirmation" name="password_confirmation" label="Confirm Password" placeholder="Confirm your password" :error="form.errors.password_confirmation" :disabled="form.processing" />
            <p class="text-xs text-on-surface-variant">Must be at least 8 characters with at least one letter and one number.</p>
            <AuthButton type="submit" :loading="form.processing">Create Account</AuthButton>
        </form>

        <template v-if="showSocial">
            <AuthDivider text="or continue with" />
            <AuthSocial />
        </template>

        <AuthFooterLink text="Already have an account?" link-text="Login here" href="/login" />
    </AuthLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import AuthHeader from '@/Components/AuthHeader.vue'
import AuthInput from '@/Components/AuthInput.vue'
import PasswordInput from '@/Components/PasswordInput.vue'
import AuthButton from '@/Components/AuthButton.vue'
import AuthDivider from '@/Components/AuthDivider.vue'
import AuthSocial from '@/Components/AuthSocial.vue'
import AuthFooterLink from '@/Components/AuthFooterLink.vue'

const props = defineProps({
    showSocial: { type: Boolean, default: true },
})

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

function submit() {
    form.post('/register', {
        onError: () => form.reset('password', 'password_confirmation'),
    })
}
</script>
