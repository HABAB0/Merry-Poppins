import type { Group } from '@/shared'

export const groupKidsCount = (group: Group): number => group.kids?.length ?? 0

export const formatDate = (value?: string | null): string => {
  if (!value) {
    return '—'
  }

  const date = new Date(value)

  if (Number.isNaN(date.getTime())) {
    return '—'
  }

  return new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(date)
}

export const kidsNames = (group: Group): string => {
  if (!group.kids?.length) {
    return '—'
  }

  return group.kids.map((kid) => `${kid.name} ${kid.surname}`).join(', ')
}
