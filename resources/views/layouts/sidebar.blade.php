<aside class="sidebar">
    {{-- Logo / Titre --}}
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-logo">
            <i class="fas fa-school"></i>
            <span>GESCADMEC</span>
        </a>
    </div>

    {{-- Menu de navigation --}}
    <nav class="sidebar-nav">
        <h3 class="sidebar-section">Gestion</h3>

        <a href="{{ route('etudiant.index') }}" class="sidebar-link {{ request()->routeIs('etudiants.*') ? 'active' : '' }}">
            <i class="fas fa-user-graduate"></i>
            <span>Étudiants</span>
        </a>

        <a href="{{ route('cour.index') }}" class="sidebar-link {{ request()->routeIs('cours.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i>
            <span>Cours</span>
        </a>

        <a href="{{ route('inscription.index') }}" class="sidebar-link {{ request()->routeIs('inscriptions.*') ? 'active' : '' }}">
            <i class="fas fa-edit"></i>
            <span>Inscriptions</span>
        </a>

        <a href="{{ route('paiement.index') }}" class="sidebar-link {{ request()->routeIs('paiements.*') ? 'active' : '' }}">
            <i class="fas fa-money-bill-wave"></i>
            <span>Paiements</span>
        </a>

        <a href="{{ route('niveaux.index') }}" class="sidebar-link {{ request()->routeIs('niveaux.*') ? 'active' : '' }}">
            <i class="fas fa-layer-group"></i>
            <span>Niveaux de Cours</span>
        </a>

        <a href="{{ route('inquietude.index') }}" class="sidebar-link {{ request()->routeIs('inquietudes.*') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Inquietude</span>
        </a>
    </nav>
</aside>
<style>
    .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100vh;
    background-color: #1e293b; /* gris foncé élégant */
    color: #f1f5f9;
    display: flex;
    flex-direction: column;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    z-index: 1000;
    overflow-y: auto;
}

.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 80px;
    border-bottom: 1px solid #334155;
    padding: 0 20px;
}

.sidebar-logo {
    display: flex;
    align-items: center;
    font-size: 22px;
    font-weight: bold;
    color: #38bdf8;
    text-decoration: none;
    gap: 10px;
}

.sidebar-nav {
    padding: 20px;
    flex-grow: 1;
}

.sidebar-section {
    font-size: 12px;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 15px;
    letter-spacing: 1px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    margin-bottom: 8px;
    border-radius: 6px;
    color: #e2e8f0;
    text-decoration: none;
    transition: background-color 0.3s ease;
    font-size: 15px;
    gap: 12px;
}

.sidebar-link:hover {
    background-color: #334155;
    color: #ffffff;
}

.sidebar-link.active {
    background-color: #2563eb;
    color: #ffffff;
}

.sidebar-link i {
    font-size: 16px;
    color: #60a5fa;
}
</style>