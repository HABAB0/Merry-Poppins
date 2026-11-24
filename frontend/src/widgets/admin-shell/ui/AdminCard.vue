<script setup lang="ts">
interface Props {
  title?: string
  description?: string
  padded?: boolean
}

withDefaults(defineProps<Props>(), {
  title: '',
  description: '',
  padded: true,
})
</script>

<template>
  <section class="overflow-hidden rounded-2xl border border-border bg-background shadow-sm">
    <header
      v-if="title || $slots.actions"
      class="flex flex-col gap-3 border-b border-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
    >
      <div class="flex flex-col gap-0.5">
        <h2
          v-if="title"
          class="font-second text-base font-black text-foreground"
        >
          {{ title }}
        </h2>
        <p
          v-if="description"
          class="text-xs text-muted-foreground"
        >
          {{ description }}
        </p>
      </div>

      <div
        v-if="$slots.actions"
        class="flex flex-wrap items-center gap-2"
      >
        <slot name="actions" />
      </div>
    </header>

    <div :class="padded ? 'p-5' : ''">
      <slot />
    </div>
  </section>
</template>
