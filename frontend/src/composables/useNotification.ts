import { ref } from 'vue'

type NotificationType = 'success' | 'error'

interface Notification {
  id: number
  message: string
  type: NotificationType
}

const notifications = ref<Notification[]>([])
let nextId = 0

export function useNotification() {
  function notify(message: string, type: NotificationType = 'success', duration = 4000): void {
    const id = ++nextId
    notifications.value.push({ id, message, type })

    setTimeout(() => {
      dismiss(id)
    }, duration)
  }

  function dismiss(id: number): void {
    const idx = notifications.value.findIndex((n) => n.id === id)
    if (idx !== -1) notifications.value.splice(idx, 1)
  }

  function success(message: string): void {
    notify(message, 'success')
  }

  function error(message: string): void {
    notify(message, 'error')
  }

  return { notifications, success, error, dismiss }
}
