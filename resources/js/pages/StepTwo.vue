<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import gql from 'graphql-tag'
import { useGraphqlForm } from '@/composables/useGraphqlForm.js'
import FormInput from '@/components/FormInput.vue'
import Button from '@/components/Button.vue'
import Layout from '@/components/Layout.vue'
import PhotoInput from '@/components/PhotoInput.vue'

const PAGE_DATA = gql`
  query PageData {
    pageData {
      memberData {
        company
        position
        about_me
      }
    }
  }
`

const STEP_TWO = gql`
  mutation StepTwo($input: StepTwo!) {
    stepTwo(input: $input)
  }
`

const { form, pageData, loading, clearError, submit } = useGraphqlForm({
  query: PAGE_DATA,
  mutation: STEP_TWO,
  fields: {
    company: '',
    position: '',
    about_me: '',
    photo: null,
  },
  redirectTo: '/',
})

function back () {
  router.get('/steps/back')
}
</script>

<template>
  <Layout>
    <form
        class="mt-10 mb-5 grid grid-cols-[minmax(0,350px)] md:grid-cols-[repeat(2,minmax(0,350px))] gap-5 items-end lg:grid-cols-[repeat(3,minmax(0,350px))]"
        @submit.prevent="submit"
        @input="clearError"
        @change="clearError">
      <FormInput
          v-model="form.company"
          name="company"
          label="Company"
          :required="false"
          :maxlength="255"
          :error="form.errors.company"></FormInput>

      <FormInput
          v-model="form.position"
          name="position"
          label="Position"
          :required="false"
          :maxlength="255"
          :error="form.errors.position"></FormInput>

      <FormInput
          v-model="form.about_me"
          type="textarea"
          name="about_me"
          label="About me"
          :required="false"
          :maxlength="500"
          :error="form.errors.about_me"></FormInput>

      <PhotoInput :form="form"></PhotoInput>

      <Button variant="secondary" type="button" @click="back" :disabled="loading">
        Back
      </Button>

      <Button type="submit" :disabled="loading">
        Finish
      </Button>
    </form>
  </Layout>
</template>