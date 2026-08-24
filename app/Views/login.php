<?php $pageTitle = 'Login'; ?>
<?php require __DIR__ . '/layout/header.php'; ?>

<div class="wf-container-center">
    <div class="wf-box">
        
        <h1 class="wf-title">Sistema de Controle de Serviços</h1>

        <?php if (!empty($error)): ?>
        <div class="wf-alert wf-alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
        <div class="wf-alert wf-alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <form id="form-login" action="/login" method="POST">
            <input 
                id="email" 
                name="email" 
                type="email" 
                class="wf-input" 
                placeholder="email@email.com" 
                required>
                
            <input 
                id="password" 
                name="password" 
                type="password" 
                class="wf-input" 
                placeholder="****************" 
                required>
            
            <div style="text-align: left; margin-top: 5px;">
                <button id="btn-login-submit" type="submit" class="wf-btn">Entrar</button>
                <a href="/register" class="wf-link">Cadastrar usuário</a>
            </div>
        </form>

    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
