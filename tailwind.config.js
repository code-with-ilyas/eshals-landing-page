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
                sans: ['Poppins', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Playfair Display"', 'Georgia', 'serif'],
            },
            colors: {
                brand: {
                    50: '#fdf3f5',
                    100: '#fbe5ea',
                    200: '#f6c3cf',
                    300: '#ee97ab',
                    400: '#e06483',
                    500: '#cc3f63',
                    600: '#b0264b',
                    700: '#931d3e',
                    800: '#7a1a36',
                    900: '#5c1429',
                    950: '#3d0c1b',
                },
                gold: {
                    300: '#e7c98a',
                    400: '#d9b264',
                    500: '#c69a3f',
                    600: '#a87e2c',
                },
                cream: '#faf6f0',
            },
        },
    },

    plugins: [forms],
};
