<script setup lang="ts">
import { dashboardStats } from '../model/data'
import AdminStatCard from './AdminStatCard.vue'
</script>

<template>
  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <admin-stat-card
      v-for="stat in dashboardStats"
      :key="stat.label"
      :stat="stat"
    />
  </div>
</template>
