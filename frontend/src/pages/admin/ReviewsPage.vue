<script setup lang="ts">
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { AppButton, AppIcon } from '@/shared'
import { AdminPageHeader } from '@/widgets/admin-shell'
import {
  ReviewFormPanel,
  ReviewsStats,
  ReviewsTable,
  type ReviewAuthor,
  type ReviewSort,
} from '@/features/reviews'

interface ReviewsPageProps extends App.PageProps {
  [key: string]: unknown
  commentaries: App.Models.Commentary[]
  users: ReviewAuthor[]
  filters?: { sort: string }
}

const page = usePage<ReviewsPageProps>()

const commentaries = computed(() => page.props.commentaries)
const users = computed(() => page.props.users)
const sort = computed<ReviewSort>(() =>
  page.props.filters?.sort === 'worst' ? 'worst' : 'best',
)

const createOpen = ref(false)
</script>

<template>
  <div class="flex flex-col gap-6">
    <admin-page-header
      title="Отзывы"
      description="Отзывы публикуются сразу и не требуют модерации"
    >
      <template #actions>
        <app-button
          size="sm"
          @click="createOpen = true"
        >
          <app-icon
            name="plus"
            :size="16"
          />
          Добавить отзыв
        </app-button>
      </template>
    </admin-page-header>

    <reviews-stats :commentaries="commentaries" />

    <review-form-panel
      v-if="createOpen"
      :users="users"
      @close="createOpen = false"
    />

    <reviews-table
      :commentaries="commentaries"
      :initial-sort="sort"
    />
  </div>
</template>
