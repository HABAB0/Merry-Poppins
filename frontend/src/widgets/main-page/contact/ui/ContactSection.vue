<script setup lang="ts">
import { ApplicationSignupForm } from '@/features/applications'
</script>

<template>
  <div id="form" />
  <section id="contactForm" class="py-16 lg:py-28 bg-muted">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
        <div v-reveal="{ direction: 'left' }" class="flex flex-col gap-4 lg:gap-6">
          <h2
            class="text-3xl sm:text-4xl lg:text-6xl font-second font-black text-foreground leading-tight"
          >
            Хотите увидеть <span class="text-primary">«Мери Поппинс»</span> своими глазами?
          </h2>

          <p class="text-foreground/70 leading-relaxed">
            Приходите на бесплатную экскурсию — покажем группы, расскажем о программах и ответим на
            все вопросы.
          </p>

          <img
            class="rounded-2xl object-cover overflow-hidden shadow-lg border border-border bg-border h-48 sm:h-64 flex items-center justify-center text-muted-foreground"
            src="@/assets/images/kids-on-floor.png"
            alt="фото экскурсии"
          />
        </div>

        <div
          v-reveal="{ direction: 'right', delay: 100 }"
          class="bg-background rounded-3xl border-2 border-border shadow-lg p-6 sm:p-8 lg:p-10 flex flex-col gap-4 lg:gap-6"
        >
          <div class="flex flex-col gap-2">
            <h3 class="text-xl sm:text-2xl font-second font-black text-foreground">
              Оставьте заявку
            </h3>
            <p class="text-sm text-muted-foreground">Мы свяжемся с вами в течение дня</p>
          </div>

          <application-signup-form submit-label="Записаться на экскурсию" />
        </div>
      </div>
    </div>
  </section>
</template>
