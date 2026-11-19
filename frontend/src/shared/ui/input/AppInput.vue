<script setup lang="ts">
import { useSlots } from 'vue'
import { vMaska } from 'maska/vue'
import { AppIcon, inputVariants, type InputVariants } from '@/shared'

const slots = useSlots()

interface Props {
  size?: InputVariants['size']
  error?: string | boolean
  disabled?: boolean
  modelValue?: string
  type?: 'text' | 'email' | 'password' | 'tel' | 'number'
  placeholder?: string
  mask?: string
  id?: string
  autocomplete?: string
  leadingIcon?: string
  required?: boolean
}

withDefaults(defineProps<Props>(), {
  type: 'text',
  modelValue: '',
  disabled: false,
  size: 'md',
  error: false,
  required: false,
  error: undefined,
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
      :required="required"
      :error="error"
      :class="[
        error ? 'border-destructive focus:border-destructive focus:ring-destructive/20' : '',

        inputVariants({
          size,
          disabled,
          leading: !!leadingIcon,
          trailing: !!slots.trailing,
        }),
      ]"
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />
    <slot name="trailing" />
  </div>
  <transition
    name="errorShow"
    class="text-primary-orange pl-5 text-xs transition duration-500 pb-2"
  >
    <p class="text-destructive" v-if="error">
      {{ error }}
    </p>
  </transition>
</template>

<style lang="scss" scoped>
.errorShow-enter-active {
  max-height: 15px;
  transition: 0.2s ease-in-out;
  transform: translateY(15px);
}
.errorShow-enter-from {
  max-height: 0;
  padding-bottom: 0;
  opacity: 0;
  transform: translateY(10px);
}
.errorShow-leave-active {
  max-height: 15px;
  padding-bottom: 8px;
  transition: 0.5s ease-in-out;
}
.errorShow-leave-to {
  max-height: 0;
  padding-bottom: 0;
  opacity: 0;
  transform: translateY(10px);
  transition: 0.3s;
}
</style>
