<script setup>
import FlatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import FormField from '@/components/FormField.vue'

defineOptions({ inheritAttrs: false })

defineProps({
  name: { type: String, required: true },
  label: { type: String, required: true },
  required: { type: Boolean, default: true },
  error: { type: [String, Array], default: null },
})

const model = defineModel({ default: null })

const config = {
  dateFormat: 'Y-m-d',
  maxDate: 'today',
}

</script>

<template>
  <FormField :name="name" :label="label" :required="required" :error="error">
    <FlatPickr
        v-model="model"
        :config="config"
        :id="name"
        :name="name"
        :required="required"
        autocomplete="off"
        :class="'max-w-100 rounded-md p-2 font-semibold text-gray-100 bg-gray-800 border-2 border-gray-600 ' +
        'focus-visible:outline-none focus-visible:border-purple-500 focus-visible:ring-1 focus-visible:ring-purple-500'"
        v-bind="$attrs"></FlatPickr>
  </FormField>
</template>