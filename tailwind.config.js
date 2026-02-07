/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                canvas: '#0c0f0f',
                surface: '#15191b',
                element: '#212729',
                primary: '#e3e8e8',
                secondary: 'rgba(227, 232, 232, 0.6)',
                accent: {
                    DEFAULT: '#eb474c',
                    contrast: '#000000',
                },
                error: '#eb4747',
                success: '#47eb8b',
                warning: '#ebb447',
                info: '#4799eb',
                neutral: {
                    100: '#242828',
                    200: '#303635',
                    500: '#616b6b',
                    700: '#949e9e',
                    900: '#e4e7e7',
                },
                'border-color': 'rgba(255,255,255,0.15)',
            },
            fontFamily: {
                display: ['"Syncopate"', 'sans-serif'],
                body: ['"Outfit"', 'sans-serif'],
            },
            spacing: {
                'space-1': '0.25rem',
                'space-2': '0.5rem',
                'space-3': '0.75rem',
                'space-4': '1rem',
                'space-5': '1.5rem',
                'space-6': '2rem',
                'space-8': '3rem',
                'space-12': '4.5rem',
                'space-16': '6rem',
            },
            boxShadow: {
                '1': '0 4px 12px rgba(0,0,0,0.08), inset 0 -2px 4px rgba(0,0,0,0.02)',
                '2': '0 6px 16px rgba(0,0,0,0.1), inset 0 -4px 8px rgba(0,0,0,0.03)',
                '3': '0 10px 24px rgba(0,0,0,0.12), inset 0 -6px 12px rgba(0,0,0,0.04)',
                '4': '0 16px 32px rgba(0,0,0,0.14), inset 0 -8px 16px rgba(0,0,0,0.05)',
                'hover': '0 12px 32px rgba(0,0,0,0.16), inset 0 -6px 12px rgba(0,0,0,0.06)',
            },
            borderRadius: {
                'surface': '1rem', // Inferred for large rounded corners in claymorphism
                'element': '0.5rem', // Inferred for buttons/inputs
            },
            transitionDuration: {
                'fast': '250ms',
                'normal': '400ms',
                'slow': '600ms',
            },
        },
    },
    plugins: [],
};
