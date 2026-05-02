# Vite

## Goals

1. ✅ Static assets managament (bundling, minification, slug addition for caching ...)
2. ✅ Managing MDB as a set of packages with tree-shaking to include only what I need => import MDB from npm/ESM instead of the current full files
3. Tree shaking (in scripts and styles, e.g. MDB plugins, icons of fa ...)
   - Check (test) CSS => move all CSS includes to the base file to control overrides and optimizations ... then dilute the safe list
4. Images management by imagetools (resizing and size / format updates)
5. Optimizing fonts
6. Vite’s dev server / HMR
   - Test based on the walkthrough
7. Automation / CI to generate, upload, and include new files

## Plan

1. ✅ Add package.json and vite.config.js.
2. ✅ Create frontend/app.js and frontend/app.scss.
3. ✅ Build to a build/ folder with manifest.json.
4. Migrate MDB from checked-in bundles to npm imports.
5. Add a separate image optimization step for repo images and CDN uploads.
