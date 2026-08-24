<?php
$editing    = !empty($service);
$pageTitle  = $editing ? 'Editar Serviço' : 'Cadastrar Novo Serviço';
$formAction = $editing
    ? '/dashboard/update/' . $service['id_service']
    : '/dashboard/store';
?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="wf-container-center">
    <div class="wf-box">
        
        <h1 class="wf-title"><?= $pageTitle ?></h1>

        <?php if (!empty($error)): ?>
        <div class="wf-alert wf-alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form action="<?= $formAction ?>" method="POST">
            <input 
                id="description" 
                name="description" 
                type="text" 
                class="wf-input" 
                placeholder="descrição" 
                value="<?= htmlspecialchars($service['description'] ?? '') ?>"
                required>
                
            <input 
                id="price" 
                name="price" 
                type="number" 
                step="0.01"
                min="0.01"
                class="wf-input" 
                placeholder="preço" 
                value="<?= htmlspecialchars($service['price'] ?? '') ?>"
                required>
            
            <div style="text-align: left; margin-top: 5px;">
                <button type="submit" class="wf-btn">Cadastrar</button>
                <a href="/dashboard" style="color:#000; font-size:14px; text-decoration:underline; margin-left:15px;">Cancelar</a>
            </div>
        </form>

    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
