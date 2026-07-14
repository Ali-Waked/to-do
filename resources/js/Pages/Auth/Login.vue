<template>
    <AuthLayout>
        <Head title="TaskFlow - Login" />
        <AuthHeader title="Welcome back" subtitle="Enter your credentials to continue" />
        <form @submit.prevent="submit" class="space-y-gutter">
            <AuthInput v-model="form.email" name="email" type="email" label="Email address" placeholder="name@example.com" :error="form.errors.email" :disabled="form.processing" />
            <PasswordInput v-model="form.password" name="password" label="Password" placeholder="Enter your password" :error="form.errors.password" :disabled="form.processing" />
            <div class="flex items-center justify-between mt-1">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="checkbox" v-model="form.remember" class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary/30 cursor-pointer" :disabled="form.processing">
                    <span class="text-sm text-on-surface-variant group-hover:text-on-surface transition-colors">Remember me</span>
                </label>
                <Link v-if="canResetPassword" href="/forgot-password" class="text-sm text-primary hover:text-primary/80 font-medium transition-colors">Forgot password?</Link>
            </div>
            <AuthButton type="submit" :loading="form.processing">Log In</AuthButton>
        </form>

        <template v-if="showSocial">
            <AuthDivider text="or continue with" />
            <AuthSocial />
        </template>

        <AuthFooterLink text="Don't have an account?" link-text="Register here" href="/register" />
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
    canResetPassword: { type: Boolean, default: true },
    showSocial: { type: Boolean, default: true },
})

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

function submit() {
    form.post('/login', {
        onError: () => form.reset('password'),
    })
}
</script>
