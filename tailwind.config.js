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
            colors: {
                primary: {
                    DEFAULT: '#1b348c',
                    50: '#eef1fa',
                    100: '#d5dbf2',
                    200: '#a8b5e4',
                    300: '#7b8fd6',
                    400: '#4e69c8',
                    500: '#1b348c',
                    600: '#172d78',
                    700: '#132564',
                    800: '#0f1d50',
                    900: '#0b153c',
                },
                accent: {
                    DEFAULT: '#f37b0a',
                    50: '#fff4e6',
                    100: '#ffe0b3',
                    200: '#ffcc80',
                    300: '#ffb74d',
                    400: '#f9961c',
                    500: '#f37b0a',
                    600: '#d96a06',
                    700: '#b85704',
                    800: '#974503',
                    900: '#763402',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
