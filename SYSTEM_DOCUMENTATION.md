# Inventory System Documentation

## Overview
This is a full-stack Inventory System built with Laravel (backend) and Vue.js (frontend). It supports user authentication, role-based access (admin vs staff), product management, inventory stock control, sales tracking, categories, and activity logs.

## System Flow
1. User opens the application and lands on the login/register page under `GuestLayout`.
2. User authenticates via `/login` or `/register`; session cookie (`laravel_session`) and CSRF token are set.
3. After login, `authStore` fetches `/api/user` and commits user role (`admin` or `staff`).
4. Router guard redirects user to `/admin/dashboard` or `/user/dashboard` based on role.
5. User interacts with the UI to perform actions:
   - Admin: manage products (`/admin/products`), stock (`/admin/stock`), sales (`/admin/sales`), categories (`/admin/categories`).
   - Staff: view products (`/user/products`), view sales (`/user/sales`), daily reports (`/user/sales/daily-report`).
6. Actions trigger API calls (e.g., `/api/products`, `/api/stock/add`, `/api/sales`) with axios interceptor adding credentials and handling errors.
7. Backend controllers (ProductController, SaleController, CategoryController, DashboardController) process requests, update database, and record activity logs.
8. After state-changing operations, frontend updates local stores and UI, showing success/error messages.
9. Logout from AppLayout invokes `/logout`, clears `authStore`, and returns to guest path.

## Key Modules
- Auth & Roles:
  - Login, registration, password reset, email verification.
  - Role-based routing and page access (`admin` / `staff`).
  - Logout with confirmation.
- Products:
  - CRUD via `/api/products` and admin UI.
  - Stock, min_stock, price, unit_cost, category, description.
- Stock:
  - Admin stock list at `/admin/stock`.
  - Add stock by product via `/admin/stock/add`.
  - Stock status badges: `OUT OF STOCK`, `LOW STOCK`, `IN STOCK`.
- Sales:
  - Admin sales management (create, view, edit, delete) in `resources/js/views/admin/sales`.
  - Staff can only view sales list in `resources/js/views/user/sales`.
- Categories:
  - CRUD via `/api/categories` and UI routes.
- Dashboard:
  - Admin and staff dashboards with metrics.
- Activity Logging:
  - actions tracked on create/update/delete.



  

## Frontend Architecture
- Vue 3 + Pinia + Vue Router.
- Layouts:
  - `AppLayout.vue` for authenticated pages.
  - `GuestLayout.vue` for login/register.
- Router file: `resources/js/router/routes.js`.
- Stores: `resources/js/stores/authStore.js`.
- Axios config + interceptors in `resources/js/composables/useAxiosInterceptor.js`.

## Backend Architecture (Laravel)
- Models: User, Product, Category, Sale, ActivityLog.
- Controllers: ProductController, SaleController, CategoryController, DashboardController, etc.
- Routes in `routes/api.php` and `routes/web.php`.
- API middleware: `web`, `auth:web`, and role checks via route meta guard.

## Important Files
- `resources/js/views/admin/stock/Index.vue`: stock listing.
- `resources/js/views/admin/stock/Add.vue`: add stock form.
- `resources/js/views/admin/sales/Index.vue`: admin sales with edit/delete.
- `resources/js/views/user/sales/Create.vue`: staff view-only sales.
- `resources/js/layouts/AppLayout.vue`: main nav + logging.
- `resources/js/app.js`: router guard, auth initialize, axios settings.
- `resources/js/stores/authStore.js`: auth state and role check.

## Role-based behavior
- Admin:
  - `/admin/dashboard`, `/admin/products`, `/admin/stock`, `/admin/sales`, etc.
  - full CRUD for products, stock add, sales record/edit/delete.
- Staff:
  - can view `/user/products`, `/sales`, `/user/sales/daily-report`.
  - no create/edit/delete on sales/stock.

## Current Improvements Completed
- Logout confirmation flow in `AppLayout.vue`.
- Stock module reorganized:
  - list page + add stock page (no create-product in stock page now).
- Sales module role restrictions:
  - only admin sees action buttons and can access admin routes.
  - staff has read-only sales UI.

## Getting Started
1. Clone repo.
2. Install PHP dependencies: `composer install`.
3. Install JS dependencies: `npm install`.
4. Configure `.env`, database, and run migrations + seeders.
5. Run backend server: `php artisan serve`.
6. Run frontend builder: `npm run dev`.

## Notes
- The system uses session auth with CSRF token management in `resources/js/app.js`.
- Requests to protected endpoints require login and role-permission checks.
- Update `authStore` when user logs in/out for correct router behavior.

## System Explanation (Detailed)
1. User Authentication
   - On app load (`resources/js/app.js`), the app checks the stored user in `authStore` and calls `/api/user` to validate.
   - A middleware guard in the router checks `requiresAuth` and `requiresRole` to protect pages.
   - Logout route calls `/logout`, clears `authStore`, and returns to login.

2. Authorization Model
   - User record from login includes `role` (`admin` or `staff`).
   - `authStore.isAdmin` is derived from `user.role === 'admin'`.
   - Vue route definitions carry `meta.requiresRole` for admin-only pages.

3. Product & Stock Flow
   - `/api/products` provides all products used in stock and product pages.
   - `/admin/stock` shows live stock status.
   - `/admin/stock/add` adds stock via `/api/stock/add` (controller increments `stock`).
   - `ProductController` handles creation, update, delete, and stock add.

4. Sales Flow
   - `/api/sales` is used by all sale views. Admin can CRUD; staff can read only.
   - In admin pages, actions call `/api/sales` POST, PUT, DELETE.
   - Sales update product stock inside backend logic via `SaleController` (if implemented that way). Check `SaleController` for business rules.

5. Layout & Navigation
   - `AppLayout.vue` displays nav links based on role (admin includes management pages).
   - Confirm logout modal exists on the header logout button.
   - Guest layout used for auth routes (login/register) without nav.

6. Data and API
   - Backend Laravel uses Eloquent models + API resources.
   - Frontend uses axios with `withCredentials` for session cookies.
   - CSRF token is acquired from meta or `/csrf-token` provider.

## Recent Updates (2026-04-04)
- Reverted `Dashboard.vue` to original design (classic metric cards, SVG analytics, stock category bars).
- Added `USECASE.mb` with Admin dashboard use cases.
- Added robust `InventoryDoughnutChart` and `RevenueLineChart` components via `vue-chartjs` in intermediate updates.
- Fixed `inStock` prop typing: numeric cast from API item values.
- Added full-screen gradient background option in dashboard design branch.
- Removed admin `/admin/stock` nav link from `AppLayout` top nav as requested.
- Ensured build passes with `npm run build` after every change.

---

*Generated by GitHub Copilot based on the current code state.*
