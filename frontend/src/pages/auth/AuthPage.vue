<script setup lang="ts">
import { LoginForm } from '@/features/auth'
import {BackgroundShapes} from "@/widgets/background-shapes";

</script>

<template>
  <section
    class="relative flex min-h-screen items-center overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10 pt-16 lg:pt-20"
  >
    <background-shapes />
    <div
      class="mx-auto grid w-full max-w-6xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20 lg:px-8 lg:py-20"
    >
      <div
        v-reveal
        class="hidden lg:block"
      >
        <p class="mt-6 font-second text-5xl font-black leading-[1.08] text-foreground xl:text-6xl">
          Всё важное о ребёнке <span class="text-primary">всегда рядом</span>
        </p>

        <p class="mt-6 max-w-md text-lg leading-relaxed text-muted-foreground">
          Расписание, сообщения воспитателей, фотографии и оплата — в одном спокойном и удобном
          месте.
        </p>
      </div>

      <div v-reveal="{ direction: 'right', delay: 100 }">
        <LoginForm />
      </div>
    </div>
  </section>
</template>
