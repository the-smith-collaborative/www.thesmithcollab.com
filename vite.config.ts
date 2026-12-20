import { defineConfig, lazyPlugins } from 'vite-plus';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin.css', 'resources/js/admin.js'],
            refresh: true,
        }),
    ]),
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
