<script setup>
import FormField from '@/components/FormField.vue'

defineOptions({ inheritAttrs: false })

defineProps({
  name: { type: String, required: true },
  label: { type: String, required: true },
  type: { type: String, default: 'text' },
  required: { type: Boolean, default: true },
  placeholder: { type: String, default: null },
  maxlength: { type: Number, default: null },
  error: { type: Array, default: () => [] },
})


const model = defineModel()

const inputClass = `rounded-md p-2 font-semibold bg-gray-800 border-2 border-gray-600 max-w-100 w-full
  focus-visible:outline-none focus-visible:border-purple-500 focus-visible:ring-1 focus-visible:ring-purple-500`
</script>

<template>
  <FormField :name="name" :label="label" :required="required" :error="error">
    <select
        v-if="type === 'select'"
        :id="name"
        v-model="model"
        :name="name"
        :required="required"
        :class="inputClass"
        v-bind="$attrs">
      <option v-if="placeholder" value="" disabled hidden>{{ placeholder }}</option>
      <slot></slot>
    </select>

    <textarea
        v-else-if="type === 'textarea'"
        :id="name"
        v-model="model"
        :name="name"
        rows="1"
        :required="required"
        :placeholder="placeholder"
        :maxlength="maxlength"
        :class="inputClass"
        v-bind="$attrs"></textarea>

    <input
        v-else
        :id="name"
        v-model="model"
        :name="name"
        :type="type"
        :required="required"
        :placeholder="placeholder"
        :maxlength="maxlength"
        :class="inputClass"
        v-bind="{ autocomplete: 'off', ...$attrs }"></input>

  </FormField>
</template>