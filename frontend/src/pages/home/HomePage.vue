<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { type Commentary } from '@/shared'
import {
  HeroSection,
  ServicesSection,
  PriceSection,
  NewsSection,
  AboutSection,
  ReviewsSection,
  ContactSection,
} from '@/widgets/main-page'

interface HomePageProps extends App.PageProps {
  [key: string]: unknown
  reviews: Commentary[]
}

const page = usePage<HomePageProps>()
const reviews = computed(() => page.props.reviews ?? [])
</script>

<template>
  <hero-section />
  <services-section />
  <price-section />
  <news-section />
  <about-section />
  <reviews-section :reviews="reviews" />
  <contact-section />
</template>
