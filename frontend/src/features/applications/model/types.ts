export type ApplicationStatusValue = 'new' | 'processing' | 'done'

export interface ApplicationForm {
  name: string
  phone: string
  comment: string
  status: ApplicationStatusValue
}

export type ApplicationModalMode = 'create' | 'view' | 'edit'
