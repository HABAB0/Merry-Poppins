<script setup lang="ts">
import { buttonVariants, type ButtonVariants } from '@/shared'
import { Link } from '@inertiajs/vue3'

interface Props {
  variant?: ButtonVariants['variant']
  size?: ButtonVariants['size']
  fullWidth?: boolean
  type?: 'button' | 'submit' | 'reset'
  disabled?: boolean
  to?: string
}

withDefaults(defineProps<Props>(), {
  type: 'button',
  disabled: false,
  variant: 'primary',
  size: 'md',
  to: '',
})
</script>

<template>
  <Link
    v-if="to"
    :href="to"
    :type="type"
    :disabled="disabled"
    :class="buttonVariants({ variant, size, fullWidth })"
  >
    <slot />
  </Link>
  <button
    v-else
    :type="type"
    :disabled="disabled"
    :class="buttonVariants({ variant, size, fullWidth })"
  >
    <slot />
  </button>
</template>
