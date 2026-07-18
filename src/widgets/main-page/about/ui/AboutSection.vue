<script setup lang="ts">
import {AppIcon} from "@/shared";

interface StatItem {
  icon: string
  label: string
}

const stats: StatItem[] = [
  { icon: 'teacher', label: '12 педагогов' },
  { icon: 'group', label: '6 групп' },
  { icon: 'square', label: '800 м² площадь' },
  { icon: 'yard', label: 'Свой двор' }
]
</script>

<template>
  <section id="about" class="py-28 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-8">
      <div class="grid grid-cols-2 gap-20 items-center">
        <div class="relative grid grid-cols-2 gap-4">
          <div class="rounded-2xl overflow-hidden shadow-lg bg-gray-200 h-96 flex items-center justify-center text-gray-400">
            Фото 1
          </div>
          <div class="flex flex-col gap-4 pt-8">
            <div class="rounded-2xl overflow-hidden shadow-lg bg-gray-200 h-48 flex items-center justify-center text-gray-400">
              Фото 2
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg bg-gray-200 h-48 flex items-center justify-center text-gray-400">
              Фото 3
            </div>
          </div>
          <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-blue-600 text-white rounded-2xl px-6 py-3 shadow-xl text-center whitespace-nowrap">
            <div class="text-xl font-black">15 лет</div>
            <div class="text-xs opacity-80">на рынке образования</div>
          </div>
        </div>
        <div class="flex flex-col gap-6">
          <h2 class="text-5xl font-black text-gray-900 leading-tight">
            Место, где дети <span class="text-orange-500">растут счастливыми</span>
          </h2>
          <p class="text-gray-600 leading-relaxed">
            Детский сад «Мери Поппинс» — это пространство, где каждый ребёнок чувствует себя любимым и нужным. Мы создали атмосферу, в которой малыши развиваются естественно и с радостью.
          </p>
          <p class="text-gray-600 leading-relaxed">
            Наши педагоги — это настоящие профессионалы с многолетним опытом, которые искренне любят детей.
          </p>
          <div class="grid grid-cols-2 gap-4 pt-2">
            <div
              v-for="(stat, index) in stats"
              :key="index"
              class="flex items-center gap-3 p-3 bg-gray-100 rounded-xl"
            >
              <app-icon class="w-6 h-6 text-orange-500" :name="stat.icon" />
              <span class="text-sm font-semibold text-gray-900">{{ stat.label }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
