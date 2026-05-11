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
                sans: ['Inter', 'Arial', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#0056b3',
                    dark: '#004a9c',
                },
                secondary: {
                    DEFAULT: '#4B5563',
                    light: '#F3F4F6',
                },
                success: '#10B981',
                danger: {
                    DEFAULT: '#EF4444',
                    dark: '#DC2626',
                },
                ink: {
                    dark: '#111827',
                    DEFAULT: '#6B7280',
                    light: '#9CA3AF',
                },
                soft: { 
                    50: '#f8fafc', 100: '#eff6ff', 200: '#dbeafe', 300: '#93c5fd', 
                    400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 
                    800: '#1e40af', 900: '#1e3a8a' 
                }
            },
            fontSize: { 
                'xxl': ['1.75rem', { lineHeight: '2.25rem' }], 
                'xxxl': ['2rem', { lineHeight: '2.5rem' }], 
                'xxxxl': ['2.5rem', { lineHeight: '3rem' }] 
            }
        },
    },

    plugins: [forms],
};
