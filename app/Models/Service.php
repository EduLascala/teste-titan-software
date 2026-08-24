<?php

namespace App\Models;

use Config\Database;
use PDO;

/**
 * Model responsável pelo acesso aos dados de serviços.
 */
class Service
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Retorna todos os serviços com o nome do usuário responsável. */
    public function getAll(): array
    {
        $sql = "SELECT s.*, u.name AS user_name
                FROM service s
                INNER JOIN `user` u ON u.id_user = s.user_id_user
                ORDER BY s.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Filtra serviços por período, descrição, status e usuário.
     *
     * @param array $params {
     *   date_from?:   string  (YYYY-MM-DD),
     *   date_to?:     string  (YYYY-MM-DD),
     *   description?: string,
     *   status?:      'pendente'|'finalizado',
     *   user_id?:     int
     * }
     */
    public function filter(array $params): array
    {
        $where = ['1=1'];
        $binds = [];

        if (!empty($params['date_from'])) {
            $where[] = 'DATE(s.created_at) >= :date_from';
            $binds[':date_from'] = $params['date_from'];
        }

        if (!empty($params['date_to'])) {
            $where[] = 'DATE(s.created_at) <= :date_to';
            $binds[':date_to'] = $params['date_to'];
        }

        if (!empty($params['description'])) {
            $where[] = 's.description LIKE :description';
            $binds[':description'] = '%' . $params['description'] . '%';
        }

        if (!empty($params['status'])) {
            if ($params['status'] === 'finalizado') {
                $where[] = 's.finished_at IS NOT NULL';
            } elseif ($params['status'] === 'pendente') {
                $where[] = 's.finished_at IS NULL';
            }
        }

        if (!empty($params['user_id'])) {
            $where[] = 's.user_id_user = :user_id';
            $binds[':user_id'] = (int) $params['user_id'];
        }

        $sql = "SELECT s.*, u.name AS user_name
                FROM service s
                INNER JOIN `user` u ON u.id_user = s.user_id_user
                WHERE " . implode(' AND ', $where) . "
                ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);
        return $stmt->fetchAll();
    }

    /** Busca um serviço pelo ID com o nome e e-mail do usuário. */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT s.*, u.name AS user_name, u.email AS user_email
             FROM service s
             INNER JOIN `user` u ON u.id_user = s.user_id_user
             WHERE s.id_service = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Cria um novo serviço. */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO service (description, price, user_id_user)
             VALUES (:description, :price, :user_id_user)"
        );
        return $stmt->execute([
            ':description'  => $data['description'],
            ':price'        => $data['price'],
            ':user_id_user' => $data['user_id_user'],
        ]);
    }

    /** Atualiza um serviço existente. */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE service
             SET description  = :description,
                 price        = :price,
                 user_id_user = :user_id_user
             WHERE id_service = :id"
        );
        return $stmt->execute([
            ':description'  => $data['description'],
            ':price'        => $data['price'],
            ':user_id_user' => $data['user_id_user'],
            ':id'           => $id,
        ]);
    }

    /** Remove um serviço. */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM service WHERE id_service = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Finaliza um serviço:
     *  1. Grava finished_at com a data/hora atual.
     *  2. Calcula a comissão conforme as faixas de preço.
     *  3. Simula o envio de e-mail de conclusão.
     *
     * REGRA DE COMISSÃO:
     *   price <= 250.00                    → 5%
     *   250.01 <= price <= 1.000,00        → 0%  (faixa sem comissão definida; assumido 0%)
     *   1.000,01 <= price <= 10.000,00     → 10%
     *   price > 10.000,00                  → 20%
     *
     * @return bool false se o serviço não existir ou já estiver finalizado
     */
    public function finish(int $id): bool
    {
        $service = $this->findById($id);

        if (!$service || $service['finished_at'] !== null) {
            return false;
        }

        $price      = (float) $service['price'];
        $commission = $this->calculateCommission($price);

        $stmt = $this->db->prepare(
            "UPDATE service
             SET finished_at     = NOW(),
                 commission_user = :commission
             WHERE id_service    = :id"
        );
        $result = $stmt->execute([
            ':commission' => $commission,
            ':id'         => $id,
        ]);

        if ($result) {
            $this->sendFinishEmail($service, $commission);
        }

        return $result;
    }

    /**
     * Calcula a comissão com base no valor do serviço.
     *
     * @see Service::finish() para a descrição completa das faixas.
     */
    private function calculateCommission(float $price): float
    {
        if ($price <= 250.00) {
            return round($price * 0.05, 2);  // 5%
        }

        if ($price <= 1000.00) {
            // Faixa R$ 250,01 – R$ 1.000,00:
            // Regra de negócio não define comissão para este intervalo.
            // Decisão de projeto: comissão = 0%.
            return 0.00;
        }

        if ($price <= 10000.00) {
            return round($price * 0.10, 2);  // 10%
        }

        return round($price * 0.20, 2);       // 20%
    }

    /**
     * Simula o envio de e-mail de conclusão de serviço para o usuário responsável.
     */
    private function sendFinishEmail(array $service, float $commission): void
    {
        $subject = sprintf(
            '[JM Informática] Serviço #%d finalizado',
            $service['id_service']
        );

        $body = sprintf(
            "Olá %s, seu serviço foi finalizado com sucesso!\n\n" .
            "Descrição : %s\n" .
            "Valor     : R$ %.2f\n" .
            "Comissão  : R$ %.2f\n" .
            "Finalizado: %s",
            $service['user_name'], // Pega o nome do usuário que veio no JOIN
            $service['description'],
            $service['price'],
            $commission,
            date('d/m/Y H:i:s')
        );

        $toEmail = $service['user_email']; // E-mail dinâmico do dono do serviço

        // Registra no log do PHP (simulação de envio)
        error_log("[JM Informática] E-mail enviado para {$toEmail} | {$subject} | " . str_replace("\n", ' | ', $body));

        // Tentativa de envio real (suprimida; falha não interrompe o fluxo)
        @mail(
            $toEmail,
            $subject,
            $body,
            "From: sistema@jm.com.br\r\nContent-Type: text/plain; charset=UTF-8"
        );
    }
}
