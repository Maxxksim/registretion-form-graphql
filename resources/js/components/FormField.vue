<script setup>
import { computed } from 'vue'

const props = defineProps({
  name: { type: String, required: true },
  label: { type: String, required: true },
  required: { type: Boolean, default: true },
  error: { type: [String, Array], default: '' },
})

const errorMessage = computed(() => {
  if (Array.isArray(props.error)) {
    return props.error[0] ?? ''
  }
  return props.error ?? ''
})
</script>

<template>
  <div class="flex flex-col gap-3 relative z-10">
    <label :for="name" class="font-thin">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>

    <slot></slot>

    <p v-if="errorMessage " class="absolute z-10 -bottom-5 text-sm text-red-400">
      {{ errorMessage }}
    </p>
  </div>
</template>

