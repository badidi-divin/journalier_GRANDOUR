<style>
.sidebar {
    background: #f8f9fa; /* gris clair */
    border-right: 1px solid #ddd;
    height: 100vh;
    width: 240px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    font-family: Arial, sans-serif;
    position: fixed;
    top: 0;
    left: 0;
    transition: width 0.3s;
    overflow-y: auto;   /* ✅ active le scroll vertical */
    scrollbar-width: thin; /* pour Firefox */
}

/* Scrollbar personnalisée (Chrome/Edge/Safari) */
.sidebar::-webkit-scrollbar {
    width: 6px;
}
.sidebar::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.sidebar::-webkit-scrollbar-thumb {
    background: #bbb;
    border-radius: 10px;
}
.sidebar::-webkit-scrollbar-thumb:hover {
    background: #888;
}

.sidebar h4 {
    text-align: center;
    padding: 20px 10px;
    font-size: 16px;
    color: #007bff;
    border-bottom: 1px solid #ddd;
    font-weight: bold;
    text-transform: uppercase;
}

.sidebar .profile {
    text-align: center;
    margin: 20px 0;
}

.sidebar .profile img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    border: 2px solid #007bff;
    margin-bottom: 10px;
}

.sidebar .profile p {
    font-weight: bold;
    color: #333;
    font-size: 14px;
}

.sidebar .nav {
    flex-grow: 1;
    padding: 0 15px;
}

.sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    color: #444;
    font-size: 15px;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar .nav-link i {
    background: #e9ecef;
    color: #007bff;
    border-radius: 50%;
    padding: 8px;
    margin-right: 12px;
    font-size: 16px;
    transition: 0.3s;
}

.sidebar .nav-link:hover i {
    background: #007bff;
    color: #fff;
}

.sidebar .nav-link:hover {
    background: rgba(0,123,255,0.1);
    color: #007bff;
}

.sidebar .nav-link.active {
    background: #007bff;
    color: #fff;
    font-weight: bold;
}

.sidebar .nav-link.active i {
    background: #fff;
    color: #007bff;
}

.sidebar .logout {
    margin: 15px;
    padding: 12px;
    text-align: center;
    background: #ffeded;
    color: #dc3545;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.sidebar .logout:hover {
    background: #dc3545;
    color: #fff;
}
</style>


<?php
$pageActive = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div>
        <h4>GESTION</h4>
        <div class="profile">
            <img src="../image/tetete.jpg" alt="Profil">
            <p><?= htmlspecialchars($_SESSION['nom']) ?></p>
        </div>
        <ul class="nav flex-column">
            <li>
                <a href="tableau-de-bord.php" class="nav-link <?= $pageActive === 'tableau-de-bord.php' ? 'active' : '' ?>">
                    <i class="bi bi-house-door"></i> Accueil
                </a>
            </li>
            <li>
                <a href="journalier.php" class="nav-link <?= $pageActive === 'journalier.php' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Journalier(s)
                </a>
            </li>
            <li>
                <a href="semaine.php" class="nav-link <?= $pageActive === 'semaine.php' ? 'active' : '' ?>">
                    <i class="bi bi-calendar-week"></i> Semaines
                </a>
            </li>
            <li>
                <a href="service.php" class="nav-link <?= $pageActive === 'service.php' ? 'active' : '' ?>">
                    <i class="bi bi-briefcase"></i> Service
                </a>
            </li>
            <li>
                <a href="presence.php" class="nav-link <?= $pageActive === 'presence.php' ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-check"></i> Rapport
                </a>
            </li>
        </ul>
    </div>
    <a href="logout.php" class="logout">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
</div>
