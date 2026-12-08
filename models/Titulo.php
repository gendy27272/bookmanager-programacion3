<?php
/**
 * Modelo Titulo (libro): encapsula los datos y la lógica de la tabla `titulos`.
 */
class Titulo
{
    private PDO $db;

    private ?int $id_titulo = null;
    private string $titulo = '';
    private string $tipo = '';
    private ?int $id_pub = null;
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $regalias = null;
    private ?int $ventas_ytd = null;
    private string $notas = '';
    private ?string $fecha_pub = null;

    private array $errores = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ---------- Getters ---------- */
    public function getIdTitulo(): ?int { return $this->id_titulo; }
    public function getTitulo(): string { return $this->titulo; }
    public function getTipo(): string   { return $this->tipo; }
    public function getIdPub(): ?int    { return $this->id_pub; }
    public function getPrecio(): ?float { return $this->precio; }
    public function getErrores(): array { return $this->errores; }

    /* ---------- Setters ---------- */
    public function setTitulo(string $v): void { $this->titulo = trim($v); }
    public function setTipo(string $v): void   { $this->tipo = trim($v); }
    public function setNotas(string $v): void  { $this->notas = trim($v); }

    /** Convierte un valor de formulario a float; null si está vacío, NAN si no es numérico. */
    private function aNumero($v): ?float
    {
        $v = is_string($v) ? trim($v) : $v;
        if ($v === '' || $v === null) {
            return null;
        }
        return is_numeric($v) ? (float) $v : NAN;
    }

    /** Convierte a entero; los valores no numéricos se marcan con -1 para que la validación los rechace. */
    private function aEntero($v): ?int
    {
        $n = $this->aNumero($v);
        if ($n === null) {
            return null;
        }
        return (is_nan($n) || floor($n) != $n) ? -1 : (int) $n;
    }

    /** Carga las propiedades desde un arreglo (por ejemplo $_POST). */
    public function setDatos(array $d): void
    {
        $this->setTitulo((string) ($d['titulo'] ?? ''));
        $this->setTipo((string) ($d['tipo'] ?? ''));
        $this->setNotas((string) ($d['notas'] ?? ''));

        $pub = trim((string) ($d['id_pub'] ?? ''));
        $this->id_pub = ctype_digit($pub) ? (int) $pub : null;

        $this->precio     = $this->aNumero($d['precio'] ?? null);
        $this->avance     = $this->aNumero($d['avance'] ?? null);
        $this->regalias   = $this->aEntero($d['regalias'] ?? null);
        $this->ventas_ytd = $this->aEntero($d['ventas_ytd'] ?? null);

        $fecha = trim((string) ($d['fecha_pub'] ?? ''));
        $this->fecha_pub = $fecha !== '' ? $fecha : null;
    }

    /** Validaciones de negocio. Devuelve true si los datos son válidos. */
    public function validar(): bool
    {
        $this->errores = [];

        if ($this->titulo === '') {
            $this->errores[] = 'El título del libro no puede estar vacío.';
        } elseif (mb_strlen($this->titulo) > 100) {
            $this->errores[] = 'El título no puede superar los 100 caracteres.';
        }

        if ($this->tipo === '') {
            $this->errores[] = 'Debes indicar el tipo o género del libro.';
        } elseif (mb_strlen($this->tipo) > 30) {
            $this->errores[] = 'El tipo no puede superar los 30 caracteres.';
        }

        if ($this->id_pub === null) {
            $this->errores[] = 'Debes seleccionar una editorial.';
        } elseif (!$this->publicadorExiste($this->id_pub)) {
            $this->errores[] = 'La editorial seleccionada no existe.';
        }

        if ($this->precio !== null && (is_nan($this->precio) || $this->precio < 0)) {
            $this->errores[] = 'El precio debe ser un número mayor o igual a cero.';
        }
        if ($this->avance !== null && (is_nan($this->avance) || $this->avance < 0)) {
            $this->errores[] = 'El avance debe ser un número mayor o igual a cero.';
        }
        if ($this->regalias !== null && ($this->regalias < 0 || $this->regalias > 100)) {
            $this->errores[] = 'Las regalías deben ser un entero entre 0 y 100.';
        }
        if ($this->ventas_ytd !== null && $this->ventas_ytd < 0) {
            $this->errores[] = 'Las ventas del año deben ser un entero mayor o igual a cero.';
        }
        if (mb_strlen($this->notas) > 200) {
            $this->errores[] = 'Las notas no pueden superar los 200 caracteres.';
        }
        if ($this->fecha_pub !== null) {
            $f = DateTime::createFromFormat('Y-m-d', $this->fecha_pub);
            if (!$f || $f->format('Y-m-d') !== $this->fecha_pub) {
                $this->errores[] = 'La fecha de publicación no es válida.';
            }
        }

        return empty($this->errores);
    }

    private function publicadorExiste(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /* ---------- Relación con publicadores ---------- */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* ---------- CRUD ---------- */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
          LEFT JOIN publicadores p ON p.id_pub = t.id_pub
           ORDER BY t.id_titulo DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
          LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              WHERE t.id_titulo = :id'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function countPublicadores(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function precioPromedio(): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(AVG(precio), 0) FROM titulos');
        $stmt->execute();
        return (float) $stmt->fetchColumn();
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        if (!$this->validar()) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO titulos (titulo, tipo, id_pub, precio, avance, regalias, ventas_ytd, notas, fecha_pub)
             VALUES (:titulo, :tipo, :id_pub, :precio, :avance, :regalias, :ventas, :notas, :fecha)'
        );
        $ok = $stmt->execute($this->parametros());
        if ($ok) {
            $this->id_titulo = (int) $this->db->lastInsertId();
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
            'UPDATE titulos
                SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio,
                    avance = :avance, regalias = :regalias, ventas_ytd = :ventas,
                    notas = :notas, fecha_pub = :fecha
              WHERE id_titulo = :id'
        );
        $params = $this->parametros();
        $params[':id'] = $id;
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function parametros(): array
    {
        return [
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':id_pub'   => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':regalias' => $this->regalias,
            ':ventas'   => $this->ventas_ytd,
            ':notas'    => $this->notas !== '' ? $this->notas : null,
            ':fecha'    => $this->fecha_pub,
        ];
    }
}
