<nav class="admin-navbar">
    <a href="/admin">🏠 Dashboard</a>
    <a href="/admin/livres">📚 Livres</a>
    <a href="/admin/horaires">🕒 Horaires</a>

    <form action="/logout" method="POST" style="display:inline;">
        @csrf
        <button class="btn-logout">🚪 Déconnexion</button>
    </form>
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