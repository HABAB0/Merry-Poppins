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
  <section class="py-16 lg:py-28 bg-background-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-14">
      <div class="flex flex-col items-center gap-3 lg:gap-4 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground">
          Выберите подходящий <span class="text-secondary">формат</span>
        </h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 max-w-5xl mx-auto w-full items-stretch">

        <div
          v-for="(plan, index) in plans"
          :key="index"
          class="relative flex flex-col h-full gap-4 lg:gap-6 rounded-3xl border-2 p-6 lg:p-8 bg-background transition-all duration-300"
          :class="[
            plan.isPopular
              ? 'border-primary shadow-xl shadow-primary/20 sm:scale-105 z-10'
              : 'border-border shadow-sm hover:shadow-md'
          ]"
        >
          <div
            v-if="plan.isPopular"
            class="absolute -top-3 sm:-top-4 left-1/2 -translate-x-1/2 bg-primary text-background text-xs font-bold px-3 py-1 sm:px-4 sm:py-1.5 rounded-full whitespace-nowrap"
          >
            Популярный
          </div>

          <div
            class="w-12 h-12 lg:w-14 lg:h-14 rounded-2xl flex items-center justify-center"
            :class="plan.isPopular ? 'bg-primary text-background' : 'bg-muted text-primary'"
          >
            <img class="w-8 lg:w-10" :src="`/src/assets/images/${plan.icon}.png`" :alt="plan.title">
          </div>

          <div class="flex flex-col gap-1">
            <h3 class="font-second text-lg lg:text-xl font-black text-foreground">{{ plan.title }}</h3>
            <p class="text-sm text-muted-foreground">{{ plan.time }}</p>
          </div>

          <div class="text-2xl lg:text-3xl font-black text-foreground font-second">
            {{ plan.price }}<span class="text-sm lg:text-base font-medium text-muted-foreground">&#8381;/мес</span>
          </div>

          <div class="flex flex-col gap-2 lg:gap-3 flex-1">
            <div
              v-for="(feature, fIndex) in plan.features"
              :key="fIndex"
              class="flex items-center gap-2 text-sm text-foreground"
            >
              <app-icon name="pointer-right" class="w-3 h-3 text-primary shrink-0" />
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
