<?php

namespace Config;

/**
 * Classe de conexão PDO — Singleton.
 *
 * Garante uma única instância de conexão com o banco de dados
 * durante todo o ciclo de vida da requisição.
 */
class Database
{
    private static ?Database $instance = null;
    private \PDO $connection;

    // Ajuste as credenciais conforme o ambiente
    private string $host     = '127.0.0.1';
    private string $dbname   = 'jm_informatica';
    private string $user     = 'root';
    private string $password = '';
    private string $charset  = 'utf8mb4';

    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new \PDO($dsn, $this->user, $this->password, $options);
        } catch (\PDOException $e) {
            // Re-lança sem expor credenciais ao usuário final
            throw new \PDOException('Falha ao conectar ao banco de dados.', (int) $e->getCode());
        }
    }

    /** Retorna a instância única (Singleton). */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Retorna o objeto PDO para execução de queries. */
    public function getConnection(): \PDO
    {
        return $this->connection;
    }

    private function __clone() {}
}
