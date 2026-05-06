import { createRouter, createWebHistory } from 'vue-router';
import HomePage from '../views/HomePage.vue';
import AdminLogin from '../views/admin/AdminLogin.vue';
import AdminLayout from '../views/admin/AdminLayout.vue';
import AdminDashboard from '../views/admin/AdminDashboard.vue';
import AdminAgencies from '../views/admin/AdminAgencies.vue';
import AdminArticles from '../views/admin/AdminArticles.vue';
import AdminLeads from '../views/admin/AdminLeads.vue';
import AdminSettings from '../views/admin/AdminSettings.vue';
import AdminSEO from '../views/admin/AdminSEO.vue';
import AdminUsers from '../views/admin/AdminUsers.vue';
import AdminData from '../views/admin/AdminData.vue';

const isAuthenticated = () => !!localStorage.getItem('admin_token');

const routes = [
    { path: '/', name: 'home', component: HomePage },
    { path: '/admin/login', name: 'admin.login', component: AdminLogin },
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'admin.dashboard', component: AdminDashboard },
            { path: 'agencies', name: 'admin.agencies', component: AdminAgencies },
            { path: 'articles', name: 'admin.articles', component: AdminArticles },
            { path: 'leads', name: 'admin.leads', component: AdminLeads },
            { path: 'settings', name: 'admin.settings', component: AdminSettings },
            { path: 'seo', name: 'admin.seo', component: AdminSEO },
            { path: 'users', name: 'admin.users', component: AdminUsers },
            { path: 'data', name: 'admin.data', component: AdminData },
        ]
    }
];

const router = createRouter({ history: createWebHistory(), routes });

router.beforeEach((to, from, next) => {
    if (to.meta.requiresAuth && !isAuthenticated()) next('/admin/login');
    else if (to.path === '/admin/login' && isAuthenticated()) next('/admin');
    else next();
});

export default router;
