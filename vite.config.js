import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import path from 'path';
import { copyFileSync, existsSync, mkdirSync, readdirSync, statSync } from 'fs';

// Function to copy files recursively
function copyFiles(src, dest) {
  if (!existsSync(dest)) {
    mkdirSync(dest, { recursive: true });
  }

  const files = readdirSync(src);

  for (const file of files) {
    const srcPath = path.join(src, file);
    const destPath = path.join(dest, file);

    const stat = statSync(srcPath);

    if (stat.isDirectory()) {
      copyFiles(srcPath, destPath);
    } else {
      copyFileSync(srcPath, destPath);
    }
  }
}

// Copy resources/img to public/img if the source directory exists
const imgSrcDir = path.resolve(__dirname, 'resources/img');
const imgDestDir = path.resolve(__dirname, 'public/images');
if (existsSync(imgSrcDir)) {
  copyFiles(imgSrcDir, imgDestDir);
  console.log("Moved files as part of Vite build");
}

export default defineConfig({
  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/js/app.js',
        'resources/js/admin.ts',
        'resources/css/app.css',
        'resources/css/admin.css'
      ],
      refresh: true,
      // Use a minimal subdirectory as required by the plugin
      buildDirectory: 'build'
    }),
    vue(),
  ],
  server: {
    watch: {
      usePolling: true,
      interval: 1000,
    },
  },
  resolve: {
    alias: {
      '@sass': path.resolve(__dirname, 'resources/sass'),
      '@': path.resolve(__dirname, 'resources/js'),
    },
  },
  build: {
    // Configure output directories
    outDir: 'public',
    emptyOutDir: false,
    assetsDir: '',
    rollupOptions: {
      output: {
        entryFileNames: 'js/[name].js',
        chunkFileNames: 'js/[name].js',
        assetFileNames: (assetInfo) => {
          // Place CSS files in the css directory
          if (assetInfo.name.endsWith('.css')) {
            return 'css/[name][extname]';
          }
          // Place image files in the images directory
          if (/\.(png|jpe?g|gif|svg|webp|ico)$/.test(assetInfo.name)) {
            return 'images/[name][extname]';  // Changed from 'images/' to 'img/'
          }
          // Place font files in the fonts directory
          if (/\.(woff|woff2|eot|ttf|otf)$/.test(assetInfo.name)) {
            return 'fonts/[name][extname]';
          }
          // Place everything else in the assets directory
          return 'assets/[name][extname]';
        },
        // Code splitting configuration
        manualChunks: {
          'primevue': ['primevue'],
          'vendor': ['vue', 'vue-router', 'vuex', 'axios']
        }
      }
    }
  },
  // Disable the default public directory copy
  publicDir: false,
});
