<script setup lang="ts">
import {PriceCard} from "@/widgets/price-card";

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
      <div
        v-reveal
        class="flex flex-col items-center gap-3 lg:gap-4 text-center"
      >
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-second font-black text-foreground">
          Выберите подходящий <span class="text-secondary">формат</span>
        </h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 max-w-5xl mx-auto w-full items-stretch">
        <div
          v-for="(plan, index) in plans"
          :key="index"
          v-reveal="{ delay: index * 100 }"
        >
          <PriceCard
            :title="plan.title"
            :icon="plan.icon"
            :time="plan.time"
            :price="plan.price"
            :is-popular="plan.isPopular"
            :features="plan.features"
          />
        </div>
      </div>
    </div>
  </section>
</template>
