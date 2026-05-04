/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}", // This covers all subfolders in src
  ],
  theme: {
    extend: {
      colors: {
        indigo: {
          700: '#4338ca',
          800: '#3730a3',
          900: '#312e81',
          950: '#1e1b4b',
        },
      },
    },
  },
  plugins: [],
}













// /** @type {import('tailwindcss').Config} */
// export default {
//   content: ["./src/**/*.{js,jsx}"],
//   theme: { extend: {} },
//   plugins: [],
// }


// export default {
//   content: [],
//   theme: {
//     extend: {},
//   },
//   plugins: [],
// }


