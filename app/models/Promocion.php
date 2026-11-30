<?php
declare(strict_types=1);

namespace App\Models;










final class Promocion extends Model
{
    public const ESTADOS = ['activa', 'inactiva'];


    public static function activas(int $limite = 0): array
    {
        $sql = 'SELECT * FROM vw_promociones_activas ORDER BY dias_restantes ASC, fecha_fin ASC';
        if ($limite > 0) {
            $sql .= ' LIMIT ' . $limite;
        }
        return self::all($sql);
    }


    public static function porVencer(): array
    {
        return self::all('SELECT * FROM vw_promociones_por_vencer ORDER BY fecha_fin ASC');
    }


    public static function vencidas(): array
    {
        return self::all('SELECT * FROM vw_promociones_vencidas ORDER BY fecha_fin DESC');
    }

    public static function porId(string $id): ?array
    {
        return self::one('SELECT * FROM vw_promociones WHERE id_promocion = ?', [$id]);
    }





    public static function buscar(string $q, string $estado, int $pagina, int $porPagina): array
    {
        [$sql, $params] = self::filtro($q, $estado);
        $total = self::contar($sql, $params);
        $sql .= ' ORDER BY
                    FIELD(estado_calculado, "activa", "programada", "vencida", "inactiva"),
                    fecha_fin DESC
                  LIMIT ' . $porPagina . ' OFFSET ' . (($pagina - 1) * $porPagina);
        return ['filas' => self::all($sql, $params), 'total' => $total];
    }


    public static function todas(): array
    {
        return self::all('SELECT * FROM vw_promociones ORDER BY fecha_fin DESC');
    }

    private static function filtro(string $q, string $estado): array
    {
        $sql = 'SELECT * FROM vw_promociones WHERE 1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (nombre LIKE ? OR descripcion LIKE ? OR articulo LIKE ?)';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
        }
        if ($estado !== '') {
            $sql .= ' AND estado_calculado = ?';
            $params[] = $estado;
        }
        return [$sql, $params];
    }


    public static function resumen(): array
    {
        $resumen = ['total' => 0, 'activa' => 0, 'programada' => 0, 'vencida' => 0, 'inactiva' => 0];
        foreach (self::all('SELECT estado_calculado, COUNT(*) AS n FROM vw_promociones GROUP BY estado_calculado') as $f) {
            $clave = (string)$f['estado_calculado'];
            $n = (int)$f['n'];
            $resumen[$clave] = $n;
            $resumen['total'] += $n;
        }
        return $resumen;
    }


    public static function guardar(?string $idEditar, array $datos): array
    {
        return self::transaccion(function () use ($idEditar, $datos) {
            if ($idEditar !== null) {
                self::run('UPDATE promocion SET ' . self::sets($datos) . ' WHERE id_promocion = ?', [...array_values($datos), $idEditar]);
                return [$idEditar, false];
            }
            return [Ids::insertarConCodigo('promocion', 'id_promocion', 'PROMO', 2, $datos), true];
        });
    }


    public static function cambiarEstado(string $id, string $estado): bool
    {
        if (!in_array($estado, self::ESTADOS, true)) {
            return false;
        }
        return self::run('UPDATE promocion SET estado = ? WHERE id_promocion = ?', [$estado, $id]) > 0;
    }

    public static function eliminar(string $id): bool
    {
        return self::run('DELETE FROM promocion WHERE id_promocion = ?', [$id]) > 0;
    }
}
