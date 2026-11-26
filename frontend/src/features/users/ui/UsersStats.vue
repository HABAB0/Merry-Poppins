<script setup lang="ts">
import { computed } from 'vue'
import type { User } from '@/shared'
import { AdminStatCard } from '@/widgets/admin-dashboard'
import { buildUserStats } from '../model/stats'

const props = defineProps<{ users: User[] }>()

const stats = computed(() => buildUserStats(props.users))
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
