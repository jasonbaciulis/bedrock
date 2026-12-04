import { defineConfig, loadEnv } from 'vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '')
    return {
        plugins: [
            laravel({
                input: [
                    'resources/css/site.css',
                    'resources/js/site.js',
                    'resources/js/lite-yt-embed.js',
                    'resources/css/lite-yt-embed.css',
                    'resources/js/components/accordion.js',
                    'resources/js/components/carousel.js',
                    'resources/js/components/checkbox.js',
                    'resources/js/components/newsletter.js',
                    'resources/js/components/menu.js',
                    'resources/js/components/navigation-menu.js',
                    'resources/js/components/popover.js',
                    'resources/js/components/radio.js',
                    'resources/js/components/combobox.js',
                    'resources/js/components/dialog.js',
                    'resources/js/components/field.js',
                    'resources/js/components/file-input.js',
                    'resources/js/components/number-input.js',
                    'resources/js/components/ranking.js',
                    'resources/js/components/rating.js',
                    'resources/js/components/select.js',
                    'resources/js/components/slider.js',
                    'resources/js/components/switch.js',
                    'resources/js/components/tabs.js',
                    'resources/js/components/toast.js',
                    'resources/js/components/tooltip.js',
                    'resources/js/components/statamic-form.js',
                    'resources/js/components/youtube-poster.js',
                ],
                refresh: true,
            }),
            tailwindcss(),
        ],
        server: {
            open: env.APP_URL,
            watch: {
                ignored: ['**/storage/framework/views/**', '**/users/**'],
            },
        },
    }
})
