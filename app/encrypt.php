<?php
// ===========================================
// Página: Cifrar texto y generar token
// ===========================================
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Cifrar Texto';
$resultado = null;
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = trim($_POST['texto'] ?? '');

    if (empty($texto)) {
        $error = 'El texto no puede estar vacío.';
    } else {
        // Cifrado AES-256-CBC
        $key    = substr(hash('sha256', ENCRYPTION_KEY, true), 0, 32);
        $iv     = random_bytes(16);
        $cifrado = openssl_encrypt($texto, 'AES-256-CBC', $key, 0, $iv);
        $ivHex  = bin2hex($iv);

        // Token único: hash SHA-256 de valores aleatorios + timestamp
        $token  = hash('sha256', uniqid('', true) . random_bytes(16));

        $pdo  = getDB();
        $stmt = $pdo->prepare(
            'INSERT INTO textos_cifrados (usuario_id, texto_original, texto_cifrado, token, iv)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $_SESSION['usuario_id'],
            $texto,
            $cifrado,
            $token,
            $ivHex
        ]);

        $resultado = [
            'token'   => $token,
            'cifrado' => $cifrado,
        ];
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <div class="page-title mb-4">
        <h2 class="fw-bold"><i class="bi bi-lock-fill text-primary me-2"></i>Cifrar Texto</h2>
        <p class="text-muted">Ingresa el texto que deseas cifrar y recibirás un token único para recuperarlo.</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Formulario de cifrado -->
      <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
          <form method="POST" id="encryptForm">
            <div class="mb-3">
              <label for="texto" class="form-label fw-semibold">Texto a cifrar</label>
              <textarea name="texto" id="texto" class="form-control font-monospace"
                        rows="5" placeholder="Escribe aquí el texto que deseas cifrar..."
                        required><?= htmlspecialchars($_POST['texto'] ?? '') ?></textarea>
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>
                El texto se cifra con algoritmo AES-256-CBC.
              </div>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary" id="btnCifrar">
                <i class="bi bi-lock-fill me-2"></i>Cifrar texto
              </button>
              <button type="button" class="btn btn-outline-secondary" id="btnLimpiar">
                <i class="bi bi-trash me-2"></i>Limpiar
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Resultado -->
      <?php if ($resultado): ?>
      <div class="card border-success shadow-sm resultado-card" id="resultCard">
        <div class="card-header bg-success text-white">
          <i class="bi bi-check-circle-fill me-2"></i>¡Texto cifrado exitosamente!
        </div>
        <div class="card-body p-4">
          <div class="mb-4">
            <label class="form-label fw-bold text-success">
              <i class="bi bi-key-fill me-1"></i>Token de acceso
            </label>
            <div class="input-group">
              <input type="text" class="form-control font-monospace text-success fw-bold"
                     id="tokenOutput" value="<?= htmlspecialchars($resultado['token']) ?>" readonly/>
              <button class="btn btn-outline-success" type="button" id="copyToken"
                      title="Copiar token">
                <i class="bi bi-clipboard-fill"></i>
              </button>
            </div>
            <div class="form-text text-warning fw-semibold mt-1">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              Guarda este token. Lo necesitarás para descifrar tu texto.
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">
              <i class="bi bi-file-code-fill me-1"></i>Texto cifrado (AES-256-CBC)
            </label>
            <textarea class="form-control font-monospace text-muted small"
                      rows="3" readonly><?= htmlspecialchars($resultado['cifrado']) ?></textarea>
          </div>
          <div class="mt-3 d-flex gap-2">
            <a href="decrypt.php" class="btn btn-outline-primary btn-sm">
              <i class="bi bi-unlock-fill me-1"></i>Ir a descifrar
            </a>
            <a href="history.php" class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-clock-history me-1"></i>Ver historial
            </a>
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
document.getElementById('btnLimpiar').addEventListener('click', function () {
  document.getElementById('texto').value = '';
  document.getElementById('texto').focus();
});

<?php if ($resultado): ?>
document.getElementById('copyToken').addEventListener('click', function () {
  const token = document.getElementById('tokenOutput');
  token.select();
  token.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(token.value).then(() => {
    this.innerHTML = '<i class="bi bi-clipboard-check-fill"></i>';
    this.classList.replace('btn-outline-success', 'btn-success');
    setTimeout(() => {
      this.innerHTML = '<i class="bi bi-clipboard-fill"></i>';
      this.classList.replace('btn-success', 'btn-outline-success');
    }, 2000);
  });
});

// Scroll al resultado
document.getElementById('resultCard')?.scrollIntoView({behavior: 'smooth', block: 'start'});
<?php endif; ?>
</script>
