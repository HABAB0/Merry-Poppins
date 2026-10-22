<script setup lang="ts">
import { computed, defineAsyncComponent, type Component } from 'vue'

interface Props {
  name: string
  size?: string | number
}

const props = defineProps<Props>()

const iconComponent = computed<Component>(() => {
  return defineAsyncComponent(() => import(`@/assets/icons/${props.name}.svg`))
})
</script>

<template>
  <component
    :is="iconComponent"
    class="inline-block shrink-0"
    :style="{ width: `${props.size}px`, height: `${props.size}px` }"
  />
</template>
