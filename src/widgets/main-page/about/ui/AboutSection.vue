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
  <section class="py-28 bg-background-dark overflow-hidden">
    <div class="max-w-7xl mx-auto px-8">
      <div class="grid grid-cols-2 gap-20 items-center">
        <div class="relative grid grid-cols-2 gap-4">
          <div class="rounded-2xl overflow-hidden shadow-lg bg-border h-96 flex items-center justify-center text-muted-foreground">
            Фото 1
          </div>
          <div class="flex flex-col gap-4 pt-8">
            <div class="rounded-2xl overflow-hidden shadow-lg bg-border h-48 flex items-center justify-center text-muted-foreground">
              Фото 2
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg bg-border h-48 flex items-center justify-center text-muted-foreground">
              Фото 3
            </div>
          </div>
          <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-secondary text-background rounded-2xl px-6 py-3 shadow-xl text-center whitespace-nowrap">
            <div class="text-xl font-black font-second">15 лет</div>
            <div class="text-xs opacity-80">на рынке образования</div>
          </div>
        </div>
        <div class="flex flex-col gap-6">
          <h2 class="text-5xl font-second font-black text-foreground leading-tight">
            Место, где дети <span class="text-primary">растут счастливыми</span>
          </h2>
          <p class="text-foreground/70 leading-relaxed">
            Детский сад «Мери Поппинс» — это пространство, где каждый ребёнок чувствует себя любимым и нужным. Мы создали атмосферу, в которой малыши развиваются естественно и с радостью.
          </p>
          <p class="text-foreground/70 leading-relaxed">
            Наши педагоги — это настоящие профессионалы с многолетним опытом, которые искренне любят детей.
          </p>
          <div class="grid grid-cols-2 gap-4 pt-2">
            <div
              v-for="(stat, index) in stats"
              :key="index"
              class="flex items-center gap-3 p-3 bg-muted rounded-xl"
            >
              <app-icon class="w-6 h-6 text-primary" :name="stat.icon" />
              <span class="text-sm font-semibold text-foreground">{{ stat.label }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
