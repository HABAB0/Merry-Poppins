<script setup lang="ts">
import { AppButton, AppIcon, AppModal, useModal } from '@/shared'
import ApplicationSignupForm from './ApplicationSignupForm.vue'

const { closeModal } = useModal()

const close = (): void => {
  closeModal()
}
</script>

<template>
  <app-modal name="application-signup">
    <div
      class="max-h-[88vh] w-[min(92vw,560px)] overflow-y-auto rounded-3xl border border-border bg-background p-6 shadow-2xl sm:p-8"
    >
      <div class="mb-5 flex items-start justify-between gap-4">
        <div class="flex flex-col gap-1">
          <h2 class="font-second text-2xl font-black text-foreground">
            Оставьте заявку
          </h2>
          <p class="text-sm text-muted-foreground">
            Мы свяжемся с вами в течение дня
          </p>
        </div>
        <app-button
          variant="ghost"
          size="icon-sm"
          aria-label="Закрыть форму заявки"
          @click="close"
        >
          <app-icon
            name="x"
            :size="18"
          />
        </app-button>
      </div>

      <application-signup-form submit-label="Отправить заявку" />
    </div>
  </app-modal>
</template>
