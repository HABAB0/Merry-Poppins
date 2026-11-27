import type { Kid } from '@/shared'
import type { AdminStat } from '@/widgets/admin-dashboard'

const trend = (kids: Kid[], count: number): string =>
  kids.length ? `${Math.round((count / kids.length) * 100)}% от всех` : 'нет детей'

export const buildKidStats = (kids: Kid[]): AdminStat[] => {
  const inGroups = kids.filter((kid) => kid.group_id !== null).length
  const withoutGroup = kids.length - inGroups
  const withParent = kids.filter((kid) => (kid.users?.length ?? 0) > 0).length

  return [
    {
      label: 'Всего детей',
      value: String(kids.length),
      icon: 'baby',
      trend: 'в базе',
      tone: 'primary',
      trendVariant: 'neutral',
    },
    {
      label: 'В группах',
      value: String(inGroups),
      icon: 'shapes',
      trend: trend(kids, inGroups),
      tone: 'secondary',
      trendVariant: 'secondary',
    },
    {
      label: 'Без группы',
      value: String(withoutGroup),
      icon: 'clock',
      trend: trend(kids, withoutGroup),
      tone: 'warning',
      trendVariant: 'warning',
    },
    {
      label: 'С родителем',
      value: String(withParent),
      icon: 'users',
      trend: trend(kids, withParent),
      tone: 'success',
      trendVariant: 'success',
    },
  ]
}
