<script setup lang="ts">

import {BackgroundShapes} from "@/widgets/background-shapes";
</script>

<template>
  <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-primary/10 via-accent/10 to-secondary/10">
    <background-shapes />

    <div v-reveal class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-second font-black text-foreground mb-6">
        Стоимость <span class="text-primary">посещения</span>
      </h1>
      <p class="text-lg text-muted-foreground max-w-2xl mx-auto">
        Прозрачные цены без скрытых платежей. Выберите формат, который подходит вашей семье.
      </p>
    </div>
  </section>
</template>

<style scoped lang="scss">

</style>
