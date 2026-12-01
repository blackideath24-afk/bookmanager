<?php

class Titulo
{
    private PDO $db;
    private string $table = 'titulos';

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private ?string $id_pub = null;
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '1';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio,
                       t.total_ventas, t.fecha_pub, p.nombre_pub
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                WHERE t.id_titulo = :id_titulo
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_titulo' => trim($id)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getPublicadores(): array
    {
        $sql = "SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function countPublicadores(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM publicadores");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function hidratarYValidar(array $datos, bool $esCreacion): array
    {
        $errores = [];

        $this->id_titulo    = strtoupper(trim($datos['id_titulo'] ?? ''));
        $this->titulo       = trim($datos['titulo'] ?? '');
        $this->tipo         = trim($datos['tipo'] ?? 'UNDECIDED');
        $this->id_pub       = trim($datos['id_pub'] ?? '') !== '' ? trim($datos['id_pub']) : null;
        $this->notas        = trim($datos['notas'] ?? '');
        $this->fecha_pub    = trim($datos['fecha_pub'] ?? date('Y-m-d'));
        $this->contrato     = isset($datos['contrato']) && $datos['contrato'] === '0' ? '0' : '1';

        $precioRaw = trim((string) ($datos['precio'] ?? ''));
        $this->precio = $precioRaw === '' ? null : (float) $precioRaw;

        $avanceRaw = trim((string) ($datos['avance'] ?? ''));
        $this->avance = $avanceRaw === '' ? null : (float) $avanceRaw;

        $ventasRaw = trim((string) ($datos['total_ventas'] ?? ''));
        $this->total_ventas = $ventasRaw === '' ? null : (int) $ventasRaw;

        if ($esCreacion) {
            if ($this->id_titulo === '' || strlen($this->id_titulo) > 6) {
                $errores[] = 'El ID del título es obligatorio y debe tener máximo 6 caracteres (ej. BK1001).';
            } elseif ($this->getById($this->id_titulo) !== null) {
                $errores[] = 'Ya existe un título con ese ID.';
            }
        }

        if ($this->titulo === '') {
            $errores[] = 'El nombre del título es obligatorio.';
        }

        if ($this->id_pub === null) {
            $errores[] = 'Debes seleccionar una editorial (publicador).';
        }

        if ($this->precio !== null && $this->precio < 0) {
            $errores[] = 'El precio no puede ser negativo.';
        }

        if ($this->avance !== null && $this->avance < 0) {
            $errores[] = 'El avance no puede ser negativo.';
        }

        if ($this->total_ventas !== null && $this->total_ventas < 0) {
            $errores[] = 'El total de ventas no puede ser negativo.';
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
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ]);

        return [];
    }

    public function update(string $id, array $datos): array
    {
        $datos['id_titulo'] = $id;
        $errores = $this->hidratarYValidar($datos, false);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "UPDATE {$this->table}
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
            ':id_titulo'    => $this->id_titulo,
        ]);

        return [];
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id_titulo";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_titulo' => trim($id)]);
    }
}