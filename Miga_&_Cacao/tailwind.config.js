import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                espresso: '#291A16',
                chocolate: '#493025',
                cacao: '#79523C',
                caramel: '#BD8245',
                cream: '#F1E5D2',
                gold: '#D6B77A',
                ivory: '#FBF7F1',
            },
            fontFamily: {
                sans: ['Lato', ...defaultTheme.fontFamily.sans],
                display: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                body: ['Lato', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                soft: '0 30px 70px -35px rgba(41, 26, 22, 0.45)',
                card: '0 20px 45px -30px rgba(41, 26, 22, 0.35)',
            },
        },
    },

    plugins: [forms, typography],
};
