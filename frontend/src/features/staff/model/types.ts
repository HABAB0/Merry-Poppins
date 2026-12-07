export type WorkerPanelMode = 'create' | 'edit' | 'show' | null

export interface WorkerFormValues {
  status_id: number | string
  name: string
  surname: string
  patronymic: string
  experience: number | string
  post: string
  certificates: string
}
