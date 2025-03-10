import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/js/app.js",
                "resources/css/app.css",
                "resources/css/create-penetapan-tim-penyusun.css",
                "resources/css/dashboard.css",
                "resources/css/kriteria.css",
                "resources/css/login.css",
                "resources/css/register.css",
                "resources/css/tabel.css",
            ],
            refresh: true,
        }),
    ],
});
