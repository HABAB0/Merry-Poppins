<script setup lang="ts">
import { AppButton, AppIcon, Routes } from '@/shared'

interface NewsItem {
  id: number
  category: string
  date: string
  title: string
  description: string
  imageKey: string
}

const newsItems: NewsItem[] = [
  {
    id: 1,
    category: 'Проект',
    date: '23 сентября 2024',
    title: 'Проект «Мир вокруг нас»',
    description:
      'Дети узнали много нового о природе и животных в ходе увлекательного исследовательского проекта.',
    imageKey: 'news-world-around',
  },
  {
    id: 2,
    category: 'Праздник',
    date: '10 октября 2024',
    title: 'Осенний бал в саду',
    description:
      'Яркий праздник с театральными костюмами, танцами и осенними поделками от наших малышей.',
    imageKey: 'news-autumn-dance',
  },
  {
    id: 3,
    category: 'Мероприятие',
    date: '2 ноября 2024',
    title: 'День открытых дверей',
    description:
      'Приглашаем родителей познакомиться с нашими воспитателями и посетить занятия вместе с детьми.',
    imageKey: 'news-open-doors',
  },
]

const newsImages = import.meta.glob('@/assets/images/news-*.png', {
  eager: true,
  import: 'default',
}) as Record<string, string>

const getImageUrl = (key: string): string => {
  return newsImages[`/src/assets/images/${key}.png`] || ''
}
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

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
        <article
          v-for="(item, index) in newsItems"
          :key="item.id"
          v-reveal="{ delay: index * 80 }"
          class="group flex flex-col h-full rounded-2xl overflow-hidden border border-border bg-background hover:shadow-lg hover:shadow-primary/20 transition-all duration-300 cursor-pointer"
        >
          <div class="relative overflow-hidden bg-muted h-48">
            <img
              :src="getImageUrl(item.imageKey)"
              :alt="item.title"
              class="w-full h-full object-cover"
            />
            <div class="absolute top-3 left-3">
              <span class="bg-primary text-background text-xs font-bold px-3 py-1.5 rounded-full">
                {{ item.category }}
              </span>
            </div>
          </div>

          <div class="p-4 lg:p-5 flex flex-col gap-2 flex-1">
            <p class="text-xs text-muted-foreground">
              {{ item.date }}
            </p>
            <h3
              class="font-second text-lg lg:text-xl font-black text-foreground group-hover:text-primary transition-colors"
            >
              {{ item.title }}
            </h3>
            <p class="text-sm text-muted-foreground leading-relaxed">
              {{ item.description }}
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>
