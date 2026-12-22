import { ApolloClient, InMemoryCache } from '@apollo/client'
import UploadHttpLink from 'apollo-upload-client/UploadHttpLink.mjs'

export const apolloClient = new ApolloClient({
  cache: new InMemoryCache(),
  link: new UploadHttpLink({
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
    },
  }),
})

