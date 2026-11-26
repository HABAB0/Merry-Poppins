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

export const filterUsers = (users: User[], query: string): User[] => {
  const search = query.trim().toLowerCase()
  if (!search) return users

  return users.filter((user) =>
    [fullName(user), user.login, user.email ?? '', roleLabel(user.role)].some((value) =>
      value.toLowerCase().includes(search),
    ),
  )
}
