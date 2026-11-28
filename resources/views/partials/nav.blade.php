<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<div class="admin-sidebar">
    <div class="sidebar-brand">
        <h3>FS Oujda</h3>
        <span>Espace Admin</span>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ url('/home') }}" class="{{ request()->is('home*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> Home
            </a>
        </li>
        <li>
            <a href="{{ url('/demandes') }}" class="{{ request()->is('demandes*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i> Demandes
            </a>
        </li>
        <li>
            <a href="{{ url('/stagiaires') }}" class="{{ request()->is('stagiaires*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-graduate"></i> Stagiaires
            </a>
        </li>
        <li>
            <a href="{{ url('/services') }}" class="{{ request()->is('services*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-columns"></i> Services
            </a>
        </li>
        <li>
            <a href="{{ url('/settings') }}" class="{{ request()->is('settings*') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </li>
    </ul>

</div>
