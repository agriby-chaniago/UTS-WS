import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./vendor/laravel/jetstream/**/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./resources/css/**/*.css",
    ],

    theme: {
        extend: {
            colors: {
                primary: "#778873",
                accent: "#A1BC98",
                surface: "#D2DCB6",
                background: "#F1F3E0",
                text: "#333333",
                white: "#FFFFFF",
            },
            fontFamily: {
                sans: ["Poppins", ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                md: "8px",
                lg: "12px",
            },
            transitionDuration: {
                150: "150ms",
                200: "200ms",
                250: "250ms",
            },
            zIndex: {
                10: "10",
                50: "50",
                100: "100",
            },
        },
    },

    plugins: [forms, typography],
};
