import type { AdminStat } from '@/widgets/admin-dashboard'
import type { User } from '@/shared'

const roleCount = (users: User[], name: string): number =>
  users.filter((user) => user.role?.name === name).length

const roleTrend = (users: User[], count: number): string =>
  users.length ? `${Math.round((count / users.length) * 100)}% от всех` : 'нет пользователей'

export const buildUserStats = (users: User[]): AdminStat[] => [
  {
    label: 'Всего пользователей',
    value: String(users.length),
    icon: 'users',
    trend: 'в базе данных',
    tone: 'primary',
    trendVariant: 'primary',
  },
  {
    label: 'Родители',
    value: String(roleCount(users, 'parent')),
    icon: 'profile',
    trend: roleTrend(users, roleCount(users, 'parent')),
    tone: 'secondary',
    trendVariant: 'neutral',
  },
  {
    label: 'Воспитатели',
    value: String(roleCount(users, 'teacher')),
    icon: 'teacher',
    trend: roleTrend(users, roleCount(users, 'teacher')),
    tone: 'success',
    trendVariant: 'neutral',
  },
  {
    label: 'Администраторы',
    value: String(roleCount(users, 'admin')),
    icon: 'shield',
    trend: roleTrend(users, roleCount(users, 'admin')),
    tone: 'warning',
    trendVariant: 'neutral',
  },
]
