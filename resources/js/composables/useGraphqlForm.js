import { computed, ref, watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { useMutation, useQuery } from '@vue/apollo-composable'
import { CombinedGraphQLErrors } from '@apollo/client/errors'
import { useMessageError } from '@/composables/useMessageError.js'

export function useGraphqlForm ({ query, mutation, fields = {}, redirectTo = '/', onSuccess }) {
  const form = useForm(fields)
  const { showError } = useMessageError()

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

  function handleError (error) {
    const receivedError = CombinedGraphQLErrors.is(error) ? error.errors[0] : null

    if (receivedError?.extensions?.code === 'REGISTRATION_NOT_FOUND') {
      showError(receivedError.message)
      router.visit('/')
      return
    }

    const validation = receivedError?.extensions?.validation

    if (!validation) {
      showError('Something went wrong. Please try again.')
      return
    }

    for (const [key, messages] of Object.entries(validation)) {
      form.setError(key.replace(/^input\./, ''), messages[0])
    }
  }

  async function submit () {
    if (loading.value) {
      return
    }
    form.clearErrors()

    try {
      await mutate({ variables: { input: form.data() } })
    } catch (error) {
      handleError(error)
      return
    }

    if (onSuccess) {
      onSuccess()
    } else {
      router.visit(redirectTo)
    }
  }

  return { form, pageData, loading, clearError, submit }
}
