<script setup>
import gql from 'graphql-tag'
import { useStepForm } from '@/composables/useStepForm'
import Map from '@/components/Map.vue'
import Container from '@/components/Container.vue'
import FormInput from '@/components/FormInput.vue'
import FormDateInput from '@/components/FormDateInput.vue'
import PhoneInput from '@/components/PhoneInput.vue'

const PAGE_DATA = gql`
  query PageData {
    pageData {
      initialCountry
      countries
      memberData {
        first_name
        last_name
        birthdate
        report_subject
        country
        phone
        email
      }
    }
  }
`

const STEP_ONE = gql`
  mutation StepOne($input: StepOne!) {
    stepOne(input: $input)
  }
`

const { form, pageData, loading, clearError, submit } = useStepForm({
  query: PAGE_DATA,
  mutation: STEP_ONE,
  fields: {
    first_name: '',
    last_name: '',
    birthdate: '',
    report_subject: '',
    country: '',
    phone: '',
    email: '',
  },
  redirectTo: '/',
})
</script>

<template>
  <section>
    <Container>
      <Map></Map>

      <div class="flex flex-col items-center w-full">
        <div class="self-start mb-3">
          To participate in the conference, please fill out the form:
        </div>

        <form
            class="relative mt-10 mb-5 grid grid-cols-[minmax(0,300px)] md:grid-cols-[repeat(2,minmax(0,300px))] gap-5 items-end lg:grid-cols-[repeat(3,minmax(0,300px))]"
            @submit.prevent="submit"
            @input="clearError"
            @change="clearError"
        >
          <div class="absolute -top-10 right-0 text-sm">
            Fields marked with <span class="text-red-500">*</span> are required.
          </div>

          <FormInput
              v-model="form.first_name"
              name="first_name"
              label="First name"
              :maxlength="100"
              :error="form.errors.first_name"></FormInput>

          <FormInput
              v-model="form.last_name"
              name="last_name"
              label="Last name"
              :maxlength="100"
              :error="form.errors.last_name"></FormInput>

          <FormDateInput
              v-model="form.birthdate"
              name="birthdate"
              label="Birthdate"
              :error="form.errors.birthdate"></FormDateInput>

          <FormInput
              v-model="form.report_subject"
              type="textarea"
              name="report_subject"
              label="Report subject"
              :maxlength="255"
              :error="form.errors.report_subject"></FormInput>

          <FormInput
              v-model="form.country"
              type="select"
              name="country"
              label="Country"
              placeholder="Select your country"
              class="invalid:text-gray-400 [&>option]:bg-gray-800 [&>option]:text-gray-400"
              :error="form.errors.country"
          >
            <option
                v-for="countryName in pageData.countries"
                :key="countryName"
                :value="countryName"
            >
              {{ countryName }}
            </option>
          </FormInput>

          <PhoneInput
              v-model="form.phone"
              name="phone"
              label="Phone"
              :country="pageData.initialCountry"
              :error="form.errors.phone"></PhoneInput>

          <FormInput
              v-model="form.email"
              type="email"
              name="email"
              label="Email"
              :maxlength="255"
              :error="form.errors.email"></FormInput>

          <button
              type="submit"
              :disabled="loading"
              class="w-full h-11 rounded-md font-bold text-gray-700 bg-blue-200 hover:bg-blue-50 focus-visible:bg-blue-50 disabled:opacity-50 transition-colors cursor-pointer">
            Next
          </button>
        </form>
      </div>
    </Container>
  </section>
</template>