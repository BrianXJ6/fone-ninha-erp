<script setup lang="ts">
defineProps<{
  title?: string
}>()
</script>

<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div v-if="title" class="px-6 py-4 border-b border-gray-100">
      <h2 class="text-base font-semibold text-gray-800">{{ title }}</h2>
    </div>
    <div class="p-6">
      <slot />
    </div>
  </div>
</template>
