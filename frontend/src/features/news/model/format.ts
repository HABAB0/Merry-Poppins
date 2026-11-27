import type { News } from '@/shared'

export const formatDate = (value: string): string =>
  new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))

export const categoryLabel = (news: News): string => {
  const names = (news.categories ?? []).map((category) => category.name)

  return names.length ? names.join(', ') : 'Без категории'
}

export const newsDescription = (news: News): string =>
  news.description?.trim() || 'Описание не добавлено'
