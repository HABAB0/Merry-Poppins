<script setup lang="ts" xmlns="http://www.w3.org/1999/html">
import {AppButton, AppIcon} from "@/shared";
</script>

<template>
  <div class="relative bg-background">
    <section class="absolute background z-20 w-full h-full">
    </section>
    <section class="relative max-w-7xl mx-auto w-full py-10">
        <div class="grid grid-cols-2 pt-30">
          <div class="flex flex-col gap-8 items-start">
            <div class="flex gap-2 items-center bg-primary/10 px-4 py-2 rounded-full text-primary text-sm font-semibold">
              <img class="w-8" src="@/assets/images/medal-star.png" alt="звезда">
              <p>Добро пожаловать в нашу семью</p>
            </div>
            <div class="flex flex-col gap font-black text-7xl font-second gap-6">
              <p>Детский сад</p>
              <p class="text-primary">«Мери</p>
              <p class="text-secondary">Поппинс»</p>
            </div>
            <p class="text-lg text-muted-foreground leading-relaxed max-w-lg">Место, где каждый ребёнок раскрывает свой потенциал. Тёплая атмосфера, опытные педагоги и разнообразные программы развития.</p>
            <div class="flex gap-10">
              <app-button>
                Записаться на экскурсию
                <app-icon class="w-10" name="arrow-right"/>
              </app-button>
              <app-button variant="secondary">
                Наши услуги
              </app-button>
            </div>
            <div class="grid grid-cols-3 w-full gap-4 text-center text-xs text-muted-foreground font-black">
              <p class="statistics">
                <span class="text-2xl text-primary">15+</span>
                лет работы
              </p>
              <p class="statistics">
                <span class="text-2xl text-primary">200+</span>
                выпускников
              </p>
              <p class="statistics">
                <span class="text-2xl text-primary">98%</span>
                довольных семей
              </p>
            </div>
          </div>
          <div class="relative rounded-3xl  shadow-2xl border-4 border-white">
            <p class="absolute -top-6 -right-6 bg-white rounded-2xl shadow-xl p-4 flex items-center gap-3 border border-border">
              <span>от 11000&#8381</span>
              в месяц
            </p>
            <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-xl p-4 flex items-center gap-3 border border-border">
              <img class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center" src="@/assets/images/cup.png" alt="кубок">
              <p class="text-xs text-muted-foreground">
                <span class="text-sm font-bold text-foreground">Лучший сад 2024</span>
                по отзывам родителей
              </p>
            </div>
            <img class="w-full h-full rounded-3xl object-cover" src="@/assets/images/kids-in-kindergarten.png" alt="дети в саду Мерри Поппинс">
          </div>
        </div>
    </section>
  </div>
</template>
<style scoped lang="scss">
.statistics {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
</style>
