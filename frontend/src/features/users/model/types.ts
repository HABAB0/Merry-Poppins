export interface UserForm {
  role_id: string
  name: string
  surname: string
  patronymic: string
  login: string
  email: string
  password: string
}

export type UserPanelMode = 'create' | 'edit' | 'show' | null
