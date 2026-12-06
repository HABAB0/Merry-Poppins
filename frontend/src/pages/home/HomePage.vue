<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { type Commentary, type News } from '@/shared'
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
  news: News[]
}

const page = usePage<HomePageProps>()
const reviews = computed(() => page.props.reviews ?? [])
const news = computed(() => page.props.news ?? [])
</script>

<template>
  <hero-section />
  <services-section />
  <price-section />
  <news-section :news="news" />
  <about-section />
  <reviews-section :reviews="reviews" />
  <contact-section />
</template>
