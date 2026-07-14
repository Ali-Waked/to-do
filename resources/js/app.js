import { createApp, h } from 'vue'
import { createInertiaApp, Link, Head } from '@inertiajs/vue3'
import { ZiggyVue, route } from 'ziggy-js'

createInertiaApp({
resolve: (name) => {
const pages = import.meta.glob('./Pages/**/*.vue', {
eager: true,
})

    return pages[`./Pages/${name}.vue`]
},

setup({ el, App, props, plugin }) {
    const app = createApp({
        render: () => h(App, props),
    })

    const ziggyConfig = {
        ...(props.initialPage.props?.ziggy ?? {}),
    }

    ziggyConfig.location =
        ziggyConfig.location ?? window.location.href

    // Make Ziggy globally available
    window.Ziggy = ziggyConfig
    window.route = (...args) => route(...args)

    app.use(plugin)
    app.use(ZiggyVue, ziggyConfig)

    app.component('Link', Link)
    app.component('Head', Head)

    app.mount(el)
},

progress: {
    color: '#00685f',
},

})
