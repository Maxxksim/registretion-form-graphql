import { ref } from 'vue'

const message = ref(null)
let timer = null

export function useMessageError () {
  function showError (text, duration = 5000) {
    message.value = text
    clearTimeout(timer)
    timer = setTimeout(() => { message.value = null }, duration)
  }

  return { message, showError }
}
