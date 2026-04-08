// Layout Components
import AppLayout from '@/layouts/AppLayout.vue'
import GuestLayout from '@/layouts/GuestLayout.vue'

// Auth Pages
import Login from '@/views/auth/Login.vue'
import Register from '@/views/auth/Register.vue'
import ForgotPassword from '@/views/auth/ForgotPassword.vue'
import ResetPassword from '@/views/auth/ResetPassword.vue'
import VerifyEmail from '@/views/auth/VerifyEmail.vue'
import ConfirmPassword from '@/views/auth/ConfirmPassword.vue'

// Dashboard Pages
import AdminDashboard from '@/views/admin/Dashboard.vue'
import StaffDashboard from '@/views/user/Dashboard.vue'
import Welcome from '@/views/Welcome.vue'

// Admin Pages
import AdminProductsIndex from '@/views/admin/products/Index.vue'
import AdminProductsCreate from '@/views/admin/products/Create.vue'
import AdminProductsEdit from '@/views/admin/products/Edit.vue'
import AdminProductsShow from '@/views/admin/products/Show.vue'
import SalesCreate from '@/views/admin/sales/Create.vue'
import StockIndex from '@/views/admin/stock/Index.vue'
import StockAdd from '@/views/admin/stock/Add.vue'
import StockSold from '@/views/admin/stock/Sold.vue'
import PurchaseOrdersIndex from '@/views/admin/purchase-orders/Index.vue'
import PurchaseOrdersCreate from '@/views/admin/purchase-orders/Create.vue'

// Categories
import CategoriesIndex from '@/views/categories/Index.vue'
import CategoriesCreate from '@/views/categories/Create.vue'
import CategoriesEdit from '@/views/categories/Edit.vue'

// Products
import ProductsIndex from '@/views/products/Index.vue'
import ProductsCreate from '@/views/admin/products/Create.vue'
import ProductsEdit from '@/views/admin/products/Edit.vue'
import ProductsShow from '@/views/admin/products/Show.vue'
import UserProductsIndex from '@/views/user/products/Index.vue'

// Sales
import SalesIndex from '@/views/admin/sales/Index.vue'
import SalesShow from '@/views/admin/sales/Show.vue'
import SalesEdit from '@/views/admin/sales/Edit.vue'
import UserSalesCreate from '@/views/user/sales/Create.vue'

// Logs & Profile
import LogsIndex from '@/views/logs/Index.vue'
import ProfileEdit from '@/views/profile/Edit.vue'

// Settings
import Settings from '@/views/Settings.vue'

const routes = [
    // Guest Routes
    {
        path: '/login',
        component: Login,
        meta: { layout: GuestLayout }
    },
    {
        path: '/register',
        component: Register,
        meta: { layout: GuestLayout }
    },
    {
        path: '/forgot-password',
        component: ForgotPassword,
        meta: { layout: GuestLayout }
    },
    {
        path: '/reset-password/:token',
        component: ResetPassword,
        meta: { layout: GuestLayout }
    },
    {
        path: '/verify-email',
        component: VerifyEmail,
        meta: { layout: GuestLayout }
    },
    {
        path: '/confirm-password',
        component: ConfirmPassword,
        meta: { layout: GuestLayout }
    },

    // Welcome
    {
        path: '/',
        component: Welcome,
    },
    {
        path: '/dashboard',
        component: StaffDashboard,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'staff' }
    },

    // Admin Routes (require auth and admin role)
    {
        path: '/admin/dashboard',
        component: AdminDashboard,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products',
        component: AdminProductsIndex,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products/create',
        component: AdminProductsCreate,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products/:id',
        component: AdminProductsShow,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products/:id/edit',
        component: AdminProductsEdit,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/sales/create',
        component: SalesCreate,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/sales',
        name: 'admin-sales',
        alias: '/admin/sales/',
        component: SalesIndex,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/sales/:id',
        component: SalesShow,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/sales/:id/edit',
        component: SalesEdit,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/stock',
        component: StockIndex,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/stock/add',
        component: StockAdd,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/stock/sold',
        component: StockSold,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/purchase-orders',
        component: PurchaseOrdersIndex,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/purchase-orders/create',
        component: PurchaseOrdersCreate,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },

    // Categories (require auth)
    {
        path: '/categories',
        component: CategoriesIndex,
        meta: { layout: AppLayout, requiresAuth: true }
    },
    {
        path: '/categories/create',
        component: CategoriesCreate,
        meta: { layout: AppLayout, requiresAuth: true }
    },
    {
        path: '/categories/:id/edit',
        component: CategoriesEdit,
        meta: { layout: AppLayout, requiresAuth: true }
    },

    // Products (require auth)
    {
        path: '/products',
        component: ProductsIndex,
        meta: { layout: AppLayout, requiresAuth: true }
    },
    {
        path: '/admin/products',
        component: AdminProductsIndex,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products/create',
        component: ProductsCreate,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products/:id',
        component: ProductsShow,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/admin/products/:id/edit',
        component: ProductsEdit,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },
    {
        path: '/user/products',
        component: UserProductsIndex,
        meta: { layout: AppLayout, requiresAuth: true }
    },

    // Sales (require auth)
    {
        path: '/sales',
        component: SalesIndex,
        meta: { layout: AppLayout, requiresAuth: true }
    },
    {
        path: '/sales/:id',
        component: SalesShow,
        meta: { layout: AppLayout, requiresAuth: true }
    },
    {
        path: '/sales/:id/edit',
        component: SalesEdit,
        meta: { layout: AppLayout, requiresAuth: true }
    },
    {
        path: '/user/sales/create',
        component: UserSalesCreate,
        meta: { layout: AppLayout, requiresAuth: true }
    },

    // Logs (require auth)
    {
        path: '/logs',
        component: LogsIndex,
        meta: { layout: AppLayout, requiresAuth: true, requiresRole: 'admin' }
    },

    // Profile (require auth)
    {
        path: '/profile',
        component: ProfileEdit,
        meta: { layout: AppLayout, requiresAuth: true }
    },

    // Settings (require auth)
    {
        path: '/settings',
        component: Settings,
        meta: { layout: AppLayout, requiresAuth: true }
    },
]

export default routes
