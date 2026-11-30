import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Exact Sage Green Palette
                'sage-bg': '#EEFED7',
                'sage-heading': '#93BC56',
                'sage-sub': '#9ABC6B',
                'sage-accent': '#ABCB78',
                'sage-surface': '#FFFFFF',
                sage: {
                    bg: '#EEFED7',
                    heading: '#93BC56',
                    sub: '#9ABC6B',
                    accent: '#ABCB78',
                    surface: '#FFFFFF',
                    dark: '#486622',
                    darker: '#2D4419',
                    light: '#F4FDE8',
                },
            },
        },
    },

    plugins: [forms],
};
