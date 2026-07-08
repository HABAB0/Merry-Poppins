<script setup lang="ts">
import { AppButton } from '@/shared/ui'
import {AppIcon} from "@/shared";

</script>

<template>
  <header class="flex items-center justify-around fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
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
      <a href="/">Главная</a>
      <a href="/">Услуги</a>
      <a href="/">Новости</a>
      <a href="/">Отзывы</a>
      <a href="/">О нас</a>
    </nav>
    <app-button class="flex" variant="primary" size="sm">
      Записаться
      <app-icon class="w-10" name="arrow-right"/>
    </app-button>
  </header>
</template>
