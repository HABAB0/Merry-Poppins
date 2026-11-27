<script setup lang="ts">
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import {
  AppButton,
  AppIcon,
  inputVariants,
  useModal,
  type Commentary,
} from '@/shared'
import { AdminRoutes } from '@/shared/lib'
import { AdminCard } from '@/widgets/admin-shell'
import { authorName, formatDate, reviewText } from '../model/format'
import type { ReviewSort } from '../model/types'
import DeleteReviewModal from './DeleteReviewModal.vue'
import ReviewModal from './ReviewModal.vue'

interface Props {
  commentaries: Commentary[]
  initialSort?: ReviewSort
}

const props = withDefaults(defineProps<Props>(), {
  initialSort: 'best',
})

const sort = ref<ReviewSort>(props.initialSort)
const pageError = ref('')
const selected = ref<Commentary | null>(null)
const reviewToDelete = ref<Commentary | null>(null)

const { openModal } = useModal()

watch(
  () => props.initialSort,
  (value) => {
    sort.value = value
  },
)

watch(sort, (value) => {
  pageError.value = ''

  router.get(
    AdminRoutes.reviews,
    { sort: value },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
      only: ['commentaries', 'filters'],
    },
  )
})

const requestView = (commentary: Commentary): void => {
  selected.value = commentary
  openModal('show-review')
}

const deleteSelected = (): void => {
  const commentary = selected.value
  if (!commentary) return

  selected.value = null
  reviewToDelete.value = commentary
  openModal('delete-review')
}

const requestDelete = (commentary: Commentary): void => {
  reviewToDelete.value = commentary
  openModal('delete-review')
}

const confirmDelete = (): void => {
  const commentary = reviewToDelete.value
  if (!commentary) return

  pageError.value = ''

  router.delete(`${AdminRoutes.reviews}/${commentary.id}`, {
    preserveScroll: true,
    onError: () => {
      pageError.value = 'Не удалось удалить отзыв.'
    },
  })

  reviewToDelete.value = null
}
</script>

<template>
  <admin-card
    title="Отзывы родителей"
    description="Сортировка по оценке, управление отзывами"
    :padded="false"
  >
    <template #actions>
      <div class="w-full sm:w-[220px]">
        <select
          v-model="sort"
          :class="inputVariants({ size: 'sm' })"
          aria-label="Сортировка отзывов"
        >
          <option value="best">
            Сначала лучшие
          </option>
          <option value="worst">
            Сначала худшие
          </option>
        </select>
      </div>
    </template>

    <p
      v-if="pageError"
      class="mx-5 mt-4 rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
    >
      {{ pageError }}
    </p>

    <div class="grid gap-4 p-5 lg:grid-cols-2">
      <article
        v-for="commentary in commentaries"
        :key="commentary.id"
        class="flex flex-col gap-3 rounded-2xl border border-border bg-background p-4"
      >
        <div class="flex min-w-0 flex-wrap items-start justify-between gap-3">
          <div class="min-w-0">
            <p class="truncate text-sm font-bold text-foreground">
              {{ authorName(commentary.user) }}
            </p>
            <p class="text-xs text-muted-foreground">
              {{ formatDate(commentary.created_at) }}
            </p>
          </div>

          <div class="flex items-center gap-1">
            <app-icon
              v-for="star in 5"
              :key="star"
              name="star"
              :size="15"
              :class="star <= commentary.rating ? 'fill-accent text-accent' : 'text-muted-foreground/30'"
            />
          </div>
        </div>

        <p class="text-sm leading-relaxed text-muted-foreground">
          {{ reviewText(commentary) }}
        </p>

        <div class="flex flex-wrap items-center gap-1">
          <app-button
            variant="ghost"
            size="icon-sm"
            aria-label="Просмотр"
            @click="requestView(commentary)"
          >
            <app-icon
              name="eye"
              :size="16"
            />
          </app-button>
          <app-button
            variant="ghost"
            size="icon-sm"
            aria-label="Удалить"
            @click="requestDelete(commentary)"
          >
            <app-icon
              name="trash-2"
              :size="16"
            />
          </app-button>
        </div>
      </article>

      <p
        v-if="!commentaries.length"
        class="text-sm text-muted-foreground"
      >
        Отзывов пока нет
      </p>
    </div>

    <div class="border-t border-border px-5 py-3">
      <p class="text-xs text-muted-foreground">
        Показано {{ commentaries.length }} отзывов
      </p>
    </div>
  </admin-card>

  <review-modal
    v-if="selected"
    :commentary="selected"
    @close="selected = null"
    @delete="deleteSelected"
  />

  <delete-review-modal
    v-if="reviewToDelete"
    :commentary="reviewToDelete"
    @confirm="confirmDelete"
    @cancel="reviewToDelete = null"
  />
</template>
