<script setup lang="ts">
import {AppButton, AppIcon} from "@/shared";

interface PricingFeature {
  text: string
}

interface PricingPlan {
  title: string
  time: string
  price: string
  icon: string
  isPopular?: boolean
  buttonVariant: 'primary' | 'outline'
  features: PricingFeature[]
}

const plans: PricingPlan[] = [
  {
    title: 'Полдня',
    time: '07:00 – 13:00',
    price: '7 000',
    icon: 'sun',
    buttonVariant: 'outline',
    features: [
      { text: 'Завтрак и обед' },
      { text: '2 занятия' },
      { text: 'Прогулка' }
    ]
  },
  {
    title: 'Полный день',
    time: '07:00 – 19:00',
    price: '11 000',
    icon: 'clock',
    isPopular: true,
    buttonVariant: 'primary',
    features: [
      { text: '5-разовое питание' },
      { text: 'Все занятия' },
      { text: 'Прогулки' },
      { text: 'Кружки включены' }
    ]
  },
  {
    title: 'Продлёнка',
    time: '19:00 – 21:00',
    price: '+ 2 000',
    icon: 'moon',
    buttonVariant: 'outline',
    features: [
      { text: 'Ужин' },
      { text: 'Тихий час' },
      { text: 'Досуг' }
    ]
  }
]
</script>

<template>
  <section class="py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-8 flex flex-col gap-14">
      <div class="flex flex-col items-center gap-4 text-center">
        <div class="inline-flex items-center gap-2 bg-orange-50 text-orange-600 px-4 py-2 rounded-full text-sm font-semibold">
        </div>
        <h2 class="text-5xl font-black text-gray-900">
          Выберите подходящий <span class="text-blue-600">формат</span>
        </h2>
      </div>
      <div class="grid grid-cols-3 gap-6 max-w-5xl mx-auto w-full items-stretch">

        <div
          v-for="(plan, index) in plans"
          :key="index"
          class="relative flex flex-col h-full gap-6 rounded-3xl border-2 p-8 bg-white transition-all duration-300"
          :class="[
            plan.isPopular
              ? 'border-orange-500 shadow-xl shadow-orange-100 scale-105 z-10'
              : 'border-gray-200 shadow-sm hover:shadow-md'
          ]"
        >
          <div
            v-if="plan.isPopular"
            class="absolute -top-4 left-1/2 -translate-x-1/2 bg-orange-500 text-white text-xs font-bold px-4 py-1.5 rounded-full whitespace-nowrap"
          >
            Популярный
          </div>

          <div
            class="w-14 h-14 rounded-2xl flex items-center justify-center"
            :class="plan.isPopular ? 'bg-orange-500 text-white' : 'bg-gray-100 text-orange-500'"
          >
            <img class="w-10" :src="`/src/assets/images/${plan.icon}.png`" :alt="plan.title">
          </div>

          <div class="flex flex-col gap-1">
            <h3 class="font-second text-xl font-black text-gray-900">{{ plan.title }}</h3>
            <p class="text-sm text-gray-500">{{ plan.time }}</p>
          </div>

          <div class="text-3xl font-black text-gray-900 font-second">
            {{ plan.price }}<span class="text-base font-medium text-gray-500">&#8381;/мес</span>
          </div>

          <div class="flex flex-col gap-3 flex-1">
            <div
              v-for="(feature, fIndex) in plan.features"
              :key="fIndex"
              class="flex items-center gap-2 text-sm text-gray-900"
            >
              <app-icon name="pointer-right" class="w-3 h-3 text-orange-500 shrink-0" />
              <span>{{ feature.text }}</span>
            </div>
          </div>

          <app-button
            :variant="plan.buttonVariant"
            size="sm-block"
          >
            Записаться
          </app-button>

        </div>
      </div>
    </div>
  </section>
</template>
