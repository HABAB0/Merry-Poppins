<script setup lang="ts">
import { badgeVariants, type BadgeVariants } from '@/shared'

interface Props {
  variant?: BadgeVariants['variant']
}

withDefaults(defineProps<Props>(), {
  variant: 'neutral',
})
</script>

<template>
  <span :class="badgeVariants({ variant })">
    <slot />
  </span>
</template>
