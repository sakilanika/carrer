import { createApp } from 'vue';
import App from './App.vue';
import { router } from './router';
import { handleUnauthorized } from './api';
import { auth } from './auth';
import FormField from './fields/FormField.vue';
import RepeaterField from './fields/RepeaterField.vue';

handleUnauthorized(() => {
    auth.user = null;
    if (router.currentRoute.value.name !== 'login') {
        router.push({ name: 'login', query: { redirect: router.currentRoute.value.fullPath } });
    }
});

createApp(App)
    .use(router)
    // Registered globally because they render each other recursively.
    .component('FormField', FormField)
    .component('RepeaterField', RepeaterField)
    .mount('#admin');
