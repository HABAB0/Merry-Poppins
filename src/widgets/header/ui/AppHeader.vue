<script setup lang="ts">
import { AppButton } from '@/shared/ui'
import {AppIcon} from "@/shared";
import {computed, } from "vue";
import {useWindowScroll} from "@vueuse/core";

const { y } = useWindowScroll()
const isPageOnTop = computed(() => y.value === 0)

</script>

<template>
  <header
    class="flex items-center justify-around fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent"
    :class="!isPageOnTop ? 'transition-all duration-300 bg-white-80 shadow-md backdrop-blur-sm' : ''"
  >
    <div class="flex items-center">
      <a href="/" class="flex w-35">
        <img src="@/assets/images/logo.png" alt="логотип">
      </a>
      <a href="/" class="flex flex-col items-center font-semibold text-muted-foreground opacity-70 text-xl">
        <span class="text-2xl font-second font-extrabold text-primary leading-tight">Мери Поппинс</span>
        детский сад
      </a>
    </div>
    <nav class="flex text-xl font-semibold text-foreground-70 gap-6">
      <a class="text-gray-700 hover:text-orange-500" href="/">Главная</a>
      <a class="text-gray-700 hover:text-orange-500" href="/">Услуги</a>
      <a class="text-gray-700 hover:text-orange-500" href="/">Новости</a>
      <a class="text-gray-700 hover:text-orange-500" href="/">Отзывы</a>
      <a class="text-gray-700 hover:text-orange-500" href="/">О нас</a>
    </nav>
    <app-button  class="flex" variant="primary" size="sm">
      Записаться
      <app-icon class="w-10" name="arrow-right"/>
    </app-button>
  </header>
</template>
