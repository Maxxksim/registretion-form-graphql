import { computed } from 'vue'
import { useQuery } from '@vue/apollo-composable'

export function usePagination (query, field) {
  const { result, loading, error, fetchMore } = useQuery(query)

  const items = computed(() => result.value?.[field]?.data ?? [])
  const paginator = computed(() => result.value?.[field]?.paginatorInfo ?? {})

  function loadMore () {
    if (loading.value || !paginator.value.hasMorePages) {
      return
    }

    fetchMore({
      variables: { page: paginator.value.currentPage + 1 },
      updateQuery: (previous, { fetchMoreResult }) => {

        if (!fetchMoreResult) {
          return previous
        }

        return {
          ...fetchMoreResult,
          [field]: {
            ...fetchMoreResult[field],
            data: [...previous[field].data, ...fetchMoreResult[field].data],
          },
        }
      },
    })
  }

  return { result, items, paginator, loading, error, loadMore }
}