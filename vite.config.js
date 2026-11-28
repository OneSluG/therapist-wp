import { defineConfig } from "vite";
import { resolve, parse } from "path";
import fs from "fs";
import { ViteImageOptimizer } from "vite-plugin-image-optimizer";
import { createSvgIconsPlugin } from "vite-plugin-svg-icons";
import FullReload from "vite-plugin-full-reload";

// Автоматически собираем все .html файлы из корня (для режима статики)
function getHtmlInputs() {
  const files = fs.readdirSync(__dirname);
  const inputs = {};
  for (const file of files) {
    if (file.endsWith(".html")) {
      const name = parse(file).name;
      inputs[name] = resolve(__dirname, file);
    }
  }
  return inputs;
}

export default defineConfig(({ mode }) => {
  // Проверяем, запущен ли Vite в режиме WordPress (--mode wp)
  const isWp = mode === "wp";

  return {
    // Для статики и GitHub Pages нужен относительный путь './', для WP — стандартный '/'
    base: "./",

    resolve: {
      alias: {
        "@": resolve(__dirname, "src"),
        "@img": resolve(__dirname, "src/assets/img"),
        "@svg": resolve(__dirname, "src/assets/svg"),
      },
    },

    plugins: [
      // Перезагрузка страницы при изменении PHP (активна только в режиме WP)
      isWp && FullReload(["**/*.php"]),

      // Сборка SVG-спрайта из src/assets/svg
      createSvgIconsPlugin({
        iconDirs: [resolve(process.cwd(), "src/assets/svg")],
        symbolId: "icon-[dir]-[name]",
        svgoOptions: {
          plugins: [
            {
              name: "removeAttrs",
              params: {
                attrs: ["fill", "stroke"],
              },
            },
            {
              name: "addAttributesToSVGElement",
              params: {
                attributes: [{ fill: "currentColor" }],
              },
            },
          ],
        },
      }),

      // Оптимизация изображений
      ViteImageOptimizer({
        test: /\.(jpe?g|png|gif|tiff|webp|svg|avif)$/i,
        includePublic: false, // В WP папка public обычно не используется (сейчас изменил на true, default: !isWp)
        logStats: true,
        jpg: { quality: 80 },
        jpeg: { quality: 80 },
        png: { quality: 80 },
        webp: { quality: 80 },
        avif: { quality: 75 },
        svg: {
          multipass: true,
          plugins: [
            {
              name: "preset-default",
              params: {
                overrides: {
                  removeViewBox: false,
                  cleanupIds: false,
                },
              },
            },
            "removeDimensions",
          ],
        },
      }),
    ].filter(Boolean), // Убираем false из массива плагинов, если isWp === false

    // Настройки сервера разработки
    server: isWp
      ? {
          // Настройки для связки с LocalWP (kitchen.local)
          host: "localhost",
          port: 5173,
          strictPort: true,
          cors: true,
          origin: "http://localhost:5173",
          hmr: {
            host: "localhost",
            protocol: "ws",
          },
        }
      : {
          // Настройки для обычной вёрстки HTML
          port: 5173,
          open: false,
        },

    build: {
      outDir: resolve(__dirname, "dist"),
      emptyOutDir: true,
      manifest: isWp, // Генерируем dist/.vite/manifest.json только для WordPress
      cssMinify: true,
      rollupOptions: {
        // Для WP точкой входа служит scripts.js, для статики — все .html из корня
        input: isWp ? { main: resolve(__dirname, "src/js/scripts.js") } : getHtmlInputs(),
        output: {
          entryFileNames: "assets/js/[name]-[hash].js",
          chunkFileNames: "assets/js/[name]-[hash].js",
          assetFileNames: (assetInfo) => {
            const name = assetInfo.name || "";
            if (/\.(woff2?|ttf|otf|eot)$/i.test(name)) {
              return "assets/fonts/[name]-[hash][extname]";
            }
            if (/\.css$/i.test(name)) {
              return "assets/css/[name]-[hash][extname]";
            }
            if (/\.(png|jpe?g|gif|svg|webp|avif|ico)$/i.test(name)) {
              return "assets/img/[name]-[hash][extname]";
            }
            return "assets/[name]-[hash][extname]";
          },
        },
      },
    },
  };
});
