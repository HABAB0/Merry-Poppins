<script setup lang="ts">
import {AppIcon} from "@/shared";
</script>

<template>
  <footer class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-8 py-16">
      <div class="grid grid-cols-4 gap-10 mb-12">
        <div class="flex flex-col gap-4 col-span-2">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white text-xl font-black">М</div>
            <div class="text-lg font-black">«Мери Поппинс»</div>
          </div>
          <p class="text-sm text-gray-400 leading-relaxed max-w-xs">Детский сад с любовью к каждому ребёнку. Создаём безопасное и радостное пространство для роста.</p>
          <div class="flex gap-3">
            <a class="flex items-center justify-center hover:scale-90 transition duration-300" href="/">
              <img class="w-9 h-9" src="@/assets/images/MAX-64x64.png" alt="MAX">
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
          <h4 class="text-sm font-bold text-white">Навигация</h4>
          <div class="flex flex-col gap-2 text-sm text-gray-400">
            <a class="hover:text-orange-500 transition-colors cursor-pointer">Главная</a>
            <a class="hover:text-orange-500 transition-colors cursor-pointer">Услуги</a>
            <a class="hover:text-orange-500 transition-colors cursor-pointer">Новости</a>
            <a class="hover:text-orange-500 transition-colors cursor-pointer">Отзывы</a>
            <a class="hover:text-orange-500 transition-colors cursor-pointer">О нас</a>
          </div>
        </div>
        <div class="flex flex-col gap-4">
          <h4 class="text-sm font-bold text-white">Контакты</h4>
          <div class="flex flex-col gap-3">
            <div class="flex items-center gap-3 text-sm text-gray-400">
              <app-icon name="phone" class="text-orange-500" />
              <a href="tel:+78049044545" class="hover:text-orange-500 transition-colors">8 904 904 4545</a>
            </div>
            <div class="flex items-center gap-3 text-sm text-gray-400">
              <app-icon name="mail" class="text-orange-500" />
              <a href="mailto:meriPopins@mail.ru" class="hover:text-orange-500 transition-colors">meriPopins@mail.ru</a>
            </div>
            <div class="flex items-center gap-3 text-sm text-gray-400">
              <app-icon name="map" class="text-orange-500" />
              <span>ул. Никитина, 56</span>
            </div>
          </div>
        </div>
      </div>
      <div class="border-t border-white/10 pt-8 flex items-center justify-between gap-4">
        <p class="text-xs text-gray-500">&copy; 2024 Детский сад «Мери Поппинс». Все права защищены.</p>
        <p class="text-xs text-gray-500">Пн–Пт: 07:00 – 21:00</p>
      </div>
    </div>
  </footer>
</template>
