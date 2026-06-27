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
                    DEFAULT: '#8B1E24', // oklch(0.36 0.11 25)
                    foreground: '#FDFDFC',
                },
                background: '#F8F7F2', // oklch(0.972 0.012 80)
                foreground: '#3D3A38', // oklch(0.22 0.02 40)
                card: {
                    DEFAULT: '#FDFDFC', // oklch(0.985 0.008 80)
                    foreground: '#3D3A38',
                },
                popover: {
                    DEFAULT: '#FDFDFC',
                    foreground: '#3D3A38',
                },
                secondary: {
                    DEFAULT: '#EBEBE6', // oklch(0.92 0.02 70)
                    foreground: '#4A4745', // oklch(0.28 0.04 40)
                },
                muted: {
                    DEFAULT: '#F0EFEA', // oklch(0.94 0.012 75)
                    foreground: '#7A7875', // oklch(0.48 0.025 50)
                },
                accent: {
                    DEFAULT: '#E0DDD3', // oklch(0.88 0.035 65)
                    foreground: '#4A4745',
                },
                border: '#E5E1D9', // oklch(0.89 0.018 70)
                input: '#E5E1D9',
                ring: '#8B1E24',
                cream: '#F5F0E6', // oklch(0.96 0.018 80)
                sand: '#E3D4C0', // oklch(0.86 0.035 70)
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Playfair Display', 'serif'],
            },
            borderRadius: {
                lg: '0.625rem',
                md: 'calc(0.625rem - 2px)',
                sm: 'calc(0.625rem - 4px)',
            }
        },
    },

    plugins: [forms],
};
