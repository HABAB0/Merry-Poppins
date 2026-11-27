export interface ReviewAuthor {
  id: string
  name: string
  surname: string
  login: string
}

export interface ReviewForm {
  user_id: string
  text: string
  rating: number
}

export type ReviewSort = 'best' | 'worst'
