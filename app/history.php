<?php
// ===========================================
// Página: Historial de descifrados del usuario
// ===========================================
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Historial';

$pdo = getDB();

// Historial de descifrados propios
$stmtDec = $pdo->prepare(
    'SELECT h.token_usado, h.texto_original, h.descifrado_exitoso, h.fecha_intento,
            tc.token AS token_existente
     FROM historial_descifrado h
     LEFT JOIN textos_cifrados tc ON tc.token = h.token_usado AND tc.usuario_id = h.usuario_id
     WHERE h.usuario_id = ?
     ORDER BY h.fecha_intento DESC'
);
$stmtDec->execute([$_SESSION['usuario_id']]);
$historialDescifrados = $stmtDec->fetchAll();

// Textos cifrados creados por el usuario
$stmtEnc = $pdo->prepare(
    'SELECT token, texto_original, created_at
     FROM textos_cifrados
     WHERE usuario_id = ?
     ORDER BY created_at DESC'
);
$stmtEnc->execute([$_SESSION['usuario_id']]);
$textosCifrados = $stmtEnc->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="container py-5">
  <div class="page-title mb-4">
    <h2 class="fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Mi Historial</h2>
    <p class="text-muted">Registro de todas tus actividades — textos cifrados e intentos de descifrado.</p>
  </div>

  <!-- TABS -->
  <ul class="nav nav-tabs mb-4" id="histTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tab-dec" data-bs-toggle="tab" data-bs-target="#panel-dec"
              type="button" role="tab">
        <i class="bi bi-unlock-fill me-2"></i>Intentos de descifrado
        <span class="badge bg-primary ms-1"><?= count($historialDescifrados) ?></span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="tab-enc" data-bs-toggle="tab" data-bs-target="#panel-enc"
              type="button" role="tab">
        <i class="bi bi-lock-fill me-2"></i>Textos cifrados
        <span class="badge bg-success ms-1"><?= count($textosCifrados) ?></span>
      </button>
    </li>
  </ul>

  <div class="tab-content">

    <!-- Panel: Intentos de descifrado -->
    <div class="tab-pane fade show active" id="panel-dec" role="tabpanel">
      <?php if (empty($historialDescifrados)): ?>
        <div class="alert alert-info">
          <i class="bi bi-info-circle me-2"></i>Aún no has realizado intentos de descifrado.
          <a href="decrypt.php" class="alert-link">Descifrar ahora</a>
        </div>
      <?php else: ?>
        <!-- Filtro búsqueda -->
        <div class="mb-3">
          <input type="text" id="searchDec" class="form-control" placeholder="Buscar en historial..."/>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="tableDec">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Token usado</th>
                <th>Texto original</th>
                <th>Estado</th>
                <th>Fecha y hora</th>
                <th>Acción</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($historialDescifrados as $i => $row): ?>
              <tr>
                <td class="text-muted small"><?= $i + 1 ?></td>
                <td>
                  <span class="font-monospace small text-truncate d-inline-block" style="max-width:180px;"
                        title="<?= htmlspecialchars($row['token_usado']) ?>">
                    <?= htmlspecialchars(substr($row['token_usado'], 0, 16)) ?>...
                  </span>
                </td>
                <td>
                  <?php if ($row['texto_original']): ?>
                    <span class="text-truncate d-inline-block" style="max-width:200px;"
                          title="<?= htmlspecialchars($row['texto_original']) ?>">
                      <?= htmlspecialchars(substr($row['texto_original'], 0, 40)) ?>
                      <?= strlen($row['texto_original']) > 40 ? '...' : '' ?>
                    </span>
                  <?php else: ?>
                    <span class="text-muted fst-italic">No disponible</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($row['descifrado_exitoso']): ?>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Exitoso</span>
                  <?php else: ?>
                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Fallido</span>
                  <?php endif; ?>
                </td>
                <td class="small text-muted">
                  <i class="bi bi-calendar3 me-1"></i>
                  <?= date('d/m/Y H:i:s', strtotime($row['fecha_intento'])) ?>
                </td>
                <td>
                  <?php if ($row['token_existente']): ?>
                    <a href="decrypt.php?token=<?= urlencode($row['token_usado']) ?>"
                       class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-unlock-fill"></i>
                    </a>
                  <?php else: ?>
                    <span class="text-muted">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Panel: Textos cifrados creados -->
    <div class="tab-pane fade" id="panel-enc" role="tabpanel">
      <?php if (empty($textosCifrados)): ?>
        <div class="alert alert-info">
          <i class="bi bi-info-circle me-2"></i>Aún no has cifrado ningún texto.
          <a href="encrypt.php" class="alert-link">Cifrar ahora</a>
        </div>
      <?php else: ?>
        <!-- Filtro búsqueda -->
        <div class="mb-3">
          <input type="text" id="searchEnc" class="form-control" placeholder="Buscar en textos cifrados..."/>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="tableEnc">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Token</th>
                <th>Texto original</th>
                <th>Fecha y hora</th>
                <th>Acción</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($textosCifrados as $i => $row): ?>
              <tr>
                <td class="text-muted small"><?= $i + 1 ?></td>
                <td>
                  <div class="input-group input-group-sm" style="min-width:200px;">
                    <input type="text" class="form-control font-monospace small token-field"
                           value="<?= htmlspecialchars($row['token']) ?>"
                           readonly style="max-width:160px;"/>
                    <button class="btn btn-outline-secondary copy-token-btn" type="button"
                            data-token="<?= htmlspecialchars($row['token']) ?>" title="Copiar token">
                      <i class="bi bi-clipboard-fill"></i>
                    </button>
                  </div>
                </td>
                <td>
                  <span class="text-truncate d-inline-block" style="max-width:220px;"
                        title="<?= htmlspecialchars($row['texto_original']) ?>">
                    <?= htmlspecialchars(substr($row['texto_original'], 0, 50)) ?>
                    <?= strlen($row['texto_original']) > 50 ? '...' : '' ?>
                  </span>
                </td>
                <td class="small text-muted">
                  <i class="bi bi-calendar3 me-1"></i>
                  <?= date('d/m/Y H:i:s', strtotime($row['created_at'])) ?>
                </td>
                <td>
                  <a href="decrypt.php?token=<?= urlencode($row['token']) ?>"
                     class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-unlock-fill me-1"></i>Descifrar
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

  </div><!-- /tab-content -->
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
// Filtro de búsqueda en tabla de descifrados
document.getElementById('searchDec')?.addEventListener('input', function () {
  filterTable('tableDec', this.value);
});
// Filtro de búsqueda en tabla de cifrados
document.getElementById('searchEnc')?.addEventListener('input', function () {
  filterTable('tableEnc', this.value);
});

function filterTable(tableId, query) {
  const rows = document.querySelectorAll('#' + tableId + ' tbody tr');
  const q = query.toLowerCase();
  rows.forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

// Copiar token desde historial
document.querySelectorAll('.copy-token-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const token = this.dataset.token;
    navigator.clipboard.writeText(token).then(() => {
      this.innerHTML = '<i class="bi bi-clipboard-check-fill"></i>';
      const self = this;
      setTimeout(() => {
        self.innerHTML = '<i class="bi bi-clipboard-fill"></i>';
      }, 2000);
    });
  });
});
</script>
