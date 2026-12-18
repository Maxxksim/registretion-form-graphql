<script setup>
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import Container from '@/components/Container.vue'
import Item from '@/components/Item.vue'
import { useQuery } from '@vue/apollo-composable'
import { gql } from '@apollo/client/core'

const MEMBERS_QUERY = gql`
  query Members($first: Int, $page: Int) {
    onlyVisibleMembers(first: $first, page: $page) {
      data {
        id
        first_name
        last_name
        report_subject
        email
        photo_url
      }
      paginatorInfo {
        currentPage
        lastPage
        hasMorePages
      }
    }
  }
`

const { result, loading, fetchMore } = useQuery(MEMBERS_QUERY, { notifyOnNetworkStatusChange: true })

const members = computed(() => result.value?.onlyVisibleMembers.data)
const paginator = computed(() => result.value?.onlyVisibleMembers.paginatorInfo ?? {})

function loadMore () {
  fetchMore({
    variables: { page: paginator.value.currentPage + 1 },
    updateQuery: (previousResult, { fetchMoreResult }) => {

      if (!fetchMoreResult) {
        return previousResult
      }

      return {
        onlyVisibleMembers: {
          ...fetchMoreResult.onlyVisibleMembers,
          data: [
            ...previousResult.onlyVisibleMembers.data,
            ...fetchMoreResult.onlyVisibleMembers.data,
          ],
        },
      }
    },
  })
}

</script>

<template>
  <section>
    <Head title="Members"/>
    <Container class="flex flex-col items-center">
      <h1 class="text-3xl font-bold mt-5">All members</h1>
      <div class="w-full border-gray-600 mt-5">
        <div class="hidden md:grid grid-cols-[5rem_1fr_1fr_1fr] gap-4 text-center
            bg-gray-800 px-4 py-3 text-sm text-gray-300 rounded-md">
          <div>Photo</div>
          <div>Full name</div>
          <div>Report subject</div>
          <div>Email</div>
        </div>

        <div class="flex flex-col gap-4 md:gap-0 mt-5 mb-5">
          <template v-if="members">
            <div v-for="member in members" :key="member.id"
                 class="grid grid-cols-1 wrap-break-word text-center bg-gray-500 md:bg-transparent
                           rounded-xl border-2 border-gray-600
                           md:grid-cols-[auto_1fr_1fr_1fr] md:text-left text-xs md:text-sm lg:text-base
                           md:rounded-none md:border-0">
              <Item class="flex justify-center md:rounded-none md:border-2">
                <img
                    :src="member.photo_url"
                    :alt="`${member.first_name} ${member.last_name}`"
                    class="h-20 w-20 shrink-0 rounded-xl object-cover border-2"
                />
              </Item>

              <Item class="md:rounded-none md:border-2">
                <div class="text-xs uppercase font-bold text-gray-300 md:hidden mb-3">Full name</div>
                <div>{{ member.first_name }} {{ member.last_name }}</div>
              </Item>

              <Item class="md:rounded-none md:border-2">
                <div class="text-xs uppercase font-bold text-gray-300 md:hidden mb-3">Report subject</div>
                <div>{{ member.report_subject }}</div>
              </Item>

              <Item class="md:rounded-none md:border-2">
                <div class="text-xs uppercase font-bold text-gray-300 md:hidden mb-3">Email</div>
                <div>{{ member.email }}</div>
              </Item>
            </div>
          </template>
          <div v-else class="px-4 py-6 text-center text-gray-300">No members yet.</div>
          <button v-if="paginator.hasMorePages && !loading" @click="loadMore()" :disabled="loading"
                  class="h-11 font-bold cursor-pointer w-30 rounded-2xl self-center border border-gray-500
          transition-transform duration-200 hover:scale-110 focus-visible:scale-110 mt-5">
            Load more
          </button>
          <div v-if="loading" class="w-30 self-center text-center mt-5">
            Loading...
          </div>
        </div>

      </div>
    </Container>
  </section>
</template>
