import { createInertiaApp } from '@inertiajs/vue3';
import { DefaultApolloClient } from '@vue/apollo-composable'
import { apolloClient } from './apollo'

void createInertiaApp({
    title: (title) => title,
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        }).provide(DefaultApolloClient, apolloClient);
    },
    progress: {
        color: '#4B5563',
    },
});
