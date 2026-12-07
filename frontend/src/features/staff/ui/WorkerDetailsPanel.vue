<script setup lang="ts">
import type { Worker } from '@/shared'
import { formatDate, fullName, statusLabel } from '../model/format'
import WorkerPanel from './WorkerPanel.vue'

defineProps<{ worker: Worker }>()

const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <worker-panel
    title="Сотрудник"
    description="Данные сотрудника из базы"
    @close="emit('close')"
  >
    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <p class="text-xs text-muted-foreground">ФИО</p>
        <p class="font-semibold text-foreground">{{ fullName(worker) }}</p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">Должность</p>
        <p class="font-semibold text-foreground">{{ worker.post }}</p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">Стаж</p>
        <p class="font-semibold text-foreground">{{ worker.experience }} лет</p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">Статус</p>
        <p class="font-semibold text-foreground">{{ statusLabel(worker.status) }}</p>
      </div>
      <div class="sm:col-span-2">
        <p class="text-xs text-muted-foreground">Сертификаты</p>
        <p class="font-semibold text-foreground whitespace-pre-line">{{ worker.certificates || '—' }}</p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">Добавлен</p>
        <p class="font-semibold text-foreground">{{ formatDate(worker.created_at) }}</p>
      </div>
      <div>
        <p class="text-xs text-muted-foreground">ID</p>
        <p class="break-all font-semibold text-foreground">{{ worker.id }}</p>
      </div>
    </div>
  </worker-panel>
</template>
