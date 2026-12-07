export const fullName = (worker: { name: string; surname: string; patronymic?: string | null }): string =>
  [worker.surname, worker.name, worker.patronymic].filter(Boolean).join(' ')

export const formatDate = (value: string): string =>
  new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))

export const statusLabel = (status?: { name: string } | null): string => {
  if (!status) return '—'
  const labels: Record<string, string> = {
    active: 'Работает',
    vacation: 'В отпуске',
    inactive: 'Не работает',
  }
  return labels[status.name] ?? status.name
}

export const statusVariant = (status?: { name: string } | null): 'success' | 'warning' | 'neutral' => {
  if (status?.name === 'active') return 'success'
  if (status?.name === 'vacation') return 'warning'
  return 'neutral'
}
