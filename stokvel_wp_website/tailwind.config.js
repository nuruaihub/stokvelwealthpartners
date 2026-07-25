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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                'workSans' : [ "Work Sans", "sans-serif"] , 
               
            },  

            colors : {
                // New SWP Color Palette
                primaryColor : '#1e3a5f',        // Deep Navy Blue
                primaryDark : '#0f1f3d',         // Darker Navy
                secondaryColor : '#d4af37',      // Rich Gold
                goldLight : '#f4e4bc',           // Light Gold
                accentColor : '#2563eb',         // Vibrant Blue
                ThirdColor : '#2563eb',          // Vibrant Blue (legacy support)
            },

            backgroundImage: {
                'hero-gradient': 'linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%)',
                'gold-gradient': 'linear-gradient(135deg, #d4af37 0%, #f4e4bc 100%)',
                'glass-gradient': 'linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%)',
                'navy-gradient': 'linear-gradient(180deg, #1e3a5f 0%, #0f1f3d 100%)',
            },

            backdropBlur: {
                xs: '2px',
            },

            animation: {
                'float': 'float 3s ease-in-out infinite',
                'pulse-slow': 'pulse 3s ease-in-out infinite',
                'slide-up': 'slideUp 0.5s ease-out',
                'slide-in': 'slideIn 0.4s ease-out',
                'fade-in': 'fadeIn 0.6s ease-out',
            },

            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(30px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideIn: {
                    '0%': { transform: 'translateX(-30px)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
            },
 
        },
    },

    plugins: [forms, typography],
};
