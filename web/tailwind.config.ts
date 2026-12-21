import type { Config } from "tailwindcss";

export default {
  content: [
    "./src/pages/**/*.{js,ts,jsx,tsx,mdx}",
    "./src/components/**/*.{js,ts,jsx,tsx,mdx}",
    "./src/app/**/*.{js,ts,jsx,tsx,mdx}",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: "#f4fbea",
          100: "#e4f6d0",
          200: "#c9eda5",
          300: "#a8e075",
          400: "#89d04a",
          500: "#79b835",
          600: "#5c9424",
          700: "#48711f",
          800: "#3b5a1e",
          900: "#334d1d",
          950: "#192a0b",
        },
        background: "var(--background)",
        foreground: "var(--foreground)",
      },
      fontFamily: {
        sans: ["var(--font-rubik)", "system-ui", "sans-serif"],
      },
    },
  },
  plugins: [],
} satisfies Config;