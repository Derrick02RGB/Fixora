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
                navy: {
                    DEFAULT: '#111B35',
                    light: '#1B2A52',
                    dark: '#0A1021',
                },
                brandBlue: {
                    DEFAULT: '#4778D8',
                    light: '#6590E8',
                    dark: '#3560BC',
                },
                tealBrand: {
                    DEFAULT: '#20B8A6',
                    light: '#3FD3C2',
                    dark: '#169989',
                },
                surface: {
                    DEFAULT: '#F3F6FC',
                    card: '#FFFFFF',
                    subtle: '#EDF2FA',
                }
            },
            fontFamily: {
                sans: ['Inter', 'Poppins', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'soft': '0 10px 30px -5px rgba(17, 27, 53, 0.06)',
                'glass': '0 8px 32px 0 rgba(31, 38, 135, 0.08)',
                'glow': '0 0 20px rgba(32, 184, 166, 0.35)',
            }
        },
    },

    plugins: [forms],
};
