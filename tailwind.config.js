import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** Token warna & tipografi diambil dari halaman Komponen di Figma TemuDinus. */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: { DEFAULT: '#1e40af', strong: '#1e3a8a', subtle: '#dbeafe' },
                ink: { DEFAULT: '#0f172a', secondary: '#334155', muted: '#64748b' },
                line: '#e2e8f0',
                canvas: '#f8fafc',
                sukses: { DEFAULT: '#15803d', subtle: '#dcfce7' },
                bahaya: { DEFAULT: '#b91c1c', subtle: '#fee2e2' },
                netral: { subtle: '#f1f5f9' },
            },
            boxShadow: {
                raised: '0 1px 3px 0 rgb(15 23 41 / 0.08)',
                pop: '0 12px 32px -8px rgb(15 23 41 / 0.18)',
            },
            fontSize: {
                micro: ['11px', '1.5'],
            },
        },
    },
    plugins: [forms],
};
