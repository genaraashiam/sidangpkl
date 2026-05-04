<div class="sidebar position-fixed top-0 start-0 vh-100 p-3"
     style="width:260px; background:#1f5673;">

    <!-- LOGO -->
    <div class="d-flex align-items-center mb-4">
        <img src="{{ asset('image/kanyaahlogo.jpg') }}" width="40" class="me-2">
        <h5 class="text-white m-0">Kanyaah Studio</h5>
    </div>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="/dashboard"
               class="nav-link text-white menu-item {{ request()->is('dashboard') ? 'active-menu' : '' }}">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('template.index') }}"
               class="nav-link text-white menu-item {{ request()->is('template*') ? 'active-menu' : '' }}">
                <i class="fa fa-file-alt me-2"></i> Template
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('kategori.index') }}"
               class="nav-link text-white menu-item {{ request()->is('kategori*') ? 'active-menu' : '' }}">
                <i class="fa fa-folder me-2"></i> Kategori
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.index') }}"
               class="nav-link text-white menu-item {{ request()->is('admin*') ? 'active-menu' : '' }}">
                <i class="fa fa-user me-2"></i> Admin
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="/logout" class="nav-link text-white menu-item">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>

    </ul>
</div>

<style>
.menu-item {
    transition: 0.3s;
    border-radius: 8px;
}

/* hover */
.menu-item:hover {
    background-color: #3da5c9;
    padding-left: 10px;
}

/* 🔥 ACTIVE MENU */
.active-menu {
    background-color: #3da5c9;
    font-weight: 600;
}
</style>