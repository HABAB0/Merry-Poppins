import type { BadgeVariants } from '@/shared'
import type { ApplicationStatusValue } from './types'

const statusLabels: Record<string, string> = {
  new: 'Новая',
  processing: 'В работе',
  done: 'Обработана',
}

const statusVariants: Record<string, BadgeVariants['variant']> = {
  new: 'warning',
  processing: 'secondary',
  done: 'success',
}

export const applicationStatusValue = (status: string): ApplicationStatusValue =>
  status === 'processing' || status === 'done' ? status : 'new'

export const statusLabel = (status?: string | null): string =>
  status ? (statusLabels[status] ?? status) : '—'

export const statusVariant = (status?: string | null): BadgeVariants['variant'] =>
  status ? (statusVariants[status] ?? 'neutral') : 'neutral'

export const formatDate = (value: string): string =>
  new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))

export const commentText = (comment?: string | null): string =>
  comment?.trim() || 'Комментарий не добавлен'
