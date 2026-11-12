<script setup lang="ts">

import {AppIcon} from "@/shared";

interface Review {
  id: number
  author: string
  role: string
  text: string
  rating: number
}

const reviews: Review[] = [
  {
    id: 1,
    author: 'Анна Петрова',
    role: 'Родитель воспитанника',
    rating: 5,
    text: 'Наш сын ходит в «Мери Поппинс» уже два года. Воспитатели — настоящие профессионалы, атмосфера тёплая и домашняя.'
  },
  {
    id: 2,
    author: 'Дмитрий Козлов',
    role: 'Родитель воспитанника',
    rating: 5,
    text: 'Отличный детский сад! Дочка каждое утро сама бежит туда. Много творческих занятий и развивающих программ.'
  },
  {
    id: 3,
    author: 'Елена Смирнова',
    role: 'Родитель воспитанника',
    rating: 5,
    text: 'Доброжелательный коллектив, вкусное питание, интересные экскурсии. Рекомендуем всем родителям!'
  }
]
</script>

<template>
  <section class="py-16 lg:py-28 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-14">

      <div v-reveal class="flex flex-col items-center gap-4 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-6xl font-second font-black text-foreground">
          Что говорят <span class="text-primary">родители</span>
        </h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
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
            "{{ review.text }}"
          </p>

          <div class="flex items-center gap-3 pt-2 mt-auto">
            <div class="w-10 h-10 rounded-full bg-border flex items-center justify-center text-xs text-muted-foreground flex-shrink-0">
              Фото
            </div>
            <div class="flex flex-col gap-0.5">
              <div class="text-sm font-bold text-foreground">
                {{ review.author }}
              </div>
              <div class="text-xs text-muted-foreground">
                {{ review.role }}
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</template>
