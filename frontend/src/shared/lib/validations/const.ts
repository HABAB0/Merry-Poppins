import { z } from 'zod'
export const passwordValid = z
  .string()
  .min(6, 'Минимум 6 символов')
