import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.jsx',
                'resources/js/react/ComponenteReact.jsx',
                'resources/js/vue/ComponenteVue.vue',
            ],

            refresh: true,
        }),
        vue(),
        react(),
    ],
    resolve: {
        alias: {
            '~vue': '/resources/js/vue',
            '~react': '/resources/js/react',
        },
    },
});
