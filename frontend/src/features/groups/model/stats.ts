import type { Group } from '@/shared'
import type { AdminStat } from '@/widgets/admin-dashboard'

export const buildGroupStats = (groups: Group[]): AdminStat[] => {
  const totalKids = groups.reduce((sum, group) => sum + (group.kids?.length ?? 0), 0)
  const emptyGroups = groups.filter((group) => !group.kids?.length).length
  const average = groups.length ? Math.round(totalKids / groups.length) : 0

  return [
    {
      label: 'Всего групп',
      value: String(groups.length),
      icon: 'shapes',
      trend: 'в базе',
      tone: 'primary',
      trendVariant: 'neutral',
    },
    {
      label: 'Детей в группах',
      value: String(totalKids),
      icon: 'baby',
      trend: groups.length ? `${average} в среднем` : 'нет групп',
      tone: 'secondary',
      trendVariant: 'secondary',
    },
    {
      label: 'Пустые группы',
      value: String(emptyGroups),
      icon: 'clock',
      trend: groups.length
        ? `${Math.round((emptyGroups / groups.length) * 100)}% от всех`
        : 'нет групп',
      tone: 'warning',
      trendVariant: 'warning',
    },
    {
      label: 'Средняя заполненность',
      value: String(average),
      icon: 'users',
      trend: 'детей на группу',
      tone: 'success',
      trendVariant: 'success',
    },
  ]
}
