/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  darkMode: 'class', // <--- WAJIB ADA BARIS INI
  theme: {
    extend: {},
  },
  plugins: [],
}