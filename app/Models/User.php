<?php

namespace App\Models;

use Config\Database;
use PDO;

/**
 * Model responsável pelo acesso aos dados de usuários.
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Busca um usuário ativo pelo e-mail.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM `user` WHERE email = :email AND ativo = 1 LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Busca um usuário ativo pelo ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM `user` WHERE id_user = :id AND ativo = 1 LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Retorna todos os usuários ativos (para preencher selects).
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id_user, name, email FROM `user` WHERE ativo = 1 ORDER BY name'
        );
        return $stmt->fetchAll();
    }

    /**
     * Cadastra um novo usuário no sistema.
     * O array $data deve conter 'name', 'email' e 'password' (já hasheada).
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `user` (name, email, password) VALUES (:name, :email, :password)'
        );
        return $stmt->execute([
            ':name'     => $data['name'],
            ':email'    => $data['email'],
            ':password' => $data['password'],
        ]);
    }
}
