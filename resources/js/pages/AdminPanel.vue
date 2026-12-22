<script setup>
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import { useMutation } from '@vue/apollo-composable'
import gql from 'graphql-tag'
import Container from '@/components/Container.vue'
import Item from '@/components/Item.vue'
import EditMember from '@/components/EditMember.vue'
import { usePagination } from '@/composables/usePagination.js'
import { useMessageError } from '@/composables/useMessageError.js'

const { showError } = useMessageError()

const MEMBERS = gql`
  query AdminMembers($page: Int) {
    members(page: $page) {
      data {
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
        is_visible
      }
      paginatorInfo {
        currentPage
        hasMorePages
      }
    }
    pageData {
      countries
      initialCountry
    }
  }
`

const SWITCH_VISIBILITY = gql`
  mutation SwitchVisibility($id: ID!, $is_visible: Boolean!) {
    switchVisibility(id: $id, is_visible: $is_visible) { id is_visible }
  }
`

const DELETE_MEMBER = gql`
  mutation DeleteMember($id: ID!) {
    deleteMember(id: $id)
  }
`

const { result, items: members, paginator, loading, error, loadMore } =
    usePagination(MEMBERS, 'members')

const { mutate: switchVisibility, loading: switching } = useMutation(SWITCH_VISIBILITY)
const { mutate: deleteMember, loading: deleting } = useMutation(DELETE_MEMBER)

const editingMember = ref(null)
const confirmedId = ref(null)

async function toggle (member) {
  try {
    await switchVisibility({ variables: { id: member.id, is_visible: !member.is_visible } })
  } catch {
    showError('Failed to update member visibility.')
  }
}

function removeFromCache (cache, id) {
  cache.evict({ id: cache.identify({ __typename: 'Member', id }) })
  cache.gc()
}

async function remove (id) {
  try {

    await deleteMember({
      variables: { id },
      update: cache => removeFromCache(cache, id),
    })

    confirmedId.value = null
  } catch {
    showError('Failed to delete the member.')
  }
}
</script>

<template>
  <Head title="Admin Panel"></Head>

  <Container>
    <h1 class="mt-2 mb-8 text-center text-3xl font-bold">Admin Panel</h1>

    <div
        class="mb-5 hidden w-full grid-cols-[6rem_1fr_1.2fr_1fr_1fr_5rem_0.5fr] rounded-md bg-gray-800 py-3 text-center text-sm text-gray-300 lg:grid">
      <div>Photo</div>
      <div>Member</div>
      <div>Report</div>
      <div>Contacts</div>
      <div>About me</div>
      <div>Status</div>
      <div>Action</div>
    </div>

    <p v-if="!loading && !error && !members.length && !paginator.hasMorePages" class="text-center text-gray-300">No members yet.</p>

    <div class="grid w-full grid-cols-1 gap-4 text-balance sm:grid-cols-2 lg:flex lg:flex-col lg:gap-0 mb-3">
      <div v-for="member in members" :key="member.id"
           class="flex flex-col gap-1 rounded-xl bg-gray-500 p-5 text-left text-sm
           wrap-break-word lg:grid lg:grid-cols-[6rem_1fr_1.2fr_1fr_1fr_5rem_0.5fr]
           lg:gap-0 lg:rounded-none lg:bg-transparent lg:p-0">

        <Item class="flex justify-center gap-3 lg:justify-start">
          <img :src="member.photo_url" :alt="`${member.first_name} ${member.last_name}`"
               loading="lazy" class="h-20 w-20 shrink-0 rounded-xl border-2 object-cover">
          <div class="flex h-20 flex-col justify-center rounded-md border px-4 text-center text-xs lg:hidden"
               :class="member.is_visible
                 ? 'border-green-400 bg-green-500/20 text-green-400'
                 : 'border-red-400 bg-red-500/20 text-red-400'">
            <span class="text-gray-100">STATUS:</span>
            <span>{{ member.is_visible ? 'VISIBLE' : 'HIDDEN' }}</span>
          </div>
        </Item>

        <Item class="flex flex-col gap-1 rounded-md bg-gray-700 lg:bg-none">
          <div class="lg:hidden"><span class="font-bold text-gray-300">First name:</span> {{ member.first_name }}</div>
          <div class="lg:hidden"><span class="font-bold text-gray-300">Last name:</span> {{ member.last_name }}</div>
          <div class="hidden lg:block">{{ member.first_name }} {{ member.last_name }}</div>
          <div><span class="font-bold text-gray-300">Birthdate:</span> {{ member.birthdate }}</div>
          <div><span class="font-bold text-gray-300">Country:</span> {{ member.country }}</div>
        </Item>

        <Item class="flex flex-col gap-1 rounded-md bg-gray-700 lg:bg-none">
          <div><span class="font-bold text-gray-300 lg:hidden">Report subject:</span> {{ member.report_subject }}</div>
          <div><span class="font-bold text-gray-300">Company:</span> {{ member.company ?? '-' }}</div>
          <div><span class="font-bold text-gray-300">Position:</span> {{ member.position ?? '-' }}</div>
        </Item>

        <Item class="flex flex-col gap-1 rounded-md bg-gray-700 lg:bg-none">
          <div><span class="font-bold text-gray-300">Email:</span> {{ member.email }}</div>
          <div><span class="font-bold text-gray-300">Phone:</span> {{ member.phone }}</div>
        </Item>

        <Item class="rounded-md bg-gray-700 lg:bg-none">
          <span class="font-bold text-gray-300 lg:hidden">About me:</span>
          <span class="whitespace-pre-line">{{ member.about_me ?? '-' }}</span>
        </Item>

        <Item class="hidden flex-col gap-1 lg:flex">
          <div class="text-center text-xs" :class="member.is_visible ? 'text-green-400' : 'text-red-400'">
            {{ member.is_visible ? 'VISIBLE' : 'HIDDEN' }}
          </div>
        </Item>

        <Item
            class="mt-auto grid grid-cols-3 gap-1 text-xs font-bold lg:mt-0 lg:flex lg:flex-col lg:items-center lg:justify-start lg:gap-4">
          <button type="button" :disabled="switching"
                  class="order-1 h-11 w-full cursor-pointer rounded-sm hover:scale-105 lg:order-3 lg:w-11 lg:hover:scale-110"
                  :class="member.is_visible
                    ? 'bg-amber-500/10 text-amber-400 hover:bg-amber-500/20'
                    : 'bg-green-500/10 text-green-400 hover:bg-green-500/20'"
                  @click="toggle(member)">
            {{ member.is_visible ? 'HIDE' : 'SHOW' }}
          </button>

          <button type="button"
                  class="order-2 h-11 w-full cursor-pointer rounded-sm bg-gray-600 text-gray-100 hover:scale-105 lg:order-1 lg:w-11 lg:hover:scale-110"
                  @click="editingMember = member">
            Edit
          </button>

          <div class="relative order-3 h-11 w-full lg:order-2 lg:w-11">
            <button type="button"
                    class="h-11 w-full cursor-pointer rounded-sm bg-red-500/10 text-red-400 hover:scale-105 hover:bg-red-500/20 lg:hover:scale-110"
                    :class="{ invisible: confirmedId === member.id }"
                    @click="confirmedId = member.id">
              Delete
            </button>

            <div v-if="confirmedId === member.id"
                 class="absolute top-0 right-0 z-10 flex gap-1 text-[10px] lg:right-auto lg:left-1/2 lg:-translate-x-1/2">
              <button type="button" :disabled="deleting"
                      class="h-11 w-13 cursor-pointer rounded-sm bg-red-500 leading-tight text-white shadow-lg disabled:opacity-50"
                      @click="remove(member.id)">
                Confirm deletion
              </button>
              <button type="button" :disabled="deleting"
                      class="h-11 w-13 cursor-pointer rounded-sm bg-gray-200 text-gray-800 shadow-lg disabled:opacity-50"
                      @click="confirmedId = null">
                Cancel
              </button>
            </div>
          </div>
        </Item>
      </div>
    </div>

    <div v-if="paginator.hasMorePages" class="mt-5 text-center">
      <button type="button" :disabled="loading"
              class="h-11 cursor-pointer font-bold transition-transform duration-200 hover:scale-110 focus-visible:scale-110"
              @click="loadMore">
        {{ loading ? 'Loading...' : 'Load more...' }}
      </button>
    </div>

    <EditMember v-if="editingMember" :key="editingMember.id" :member="editingMember" :initial-country="result.pageData.initialCountry"
                :countries="result.pageData.countries" @close="editingMember = null"></EditMember>
  </Container>
</template>
