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
  <section  class="py-28 bg-white">
    <div class="max-w-7xl mx-auto px-8 flex flex-col gap-14">

      <div class="flex flex-col items-center gap-4 text-center">
        <h2 class="text-5xl font-black text-gray-900">
          Что говорят <span class="text-orange-500">родители</span>
        </h2>
      </div>

      <div class="grid grid-cols-3 gap-6">
        <div
          v-for="review in reviews"
          :key="review.id"
        class="flex flex-col h-full gap-4 p-6 rounded-2xl bg-gray-50 border border-gray-200 hover:border-orange-500 hover:shadow-md transition-all duration-300"
        >
        <div class="flex items-center gap-1">
          <app-icon
            v-for="n in review.rating"
            :key="n"
            name="star"
            class="w-4 h-4 fill-amber-400 text-amber-400"
          />
        </div>

        <p class="text-sm text-gray-600 leading-relaxed">
          "{{ review.text }}"
        </p>

        <div class="flex items-center gap-3 pt-2 mt-auto">
          <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-xs text-gray-500 flex-shrink-0">
            Фото
          </div>
          <div class="flex flex-col gap-0.5">
            <div class="text-sm font-bold text-gray-900">
              {{ review.author }}
            </div>
            <div class="text-xs text-gray-500">
              {{ review.role }}
            </div>
          </div>
        </div>
      </div>
    </div>

    </div>
  </section>
</template>
