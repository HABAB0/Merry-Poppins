<script setup lang="ts">
import { useSlots } from 'vue'
import { vMaska } from 'maska/vue'
import { AppIcon, inputVariants, type InputVariants } from '@/shared'

const slots = useSlots()

interface Props {
  size?: InputVariants['size']
  error?: InputVariants['error']
  disabled?: boolean
  modelValue?: string
  type?: 'text' | 'email' | 'password' | 'tel' | 'number'
  placeholder?: string
  mask?: string
  id?: string
  autocomplete?: string
  leadingIcon?: string
}

withDefaults(defineProps<Props>(), {
  type: 'text',
  modelValue: '',
  disabled: false,
  size: 'md',
  error: false,
})

defineEmits<{
  'update:modelValue': [value: string]
}>()
</script>

<template>
  <div class="relative w-full">
    <app-icon
      v-if="leadingIcon"
      :name="leadingIcon"
      :size="18"
      class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted-foreground"
    />
    <input
      :id="id"
      v-maska
      :data-maska="mask"
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :autocomplete="autocomplete"
      :class="
        inputVariants({ size, error, disabled, leading: !!leadingIcon, trailing: !!slots.trailing })
      "
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    >
    <slot name="trailing" />
  </div>
</template>
