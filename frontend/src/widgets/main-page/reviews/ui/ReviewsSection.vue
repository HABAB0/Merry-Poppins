<script setup lang="ts">
import { AppIcon, type Commentary } from '@/shared'
import { authorName, formatDate, reviewText } from '@/features/reviews'

defineProps<{ reviews: Commentary[] }>()
</script>

<template>
  <section class="py-16 lg:py-28 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-14">
      <div
        v-reveal
        class="flex flex-col items-center gap-4 text-center"
      >
        <h2 class="text-3xl sm:text-4xl lg:text-6xl font-second font-black text-foreground">
          Что говорят
          <span class="text-primary">родители</span>
        </h2>
      </div>

      <p
        v-if="!reviews.length"
        class="rounded-2xl border border-border bg-muted px-6 py-10 text-center text-sm text-muted-foreground"
      >
        Отзывы пока не добавлены.
      </p>

      <div
        v-else
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6"
      >
        <div
          v-for="(review, index) in reviews"
          :key="review.id"
          v-reveal="{ delay: index * 80 }"
          class="flex flex-col h-full gap-4 p-4 lg:p-6 rounded-2xl bg-muted border border-border hover:border-primary hover:shadow-md transition-all duration-300"
        >
          <div class="flex items-center gap-1">
            <app-icon
              v-for="n in review.rating"
              :key="n"
              name="star"
              class="w-4 h-4 fill-accent text-accent"
            />
          </div>

          <p class="text-sm text-foreground/70 leading-relaxed">
            "{{ reviewText(review) }}"
          </p>

          <div class="flex items-center gap-3 pt-2 mt-auto">
            <div class="w-10 h-10 rounded-full bg-border flex items-center justify-center flex-shrink-0">
              <app-icon
                name="profile"
                :size="20"
                class="text-muted-foreground"
              />
            </div>
            <div class="flex flex-col gap-0.5">
              <div class="text-sm font-bold text-foreground">
                {{ authorName(review.user) }}
              </div>
              <div class="text-xs text-muted-foreground">
                {{ formatDate(review.created_at) }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
