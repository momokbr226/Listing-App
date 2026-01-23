function setThemeOnLoad() {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches

    if (
        localStorage.theme === 'dark' ||
        (!localStorage.theme && prefersDark)
    ) {
        document.documentElement.classList.add('dark')
    } else {
        document.documentElement.classList.remove('dark')
    }
}

function switchTheme() {
    const isDark = document.documentElement.classList.contains('dark')

    if (isDark) {
        document.documentElement.classList.remove('dark')
        localStorage.theme = 'light'
    } else {
        document.documentElement.classList.add('dark')
        localStorage.theme = 'dark'
    }
}

export { setThemeOnLoad, switchTheme }
