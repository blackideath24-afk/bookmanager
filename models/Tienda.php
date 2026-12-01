<?php

class Tienda
{
    private PDO $db;
    private string $table = 'tiendas';

    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais
                FROM {$this->table}
                ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais
                FROM {$this->table}
                WHERE id_tienda = :id_tienda
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_tienda' => trim($id)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function countAll(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function hidratarYValidar(array $datos, bool $esCreacion): array
    {
        $errores = [];

        $this->id_tienda     = trim($datos['id_tienda'] ?? '');
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad        = trim($datos['ciudad'] ?? '');
        $this->estado        = strtoupper(trim($datos['estado'] ?? ''));
        $this->pais          = trim($datos['pais'] ?? '');

        if ($esCreacion) {
            if ($this->id_tienda === '' || strlen($this->id_tienda) > 4) {
                $errores[] = 'El ID de la tienda es obligatorio y debe tener máximo 4 caracteres.';
            } elseif ($this->getById($this->id_tienda) !== null) {
                $errores[] = 'Ya existe una tienda registrada con ese ID.';
            }
        }

        if ($this->nombre_tienda === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        }

        if (strlen($this->estado) > 2) {
            $errores[] = 'El campo estado debe tener máximo 2 caracteres (ej. CA, WA, RD).';
        }

        return $errores;
    }

    public function create(array $datos): array
    {
        $errores = $this->hidratarYValidar($datos, true);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "INSERT INTO {$this->table}
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais)
                VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
        ]);

        return [];
    }

    public function update(string $id, array $datos): array
    {
        $datos['id_tienda'] = $id;
        $errores = $this->hidratarYValidar($datos, false);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "UPDATE {$this->table}
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais
                WHERE id_tienda = :id_tienda";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':id_tienda'     => $this->id_tienda,
        ]);

        return [];
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id_tienda";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_tienda' => trim($id)]);
    }
}