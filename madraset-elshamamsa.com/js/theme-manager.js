/**
 * Theme Manager
 * Handles dark/light theme switching and persistence for Madraset Elshamamsa
 * 
 * Features:
 * - Detects system preference on first visit
 * - Persists user choice in localStorage
 * - Applies theme before page render to prevent FOUC
 * - Provides global toggleTheme() function
 */

(function () {
    'use strict';

    const STORAGE_KEY = 'madraset-theme';
    const THEME_ATTR = 'data-mdb-theme';
    const THEMES = {
        LIGHT: 'light',
        DARK: 'dark'
    };

    /**
     * Get the current theme from localStorage or system preference
     * @returns {string} 'light' or 'dark'
     */
    function getInitialTheme() {
        // Check localStorage first
        const storedTheme = localStorage.getItem(STORAGE_KEY);
        if (storedTheme === THEMES.LIGHT || storedTheme === THEMES.DARK) {
            return storedTheme;
        }

        // Fall back to system preference
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return THEMES.DARK;
        }

        // Default to light
        return THEMES.LIGHT;
    }

    /**
     * Apply theme to the document
     * @param {string} theme - 'light' or 'dark'
     */
    function applyTheme(theme) {
        const html = document.documentElement;
        html.setAttribute(THEME_ATTR, theme);
        html.setAttribute('data-bs-theme', theme); // For Bootstrap 5.3+ compatibility

        // Store the theme
        localStorage.setItem(STORAGE_KEY, theme);

        // Dispatch custom event for other scripts to listen to
        window.dispatchEvent(new CustomEvent('themeChanged', {
            detail: { theme: theme }
        }));
    }

    /**
     * Toggle between light and dark themes
     */
    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute(THEME_ATTR) || THEMES.LIGHT;
        const newTheme = currentTheme === THEMES.LIGHT ? THEMES.DARK : THEMES.LIGHT;
        applyTheme(newTheme);

        // Update toggle button icon if it exists
        updateToggleIcon(newTheme);
    }

    /**
     * Update the theme toggle button icon
     * @param {string} theme - Current theme
     */
    function updateToggleIcon(theme) {
        const sunIcon = document.getElementById('theme-icon-sun');
        const moonIcon = document.getElementById('theme-icon-moon');

        if (sunIcon && moonIcon) {
            if (theme === THEMES.DARK) {
                sunIcon.style.display = 'inline-block';
                moonIcon.style.display = 'none';
            } else {
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'inline-block';
            }
        }
    }

    /**
     * Initialize theme on page load
     */
    function initTheme() {
        const initialTheme = getInitialTheme();
        applyTheme(initialTheme);

        // Update icon when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                updateToggleIcon(initialTheme);
            });
        } else {
            updateToggleIcon(initialTheme);
        }
    }

    // Apply theme immediately to prevent FOUC
    initTheme();

    // Listen for system theme changes
    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
            // Only auto-switch if user hasn't manually set a preference
            if (!localStorage.getItem(STORAGE_KEY)) {
                const newTheme = e.matches ? THEMES.DARK : THEMES.LIGHT;
                applyTheme(newTheme);
                updateToggleIcon(newTheme);
            }
        });
    }

    // Expose toggleTheme globally
    window.toggleTheme = toggleTheme;

    // Expose getCurrentTheme for other scripts
    window.getCurrentTheme = function () {
        return document.documentElement.getAttribute(THEME_ATTR) || THEMES.LIGHT;
    };

})();
