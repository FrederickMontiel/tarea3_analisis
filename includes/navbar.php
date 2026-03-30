<?php
// Navbar — requiere que la sesión ya esté iniciada
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../app/encrypt.php">
      <i class="bi bi-shield-lock-fill me-2"></i>CifraToken
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'encrypt.php' ? 'active' : '' ?>"
             href="../app/encrypt.php">
            <i class="bi bi-lock-fill me-1"></i>Cifrar
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'decrypt.php' ? 'active' : '' ?>"
             href="../app/decrypt.php">
            <i class="bi bi-unlock-fill me-1"></i>Descifrar
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'history.php' ? 'active' : '' ?>"
             href="../app/history.php">
            <i class="bi bi-clock-history me-1"></i>Historial
          </a>
        </li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="text-white-50 small">
          <i class="bi bi-person-circle me-1"></i>
          <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>
        </span>
        <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-right me-1"></i>Salir
        </a>
      </div>
    </div>
  </div>
</nav>
