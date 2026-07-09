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
                gaming: ['Orbitron', 'sans-serif'],
                outfit: ['Outfit', 'sans-serif'],
            },
            colors: {
                gaming: {
                    cyan: '#00BCD4',
                    cyanDark: '#0097A7',
                    cyanDeep: '#006064',
                    orange: '#FF6B35',
                    orangeDark: '#c44a1a',
                    greenStart: '#1a6b3c',
                    greenEnd: '#22a85a',
                },
            },
        },
    },

    plugins: [forms],
};
