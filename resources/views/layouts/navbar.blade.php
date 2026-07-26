<nav class="navbar">

    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
        Accueil
    </a>

    <a href="/livres" class="{{ request()->is('livres') ? 'active' : '' }}">
        Livres
    </a>

    <a href="/propos" class="{{ request()->is('propos') ? 'active' : '' }}">
        À propos
    </a>

    <a href="/planning" class="{{ request()->is('planning') ? 'active' : '' }}">
        Planning
    </a>

    <a href="/carte" class="{{ request()->is('carte') ? 'active' : '' }}">
        Carte
    </a>

    <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">
        Contact
    </a>

</nav>
<style>
    .admin-navbar{
        background:#2c3e50;
        padding:15px;
        display:flex;
        gap:20px;
        align-items:center;
    }

    .admin-navbar a{
        color:white;
        text-decoration:none;
        font-weight:bold;
    }

    .admin-navbar a:hover{
        color:#f1c40f;
    }
    
    .navbar a.active {
        color: #d16ba5;
        position: relative;
    }

    .navbar a.active::after {
        content: "";
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 100%;
        height: 2px;
        background: #d16ba5;
    }
    .btn-logout{
        background:#e74c3c;
        color:white;
        border:none;
        padding:8px 12px;
        border-radius:6px;
        cursor:pointer;
        font-weight:bold;
    } 
    .admin-navbar{
    position: sticky;
    top: 0;
    z-index: 1000;
}
</style>