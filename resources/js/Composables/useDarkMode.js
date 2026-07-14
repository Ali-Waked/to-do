import { ref, watch, onMounted } from 'vue'

const isDark = ref(false)

export function useDarkMode() {
    function setTheme(dark) {
        isDark.value = dark
        if (dark) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
        localStorage.setItem('theme', dark ? 'dark' : 'light')
    }

    function toggle() {
        setTheme(!isDark.value)
    }

    onMounted(() => {
        const stored = localStorage.getItem('theme')
        if (stored) {
            setTheme(stored === 'dark')
        } else {
            setTheme(window.matchMedia('(prefers-color-scheme: dark)').matches)
        }
    })

    return { isDark, toggle, setTheme }
}
