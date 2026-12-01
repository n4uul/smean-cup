import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    safelist: ['animate-float'],
    theme: {
        extend: {
            colors: {
                garuda: {
                    obsidian: '#111315',
                    pitch: '#1E3F20',
                    mint: '#2ECC71',
                    gold: '#F1C40F',
                    white: '#F8F9FA',
                },
            },
            fontFamily: {
                display: ['"Bebas Neue"', ...defaultTheme.fontFamily.sans],
                heading: ['"Montserrat"', ...defaultTheme.fontFamily.sans],
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [forms],
};
