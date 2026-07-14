<template>
    <AuthLayout>
        <Head title="Verify Email" />
        <AuthHeader title="Verify your email" subtitle="We've sent you a verification link. Please check your inbox." />

        <div class="space-y-6">
            <div class="bg-surface-container-low rounded-xl p-4 border border-outline-variant/30">
                <p class="text-sm text-on-surface-variant">
                    Before continuing, please verify your email address by clicking the link we sent to
                    <strong class="text-on-surface">{{ user?.email }}</strong>.
                </p>
            </div>

            <transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0 -translate-y-1"
                enter-to-class="opacity-100 translate-y-0"
            >
                <div v-if="successMessage" class="bg-success/10 text-success rounded-xl p-4 text-sm font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    {{ successMessage }}
                </div>
            </transition>

            <div v-if="errorMessage" class="bg-error/10 text-error rounded-xl p-4 text-sm font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">error</span>
                {{ errorMessage }}
            </div>

            <div class="flex flex-col gap-3">
                <form @submit.prevent="submit">
                    <AuthButton type="submit" :loading="processing">
                        Resend Verification Email
                    </AuthButton>
                </form>

                <button
                    @click="logout"
                    class="w-full text-center text-sm text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer py-2"
                >
                    Log out
                </button>
            </div>
        </div>
    </AuthLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import AuthHeader from '@/Components/AuthHeader.vue'
import AuthButton from '@/Components/AuthButton.vue'

const page = usePage()
const user = page.props.auth?.user

const processing = ref(false)
const successMessage = ref('')
const errorMessage = ref('')

async function submit() {
    processing.value = true
    successMessage.value = ''
    errorMessage.value = ''

    try {
        const response = await fetch('/email/verification-notification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })

        if (response.ok) {
            successMessage.value = 'A new verification link has been sent to your email address.'
        } else {
            errorMessage.value = 'Failed to send verification email. Please try again.'
        }
    } catch (e) {
        errorMessage.value = 'Network error. Please check your connection and try again.'
    } finally {
        processing.value = false
    }
}

function logout() {
    router.post('/logout')
}
</script>
