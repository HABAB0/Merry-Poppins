import { ref } from 'vue'

type Modal =
  | 'change-password'
  | 'delete-user'
  | 'delete-news'
  | 'show-news'
  | 'delete-application'
  | 'delete-review'
  | 'show-review'
  | 'application'
  | 'application-signup'
  | 'kid'
  | 'delete-kid'
  | 'group'
  | 'delete-group'
  | 'delete-worker'
  | 'public-news'

const currentModal = ref<Modal | null>(null)

export const useModal = () => {
  const openModal = (name: Modal | null) => {
    currentModal.value = name
  }

  const closeModal = () => {
    currentModal.value = null
  }

  return { openModal, currentModal, closeModal }
}
