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
  <section class="py-28 bg-background-dark">
    <div class="max-w-7xl mx-auto px-8 flex flex-col gap-14">
      <div class="flex flex-col items-center gap-4 text-center">
        <h2 class="text-5xl font-second font-black text-foreground">
          Выберите подходящий <span class="text-secondary">формат</span>
        </h2>
      </div>
      <div class="grid grid-cols-3 gap-6 max-w-5xl mx-auto w-full items-stretch">

        <div
          v-for="(plan, index) in plans"
          :key="index"
          class="relative flex flex-col h-full gap-6 rounded-3xl border-2 p-8 bg-background transition-all duration-300"
          :class="[
            plan.isPopular
              ? 'border-primary shadow-xl shadow-primary/20 scale-105 z-10'
              : 'border-border shadow-sm hover:shadow-md'
          ]"
        >
          <div
            v-if="plan.isPopular"
            class="absolute -top-4 left-1/2 -translate-x-1/2 bg-primary text-background text-xs font-bold px-4 py-1.5 rounded-full whitespace-nowrap"
          >
            Популярный
          </div>

          <div
            class="w-14 h-14 rounded-2xl flex items-center justify-center"
            :class="plan.isPopular ? 'bg-primary text-background' : 'bg-muted text-primary'"
          >
            <img class="w-10" :src="`/src/assets/images/${plan.icon}.png`" :alt="plan.title">
          </div>

          <div class="flex flex-col gap-1">
            <h3 class="font-second text-xl font-black text-foreground">{{ plan.title }}</h3>
            <p class="text-sm text-muted-foreground">{{ plan.time }}</p>
          </div>

          <div class="text-3xl font-black text-foreground font-second">
            {{ plan.price }}<span class="text-base font-medium text-muted-foreground">&#8381;/мес</span>
          </div>

          <div class="flex flex-col gap-3 flex-1">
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
