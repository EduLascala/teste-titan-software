<?php $pageTitle = 'Dashboard'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="wf-dashboard-layout">
    
    <!-- Sidebar -->
    <div class="wf-sidebar">
        <p>Logado como:</p>
        <p class="wf-user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></p>
        
        <a href="/dashboard/create">Cadastrar Serviço</a>
        
        <a href="/logout" class="logout-link">Sair</a>
    </div>

    <!-- Main Content -->
    <div class="wf-main">
        
        <?php if (!empty($success)): ?>
        <div class="wf-alert wf-alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
        <div class="wf-alert wf-alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <h1 class="wf-main-title">DASHBOARD</h1>

        <?php
        $latestServices = array_slice($services, 0, 5); // Simula "Ultimos Serviços"
        
        $pendingServices = [];
        foreach ($services as $s) {
            if (empty($s['finished_at'])) {
                $pendingServices[] = $s;
            }
        }
        $latestPending = array_slice($pendingServices, 0, 5);
        ?>

        <!-- Resumos -->
        <div class="wf-columns">
            <div class="wf-column">
                <h2 class="wf-column-title">Ultimos Serviços</h2>
                <ul class="wf-list">
                    <?php foreach($latestServices as $s): ?>
                        <li><?= $s['id_service'] ?> - <?= htmlspecialchars($s['description']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="wf-column">
                <h2 class="wf-column-title">Serviços Pendentes</h2>
                <ul class="wf-list">
                    <?php foreach($latestPending as $s): ?>
                        <li><?= $s['id_service'] ?> - <?= htmlspecialchars($s['description']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Filtros -->
        <form action="/dashboard" method="GET" class="wf-filters">
            <input type="text" name="description" placeholder="Nome" value="<?= htmlspecialchars($_GET['description'] ?? '') ?>">
            <input type="date" name="date_from" value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>">
            <input type="date" name="date_to" value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>">
            <button type="submit" class="wf-btn wf-btn-grey">Filtrar</button>
            <a href="/dashboard" style="color:#000; font-size:14px; text-decoration:none; margin-left:10px;">Limpar</a>
        </form>

        <!-- Tabela -->
        <table class="wf-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DESCRIÇÃO</th>
                    <th>VALOR</th>
                    <th>STATUS</th>
                    <th>AÇÕES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $s): ?>
                <?php $finalizado = !empty($s['finished_at']); ?>
                <tr>
                    <td><?= $s['id_service'] ?></td>
                    <td><?= htmlspecialchars($s['description']) ?></td>
                    <td>R$ <?= number_format((float)$s['price'], 2, ',', '.') ?></td>
                    <td><?= $finalizado ? 'FINALIZADO' : 'PENDENTE' ?></td>
                    <td class="wf-actions-cell">
                        <?php if (!$finalizado): ?>
                        <a href="/dashboard/edit/<?= $s['id_service'] ?>">Editar</a>
                        <form action="/dashboard/finish/<?= $s['id_service'] ?>" method="POST" style="margin:0;">
                            <button type="submit">Finalizar</button>
                        </form>
                        <?php endif; ?>
                        <form action="/dashboard/delete/<?= $s['id_service'] ?>" method="POST" style="margin:0;">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
