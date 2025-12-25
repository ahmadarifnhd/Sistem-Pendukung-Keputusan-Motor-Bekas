import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import fullReload from "vite-plugin-full-reload";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/sass/app.scss", "resources/js/app.js"],
            refresh: true,
        }),
        // watch backend files (blade, routes, controllers, models) and trigger a full reload
        fullReload([
            "resources/views/**/*.blade.php",
            "routes/**/*.php",
            "app/Http/Controllers/**/*.php",
            "app/Models/**/*.php",
        ]),
    ],
    server: {
        // force IPv4 localhost for dev server/client URLs to avoid [::1] (IPv6) addresses
        host: "127.0.0.1",
        hmr: {
            host: "127.0.0.1",
        },
    },
});
