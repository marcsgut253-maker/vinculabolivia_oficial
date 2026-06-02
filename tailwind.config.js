/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {

            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },

            colors: {

                primary: {
                    50: '#E0E7FF',
                    100: '#C7D2FE',
                    200: '#A5B4FC',
                    300: '#818CF8',
                    400: '#6366F1',
                    500: '#4F46E5',
                    600: '#4338CA',
                    700: '#3730A3',
                    800: '#312E81',
                    900: '#1E1B4B',
                },

                purplebrand: {
                    600: '#9333EA',
                    700: '#7C3AED',
                    800: '#6B21A8',
                },

                success: {
                    DEFAULT: '#10B981',
                    light: '#D1FAE5',
                },

                warning: {
                    DEFAULT: '#F59E0B',
                    light: '#FEF3C7',
                },

                danger: {
                    DEFAULT: '#EF4444',
                    light: '#FEE2E2',
                },

                graycustom: {
                    50: '#F9FAFB',
                    100: '#F3F4F6',
                    200: '#E5E7EB',
                    300: '#D1D5DB',
                    400: '#9CA3AF',
                    500: '#6B7280',
                    600: '#4B5563',
                    700: '#374151',
                    800: '#1F2937',
                    900: '#111827',
                },
            },

            boxShadow: {
                soft: '0 10px 25px rgba(0,0,0,0.08)',
                card: '0 8px 30px rgba(79,70,229,0.08)',
                glow: '0 0 25px rgba(79,70,229,0.35)',
            },

            borderRadius: {
                xl2: '1.25rem',
            },

            backgroundImage: {

                'hero-gradient':
                    'linear-gradient(to bottom right, #4F46E5, #4338CA, #6B21A8)',

                'cta-gradient':
                    'linear-gradient(to right, #4F46E5, #9333EA)',

                'founder-gradient':
                    'linear-gradient(to bottom right, #4F46E5, #7C3AED)',

                'how-gradient':
                    'linear-gradient(to bottom right, #F9FAFB, #E0E7FF)',
            },

            transitionTimingFunction: {
                smooth: 'cubic-bezier(0.4, 0, 0.2, 1)',
            },

            animation: {
                float: 'float 6s ease-in-out infinite',
                fadeIn: 'fadeIn 0.6s ease-in-out',
                pulseSoft: 'pulseSoft 3s infinite',
            },

            keyframes: {

                float: {
                    '0%, 100%': {
                        transform: 'translateY(0px)',
                    },

                    '50%': {
                        transform: 'translateY(-10px)',
                    },
                },

                fadeIn: {
                    from: {
                        opacity: '0',
                        transform: 'translateY(20px)',
                    },

                    to: {
                        opacity: '1',
                        transform: 'translateY(0px)',
                    },
                },

                pulseSoft: {

                    '0%, 100%': {
                        opacity: 1,
                    },

                    '50%': {
                        opacity: 0.7,
                    },
                },
            },
        },
    },

    plugins: [],
}