<?php
/**
 * Modelo Tienda: encapsula los datos y la lógica de negocio de la tabla `tiendas`.
 */
class Tienda
{
    private PDO $db;

    private ?int $id_tienda = null;
    private string $nombre_tienda = '';
    private string $dir_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $zip = '';

    private array $errores = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ---------- Getters ---------- */
    public function getIdTienda(): ?int       { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDirTienda(): string    { return $this->dir_tienda; }
    public function getCiudad(): string       { return $this->ciudad; }
    public function getEstado(): string       { return $this->estado; }
    public function getZip(): string          { return $this->zip; }
    public function getErrores(): array       { return $this->errores; }

    /* ---------- Setters ---------- */
    public function setNombreTienda(string $v): void { $this->nombre_tienda = trim($v); }
    public function setDirTienda(string $v): void    { $this->dir_tienda = trim($v); }
    public function setCiudad(string $v): void       { $this->ciudad = trim($v); }
    public function setEstado(string $v): void       { $this->estado = trim($v); }
    public function setZip(string $v): void          { $this->zip = trim($v); }

    /** Carga las propiedades desde un arreglo (por ejemplo $_POST). */
    public function setDatos(array $datos): void
    {
        $this->setNombreTienda((string) ($datos['nombre_tienda'] ?? ''));
        $this->setDirTienda((string) ($datos['dir_tienda'] ?? ''));
        $this->setCiudad((string) ($datos['ciudad'] ?? ''));
        $this->setEstado((string) ($datos['estado'] ?? ''));
        $this->setZip((string) ($datos['zip'] ?? ''));
    }

    /** Validaciones de negocio. Devuelve true si los datos son válidos. */
    public function validar(): bool
    {
        $this->errores = [];

        if ($this->nombre_tienda === '') {
            $this->errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($this->nombre_tienda) > 60) {
            $this->errores[] = 'El nombre de la tienda no puede superar los 60 caracteres.';
        }
        if (mb_strlen($this->dir_tienda) > 80) {
            $this->errores[] = 'La dirección no puede superar los 80 caracteres.';
        }
        if (mb_strlen($this->ciudad) > 40) {
            $this->errores[] = 'La ciudad no puede superar los 40 caracteres.';
        }
        if (mb_strlen($this->estado) > 40) {
            $this->errores[] = 'El estado/provincia no puede superar los 40 caracteres.';
        }
        if ($this->zip !== '' && !preg_match('/^[0-9A-Za-z\- ]{3,10}$/', $this->zip)) {
            $this->errores[] = 'El código postal no es válido (3 a 10 caracteres alfanuméricos).';
        }

        return empty($this->errores);
    }

    /* ---------- CRUD ---------- */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY id_tienda DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        if (!$this->validar()) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO tiendas (nombre_tienda, dir_tienda, ciudad, estado, zip)
             VALUES (:nombre, :dir, :ciudad, :estado, :zip)'
        );
        $ok = $stmt->execute($this->parametros());
        if ($ok) {
            $this->id_tienda = (int) $this->db->lastInsertId();
        }
        return $ok;
    }

    public function update(int $id, array $datos): bool
    {
        $this->setDatos($datos);
        if (!$this->validar()) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE tiendas
                SET nombre_tienda = :nombre, dir_tienda = :dir, ciudad = :ciudad,
                    estado = :estado, zip = :zip
              WHERE id_tienda = :id'
        );
        $params = $this->parametros();
        $params[':id'] = $id;
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function parametros(): array
    {
        return [
            ':nombre' => $this->nombre_tienda,
            ':dir'    => $this->dir_tienda !== '' ? $this->dir_tienda : null,
            ':ciudad' => $this->ciudad !== '' ? $this->ciudad : null,
            ':estado' => $this->estado !== '' ? $this->estado : null,
            ':zip'    => $this->zip !== '' ? $this->zip : null,
        ];
    }
}
