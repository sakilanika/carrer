import { createRouter, createWebHistory } from 'vue-router';
import { auth, loadUser } from './auth';
import { schemas } from './schemas';

export const router = createRouter({
    history: createWebHistory('/admin/'),
    routes: [
        { path: '/login', name: 'login', component: () => import('./pages/LoginPage.vue'), meta: { guest: true, title: 'Sign in' } },
        {
            path: '/',
            component: () => import('./components/AdminLayout.vue'),
            meta: { auth: true },
            children: [
                { path: '', name: 'dashboard', component: () => import('./pages/DashboardPage.vue'), meta: { title: 'Dashboard' } },
                {
                    path: 'content/:key',
                    name: 'section',
                    component: () => import('./pages/SectionPage.vue'),
                    meta: { title: 'Content' },
                    beforeEnter: (to) => (schemas[to.params.key] ? true : { name: 'dashboard' }),
                },
                { path: 'inquiries', name: 'inquiries', component: () => import('./pages/InquiriesPage.vue'), meta: { title: 'Inquiries' } },
                { path: 'account', name: 'account', component: () => import('./pages/AccountPage.vue'), meta: { title: 'Account' } },
            ],
        },
        { path: '/:pathMatch(.*)*', redirect: '/' },
    ],
});

router.beforeEach(async (to) => {
    if (!auth.ready) await loadUser();
    if (to.matched.some((r) => r.meta.auth) && !auth.user) return { name: 'login', query: { redirect: to.fullPath } };
    if (to.meta.guest && auth.user) return { name: 'dashboard' };
});

router.afterEach((to) => {
    const title = to.name === 'section' ? schemas[to.params.key]?.title : to.meta.title;
    document.title = `${title ?? 'Admin'} | Portfolio Admin`;
});
