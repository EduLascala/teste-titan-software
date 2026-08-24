<?php

namespace App\Controllers;

use App\Models\User;

/**
 * Controla o fluxo de autenticação (login / logout / registro).
 */
class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /** Exibe o formulário de login. */
    public function showLogin(): void
    {
        $error   = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error'], $_SESSION['success']);
        
        require __DIR__ . '/../Views/login.php';
    }

    /**
     * Valida as credenciais e inicia a sessão.
     *
     * Retorna mensagem genérica em caso de falha para não revelar
     * qual campo está incorreto (boa prática de segurança).
     */
    public function doLogin(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            // Mensagem exata exigida pela avaliação
            $_SESSION['error'] = 'Ops, Email ou Senha inválido';
            header('Location: /login');
            exit;
        }

        // Cria sessão com dados do usuário autenticado
        $_SESSION['user'] = [
            'id'    => $user['id_user'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ];

        header('Location: /dashboard');
        exit;
    }

    /** Destrói a sessão e redireciona ao login. */
    public function doLogout(): void
    {
        session_destroy();
        header('Location: /login');
        exit;
    }

    /** Exibe o formulário de cadastro de usuário. */
    public function showRegister(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        
        // Vamos precisar criar esta View depois!
        require __DIR__ . '/../Views/register.php';
    }

    /** Processa o cadastro de um novo usuário. */
    public function doRegister(): void
    {
        // O campo 'name' foi adicionado pois o BD exige NOT NULL
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Preencha todos os campos obrigatórios.';
            header('Location: /register');
            exit;
        }

        // Verifica se o e-mail já existe no banco
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Este e-mail já está em uso.';
            header('Location: /register');
            exit;
        }

        // Gera o hash seguro da senha
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Tenta criar o usuário
        if ($this->userModel->create(['name' => $name, 'email' => $email, 'password' => $hashedPassword])) {
            $_SESSION['success'] = 'Usuário cadastrado com sucesso! Faça login para continuar.';
            header('Location: /login');
        } else {
            $_SESSION['error'] = 'Ocorreu um erro ao cadastrar o usuário.';
            header('Location: /register');
        }
        exit;
    }
}