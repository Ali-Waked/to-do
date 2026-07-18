<script setup>
import ThemeToggle from "@/Components/ThemeToggle.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import AuthHero from "@/Components/AuthHero.vue";

const year = new Date().getFullYear();
</script>

<template>
  <div class="min-h-screen flex flex-col lg:flex-row bg-[var(--color-surface)] text-[var(--color-on-surface)]">
    <div class="lg:w-1/2 relative flex flex-col min-h-screen">
      <div class="absolute top-0 right-0 p-6 z-10">
        <ThemeToggle />
      </div>

      <div class="flex-1 flex items-center justify-center px-8 py-12">
        <div class="w-full max-w-[400px] space-y-8 animate-fade-in">
          <ApplicationLogo />
          <slot />
        </div>
      </div>

      <div class="hidden lg:block absolute bottom-0 left-0 right-0 p-6 text-center text-sm text-[var(--color-outline)]">
        &copy; {{ year }} TaskFlow. All rights reserved.
      </div>
    </div>

    <div class="hidden lg:block lg:w-1/2 relative overflow-hidden">
      <AuthHero class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-gradient-to-br from-[var(--color-primary)]/20 to-transparent pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-[var(--color-primary)]/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-[var(--color-primary)]/10 rounded-full blur-3xl"></div>
      </div>
    </div>
  </div>
</template>
