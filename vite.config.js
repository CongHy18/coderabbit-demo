import nasani from "@nasani/vite-plugin";
import tailwindcss from "@tailwindcss/vite";
import { defineConfig } from "vite";

export default defineConfig({
  plugins: [
    tailwindcss(),

    nasani({
      input: [
        "assets/vite/js/app.js",
        "assets/vite/css/app.css",
      ],
      
      publicDirectory: "/assets/vite",
      refresh: true,
    }),
  ],
});