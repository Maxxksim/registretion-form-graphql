<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import gql from 'graphql-tag'
import { useStepForm } from '@/composables/useStepForm'
import Container from '@/components/Container.vue'
import FormInput from '@/components/FormInput.vue'
import Button from '@/components/Button.vue'
import Map from '@/components/Map.vue'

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

const { form, pageData, loading, clearError, submit } = useStepForm({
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

const photoInput = ref(null)
const hasPhoto = ref(false)

function choosePhoto (event) {
  photoInput.value = event.target
  form.photo = event.target.files[0] ?? null
  hasPhoto.value = !!form.photo
}

function cancelPhoto () {
  if (photoInput.value) {
    photoInput.value.value = ''
  }
  form.photo = null
  hasPhoto.value = false
  form.clearErrors('photo')
}

function back () {
  router.get('/steps/back')
}
</script>

<template>
  <section>
    <Container class="flex flex-col items-center">
      <Map></Map>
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

        <div class="relative">
          <FormInput
              type="file"
              name="photo"
              label="Photo"
              :required="false"
              accept="image/png,image/jpeg,image/webp"
              class="pr-12 file:mr-3 file:rounded file:border-0 file:bg-gray-600 file:px-3 file:py-1 file:text-gray-100"
              :error="form.errors.photo"
              @change="choosePhoto"></FormInput>

          <button
              v-if="hasPhoto"
              type="button"
              aria-label="Remove photo"
              class="absolute bottom-1 right-0 z-20 text-red-400 hover:text-red-300
              transition-colors w-11 h-11 flex items-center justify-center"
              @click="cancelPhoto">
            ✕
          </button>
        </div>

        <Button :variant="'secondary'" type="button" @click="back" :disabled="loading">
          Back
        </Button>

        <Button type="submit" :disabled="loading">
          Finish
        </Button>
      </form>
    </Container>
  </section>
</template>