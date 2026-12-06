<script setup lang="ts">
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import type { PaginationLink } from '@/shared/api/types'

interface Props {
  links: PaginationLink[]
  preserveScroll?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  preserveScroll: true,
})

const prevLink = computed(() => props.links?.[0] ?? null)
const nextLink = computed(() => props.links?.[props.links.length - 1] ?? null)
const pageLinks = computed(() => (props.links ?? []).slice(1, -1))
const hasPages = computed(() => (props.links?.length ?? 0) > 3)
</script>

<template>
  <nav
    v-if="hasPages"
    class="flex flex-wrap items-center justify-center gap-2"
    aria-label="Пагинация"
  >
    <Link
      v-if="prevLink?.url"
      :href="prevLink.url"
      :preserve-scroll="preserveScroll"
      :preserve-state="true"
      class="inline-flex min-w-10 items-center justify-center rounded-xl border border-border bg-background px-3 py-2 text-sm font-semibold text-foreground transition-colors hover:border-primary hover:text-primary"
    >
       Предыдущая
    </Link>
    <span
      v-else
      class="inline-flex min-w-10 items-center justify-center rounded-xl border border-border/60 bg-muted px-3 py-2 text-sm text-muted-foreground"
    >
       Предыдущая
    </span>

    <template
      v-for="(link, index) in pageLinks"
      :key="index"
    >
      <Link
        v-if="link.url"
        :href="link.url"
        :preserve-scroll="preserveScroll"
        :preserve-state="true"
        class="inline-flex min-w-10 items-center justify-center rounded-xl border px-3 py-2 text-sm font-semibold transition-colors"
        :class="link.active ? 'border-primary bg-primary text-white shadow-sm' : 'border-border bg-background text-foreground hover:border-primary hover:text-primary'"
      >
        {{ link.label }}
      </Link>
      <span
        v-else
        class="inline-flex min-w-10 items-center justify-center rounded-xl border border-border/60 bg-muted px-3 py-2 text-sm text-muted-foreground"
      >
        {{ link.label === '&hellip;' ? '…' : link.label }}
      </span>
    </template>

    <Link
      v-if="nextLink?.url"
      :href="nextLink.url"
      :preserve-scroll="preserveScroll"
      :preserve-state="true"
      class="inline-flex min-w-10 items-center justify-center rounded-xl border border-border bg-background px-3 py-2 text-sm font-semibold text-foreground transition-colors hover:border-primary hover:text-primary"
    >
      Следующая
    </Link>
    <span
      v-else
      class="inline-flex min-w-10 items-center justify-center rounded-xl border border-border/60 bg-muted px-3 py-2 text-sm text-muted-foreground"
    >
      Следующая
    </span>
  </nav>
</template>
