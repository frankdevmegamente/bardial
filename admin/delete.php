<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$property = getPropertyById($id);

if (!$property) {
    header('Location: index.php');
    exit;
}

if (!empty($_GET['confirm'])) {
    try {
        deleteProperty($id);
        $_SESSION['flash'] = 'Propiedad eliminada correctamente.';
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Error al eliminar: ' . $e->getMessage();
    }
}

$pageTitle = 'Eliminar Propiedad';
$activePage = 'properties';

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
<div class="col-12 col-md-7 col-lg-5">

<div class="confirm-card border border-danger" style="border-width:2px !important;">
<div class="card-header text-center py-4" style="background:var(--admin-surface);border-bottom:1px solid var(--admin-border-soft);">
<div class="mx-auto mb-3" style="width:64px;height:64px;border-radius:50%;background:rgba(220,38,38,.1);display:flex;align-items:center;justify-content:center;">
<i class="bi bi-exclamation-triangle fs-3" style="color:#dc2626;"></i>
</div>
<h5 class="mb-1">¿Eliminar propiedad?</h5>
<p class="text-muted small mb-0">Esta acción no se puede deshacer</p>
</div>
<div class="card-body text-center py-4">

<?php if (!empty($error)): ?>
<div class="alert alert-danger-modern py-2 small"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<p class="fw-semibold mb-1" style="font-size:1.05rem;"><?php echo htmlspecialchars($property['location']); ?></p>
<p class="text-muted mb-0"><?php echo htmlspecialchars($property['price']); ?></p>

<div class="d-flex justify-content-center gap-3 mt-4">
<a href="delete.php?id=<?php echo $id; ?>&confirm=1" class="btn btn-danger-modern px-4" title="Confirmar eliminación" aria-label="Confirmar eliminación">
<i class="bi bi-trash me-1"></i> Sí, eliminar
</a>
<a href="index.php" class="btn btn-outline-modern px-4" title="Cancelar" aria-label="Cancelar">
<i class="bi bi-x-lg me-1"></i> Cancelar
</a>
</div>

</div>
</div>

</div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
