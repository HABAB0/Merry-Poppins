<script setup lang="ts">
import { AppButton, AppIcon, Routes, type News } from '@/shared'
import { categoryLabel, formatDate, newsDescription } from '@/features/news'
import placeholderImage from '@/assets/icons/placeholder.svg?url'

defineProps<{ news: News[] }>()

const imageSrc = (item: News): string => item.images?.trim() || placeholderImage
</script>

<template>
  <section class="py-16 lg:py-28 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-12">
      <div
        v-reveal
        class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4"
      >
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground">
          Жизнь нашего сада
        </h2>

        <app-button :to="Routes.news" variant="secondary" size="sm" class="w-full sm:w-auto">
          Все новости
          <app-icon name="arrow-right" class="w-4 h-4" />
        </app-button>
      </div>

      <p
        v-if="!news.length"
        class="rounded-2xl border border-border bg-muted px-6 py-10 text-center text-sm text-muted-foreground"
      >
        Новости пока не добавлены.
      </p>

      <div
        v-else
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6"
      >
        <article
          v-for="(item, index) in news"
          :key="item.id"
          v-reveal="{ delay: index * 80 }"
          class="group flex flex-col h-full rounded-2xl overflow-hidden border border-border bg-background hover:shadow-lg hover:shadow-primary/20 transition-all duration-300 cursor-pointer"
        >
          <div class="relative overflow-hidden bg-muted h-48">
            <img
              :src="imageSrc(item)"
              :alt="item.name"
              class="w-full h-full object-cover"
            >
            <div class="absolute top-3 left-3">
              <span class="bg-primary text-background text-xs font-bold px-3 py-1.5 rounded-full">
                {{ categoryLabel(item) }}
              </span>
            </div>
          </div>

          <div class="p-4 lg:p-5 flex flex-col gap-2 flex-1">
            <p class="text-xs text-muted-foreground">
              {{ formatDate(item.created_at) }}
            </p>
            <h3
              class="font-second text-lg lg:text-xl font-black text-foreground group-hover:text-primary transition-colors"
            >
              {{ item.name }}
            </h3>
            <p class="text-sm text-muted-foreground leading-relaxed line-clamp-3">
              {{ newsDescription(item) }}
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>
