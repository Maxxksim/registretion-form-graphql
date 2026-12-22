<script setup>
import { Head } from '@inertiajs/vue3'
import gql from 'graphql-tag'
import Container from '@/components/Container.vue'
import FormInput from '@/components/FormInput.vue'
import { useGraphqlForm } from '@/composables/useGraphqlForm.js'

const ADMIN_AUTH = gql`
  mutation AdminAuth($input: AdminAuth!) {
    adminAuth(input: $input)
  }
`

const { form, loading, clearError, submit } = useGraphqlForm({
  mutation: ADMIN_AUTH,
  fields: { username: '', password: '' },
  redirectTo: '/admin/panel',
})

</script>

<template>
  <Head title="Login"></Head>

  <section>
    <Container>
      <div class="mt-25 flex w-full flex-col items-center gap-8">
        <h1 class="text-center text-3xl font-bold">Log in to Admin Panel</h1>

        <form
            class="flex w-full max-w-md flex-col gap-5 rounded-xl border-2
            border-gray-600 bg-gray-800 p-6 text-gray-300"
            @submit.prevent="submit"
            @input="clearError($event, 'credentials')"
            @change="clearError($event, 'credentials')">
          <FormInput
              v-model="form.username"
              name="username"
              label="Username"
              type="text"
              :error="form.errors.username"
              @input="clearError"></FormInput>

          <FormInput
              v-model="form.password"
              name="password"
              label="Password"
              type="password"
              autocomplete="new-password"
              :error="form.errors.password"
              @input="clearError"></FormInput>

          <p class="h-5 text-sm text-red-400">
            {{ form.errors.credentials }}
          </p>

          <button
              type="submit"
              :disabled="loading"
              class="h-13 cursor-pointer rounded-md bg-blue-200 font-bold
               text-gray-700 hover:bg-blue-50 disabled:opacity-50">
            Log in
          </button>
        </form>
      </div>
    </Container>
  </section>
</template>