<?php
declare(strict_types=1);

namespace App\Models;






final class RecuperacionPassword extends Model
{
    public const MINUTOS_VIGENCIA = 60;
    public const MAX_SOLICITUDES_POR_HORA = 5;
    public const MINUTOS_VENTANA = 60;






    public static function crear(string $correo): ?array
    {
        $correo = mb_strtolower(trim($correo));
        $cuenta = Usuario::cuentaPorCorreo($correo);
        if ($cuenta === null) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        self::run(
            'INSERT INTO recuperacion_password (id_usuario, token_hash, expira_en, ip)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ' . self::MINUTOS_VIGENCIA . ' MINUTE), ?)',
            [(string)$cuenta['id_usuario'], hash('sha256', $token), SeguridadLogin::ip()]
        );
        return ['token' => $token, 'correo' => $correo];
    }


    public static function validar(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        return self::one(
            'SELECT id, id_usuario, expira_en, usado_en
             FROM recuperacion_password
             WHERE token_hash = ? AND usado_en IS NULL AND expira_en > NOW()
             LIMIT 1',
            [hash('sha256', $token)]
        );
    }


    public static function consumir(string $token, string $idUsuario): void
    {
        self::run(
            'UPDATE recuperacion_password SET usado_en = NOW()
             WHERE token_hash = ? AND id_usuario = ?',
            [hash('sha256', $token), $idUsuario]
        );
        self::run(
            'UPDATE recuperacion_password SET usado_en = NOW()
             WHERE id_usuario = ? AND usado_en IS NULL',
            [$idUsuario]
        );
    }





    public static function limpiar(): void
    {
        \App\Core\Database::pdo()->exec('CALL sp_limpiar_recuperacion(1)');
    }


    public static function solicitudesRecientes(string $ip): int
    {
        return (int)self::value('SELECT fn_solicitudes_recientes(?)', [$ip]);
    }


    public static function puedeSolicitar(string $ip): bool
    {
        return self::solicitudesRecientes($ip) < self::MAX_SOLICITUDES_POR_HORA;
    }


    public static function segundosEspera(string $ip): int
    {
        return max(1, (int)self::value('SELECT fn_segundos_espera_recuperacion(?)', [$ip]));
    }


    public static function mensajeEspera(int $segundos): string
    {
        $minutos = intdiv($segundos, 60);
        $resto = $segundos % 60;
        if ($minutos > 0) {
            return 'Hiciste demasiadas solicitudes seguidas. Intenta nuevamente en '
                . $minutos . ' min' . ($resto > 0 ? ' y ' . $resto . ' s' : '') . '.';
        }
        return 'Hiciste demasiadas solicitudes seguidas. Intenta nuevamente en '
            . max(1, $segundos) . ' segundos.';
    }
}
