import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        // Konfiguráció a Blade oldalakhoz (Bootstrap)
        laravel({
            input: ['resources/css/bootstrap.css', 'resources/js/bootstrap.ts'],
            buildDirectory: 'build-bootstrap', // Egyedi build könyvtár a jobb elkülönítés érdekében
            refresh: true,
        }),
    ],
});
