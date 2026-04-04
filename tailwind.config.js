import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './config/development.php',
    ],

    safelist: [
        // Colors used dynamically in development views
        'text-blue-500', 'text-purple-500', 'text-pink-500', 'text-amber-500',
        'bg-blue-400', 'bg-purple-400', 'bg-pink-400', 'bg-amber-400',
        'w-1.5', 'h-1.5',
        'bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-amber-500',
        'bg-orange-400', 'bg-gray-400',
        'w-2', 'h-2',
        // Dynamic color classes for health records & analytics
        'bg-green-100', 'bg-green-900', 'text-green-600', 'text-green-400',
        'bg-blue-100', 'bg-blue-900', 'text-blue-600', 'text-blue-400',
        'bg-purple-100', 'bg-purple-900', 'text-purple-600', 'text-purple-400',
        'bg-red-100', 'bg-red-900', 'text-red-600', 'text-red-400',
        'bg-amber-100', 'bg-amber-900', 'text-amber-600', 'text-amber-400',
        'bg-indigo-100', 'bg-indigo-900', 'text-indigo-600', 'text-indigo-400',
        'bg-pink-100', 'bg-pink-900', 'text-pink-600', 'text-pink-400',
        'text-green-700', 'text-green-300',
        'text-red-700', 'text-red-300',
        'text-amber-700', 'text-amber-300',
        // AI Insights concern level colors
        'bg-emerald-50', 'bg-emerald-500', 'bg-emerald-900/20', 'border-emerald-200', 'border-emerald-800',
        'text-emerald-700', 'text-emerald-300', 'text-emerald-500', 'text-emerald-400',
        'bg-blue-50', 'bg-blue-500', 'bg-blue-900/20', 'border-blue-200', 'border-blue-800',
        'text-blue-700', 'text-blue-300', 'text-blue-500',
        'bg-amber-50', 'bg-amber-500', 'bg-amber-900/20', 'border-amber-200', 'border-amber-800',
        'text-amber-700', 'text-amber-500',
        'bg-orange-50', 'bg-orange-500', 'bg-orange-900/20', 'border-orange-200', 'border-orange-800',
        'text-orange-700', 'text-orange-300', 'text-orange-500', 'text-orange-400',
        'bg-red-50', 'bg-red-500', 'bg-red-900/20', 'border-red-200', 'border-red-800',
        // AI Insights category bar colors
        'bg-indigo-500', 'bg-indigo-100', 'bg-indigo-900/30',
        'bg-pink-500', 'bg-pink-100', 'bg-pink-900/30',
        'bg-red-500', 'bg-red-100', 'bg-red-900/30',
        'bg-emerald-500', 'bg-emerald-100', 'bg-emerald-900/30',
        'bg-amber-500', 'bg-amber-100', 'bg-amber-900/30',
        'bg-orange-500', 'bg-orange-100', 'bg-orange-900/30',
        'bg-blue-500', 'bg-blue-100', 'bg-blue-900/30',
        'bg-gray-500', 'bg-gray-100', 'bg-gray-900/30',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
