/* global bootstrap: false */
(() => {
  'use strict'
  const tooltipTriggerList = Array.from(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  tooltipTriggerList.forEach(tooltipTriggerEl => {
    new bootstrap.Tooltip(tooltipTriggerEl)
  })
})()

(() => {
  'use strict'

  const storedTheme = localStorage.getItem('theme')
  const getPreferredTheme = () => {
    if (storedTheme) {
      return storedTheme
    }
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
  }

  const setTheme = function (theme) {
    if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      document.documentElement.setAttribute('data-bs-theme', 'dark')
    } else {
      document.documentElement.setAttribute('data-bs-theme', theme)
    }
  }

  setTheme(getPreferredTheme())

  // Event listener toggle
  const themeToggle = document.querySelectorAll('[data-bs-theme-value]')
  themeToggle.forEach(toggle => {
    toggle.addEventListener('click', () => {
      const theme = toggle.getAttribute('data-bs-theme-value')
      localStorage.setItem('theme', theme)
      setTheme(theme)
    })
  })
})()

document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.getElementById("sidebar");
  const toggleButton = document.getElementById("sidebarToggle");

  if (toggleButton && sidebar) {
    toggleButton.addEventListener("click", function () {
      sidebar.classList.toggle("sidebar-collapsed");

      // Simpan status di localStorage agar tetap setelah reload
      if (sidebar.classList.contains("sidebar-collapsed")) {
        localStorage.setItem("sidebarState", "collapsed");
      } else {
        localStorage.setItem("sidebarState", "expanded");
      }
    });

    // Cek status terakhir
    if (localStorage.getItem("sidebarState") === "collapsed") {
      sidebar.classList.add("sidebar-collapsed");
    }
  }
});




