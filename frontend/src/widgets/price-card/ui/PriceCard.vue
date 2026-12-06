<script setup lang="ts">
import {AppButton, AppIcon, useModal} from "@/shared";

interface Feature {
  text: string
}

defineProps<{
  isPopular?: boolean
  icon: string
  title: string
  time: string
  price: string
  features: Feature[]
}>()

const { openModal } = useModal()

const openSignup = (): void => {
  openModal('application-signup')
}
</script>

<template>
  <article
    class="relative flex flex-col h-full gap-4 lg:gap-6 rounded-3xl border-2 p-6 lg:p-8 bg-background transition-all duration-300"
    :class="[
      isPopular
        ? 'border-primary shadow-xl shadow-primary/20 sm:scale-105 z-10'
        : 'border-border shadow-sm hover:shadow-md'
    ]"
  >
    <div
      v-if="isPopular"
      class="absolute -top-3 sm:-top-4 left-1/2 -translate-x-1/2 bg-primary text-background text-xs font-bold px-3 py-1 sm:px-4 sm:py-1.5 rounded-full whitespace-nowrap"
    >
      Популярный
    </div>

    <div
      class="w-12 h-12 lg:w-14 lg:h-14 p-2 rounded-2xl flex items-center justify-center"
      :class="isPopular ? 'bg-primary text-background' : 'bg-muted text-primary'"
    >
      <app-icon :name="icon" />
    </div>

    <div class="flex flex-col gap-1">
      <h3 class="font-second text-lg lg:text-xl font-black text-foreground">
        {{ title }}
      </h3>
      <p class="text-sm text-muted-foreground">
        {{ time }}
      </p>
    </div>

    <div class="text-2xl lg:text-3xl font-black text-foreground font-second">
      {{ price }}<span class="text-sm lg:text-base font-medium text-muted-foreground">&#8381;/мес</span>
    </div>

    <div class="flex flex-col gap-2 lg:gap-3 flex-1">
      <div
        v-for="(feature, fIndex) in features"
        :key="fIndex"
        class="flex items-center gap-2 text-sm text-foreground"
      >
        <app-icon
          name="pointer-right"
          class="w-3 h-3 text-primary shrink-0"
        />
        <span>{{ feature.text }}</span>
      </div>
    </div>

    <app-button
      :variant="isPopular ? 'primary' : 'outline'"
      size="sm-block"
      @click="openSignup"
    >
      Записаться
    </app-button>
  </article>
</template>
