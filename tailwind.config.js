/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php', 
    './resources/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        burgundy: {
        50:  '#fdf2f4',
        100: '#f9d9df',
        200: '#f3b3bf',
        300: '#ec8d9f',
        400: '#e5677f',
        500: '#8b1e3f', // original
        600: '#731833',
        700: '#5b1227',
      },
       butter: {
  50: '#fffbe0',   // very soft cream for text/background
  100: '#fff3b8',  
  500: '#f8e16c',  // main accent
  600: '#f3d948',  // hover
},
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
      },
    },
  },
  plugins: [],
}
