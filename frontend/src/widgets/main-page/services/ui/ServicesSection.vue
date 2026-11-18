<script setup lang="ts">
import { AppButton, AppIcon, Routes } from '@/shared'

interface ServiceItem {
  icon: string
  title: string
  description: string
}

const services: ServiceItem[] = [
  {
    icon: 'creativity',
    title: 'Творческие мастерские',
    description:
      'Рисование, лепка, аппликация и конструирование — развиваем воображение с первых лет.',
  },
  {
    icon: 'development',
    title: 'Раннее развитие',
    description: 'Авторские программы по подготовке к школе: чтение, счёт, логика и речь.',
  },
  {
    icon: 'music',
    title: 'Музыка и танцы',
    description: 'Музыкальные занятия, хореография и театральные постановки каждую неделю.',
  },
  {
    icon: 'walk',
    title: 'Прогулки на природе',
    description: 'Просторный зелёный двор и ежедневные прогулки в любую погоду.',
  },
  {
    icon: 'healthy',
    title: 'Здоровое питание',
    description: '5-разовое сбалансированное питание, составленное совместно с диетологом.',
  },
  {
    icon: 'games',
    title: 'Развивающие игры',
    description: 'Специально подобранные дидактические игры для каждого возраста.',
  },
]

const images = import.meta.glob('@/assets/images/*.png', {
  eager: true,
  import: 'default',
}) as Record<string, string>

const getImageUrl = (iconName: string): string => {
  return images[`/src/assets/images/${iconName}.png`] || ''
}
</script>

<template>
  <section class="py-16 lg:py-28 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-14">
      <div v-reveal class="flex flex-col items-center gap-3 lg:gap-4 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground">
          Всё для развития вашего <span class="text-primary">ребёнка</span>
        </h2>
        <p class="text-muted-foreground max-w-xl">
          Комплексные программы, которые помогают каждому малышу расти счастливым и умным
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
        <div
          v-for="(service, index) in services"
          :key="index"
          v-reveal="{ delay: index * 80 }"
          class="group flex flex-col gap-4 p-4 lg:p-6 rounded-2xl border border-border bg-background hover:border-primary hover:shadow-lg hover:shadow-primary/20 transition-all duration-300 cursor-pointer"
        >
          <img class="w-12" :src="getImageUrl(service.icon)" :alt="service.title" />
          <h3
            class="text-base lg:text-lg font-bold text-foreground group-hover:text-primary transition-colors"
          >
            {{ service.title }}
          </h3>
          <p class="text-sm text-muted-foreground leading-relaxed">
            {{ service.description }}
          </p>
        </div>
      </div>

      <div v-reveal="{ delay: 100 }" class="flex justify-center">
        <app-button :to="Routes.services" variant="secondary" size="md" class="w-full sm:w-auto">
          Все услуги и цены
          <app-icon name="arrow-right" class="w-4 h-4" />
        </app-button>
      </div>
    </div>
  </section>
</template>
