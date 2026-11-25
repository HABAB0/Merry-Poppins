/* eslint-disable @typescript-eslint/no-namespace */

declare global {
  namespace App {
    namespace Models {
      interface Timestamps {
        created_at: string
        updated_at: string
      }

      interface Role {
        id: string
        name: string
      }

      interface User extends Timestamps {
        id: string
        role_id: string
        name: string
        surname: string
        patronymic: string | null
        login: string
        email: string | null
        email_verified_at: string | null
        role?: Role
        kids?: Kid[]
        commentaries?: Commentary[]
      }

      interface ApplicationStatus {
        id: number
        name: string
      }

      interface Application extends Timestamps {
        id: number
        status_id: number
        name: string
        phone: string
        comment: string | null
        status: string
        application_status?: ApplicationStatus
      }

      interface Category extends Timestamps {
        id: number
        name: string
        news?: News[]
      }

      interface Commentary extends Timestamps {
        id: number
        user_id: string
        text: string
        rating: number
        user?: User
      }

      interface Group extends Timestamps {
        id: number
        name: string
        kids?: Kid[]
      }

      interface PricingPlan extends Timestamps {
        id: number
        name: string
        age: string
        time: string
        price: string
        advantages: string | null
        kids?: Kid[]
      }

      interface Kid extends Timestamps {
        id: string
        group_id: number | null
        pricing_plans_id: number | null
        name: string
        surname: string
        patronymic: string | null
        birth_date: string
        group?: Group
        pricing_plan?: PricingPlan
        users?: User[]
        lessons?: Lesson[]
      }

      interface Lesson extends Timestamps {
        id: number
        name: string
        description: string | null
        price: string
        advantages: string | null
        kids?: Kid[]
        workers?: Worker[]
      }

      interface News extends Timestamps {
        id: number
        name: string
        description: string | null
        images: string | null
        categories?: Category[]
      }

      interface WorkerStatus {
        id: number
        name: string
      }

      interface Worker extends Timestamps {
        id: string
        status_id: number
        name: string
        surname: string
        patronymic: string | null
        experience: number
        post: string
        certificates: string | null
        status?: WorkerStatus
        lessons?: Lesson[]
      }
    }
  }
}

export type Application = App.Models.Application
export type ApplicationStatus = App.Models.ApplicationStatus
export type Category = App.Models.Category
export type Commentary = App.Models.Commentary
export type Group = App.Models.Group
export type Kid = App.Models.Kid
export type Lesson = App.Models.Lesson
export type News = App.Models.News
export type PricingPlan = App.Models.PricingPlan
export type Role = App.Models.Role
export type Timestamps = App.Models.Timestamps
export type User = App.Models.User
export type Worker = App.Models.Worker
export type WorkerStatus = App.Models.WorkerStatus
