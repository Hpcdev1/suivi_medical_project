/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js}'],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      colors: {
        brand: {
          50: '#effcf9',
          100: '#d3f8f0',
          200: '#a9efe2',
          300: '#71e0cf',
          400: '#3ac8b8',
          500: '#1fada0',
          600: '#15897f',
          700: '#166d67',
          800: '#175755',
          900: '#174946',
        },
        ink: {
          700: '#1b4468',
          800: '#12304d',
          900: '#0b1f33',
        },
      },
      keyframes: {
        float: {
          '0%,100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-14px)' },
        },
        blob: {
          '0%,100%': { transform: 'translate(0,0) scale(1)' },
          '33%': { transform: 'translate(30px,-40px) scale(1.1)' },
          '66%': { transform: 'translate(-25px,25px) scale(.92)' },
        },
        fadeUp: {
          '0%': { opacity: 0, transform: 'translateY(28px)' },
          '100%': { opacity: 1, transform: 'translateY(0)' },
        },
        pulseRing: {
          '0%': { transform: 'scale(.9)', opacity: 0.6 },
          '100%': { transform: 'scale(1.8)', opacity: 0 },
        },
        shimmer: {
          '0%': { backgroundPosition: '-200% 0' },
          '100%': { backgroundPosition: '200% 0' },
        },
      },
      animation: {
        float: 'float 6s ease-in-out infinite',
        'float-slow': 'float 9s ease-in-out infinite',
        blob: 'blob 14s ease-in-out infinite',
        'fade-up': 'fadeUp .8s cubic-bezier(.2,.7,.2,1) both',
        'pulse-ring': 'pulseRing 2s ease-out infinite',
        shimmer: 'shimmer 2.2s linear infinite',
      },
    },
  },
  plugins: [],
}
