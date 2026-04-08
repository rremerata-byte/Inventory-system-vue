import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: [
        'bg-[#f7f6f2]',
        'bg-[#ece9e2]',
        'bg-[#e8f5f0]',
        'bg-[#f0faf5]',
        'bg-[#fef6e4]',
        'bg-[#fdecea]',
        'bg-[#f2f0eb]',
        'bg-[#fafaf8]',
        'bg-[#f0ede6]',
        'bg-[#1D9E75]',
        'bg-[#378ADD]',
        'bg-[#EF9F27]',
        'bg-[#E24B4A]',
        'bg-[#1c1c1c]',
        'text-[#f7f6f2]',
        'text-[#1c1c1c]',
        'text-[#777]',
        'text-[#888]',
        'text-[#999]',
        'text-[#bbb]',
        'text-[#ccc]',
        'text-[#333]',
        'text-[#444]',
        'text-[#555]',
        'text-[#0a6644]',
        'text-[#085041]',
        'text-[#7a4a00]',
        'text-[#7b1d1d]',
        'text-[#1D9E75]',
        'text-[#378ADD]',
        'text-[#EF9F27]',
        'text-[#E24B4A]',
        'border-[#ece9e2]',
        'border-[#e0ddd6]',
        'border-[#a8dcc8]',
        'border-[#f5c842]',
        'border-[#f5b9b5]',
        'border-[#f0ede6]',
        'border-[#f7f6f2]',
        'rounded-xl',
        'rounded-full',
        'rounded-md',
        'rounded-l-xl',
        'tracking-widest',
        'font-mono',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
