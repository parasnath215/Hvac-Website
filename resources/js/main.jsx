import './index.css';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { HelmetProvider } from 'react-helmet-async';
import Layout from './components/layout/Layout';
import AdminLayout from './components/admin/AdminLayout';

createInertiaApp({
    title: (title) => `${title} - Unitech Aircon`,
    resolve: async (name) => {
        const page = await resolvePageComponent(`./pages/${name}.jsx`, import.meta.glob('./pages/**/*.jsx'));
        if (name.startsWith('admin/')) {
            if (name !== 'admin/AdminLogin') {
                page.default.layout = page.default.layout || ((p) => <AdminLayout>{p}</AdminLayout>);
            }
        } else {
            page.default.layout = page.default.layout || ((p) => <Layout>{p}</Layout>);
        }
        return page;
    },
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(
            <HelmetProvider>
                <App {...props} />
            </HelmetProvider>
        );
    },
});
