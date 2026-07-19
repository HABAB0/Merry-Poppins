<script setup lang="ts">
import {AppIcon} from "@/shared";
</script>

<template>
  <footer class="bg-foreground text-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10 mb-8 lg:mb-12">
        <div class="flex flex-col gap-4 lg:col-span-2">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-background text-xl font-black">М</div>
            <div class="text-xl font-second font-black">«Мери Поппинс»</div>
          </div>
          <p class="text-sm text-background/60 leading-relaxed max-w-xs">Детский сад с любовью к каждому ребёнку. Создаём безопасное и радостное пространство для роста.</p>
          <div class="flex gap-3">
            <a class="flex items-center justify-center hover:scale-90 transition duration-300" href="/">
              <img class="w-9 h-9" src="@/assets/images/MAX.png" alt="MAX">
            </a>
            <a class="hover:scale-90 transition duration-300" href="/">
              <img src="@/assets/images/VK.png" alt="ВК">
            </a>
            <a class="hover:scale-90 transition duration-300" href="/">
              <img src="@/assets/images/Odnoklassninki.png" alt="Одноклассники">
            </a>
          </div>
        </div>
        <div class="flex flex-col gap-4">
          <h4 class="text-md font-second font-bold text-background">Навигация</h4>
          <div class="flex flex-col gap-2 text-sm text-background/60">
            <router-link  :to="{ name: 'home' }" class="hover:text-primary transition-colors cursor-pointer">Главная</router-link>
            <router-link  :to="{ name: 'services' }" class="hover:text-primary transition-colors cursor-pointer">Услуги</router-link>
            <router-link  :to="{ name: 'news' }" class="hover:text-primary transition-colors cursor-pointer">Новости</router-link>
            <router-link  :to="{ name: 'reviews' }" class="hover:text-primary transition-colors cursor-pointer">Отзывы</router-link>
            <router-link  :to="{ name: 'aboutUs' }" class="hover:text-primary transition-colors cursor-pointer">О нас</router-link>
          </div>
        </div>
        <div class="flex flex-col gap-4">
          <h4 class="text-md font-second font-bold text-background">Контакты</h4>
          <div class="flex flex-col gap-3">
            <div class="flex items-center gap-3 text-sm text-background/60">
              <app-icon name="phone" class="text-primary" />
              <a href="tel:+78049044545" class="hover:text-primary transition-colors">8 904 904 4545</a>
            </div>
            <div class="flex items-center gap-3 text-sm text-background/60">
              <app-icon name="mail" class="text-primary" />
              <a href="mailto:meriPopins@mail.ru" class="hover:text-primary transition-colors">meriPopins@mail.ru</a>
            </div>
            <div class="flex items-center gap-3 text-sm text-background/60">
              <app-icon name="map" class="text-primary" />
              <span>ул. Никитина, 56</span>
            </div>
          </div>
        </div>
      </div>
      <div class="border-t border-background/10 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs text-background/50">&copy; 2024 Детский сад «Мери Поппинс». Все права защищены.</p>
        <p class="text-xs text-background/50">Пн–Пт: 07:00 – 21:00</p>
      </div>
    </div>
  </footer>
</template>
