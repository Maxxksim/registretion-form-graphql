<script setup>
import gql from 'graphql-tag'
import FormInput from '@/components/FormInput.vue'
import { useGraphqlForm } from '@/composables/useGraphqlForm.js'
import PhotoInput from '@/components/PhotoInput.vue'
import PhoneInput from '@/components/PhoneInput.vue'
import FormDateInput from '@/components/FormDateInput.vue'
import Button from '@/components/Button.vue'

const props = defineProps({
  member: { type: Object, required: true },
  countries: { type: Array, required: true },
  initialCountry: { type: String, required: true }
})
const emit = defineEmits(['close'])

const UPDATE_MEMBER = gql`
  mutation UpdateMember($input: UpdateMember!) {
    updateMember(input: $input) {
      id
      first_name
      last_name
      birthdate
      report_subject
      country
      phone
      email
      company
      position
      about_me
      photo_url
    }
  }
`

const { form, loading, clearError, submit } = useGraphqlForm({
  mutation: UPDATE_MEMBER,
  fields: {
    id: props.member.id,
    first_name: props.member.first_name,
    last_name: props.member.last_name,
    birthdate: props.member.birthdate,
    report_subject: props.member.report_subject,
    country: props.member.country,
    phone: props.member.phone,
    email: props.member.email,
    company: props.member.company ?? '',
    position: props.member.position ?? '',
    about_me: props.member.about_me ?? '',
    photo: null,
  },
  onSuccess: () => emit('close'),
})
</script>

<template>
  <div class="fixed inset-0 z-20 overflow-y-auto bg-black/70" @click.self="emit('close')">
    <div class="flex min-h-full items-center justify-center p-4" @click.self="emit('close')">
      <form class="w-full max-w-3xl rounded-xl border-2 border-gray-600 bg-gray-800 p-5 text-gray-300"
            @submit.prevent="submit">
        <h2 class="mb-5 text-center text-xl font-bold">Edit member</h2>

        <div class="grid justify-center gap-x-6 gap-y-8 sm:grid-cols-2">
          <div class="flex flex-col gap-8">
            <FormInput v-model="form.first_name" name="first_name" label="First name"
                       :error="form.errors.first_name" @input="clearError"></FormInput>

            <FormInput v-model="form.last_name" name="last_name" label="Last name"
                       :error="form.errors.last_name" @input="clearError"></FormInput>

            <FormDateInput
                v-model="form.birthdate"
                name="birthdate"
                label="Birthdate"
                :error="form.errors.birthdate"></FormDateInput>
            <FormInput v-model="form.report_subject" name="report_subject" label="Report subject"
                       :error="form.errors.report_subject" @input="clearError"></FormInput>

            <FormInput class="relative z-20" v-model="form.country" name="country" label="Country" type="select"
                       :error="form.errors.country" @change="clearError">
              <option v-for="country in countries" :key="country" :value="country">{{ country }}</option>
            </FormInput>

            <PhoneInput
                v-model="form.phone"
                name="phone"
                label="Phone"
                :country="initialCountry"
                :key="initialCountry"
                :error="form.errors.phone"></PhoneInput>

            <FormInput v-model="form.email" name="email" label="Email" type="email"
                       :error="form.errors.email" @input="clearError"></FormInput>
          </div>

          <div class="flex flex-col gap-8">
            <FormInput v-model="form.company" name="company" label="Company" :required="false"
                       :error="form.errors.company" @input="clearError"></FormInput>
            <FormInput v-model="form.position" name="position" label="Position" :required="false"

                       :error="form.errors.position" @input="clearError"></FormInput>
            <FormInput v-model="form.about_me" name="about_me" rows="5" label="About me" type="textarea"
                       :required="false" :error="form.errors.about_me" @input="clearError"></FormInput>

            <div class="flex flex-col items-center gap-3">
              <div>Current Photo</div>
              <img v-if="member.photo_url" :src="member.photo_url" alt="Current photo"
                   class="h-20 w-20 rounded-md object-cover">
              <PhotoInput :form="form" label="Upload new photo"></PhotoInput>
            </div>
          </div>
        </div>

        <div class="mt-8 flex gap-4">
          <Button type="button" variant="secondary" @click="emit('close')" class="w-full">
            Cancel
          </Button>
          <Button type="submit" :disabled="loading" class="w-full">
            Save
          </Button>
        </div>
      </form>
    </div>
  </div>
</template>