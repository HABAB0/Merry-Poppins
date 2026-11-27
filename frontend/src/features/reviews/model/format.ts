import type { Commentary } from '@/shared'
import type { ReviewAuthor } from './types'

export const formatDate = (value: string): string =>
  new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))

export const authorName = (user?: ReviewAuthor | Commentary['user'] | null): string => {
  if (!user) return 'Автор не указан'

  const name = [user.name, user.surname].filter(Boolean).join(' ')

  return name || user.login || 'Автор не указан'
}

export const reviewText = (commentary: Commentary): string =>
  commentary.text?.trim() || 'Текст отзыва не добавлен'
