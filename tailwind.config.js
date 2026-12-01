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
                apple: {
                    bg: '#F5F5F7',
                    card: '#FFFFFF',
                    ink: '#1D1D1F',
                    muted: '#6E6E73',
                    subtle: '#86868B',
                    blue: '#0071E3',
                    blueHover: '#0077ED',
                    green: '#248A3D',
                    orange: '#C93400',
                    red: '#D70015',
                    border: '#D2D2D7',
                },
            },
            fontFamily: {
                sans: ['-apple-system', 'BlinkMacSystemFont', 'SF Pro Text', 'Inter', ...defaultTheme.fontFamily.sans],
                display: ['-apple-system', 'BlinkMacSystemFont', 'SF Pro Display', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'apple': '0 2px 12px rgba(0, 0, 0, 0.04)',
                'apple-md': '0 8px 24px rgba(0, 0, 0, 0.06)',
                'apple-lg': '0 18px 40px rgba(0, 0, 0, 0.08)',
            }
        },
    },

    plugins: [forms],
};
