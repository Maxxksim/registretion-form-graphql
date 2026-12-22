<script setup>
import IntlTelInput from '@intl-tel-input/vue/with-utils'
import 'intl-tel-input/styles'
import FormField from '@/components/FormField.vue'

defineProps({
  name: { type: String, required: true },
  label: { type: String, required: true },
  required: { type: Boolean, default: true },
  country: { type: String, default: 'us' },
  error: { type: [String, Array], default: null },
})

defineEmits(['changeNumber'])

const model = defineModel({ default: '' })
</script>

<template>
  <FormField :name="name" :label="label" :required="required" :error="error">
    <IntlTelInput
        v-model="model"
        :initial-country="country.toLowerCase()"
        :custom-placeholder="() => 'Enter your number'"
        :class-names="{
        input: 'border rounded-md w-full px-3 py-2 text-white bg-gray-800',
        container: 'relative w-full block z-20 max-w-[400px]',
        selectedDialCode: 'text-white',
        countrySelector: 'bg-white text-black ',
      }"
        format-as-you-type
        :input-props="{ id: name, name, required, autocomplete: 'off' }"
        @change-number="$emit('changeNumber', $event)"></IntlTelInput>
  </FormField>
</template>