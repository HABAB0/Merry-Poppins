import type { Kid, User } from '@/shared'

export const userFullName = (user: User): string =>
  [user.name, user.surname, user.patronymic].filter(Boolean).join(' ')

export const fullName = (kid: Kid): string =>
  [kid.name, kid.surname, kid.patronymic].filter(Boolean).join(' ')

export const parentNames = (kid: Kid): string =>
  kid.users?.length ? kid.users.map(userFullName).join(', ') : '—'

export const groupName = (kid: Kid): string => kid.group?.name ?? 'Без группы'

export const planName = (kid: Kid): string => kid.pricing_plan?.name ?? '—'

export const formatDate = (value: string): string =>
  new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))

const yearWord = (years: number): string => {
  const lastTwo = years % 100
  const last = years % 10

  if (last === 1 && lastTwo !== 11) return 'год'
  if (last >= 2 && last <= 4 && (lastTwo < 12 || lastTwo > 14)) return 'года'

  return 'лет'
}

export const ageLabel = (birthDate: string): string => {
  const [year, month, day] = birthDate.split('-').map(Number)
  if (!year || !month || !day) return '—'

  const today = new Date()
  let years = today.getFullYear() - year

  if (
    today.getMonth() + 1 < month ||
    (today.getMonth() + 1 === month && today.getDate() < day)
  ) {
    years -= 1
  }

  if (years < 0) return '—'

  return `${years} ${yearWord(years)}`
}
