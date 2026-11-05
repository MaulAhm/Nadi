import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import AppLayout from './Layouts/AppLayout.vue';
import GuestLayout from './Layouts/GuestLayout.vue';
import BareLayout from './Layouts/BareLayout.vue';

createInertiaApp({
    title: (title) => (title ? `${title} - Nadi` : 'Nadi'),
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        const page = pages[`./Pages/${name}.vue`];
        // Landing berdiri sendiri; halaman Auth memakai tampilan dua panel; sisanya kerangka aplikasi.
        page.default.layout ??= name === 'Landing' ? BareLayout : name.startsWith('Auth/') ? GuestLayout : AppLayout;
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
    },
    progress: { color: '#F0B429' },
});
