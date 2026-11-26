import type { Role, User } from '@/shared'

const roleLabels: Record<string, string> = {
  admin: 'Администратор',
  teacher: 'Воспитатель',
  parent: 'Родитель',
}

export const roleLabel = (role?: Role | null): string =>
  role ? (roleLabels[role.name] ?? role.name) : '—'

export const fullName = (user: User): string =>
  [user.name, user.surname, user.patronymic].filter(Boolean).join(' ')

export const formatDate = (value: string): string =>
  new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))
