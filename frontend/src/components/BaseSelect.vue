<script setup lang="ts">
defineProps<{
  label: string
  modelValue: number | null
  options: { value: number; label: string }[]
  placeholder?: string
  error?: string
  required?: boolean
}>()

defineEmits<{
  'update:modelValue': [value: number | null]
}>()
</script>

<template>
  <div class="flex flex-col gap-1">
    <label class="text-sm font-medium text-gray-700">
      {{ label }}
      <span v-if="required" class="text-red-500 ml-0.5">*</span>
    </label>
    <select
      :value="modelValue ?? ''"
      class="border rounded-lg px-3 py-2 text-sm outline-none transition-colors w-full bg-white"
      :class="error
        ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
        : 'border-gray-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500'"
      @change="$emit('update:modelValue', ($event.target as HTMLSelectElement).value ? Number(($event.target as HTMLSelectElement).value) : null)"
    >
      <option value="">{{ placeholder ?? 'Selecione...' }}</option>
      <option
        v-for="option in options"
        :key="option.value"
        :value="option.value"
      >
        {{ option.label }}
      </option>
    </select>
    <p v-if="error" class="text-xs text-red-500">{{ error }}</p>
  </div>
</template>
