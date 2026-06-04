import type { AxiosError } from 'axios'
import type { ApiError } from '@/types'

export function useApiError() {
  function extractMessage(err: unknown): string {
    const axiosErr = err as AxiosError<ApiError>

    if (axiosErr.response?.data?.errors) {
      return Object.values(axiosErr.response.data.errors).flat().join(' ')
    }

    if (axiosErr.response?.data?.message) {
      return axiosErr.response.data.message
    }

    if (axiosErr.message) {
      return axiosErr.message
    }

    return 'Ocorreu um erro inesperado.'
  }

  return { extractMessage }
}
