# React Vite Todo SPA — Integrated build (serve from Laravel)

This README explains how to build the React SPA and serve it from your Laravel app at /app.

1) Build the SPA for production
- From repository root (where `frontend-react` lives):

```bash
cd frontend-react
npm install
npm run build
```

- Vite will output the production files to `../public/spa` (i.e. `public/spa` in your Laravel project) because `vite.config.js` is configured that way with `base: '/spa/'`.

2) Serve with Laravel
- Start the Laravel server:

```bash
php artisan serve
```

- Visit: http://127.0.0.1:8000/app
  - This route serves `public/spa/index.html`.
  - Client-side routes inside the SPA work (catch-all route configured).

3) Development workflow
- For development you can still use the Vite dev server:
  - Run `npm run dev` inside `frontend-react` and set `VITE_API_BASE` to `http://127.0.0.1:8000/api` in `frontend-react/.env`.
  - The dev server runs on http://localhost:5173 (you will use CORS during dev).
- After you're ready to deploy, run `npm run build` and the production files will be placed in `public/spa`.

4) Notes & tips
- The SPA uses the base `/spa/`, so built asset URLs are correct when served from `/app` (via `/spa/...`).
- If you use a different public path or want the SPA served from the root, adjust `vite.config.js` `base` and Laravel route accordingly.
- If you serve the app behind a different domain or path in production, update `base` accordingly before building.
- If you see stale assets after building, run `npm run build` again and clear caches (browser cache).
