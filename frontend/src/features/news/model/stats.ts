import type { News } from '@/shared'
import type { AdminStat } from '@/widgets/admin-dashboard'

const percent = (value: number, total: number): string =>
  total ? `${Math.round((value / total) * 100)}% от всех` : 'нет публикаций'

export const buildNewsStats = (news: News[]): AdminStat[] => {
  const total = news.length
  const withCategories = news.filter((item) => (item.categories?.length ?? 0) > 0).length
  const withoutCategories = total - withCategories
  const cutoff = Date.now() - 30 * 24 * 60 * 60 * 1000
  const recent = news.filter((item) => new Date(item.created_at).getTime() >= cutoff).length

  return [
    {
      label: 'Всего новостей',
      value: String(total),
      icon: 'newspaper',
      trend: 'в базе данных',
      tone: 'primary',
      trendVariant: 'primary',
    },
    {
      label: 'С категориями',
      value: String(withCategories),
      icon: 'circle-check',
      trend: percent(withCategories, total),
      tone: 'success',
      trendVariant: 'success',
    },
    {
      label: 'Без категории',
      value: String(withoutCategories),
      icon: 'pencil',
      trend: percent(withoutCategories, total),
      tone: 'warning',
      trendVariant: 'warning',
    },
    {
      label: 'За 30 дней',
      value: String(recent),
      icon: 'clock',
      trend: percent(recent, total),
      tone: 'secondary',
      trendVariant: 'neutral',
    },
  ]
}
