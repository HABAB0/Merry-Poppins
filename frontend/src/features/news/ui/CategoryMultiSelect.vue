<script setup lang="ts">
import { computed, ref } from 'vue'
import { onClickOutside } from '@vueuse/core'
import {
  AppIcon,
  inputVariants,
  type Category,
} from '@/shared'

interface Props {
  categories: Category[]
  modelValue: number[]
  id?: string
  error?: string | boolean
}

const props = withDefaults(defineProps<Props>(), {
  id: 'news-categories',
  error: false,
})

const emit = defineEmits<{
  'update:modelValue': [value: number[]]
}>()

const root = ref<HTMLElement | null>(null)
const open = ref(false)

const selectedNames = computed(() =>
  props.categories
    .filter((category) => props.modelValue.includes(category.id))
    .map((category) => category.name),
)

const label = computed(() =>
  selectedNames.value.length
    ? selectedNames.value.join(', ')
    : 'Категории не выбраны',
)

const toggle = (id: number): void => {
  const ids = props.modelValue.includes(id)
    ? props.modelValue.filter((value) => value !== id)
    : [...props.modelValue, id]

  emit('update:modelValue', ids)
}

const clear = (): void => {
  emit('update:modelValue', [])
}

onClickOutside(root, () => {
  open.value = false
})
</script>

<template>
  <div
    ref="root"
    class="relative"
    @keydown.esc="open = false"
  >
    <button
      :id="id"
      type="button"
      :aria-expanded="open"
      :class="[
        inputVariants({ size: 'sm', error: !!error }),
        'flex w-full items-center justify-between gap-3 text-left font-normal',
      ]"
      @click="open = !open"
    >
      <span
        class="truncate"
        :class="modelValue.length ? 'text-foreground' : 'text-muted-foreground'"
      >
        {{ label }}
      </span>
      <app-icon
        name="chevron-right"
        :size="16"
        :class="[
          'shrink-0 transition-transform',
          open ? 'rotate-90' : '',
        ]"
      />
    </button>

    <div
      v-if="open"
      class="absolute left-0 right-0 top-full z-30 mt-2 max-h-64 overflow-y-auto rounded-xl border-2 border-border bg-background p-2 shadow-lg"
    >
      <div class="mb-1 flex items-center justify-between px-2 py-1">
        <span class="text-[11px] uppercase tracking-wider text-muted-foreground">
          Категории
        </span>
        <button
          v-if="modelValue.length"
          type="button"
          class="text-[11px] font-semibold text-primary hover:underline"
          @click="clear"
        >
          Снять все
        </button>
      </div>

      <label
        v-for="category in categories"
        :key="category.id"
        class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-sm text-foreground hover:bg-muted"
      >
        <input
          type="checkbox"
          class="h-4 w-4 shrink-0 accent-primary"
          :checked="modelValue.includes(category.id)"
          @change="toggle(category.id)"
        >
        <span>{{ category.name }}</span>
        <app-icon
          v-if="modelValue.includes(category.id)"
          name="check"
          :size="14"
          class="ml-auto text-primary"
        />
      </label>

      <p
        v-if="!categories.length"
        class="px-2 py-3 text-xs text-muted-foreground"
      >
        Категории не добавлены
      </p>
    </div>
  </div>
</template>
