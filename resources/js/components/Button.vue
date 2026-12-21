<script setup>
import { computed } from 'vue'

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
  },
})

const variants = {
  primary: 'text-gray-700 bg-blue-200 hover:bg-blue-50 focus-visible:bg-blue-50',
  secondary:
      'text-gray-100 bg-gray-800 border-2 border-gray-600 hover:border-purple-500 focus-visible:border-purple-500',
}

const variantClass = computed(() => variants[props.variant] ?? variants.primary)
</script>

<template>
  <button
      type="button"
      class="flex h-13 items-center justify-center whitespace-nowrap rounded-md px-4 font-bold transition-colors
      focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-purple-500 cursor-pointer disabled:opacity-50"
      :class="variantClass">
    <slot></slot>
  </button>
</template>