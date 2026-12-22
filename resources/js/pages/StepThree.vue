<script setup>
import Layout from '@/components/Layout.vue'
import gql from 'graphql-tag'
import Link from '@/components/Link.vue'
import { useQuery } from '@vue/apollo-composable'

const PAGE_DATA = gql`
  query PageData {
    pageData {
      membersCount
    }
  }
`

const { result } = useQuery(PAGE_DATA, {
  fetchPolicy: 'network-only',
})

const shareUrl = encodeURIComponent(import.meta.env.VITE_SHARING_URL)
const shareText = encodeURIComponent(import.meta.env.VITE_SHARING_TEXT)

const facebookUrl = `https://www.facebook.com/sharer/sharer.php?u=${shareUrl}`
const twitterUrl = `https://twitter.com/intent/tweet?url=${shareUrl}&text=${shareText}`
</script>

<template>
  <Layout>
    <div class="mt-10 mb-5 flex w-full max-w-xl flex-col items-center gap-5 text-center">
      <h1 class="text-3xl font-bold text-gray-100">Thanks for registering!</h1>

      <div class="grid w-full grid-cols-1 gap-3 sm:grid-cols-2">
        <Link :href="facebookUrl" target="_blank" rel="noopener noreferrer">
          Share to Facebook
        </Link>

        <Link :href="twitterUrl" target="_blank" rel="noopener noreferrer">
          Share to Twitter
        </Link>

        <Link href="/members" variant="secondary">
          All members ({{ result?.pageData?.membersCount ?? 0 }})
        </Link>

        <Link href="/start-over" variant="secondary">
          Start Over
        </Link>
      </div>
    </div>
  </Layout>
</template>