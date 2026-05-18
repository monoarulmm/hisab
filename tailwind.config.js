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
            'bangla': ['Hind Siliguri', 'sans-serif'], // আপনার ফন্ট কনফিগারেশন
        },
    },
  },
  plugins: [],
}