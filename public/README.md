# React Vite Todo SPA

Requirements:
- Node 18+ recommended
- The Laravel API should be running (php artisan serve) and accessible.

Setup:
1. Copy or place this frontend-react folder next to your Laravel project (or wherever you want).
2. Set the API base if needed in .env (see below).
3. Install and run:

```bash
cd frontend-react
npm install
npm run dev
```

Environment:
- You can configure the API base by creating a .env in the frontend-react folder:

VITE_API_BASE=http://127.0.0.1:8000/api

By default the SPA will use http://127.0.0.1:8000/api.

Usage:
- Register or login.
- Use the todo list UI to create/edit/delete/toggle todos.