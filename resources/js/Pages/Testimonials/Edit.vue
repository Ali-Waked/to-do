<template>
    <TestimonialForm :page-title="'Edit Testimonial'" :testimonial="testimonial" />
</template>

<script setup>
import TestimonialForm from './TestimonialForm.vue'

defineProps({
    testimonial: { type: Object, required: true },
})
</script>
