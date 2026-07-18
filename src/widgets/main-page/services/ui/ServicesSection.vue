<script setup lang="ts">
import {AppButton, AppIcon} from "@/shared";

interface ServiceItem {
  icon: string
  title: string
  description: string
}

const services: ServiceItem[] = [
  {
    icon: 'creativity',
    title: 'Творческие мастерские',
    description: 'Рисование, лепка, аппликация и конструирование — развиваем воображение с первых лет.'
  },
  {
    icon: 'development',
    title: 'Раннее развитие',
    description: 'Авторские программы по подготовке к школе: чтение, счёт, логика и речь.'
  },
  {
    icon: 'music',
    title: 'Музыка и танцы',
    description: 'Музыкальные занятия, хореография и театральные постановки каждую неделю.'
  },
  {
    icon: 'walk',
    title: 'Прогулки на природе',
    description: 'Просторный зелёный двор и ежедневные прогулки в любую погоду.'
  },
  {
    icon: 'healthy',
    title: 'Здоровое питание',
    description: '5-разовое сбалансированное питание, составленное совместно с диетологом.'
  },
  {
    icon: 'games',
    title: 'Развивающие игры',
    description: 'Специально подобранные дидактические игры для каждого возраста.'
  }
]
</script>

<template>
  <section class="py-28 bg-white">

    <div class="max-w-7xl mx-auto px-8 flex flex-col gap-14">

      <div class="flex flex-col items-center gap-4 text-center">
        <h2 class="text-5xl font-black text-gray-900">
          Всё для развития вашего <span class="text-orange-500">ребёнка</span>
        </h2>
        <p class="text-gray-500 max-w-xl">
          Комплексные программы, которые помогают каждому малышу расти счастливым и умным
        </p>
      </div>

      <div class="grid grid-cols-3 gap-6">
        <div
          v-for="(service, index) in services"
          :key="index"
          class="group flex flex-col gap-4 p-6 rounded-2xl border border-gray-200 bg-white hover:border-orange-500 hover:shadow-lg hover:shadow-orange-100 transition-all duration-300 cursor-pointer"
        >
          <img class="w-12" :src="`/src/assets/images/${service.icon}.png`" :alt="service.title">
          <h3 class="text-lg font-bold text-gray-900 group-hover:text-orange-500 transition-colors">
            {{ service.title }}
          </h3>
          <p class="text-sm text-gray-500 leading-relaxed">
            {{ service.description }}
          </p>
        </div>
      </div>

      <div class="flex justify-center">
        <app-button variant="secondary" size="md">
          Все услуги и цены
          <app-icon name="arrow-right" class="w-4 h-4" />
        </app-button>
      </div>

    </div>
  </section>
</template>
