<script setup>
import { ref } from 'vue'
import FormInput from '@/components/FormInput.vue'

const MAX_PHOTO_KB = 2048

const props = defineProps({
  form: { type: Object, required: true },
  name: { type: String, default: 'photo' },
  label: { type: String, default: 'Photo' },
})

const photoInput = ref(null)

function choosePhoto (event) {
  const input = event.target
  const file = input.files[0] ?? null
  photoInput.value = input

  if (file && file.size > MAX_PHOTO_KB * 1024) {
    rejectPhoto(input, `The photo must not be greater than ${MAX_PHOTO_KB} kilobytes.`)
    return
  }

  props.form.clearErrors(props.name)
  props.form[props.name] = file
}

function rejectPhoto (input, message) {
  input.value = ''
  props.form[props.name] = null
  props.form.setError(props.name, message)
}

function cancelPhoto () {
  if (photoInput.value) {
    photoInput.value.value = ''
  }
  props.form[props.name] = null
  props.form.clearErrors(props.name)
}
</script>

<template>
  <div class="relative max-w-100" @change="choosePhoto">
    <FormInput
        type="file"
        :name="name"
        :label="label"
        :required="false"
        :error="form.errors[name]"
        accept="image/png,image/jpeg,image/webp"
        class="pr-12 file:mr-3 file:rounded file:border-0 file:bg-gray-600 file:px-3 file:py-1 file:text-gray-100">

    </FormInput>

    <button
        v-if="form[name]"
        type="button"
        aria-label="Remove photo"
        class="absolute bottom-1 right-0 z-20 flex h-11 w-11 items-center justify-center text-red-400 transition-colors hover:text-red-300"
        @click="cancelPhoto">
      ✕
    </button>
  </div>
</template>