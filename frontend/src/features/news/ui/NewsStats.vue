<script setup lang="ts">
import { computed } from 'vue'
import type { News } from '@/shared'
import { AdminStatCard } from '@/widgets/admin-dashboard'
import { buildNewsStats } from '../model/stats'

const props = defineProps<{ news: News[] }>()

const stats = computed(() => buildNewsStats(props.news))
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
