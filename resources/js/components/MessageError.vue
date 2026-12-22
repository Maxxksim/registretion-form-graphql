<script setup>
import { watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { useMessageError } from '@/composables/useMessageError.js'

const page = usePage()
const { message, showError } = useMessageError()

watch(() => page.props.errors, errors => {
  if (errors?.error) {
    showError(errors.error)
  }
}, { immediate: true })
</script>

<template>
  <Transition
      enter-active-class="transition-opacity"
      leave-active-class="transition-opacity"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0">
    <div
        v-if="message"
        role="alert"
        class="fixed top-4 z-50 w-full max-w-md text-red-700 bg-red-50 border border-red-200 rounded-md ml-5 p-3 shadow">
      {{ message }}
    </div>
  </Transition>
</template>