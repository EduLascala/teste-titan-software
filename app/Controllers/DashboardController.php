<?php

namespace App\Controllers;

use App\Models\Service;
use App\Models\User;

/**
 * Controla todas as operações do dashboard:
 * listagem, CRUD de serviços e finalização.
 */
class DashboardController
{
    private Service $serviceModel;
    private User    $userModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->serviceModel = new Service();
        $this->userModel    = new User();
    }

    /**
     * Middleware de autenticação.
     * Redireciona ao login se não houver sessão ativa.
     */
    private function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * Dashboard principal — lista serviços com filtros opcionais.
     * Filtros via GET: date_from, date_to, description, status, user_id.
     */
    public function index(): void
    {
        $filters = [
            'date_from'   => $_GET['date_from']   ?? '',
            'date_to'     => $_GET['date_to']     ?? '',
            'description' => $_GET['description'] ?? '',
            'status'      => $_GET['status']      ?? '',
            'user_id'     => $_GET['user_id']     ?? '',
        ];

        $hasFilters = array_filter($filters);
        $services   = $hasFilters
            ? $this->serviceModel->filter($filters)
            : $this->serviceModel->getAll();

        $users = $this->userModel->getAll();

        $success = $_SESSION['success'] ?? null;
        $error   = $_SESSION['error']   ?? null;
        unset($_SESSION['success'], $_SESSION['error']);

        require __DIR__ . '/../Views/dashboard/index.php';
    }

    /** Exibe o formulário de criação de serviço. */
    public function create(): void
    {
        $service = null;
        $error   = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../Views/dashboard/form.php';
    }

    /**
     * Persiste um novo serviço no banco de dados.
     *
     * REGRA DE NEGÓCIO: o serviço pertence ao usuário logado,
     * não vem de seleção no formulário.
     */
    public function store(): void
    {
        $data = [
            'description'  => trim($_POST['description'] ?? ''),
            'price'        => (float) str_replace(',', '.', $_POST['price'] ?? '0'),
            'user_id_user' => (int) $_SESSION['user']['id'],
        ];

        if (empty($data['description']) || $data['price'] <= 0) {
            $_SESSION['error'] = 'Preencha a descrição e um valor válido.';
            header('Location: /dashboard');
            exit;
        }

        $this->serviceModel->create($data);
        $_SESSION['success'] = 'Serviço cadastrado com sucesso!';
        header('Location: /dashboard');
        exit;
    }

    /** Exibe o formulário de edição de serviço. */
    public function edit(int $id): void
    {
        $service = $this->serviceModel->findById($id);
        if (!$service) {
            $_SESSION['error'] = 'Serviço não encontrado.';
            header('Location: /dashboard');
            exit;
        }
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../Views/dashboard/form.php';
    }

    /**
     * Atualiza um serviço existente.
     *
     * Mantém o dono atual do serviço (usuário logado).
     */
    public function update(int $id): void
    {
        $data = [
            'description'  => trim($_POST['description'] ?? ''),
            'price'        => (float) str_replace(',', '.', $_POST['price'] ?? '0'),
            'user_id_user' => (int) $_SESSION['user']['id'],
        ];

        if (empty($data['description']) || $data['price'] <= 0) {
            $_SESSION['error'] = 'Preencha a descrição e um valor válido.';
            header("Location: /dashboard/edit/{$id}");
            exit;
        }

        $this->serviceModel->update($id, $data);
        $_SESSION['success'] = 'Serviço atualizado com sucesso!';
        header('Location: /dashboard');
        exit;
    }

    /** Remove um serviço. */
    public function delete(int $id): void
    {
        $this->serviceModel->delete($id);
        $_SESSION['success'] = 'Serviço removido com sucesso!';
        header('Location: /dashboard');
        exit;
    }

    /**
     * Finaliza um serviço:
     *  - Grava finished_at
     *  - Calcula comissão conforme regra de negócio
     *  - Simula envio de e-mail para o responsável
     */
    public function finish(int $id): void
    {
        $result = $this->serviceModel->finish($id);

        if ($result) {
            $_SESSION['success'] = 'Serviço finalizado! Comissão calculada com sucesso.';
        } else {
            $_SESSION['error'] = 'Não foi possível finalizar: serviço inexistente ou já finalizado.';
        }

        header('Location: /dashboard');
        exit;
    }
}
