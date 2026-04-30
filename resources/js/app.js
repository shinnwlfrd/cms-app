import { createApp, h } from 'vue'
import { createInertiaApp, router } from '@inertiajs/vue3'
import { applyTheme } from '@/composables/useTheme'
import ToastContainer from '@/Components/ToastContainer.vue'

const pages = import.meta.glob('./Pages/**/*.vue')

createInertiaApp({
    resolve: async (name) => {
        const page = pages[`./Pages/${name}.vue`]

        if (! page) {
            throw new Error(`Page not found: ${name}`)
        }

        const module = await page()

        return module.default
    },
    setup({ el, App, props, plugin }) {
        applyTheme(props.initialPage.props.theme)

        router.on('navigate', (event) => {
            applyTheme(event.detail.page.props.theme)
        })

        createApp({
            render: () => [h(App, props), h(ToastContainer)],
        })
            .use(plugin)
            .mount(el)
    },
})
