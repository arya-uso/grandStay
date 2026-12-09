// Purpose: tell Tailwind where React markup lives and define the small shared GrandStay design token set.
/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{js,jsx}'],
  theme: { extend: { colors: { ink: '#24372f', moss: '#586d59', cream: '#f7f7f2', sand: '#e9e8de' }, fontFamily: { sans: ['DM Sans', 'sans-serif'], display: ['Playfair Display', 'serif'] } } },
  plugins: [],
}
