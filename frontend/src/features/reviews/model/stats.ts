import type { Commentary } from '@/shared'
import type { AdminStat } from '@/widgets/admin-dashboard'

const percent = (value: number, total: number): string =>
  total ? `${Math.round((value / total) * 100)}% от всех` : 'нет отзывов'

export const buildReviewStats = (commentaries: Commentary[]): AdminStat[] => {
  const total = commentaries.length
  const sum = commentaries.reduce((acc, item) => acc + item.rating, 0)
  const average = total ? (sum / total).toFixed(1) : '0.0'
  const cutoff = Date.now() - 30 * 24 * 60 * 60 * 1000
  const recent = commentaries.filter((item) => new Date(item.created_at).getTime() >= cutoff).length
  const lowRated = commentaries.filter((item) => item.rating <= 2).length

  return [
    {
      label: 'Всего отзывов',
      value: String(total),
      icon: 'message-square-text',
      trend: 'в базе данных',
      tone: 'primary',
      trendVariant: 'primary',
    },
    {
      label: 'Средняя оценка',
      value: average,
      icon: 'star',
      trend: 'из 5',
      tone: 'warning',
      trendVariant: 'warning',
    },
    {
      label: 'За 30 дней',
      value: String(recent),
      icon: 'trending-up',
      trend: percent(recent, total),
      tone: 'success',
      trendVariant: 'success',
    },
    {
      label: 'Низкая оценка',
      value: String(lowRated),
      icon: 'circle-x',
      trend: percent(lowRated, total),
      tone: 'danger',
      trendVariant: 'danger',
    },
  ]
}
