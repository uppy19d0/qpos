@php
$route = request()->route()->getName();
@endphp
<div class="sidebar">
    <!-- Menú lateral -->

    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @can('dashboard_view')
            <li class="nav-item">
                <a href="{{ route('backend.admin.dashboard') }}"
                    class="nav-link {{ $route === 'backend.admin.dashboard' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>Panel</p>
                </a>
            </li>
            @endcan

            @can('sale_create')
            <li class="nav-item">
                <a href="{{ route('backend.admin.cart.index') }}"
                    class="nav-link {{ $route === 'backend.admin.cart.index' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-cart-plus"></i>
                    <p>Punto de Venta</p>
                </a>
            </li>
            @endcan

            @if (auth()->user()->hasAnyPermission([
                'customer_create', 'customer_view', 'customer_update', 'customer_delete', 'customer_sales',
                'supplier_create', 'supplier_view', 'supplier_update', 'supplier_delete',
            ]))
            <li class="nav-item {{ request()->routeIs(['backend.admin.customers.*', 'backend.admin.suppliers.*']) ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="fas fa-user-circle nav-icon"></i>
                    <p>Personas<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    @canany(['customer_create','customer_view','customer_update','customer_delete'])
                    <li class="nav-item">
                        <a href="{{route('backend.admin.customers.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.customers.*') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Clientes</p>
                        </a>
                    </li>
                    @endcanany
                    @canany(['supplier_create','supplier_view','supplier_update','supplier_delete'])
                    <li class="nav-item">
                        <a href="{{route('backend.admin.suppliers.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.suppliers.*') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Proveedores</p>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endif

            @if (auth()->user()->hasAnyPermission([
                'product_create', 'product_view', 'product_update', 'product_delete', 'product_import', 'product_purchase',
            ]))
            <li class="nav-item {{ request()->routeIs(['backend.admin.products.*', 'backend.admin.brands.*', 'backend.admin.categories.*', 'backend.admin.units.*']) ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ request()->routeIs(['backend.admin.products.*', 'backend.admin.brands.*', 'backend.admin.categories.*', 'backend.admin.units.*']) ? 'active' : '' }}">
                    <i class="fas fa-box nav-icon"></i>
                    <p>Productos<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    @canany(['product_view','product_update','product_delete'])
                    <li class="nav-item">
                        <a href="{{route('backend.admin.products.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.products.index') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Lista de Productos</p>
                        </a>
                    </li>
                    @endcanany
                    @can('product_create')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.products.create')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.products.create') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Crear Producto</p>
                        </a>
                    </li>
                    @endcan
                    @can('product_import')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.products.import')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.products.import') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Importar Productos</p>
                        </a>
                    </li>
                    @endcan
                    @canany(['brand_create','brand_view','brand_update','brand_delete'])
                    <li class="nav-item">
                        <a href="{{route('backend.admin.brands.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.brands.*') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Marcas</p>
                        </a>
                    </li>
                    @endcanany
                    @canany(['category_create','category_view','category_update','category_delete'])
                    <li class="nav-item">
                        <a href="{{route('backend.admin.categories.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.categories.*') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Categorías</p>
                        </a>
                    </li>
                    @endcanany
                    @canany(['unit_create','unit_view','unit_update','unit_delete'])
                    <li class="nav-item">
                        <a href="{{route('backend.admin.units.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.units.*') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Unidades</p>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endif

            @can('sale_view')
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs('backend.admin.orders.*') ? 'menu-open' : '' }}">
                    <i class="fas fa-tags nav-icon"></i>
                    <p>Ventas<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{route('backend.admin.orders.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.orders.index') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Lista de Ventas</p>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan

            @canany(['purchase_create','purchase_view','purchase_update','purchase_delete'])
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs('backend.admin.purchase.*') ? 'menu-open' : '' }}">
                    <i class="fas fa-shopping-bag nav-icon"></i>
                    <p>Compras<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    @can('purchase_view')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.purchase.index')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.purchase.index') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Lista de Compras</p>
                        </a>
                    </li>
                    @endcan
                    @can('purchase_create')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.purchase.create')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.purchase.create') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Registrar Compra</p>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @canany(['reports_summary', 'reports_sales', 'reports_inventory'])
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->routeIs(['backend.admin.sale.report','backend.admin.sale.summery']) ? 'menu-open' : '' }}">
                    <i class="fas fa-chart-bar nav-icon"></i>
                    <p>Reportes<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    @can('reports_summary')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.sale.summery')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.sale.summery') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Resumen de Ventas</p>
                        </a>
                    </li>
                    @endcan
                    @can('reports_sales')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.sale.report')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.sale.report') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Ventas</p>
                        </a>
                    </li>
                    @endcan
                    @can('reports_inventory')
                    <li class="nav-item">
                        <a href="{{route('backend.admin.inventory.report')}}"
                            class="nav-link {{ request()->routeIs('backend.admin.inventory.report') ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Inventario</p>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Configuración --}}
            @canany([
                'currency_create', 'currency_view', 'currency_update', 'currency_delete', 'currency_set_default',
                'role_create', 'role_view', 'role_update', 'role_delete', 'permission_view',
                'user_create', 'user_view', 'user_update', 'user_delete', 'user_suspend',
                'website_settings', 'contact_settings', 'socials_settings', 'style_settings',
                'custom_settings', 'notification_settings', 'website_status_settings', 'invoice_settings',
            ])
            <li class="nav-header">CONFIGURACIÓN</li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-cog nav-icon"></i>
                    <p>Configuración del Sitio<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('backend.admin.settings.website.general') }}?active-tab=website-info"
                            class="nav-link {{ $route === 'backend.admin.settings.website.general' ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Ajustes Generales</p>
                        </a>
                    </li>
                    @canany(['currency_create','currency_view','currency_update','currency_delete'])
                    <li class="nav-item">
                        <a href="{{ route('backend.admin.currencies.index') }}"
                            class="nav-link {{ request()->routeIs('backend.admin.currencies.*') ? 'active' : '' }}">
                            <i class="fas fa-coins nav-icon"></i>
                            <p>Moneda</p>
                        </a>
                    </li>
                    @endcanany
                    @canany(['role_create','role_view','role_update','role_delete','permission_view'])
                    <li class="nav-item">
                        <a href="#" class="nav-link d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-chevron-circle-right nav-icon"></i> Roles y Permisos</span>
                            <span><i class="fas fa-angle-left right"></i></span>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('role_view')
                            <li class="nav-item">
                                <a href="{{ route('backend.admin.roles') }}"
                                    class="nav-link {{ $route === 'backend.admin.roles' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Roles</p>
                                </a>
                            </li>
                            @endcan
                            @can('permission_view')
                            <li class="nav-item">
                                <a href="{{ route('backend.admin.permissions') }}"
                                    class="nav-link {{ $route === 'backend.admin.permissions' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Permisos</p>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                    @endcanany
                    @canany(['user_create','user_view','user_update','user_delete','user_suspend'])
                    <li class="nav-item">
                        <a href="{{ route('backend.admin.users') }}"
                            class="nav-link {{ $route === 'backend.admin.users' ? 'active' : '' }}">
                            <i class="fas fa-circle nav-icon"></i>
                            <p>Gestión de Usuarios</p>
                        </a>
                    </li>
                    @endcanany
                </ul>
            </li>
            @endcanany
        </ul>
    </nav>
</div>