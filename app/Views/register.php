<?php $pageTitle = 'Cadastro de Usuário'; ?>
<?php require __DIR__ . '/layout/header.php'; ?>

<div class="wf-container-center">
    <div class="wf-box">
        
        <h1 class="wf-title">Cadastrar Novo Usuário</h1>

        <?php if (!empty($error)): ?>
        <div class="wf-alert wf-alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form id="form-register" action="/register" method="POST">
            <input 
                id="name" 
                name="name" 
                type="text" 
                class="wf-input" 
                placeholder="Nome" 
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                required>
                
            <input 
                id="email" 
                name="email" 
                type="email" 
                class="wf-input" 
                placeholder="email@email.com" 
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required>
                
            <input 
                id="password" 
                name="password" 
                type="password" 
                class="wf-input" 
                placeholder="****************" 
                required>
            
            <div style="text-align: left; margin-top: 5px;">
                <button type="submit" class="wf-btn">Cadastrar</button>
                <a href="/login" class="wf-link">Voltar ao login</a>
            </div>
        </form>

    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
