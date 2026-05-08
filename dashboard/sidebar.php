<aside class="main-sidebar sidebar-dark-primary elevation-4">

<a href="/restaurant_system/dashboard/admin.php" class="brand-link text-center">
<span class="brand-text font-weight-light">
<i class="fas fa-utensils"></i> Restaurant POS
</span>
</a>

<div class="sidebar">

<div class="user-panel mt-3 pb-3 mb-3 d-flex">
<div class="info text-white">
<i class="fas fa-user-circle"></i>
<?= $_SESSION['user']['name']; ?>
</div>
</div>

<nav class="mt-2">
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

<li class="nav-item">
<a href="/restaurant_system/dashboard/admin.php" class="nav-link active">
<i class="nav-icon fas fa-tachometer-alt"></i>
<p>Dashboard</p>
</a>
</li>

<li class="nav-item">
<a href="/restaurant_system/auth/register.php" class="nav-link">
<i class="nav-icon fas fa-user-plus"></i>
<p>Create User</p>
</a>
</li>

<li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-hamburger"></i>
        <p>
            Categories
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="/restaurant_system/modules/categories/index.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>All Categories</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="/restaurant_system/modules/categories/create.php" class="nav-link">
                <i class="far fa-plus-square nav-icon"></i>
                <p>Create Category</p>
            </a>
        </li>

    </ul>
</li>



<li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-hamburger"></i>
        <p>
            Products
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="/restaurant_system/modules/products/index.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>All Products</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="/restaurant_system/modules/products/create.php" class="nav-link">
                <i class="far fa-plus-square nav-icon"></i>
                <p>Create Product</p>
            </a>
        </li>

    </ul>
</li>



<li class="nav-item">
<a href="/restaurant_system/modules/orders/pos.php" class="nav-link">
<i class="nav-icon fas fa-cash-register"></i>
<p>POS Orders</p>
</a>
</li>

<li class="nav-item">
<a href="/restaurant_system/modules/payments/pay.php" class="nav-link">
<i class="nav-icon fas fa-money-bill-wave"></i>
<p>Payments</p>
</a>
</li>


<li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-hamburger"></i>
        <p>
            Expenses
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="/restaurant_system/modules/expenses/index.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>All Expenses</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="/restaurant_system/modules/expenses/create.php" class="nav-link">
                <i class="far fa-plus-square nav-icon"></i>
                <p>Add Expense</p>
            </a>
        </li>

    </ul>
</li>

<li class="nav-item">
<a href="/restaurant_system/modules/reports/index.php" class="nav-link">
<i class="nav-icon fas fa-chart-line"></i>
<p>Reports</p>
</a>
</li>

<li class="nav-item">
<a href="/restaurant_system/auth/logout.php" class="nav-link text-danger">
<i class="nav-icon fas fa-power-off"></i>
<p>Logout</p>
</a>
</li>

</ul>
</nav>

</div>
</aside>