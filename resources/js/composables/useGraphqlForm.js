import { computed, ref, watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { useMutation, useQuery } from '@vue/apollo-composable'
import { CombinedGraphQLErrors } from '@apollo/client/errors'

export function useGraphqlForm ({ query, mutation, fields = {}, redirectTo = '/' }) {
  const form = useForm(fields)

  const { result } = (() => {
    if (query) {
      return useQuery(query, { fetchPolicy: 'network-only' })
    }

    return { result: ref(null) }
  })()

  const { mutate, loading } = useMutation(mutation)

  const pageData = computed(() => result.value?.pageData ?? {})

  watch(pageData, (data) => {
    const member = data?.memberData

    if (!member) {
      return
    }

    for (const key of Object.keys(fields)) {
      if (key in member) {
        form[key] = member[key] ?? ''
      }
    }
  }, { immediate: true })

  function clearError (event, ...extraFields) {
    form.clearErrors(event.target.name, ...extraFields)
  }

  async function submit () {
    if (loading.value) {
      return
    }
    form.clearErrors()

    try {
      await mutate({ variables: { input: form.data() } })
      router.visit(redirectTo)
    } catch (error) {

      if (!CombinedGraphQLErrors.is(error)) {
        return
      }

      const validation = error.errors[0]?.extensions?.validation ?? {}

      for (const [key, messages] of Object.entries(validation)) {
        form.setError(key.replace(/^input\./, ''), messages[0])
      }

    }
  }

  return { form, pageData, loading, clearError, submit }
}