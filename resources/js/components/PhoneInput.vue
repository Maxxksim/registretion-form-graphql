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
    <FormField :name="name" :label="label" :required="required" :error="error" class="relative z-30">
      <IntlTelInput
          v-model="model"
          :initial-country="country.toLowerCase()"
          :custom-placeholder="() => 'Enter your number'"
          :class-names="{
          input: 'w-full max-w-100 rounded-md border-2 border-gray-600 bg-gray-800 px-3 py-2 font-semibold text-white' +
         ' focus-visible:border-purple-500 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-purple-500',
          container: 'w-full block max-w-[400px]',
          selectedDialCode: 'text-white',
          countrySelector: 'bg-white text-black ',
          }"
          format-as-you-type
          :input-props="{ id: name, name, required, autocomplete: 'off' }"
          @change-number="$emit('changeNumber', $event)"></IntlTelInput>
    </FormField>

</template>