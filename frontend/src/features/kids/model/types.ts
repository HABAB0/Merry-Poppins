export interface KidForm {
  group_id: string | null
  pricing_plans_id: string | null
  name: string
  surname: string
  patronymic: string
  birth_date: string
  user_ids: string[]
}

export type KidModalMode = 'create' | 'view' | 'edit'
