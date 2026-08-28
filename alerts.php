<?php
$flash = get_flash();
if ($flash): 
    $alert_class = 'alert-info';
    $icon = 'bi-info-circle-fill';
    
    switch ($flash['type']) {
        case 'success':
            $alert_class = 'alert-success';
            $icon = 'fa-solid fa-circle-check';
            break;
        case 'danger':
        case 'error':
            $alert_class = 'alert-danger';
            $icon = 'fa-solid fa-triangle-exclamation';
            break;
        case 'warning':
            $alert_class = 'alert-warning';
            $icon = 'fa-solid fa-circle-exclamation';
            break;
        default:
            $alert_class = 'alert-info';
            $icon = 'fa-solid fa-circle-info';
            break;
    }
?>
<div class="container my-3">
    <div class="alert <?= $alert_class ?> alert-dismissible fade show shadow-sm d-flex align-items-center" role="alert">
        <i class="<?= $icon ?> fs-4 me-3"></i>
        <div class="flex-grow-1">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>
