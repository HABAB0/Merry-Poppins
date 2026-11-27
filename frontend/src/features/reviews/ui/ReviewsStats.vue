<script setup lang="ts">
import { computed } from 'vue'
import type { Commentary } from '@/shared'
import { AdminStatCard } from '@/widgets/admin-dashboard'
import { buildReviewStats } from '../model/stats'

const props = defineProps<{ commentaries: Commentary[] }>()

const stats = computed(() => buildReviewStats(props.commentaries))
</script>

<template>
  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <admin-stat-card
      v-for="stat in stats"
      :key="stat.label"
      :stat="stat"
    />
  </div>
</template>
