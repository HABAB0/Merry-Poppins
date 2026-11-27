<script setup lang="ts">
import { computed } from 'vue'
import type { Kid } from '@/shared'
import { AdminStatCard } from '@/widgets/admin-dashboard'
import { buildKidStats } from '../model/stats'

const props = defineProps<{ kids: Kid[] }>()

const stats = computed(() => buildKidStats(props.kids))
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
