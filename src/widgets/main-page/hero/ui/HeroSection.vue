<script setup lang="ts">

import {AppButton, AppIcon} from "@/shared";
</script>

<template>
  <section class="relative min-h-screen flex items-center overflow-hidden pt-16 lg:pt-20 bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10">
    <div class="absolute top-[5%] left-[8%] w-12 h-12 sm:w-20 sm:h-20 opacity-60 bg-primary/30 rounded-full" />

    <div class="absolute top-[15%] right-[5%] w-0 h-0 opacity-40 border-l-[20px] border-r-[20px] border-b-[40px] sm:border-l-[30px] sm:border-r-[30px] sm:border-b-[60px] border-l-transparent border-r-transparent border-b-secondary" />

    <div class="absolute top-[40%] left-[3%] w-8 h-8 sm:w-[50px] sm:h-[50px] opacity-30 bg-primary rounded-lg rotate-[20deg]" />

    <div class="absolute top-[60%] right-[8%] w-14 h-14 sm:w-[90px] sm:h-[90px] opacity-50 bg-primary/30 rounded-full" />

    <div class="absolute left-[12%] bottom-[20%] w-8 h-8 sm:w-10 sm:h-10 opacity-30 bg-secondary rounded-full" />
    <div class="absolute inset-0 background" />

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12 lg:py-20">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
        <div class="flex flex-col gap-4 lg:gap-6">
          <div class="flex items-center mr-auto justify-start gap-2 bg-primary/10 text-primary px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-semibold">
            <img class="max-w-6 sm:max-w-8" src="@/assets/images/medal-star.png" alt="медаль">
            Добро пожаловать в нашу семью
          </div>
          <h1 class="flex flex-col text-4xl sm:text-5xl lg:text-7xl font-second font-black text-foreground leading-tight">
            Детский сад<br>
            <span class="text-primary">«Мери</span>
            <span class="text-secondary">Поппинс»</span>
          </h1>
          <p class="text-base sm:text-lg text-foreground/70 leading-relaxed max-w-lg">
            Место, где каждый ребёнок раскрывает свой потенциал. Тёплая атмосфера, опытные педагоги и разнообразные программы развития.
          </p>
          <div class="flex flex-col sm:flex-row gap-3 lg:gap-4">
            <app-button variant="primary" size="md" class="w-full sm:w-auto">
              Записаться на экскурсию
              <app-icon class="w-10" name="arrow-right"/>
            </app-button>
            <app-button variant="secondary" size="md" class="w-full sm:w-auto">
              Наши услуги
            </app-button>
          </div>
          <div class="grid grid-cols-3 w-full gap-2 sm:gap-4 text-center text-xs text-muted-foreground font-black">
            <p class="statistics">
              <span class="text-xl sm:text-2xl text-primary">15+</span>
              лет работы
            </p>
            <p class="statistics">
              <span class="text-xl sm:text-2xl text-primary">200+</span>
              выпускников
            </p>
            <p class="statistics">
              <span class="text-xl sm:text-2xl text-primary">98%</span>
              довольных семей
            </p>
          </div>
        </div>
        <div class="relative rounded-2xl lg:rounded-3xl shadow-2xl border-4 border-background">
          <p class="absolute flex flex-col -top-3 -right-3 sm:-top-6 sm:-right-6 rounded-xl sm:rounded-2xl shadow-xl p-3 sm:p-4 bg-primary items-start text-background">
            <span class="text-lg sm:text-2xl font-black font-second">от 11000&#8381</span>
            <span class="text-xs opacity-80">в месяц</span>
          </p>
          <div class="absolute -bottom-3 -left-3 sm:-bottom-6 sm:-left-6 bg-background rounded-xl sm:rounded-2xl shadow-xl p-3 sm:p-4 flex items-center gap-2 sm:gap-3 border border-primary/10">
            <img class="w-10 h-10 sm:w-12 sm:h-12 bg-primary/10 rounded-xl flex items-center justify-center" src="@/assets/images/cup.png" alt="кубок">
            <p class="flex flex-col items-center text-xs text-muted-foreground">
              <span class="text-xs sm:text-sm font-bold text-foreground">Лучший сад 2024</span>
              по отзывам родителей
            </p>
          </div>
          <img class="w-full h-64 sm:h-80 lg:h-full rounded-2xl lg:rounded-3xl object-cover" src="@/assets/images/kids-in-kindergarten.png" alt="дети в саду Мерри Поппинс">
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped lang="scss">
.statistics {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
</style>
