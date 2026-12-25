<?php

namespace App\Support;

use Illuminate\Support\Str;

final class AdminPermissions
{
    public const GUARD = 'web';

    public const DASHBOARD_VIEW = 'dashboard.view';

    public const ROLES_VIEW = 'roles.view';

    public const ROLES_CREATE = 'roles.create';

    public const ROLES_EDIT = 'roles.edit';

    public const ROLES_DELETE = 'roles.delete';

    public const PERMISSIONS_VIEW = 'permissions.view';

    public const PERMISSIONS_CREATE = 'permissions.create';

    public const PERMISSIONS_EDIT = 'permissions.edit';

    public const PERMISSIONS_DELETE = 'permissions.delete';

    public const USERS_VIEW = 'users.view';

    public const USERS_CREATE = 'users.create';

    public const USERS_EDIT = 'users.edit';

    public const USERS_DELETE = 'users.delete';

    public const CATEGORIES_VIEW = 'categories.view';

    public const CATEGORIES_CREATE = 'categories.create';

    public const CATEGORIES_EDIT = 'categories.edit';

    public const CATEGORIES_DELETE = 'categories.delete';

    public const PRODUCTS_VIEW = 'products.view';

    public const PRODUCTS_CREATE = 'products.create';

    public const PRODUCTS_EDIT = 'products.edit';

    public const PRODUCTS_DELETE = 'products.delete';

    public const SETTINGS_VIEW = 'settings.view';

    public const SETTINGS_EDIT = 'settings.edit';

    public const PAYMENTS_VIEW = 'payments.view';

    public const PAYMENTS_CREATE = 'payments.create';

    public const PAYMENTS_EDIT = 'payments.edit';

    public const PAYMENTS_DELETE = 'payments.delete';

    public const ORDERS_VIEW = 'orders.view';

    public const ORDERS_EDIT = 'orders.edit';

    public const ORDERS_PAYMENTS = 'orders.payments';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_SELLER = 'vendedor';

    public const ROLE_CUSTOMER = 'cliente';

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            self::DASHBOARD_VIEW,
            self::ROLES_VIEW,
            self::ROLES_CREATE,
            self::ROLES_EDIT,
            self::ROLES_DELETE,
            self::PERMISSIONS_VIEW,
            self::PERMISSIONS_CREATE,
            self::PERMISSIONS_EDIT,
            self::PERMISSIONS_DELETE,
            self::USERS_VIEW,
            self::USERS_CREATE,
            self::USERS_EDIT,
            self::USERS_DELETE,
            self::CATEGORIES_VIEW,
            self::CATEGORIES_CREATE,
            self::CATEGORIES_EDIT,
            self::CATEGORIES_DELETE,
            self::PRODUCTS_VIEW,
            self::PRODUCTS_CREATE,
            self::PRODUCTS_EDIT,
            self::PRODUCTS_DELETE,
            self::SETTINGS_VIEW,
            self::SETTINGS_EDIT,
            self::PAYMENTS_VIEW,
            self::PAYMENTS_CREATE,
            self::PAYMENTS_EDIT,
            self::PAYMENTS_DELETE,
            self::ORDERS_VIEW,
            self::ORDERS_EDIT,
            self::ORDERS_PAYMENTS,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::DASHBOARD_VIEW => 'Acceder al panel administrativo',
            self::ROLES_VIEW => 'Ver roles',
            self::ROLES_CREATE => 'Crear roles',
            self::ROLES_EDIT => 'Editar roles',
            self::ROLES_DELETE => 'Eliminar roles',
            self::PERMISSIONS_VIEW => 'Ver permisos',
            self::PERMISSIONS_CREATE => 'Crear permisos',
            self::PERMISSIONS_EDIT => 'Editar permisos',
            self::PERMISSIONS_DELETE => 'Eliminar permisos',
            self::USERS_VIEW => 'Ver usuarios',
            self::USERS_CREATE => 'Crear usuarios',
            self::USERS_EDIT => 'Editar usuarios',
            self::USERS_DELETE => 'Eliminar usuarios',
            self::CATEGORIES_VIEW => 'Ver categorías',
            self::CATEGORIES_CREATE => 'Crear categorías',
            self::CATEGORIES_EDIT => 'Editar categorías',
            self::CATEGORIES_DELETE => 'Eliminar categorías',
            self::PRODUCTS_VIEW => 'Ver productos',
            self::PRODUCTS_CREATE => 'Crear productos',
            self::PRODUCTS_EDIT => 'Editar productos',
            self::PRODUCTS_DELETE => 'Eliminar productos',
            self::SETTINGS_VIEW => 'Ver configuración de la tienda',
            self::SETTINGS_EDIT => 'Editar configuración de la tienda',
            self::PAYMENTS_VIEW => 'Ver pasarelas de pago',
            self::PAYMENTS_CREATE => 'Crear métodos de pago',
            self::PAYMENTS_EDIT => 'Editar métodos de pago',
            self::PAYMENTS_DELETE => 'Eliminar métodos de pago',
            self::ORDERS_VIEW => 'Ver pedidos',
            self::ORDERS_EDIT => 'Gestionar estados de pedidos',
            self::ORDERS_PAYMENTS => 'Verificar pagos de pedidos',
        ];
    }

    public static function label(string $permission): string
    {
        return self::labels()[$permission] ?? $permission;
    }

    /**
     * @return array<string, list<string>>
     */
    public static function defaultRoles(): array
    {
        return [
            self::ROLE_ADMIN => self::all(),
            self::ROLE_SELLER => [
                self::DASHBOARD_VIEW,
                self::CATEGORIES_VIEW,
                self::PRODUCTS_VIEW,
                self::PRODUCTS_CREATE,
                self::PRODUCTS_EDIT,
                self::ORDERS_VIEW,
                self::ORDERS_EDIT,
            ],
            self::ROLE_CUSTOMER => [],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function roleLabels(): array
    {
        return [
            self::ROLE_ADMIN => 'Administrador',
            self::ROLE_SELLER => 'Vendedor',
            self::ROLE_CUSTOMER => 'Cliente',
        ];
    }

    public static function roleLabel(string $role): string
    {
        return self::roleLabels()[$role] ?? Str::headline($role);
    }
}
