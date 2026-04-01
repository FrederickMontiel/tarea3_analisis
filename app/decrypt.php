<?php
// ===========================================
// Página: Descifrar texto a partir del token
// ===========================================
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle  = 'Descifrar Texto';
$resultado  = null;
$error      = '';
$tokenQuery = trim($_GET['token'] ?? $_POST['token'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenInput = trim($_POST['token'] ?? '');

    if (empty($tokenInput)) {
        $error = 'Debes ingresar un token.';
    } elseif (!preg_match('/^[a-f0-9]{64}$/', $tokenInput)) {
        $error = 'El formato del token no es válido.';

        // Registrar intento fallido
        $pdo  = getDB();
        $stmt = $pdo->prepare(
            'INSERT INTO historial_descifrado (usuario_id, token_usado, texto_original, descifrado_exitoso)
             VALUES (?, ?, NULL, 0)'
        );
        $stmt->execute([$_SESSION['usuario_id'], $tokenInput]);
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare(
            'SELECT tc.texto_cifrado, tc.texto_original, tc.iv, u.nombre
             FROM textos_cifrados tc
             JOIN usuarios u ON u.id = tc.usuario_id
             WHERE tc.token = ? AND tc.usuario_id = ?'
        );
        $stmt->execute([$tokenInput, $_SESSION['usuario_id']]);
        $registro = $stmt->fetch();

        if (!$registro) {
            $error = 'Token no encontrado o no te pertenece.';

            // Registrar intento fallido
            $stmt2 = $pdo->prepare(
                'INSERT INTO historial_descifrado (usuario_id, token_usado, texto_original, descifrado_exitoso)
                 VALUES (?, ?, NULL, 0)'
            );
            $stmt2->execute([$_SESSION['usuario_id'], $tokenInput]);
        } else {
            // Descifrado AES-256-CBC
            $key      = substr(hash('sha256', ENCRYPTION_KEY, true), 0, 32);
            $iv       = hex2bin($registro['iv']);
            $descifrado = openssl_decrypt(
                $registro['texto_cifrado'], 'AES-256-CBC', $key, 0, $iv
            );

            if ($descifrado === false) {
                $error = 'Error al descifrar. El token puede estar corrupto.';
                $exitoso = 0;
            } else {
                $resultado = [
                    'texto_original' => $registro['texto_original'],
                    'descifrado'     => $descifrado,
                    'propietario'    => $registro['nombre'],
                    'token'          => $tokenInput,
                ];
                $exitoso = 1;
            }

            // Registrar intento (exitoso o no)
            $stmt3 = $pdo->prepare(
                'INSERT INTO historial_descifrado (usuario_id, token_usado, texto_original, descifrado_exitoso)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt3->execute([
                $_SESSION['usuario_id'],
                $tokenInput,
                $registro['texto_original'],
                $exitoso
            ]);
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <div class="page-title mb-4">
        <h2 class="fw-bold"><i class="bi bi-unlock-fill text-primary me-2"></i>Descifrar texto</h2>
        <p class="text-muted">Ingresa el token que recibiste al cifrar para recuperar el texto original.</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Formulario -->
      <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
          <form method="POST" id="decryptForm">
            <div class="mb-3">
              <label for="token" class="form-label fw-semibold">Token de descifrado</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-key-fill text-warning"></i></span>
                <input type="text" name="token" id="tokenInput"
                       class="form-control font-monospace"
                       value="<?= htmlspecialchars($tokenQuery) ?>"
                       placeholder="Pega aquí tu token de 64 caracteres..."
                       maxlength="64" required />
                <button class="btn btn-outline-secondary" type="button" id="pasteBtn" title="Pegar">
                  <i class="bi bi-clipboard2-fill"></i>
                </button>
              </div>
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>El token tiene exactamente 64 caracteres hexadecimales.
              </div>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-unlock-fill me-2"></i>Descifrar
              </button>
              <button type="button" class="btn btn-outline-secondary" id="btnLimpiar">
                <i class="bi bi-trash me-2"></i>Limpiar
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Resultado exitoso -->
      <?php if ($resultado): ?>
      <div class="card border-primary shadow-sm resultado-card" id="resultCard">
        <div class="card-header bg-primary text-white">
          <i class="bi bi-check-circle-fill me-2"></i>Descifrado exitoso
        </div>
        <div class="card-body p-4">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <div class="info-badge">
                <span class="badge bg-secondary mb-1"><i class="bi bi-person-fill me-1"></i>Cifrado por</span>
                <p class="mb-0 fw-semibold"><?= htmlspecialchars($resultado['propietario']) ?></p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="info-badge">
                <span class="badge bg-secondary mb-1"><i class="bi bi-key-fill me-1"></i>Token usado</span>
                <p class="mb-0 font-monospace small text-truncate" title="<?= htmlspecialchars($resultado['token']) ?>">
                  <?= htmlspecialchars(substr($resultado['token'], 0, 20)) ?>...
                </p>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-primary">
              <i class="bi bi-file-text-fill me-1"></i>Texto original descifrado
            </label>
            <div class="p-3 bg-light rounded border border-primary result-text">
              <?= nl2br(htmlspecialchars($resultado['texto_original'])) ?>
            </div>
          </div>
          <div class="mt-3 d-flex gap-2 flex-wrap">
            <button class="btn btn-outline-primary btn-sm" id="copyDecrypted">
              <i class="bi bi-clipboard-fill me-1"></i>Copiar texto
            </button>
            <a href="history.php" class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-clock-history me-1"></i>Ver historial
            </a>
            <a href="encrypt.php" class="btn btn-outline-success btn-sm">
              <i class="bi bi-lock-fill me-1"></i>Cifrar otro texto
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
  document.getElementById('tokenInput').value = '';
  document.getElementById('tokenInput').focus();
});

document.getElementById('pasteBtn').addEventListener('click', async function () {
  try {
    const text = await navigator.clipboard.readText();
    document.getElementById('tokenInput').value = text.trim();
  } catch (e) {
    alert('No se pudo acceder al portapapeles. Por favor pega manualmente.');
  }
});

<?php if ($resultado): ?>
document.getElementById('copyDecrypted')?.addEventListener('click', function () {
  const text = <?= json_encode($resultado['texto_original']) ?>;
  navigator.clipboard.writeText(text).then(() => {
    this.innerHTML = '<i class="bi bi-clipboard-check-fill me-1"></i>Copiado';
    setTimeout(() => {
      this.innerHTML = '<i class="bi bi-clipboard-fill me-1"></i>Copiar texto';
    }, 2000);
  });
});
document.getElementById('resultCard')?.scrollIntoView({behavior: 'smooth', block: 'start'});
<?php endif; ?>
</script>
