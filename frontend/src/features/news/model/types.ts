export interface NewsForm {
  name: string
  description: string
  images: string
  image_file: File | null
  category_ids: number[]
}

export type NewsPanelMode = 'create' | 'edit' | null
