<script setup lang="ts">
import { useNotification } from '@/composables/useNotification'

const { notifications, dismiss } = useNotification()
</script>

<template>
  <div class="fixed top-4 right-4 z-50 flex flex-col gap-2 w-80">
    <Transition
      v-for="notification in notifications"
      :key="notification.id"
      name="slide"
      appear
    >
      <div
        class="flex items-start gap-3 rounded-lg px-4 py-3 shadow-lg text-sm font-medium cursor-pointer"
        :class="{
          'bg-green-600 text-white': notification.type === 'success',
          'bg-red-600 text-white': notification.type === 'error',
        }"
        @click="dismiss(notification.id)"
      >
        <span class="flex-1">{{ notification.message }}</span>
        <button class="opacity-70 hover:opacity-100 transition-opacity" aria-label="Fechar">&times;</button>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.slide-enter-active,
.slide-leave-active {
  transition: all 0.3s ease;
}
.slide-enter-from,
.slide-leave-to {
  opacity: 0;
  transform: translateX(100%);
}
</style>
