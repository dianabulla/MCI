<?php
/**
 * Sesión: cookie de 30 días para todo el sitio (sin corte por inactividad).
 * Safari en iPhone no guarda la cookie si la respuesta trae Expires en el pasado
 * o si la ruta de la cookie no coincide con la página siguiente. Por eso el login
 * volvía a la pantalla de entrada a los pocos segundos, sin salir del navegador.
 */
class SessionManager {
    /** 0 = no cerrar la sesión por inactividad. */
    public const IDLE_TIMEOUT_SECONDS = 0;

    /** Conservar el archivo de sesión aunque no haya peticiones (30 días). */
    public const SESSION_GC_SECONDS = 2592000;

    /**
     * Debe llamarse antes de session_start().
     */
    public static function configure(): void {
        $gc = self::IDLE_TIMEOUT_SECONDS > 0
            ? self::IDLE_TIMEOUT_SECONDS
            : self::SESSION_GC_SECONDS;
        ini_set('session.gc_maxlifetime', (string)$gc);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        // PHP, por defecto, manda Expires: 1981 junto con la cookie. Safari en iPhone
        // no la guarda y el siguiente clic llega sin sesión.
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_cache_limiter('');
        }

        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

        $params = [
            'lifetime' => self::SESSION_GC_SECONDS,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ];

        if (PHP_VERSION_ID >= 70300) {
            session_set_cookie_params($params);
        } else {
            session_set_cookie_params(
                $params['lifetime'],
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
    }

    /**
     * Tras session_start(): valida inactividad y renueva marca de actividad.
     */
    public static function bootstrap(): void {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        self::persistirCookie();

        if (!self::sesionAutenticada()) {
            return;
        }

        $now = time();
        $last = (int)($_SESSION['last_activity'] ?? 0);

        if (self::IDLE_TIMEOUT_SECONDS > 0 && $last > 0 && ($now - $last) > self::IDLE_TIMEOUT_SECONDS) {
            self::destroySession();
            self::respondSessionExpired();
        }

        $_SESSION['last_activity'] = $now;
    }

    public static function markLogin(): void {
        $_SESSION['last_activity'] = time();
    }

    public static function destroySession(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            foreach (self::rutasCookie() as $ruta) {
                $p['path'] = $ruta;
                self::enviarCookie('', time() - 42000, $p);
            }
        }
        session_destroy();
    }

    /**
     * Renueva la fecha de la cookie en cada visita para que iPhone no la trate como temporal.
     */
    private static function persistirCookie(): void {
        if (headers_sent() || session_id() === '') {
            return;
        }
        $params = session_get_cookie_params();
        $params['path'] = '/';
        self::enviarCookie(session_id(), time() + self::SESSION_GC_SECONDS, $params);
        foreach (self::rutasCookie() as $ruta) {
            if ($ruta === '/') {
                continue;
            }
            $vieja = $params;
            $vieja['path'] = $ruta;
            self::enviarCookie('', time() - 42000, $vieja);
        }
    }

    /**
     * @param array<string, mixed> $params
     */
    private static function enviarCookie(string $valor, int $expires, array $params): void {
        $opciones = [
            'expires' => $expires,
            'path' => ($params['path'] ?? '') !== '' ? (string)$params['path'] : '/',
            'domain' => (string)($params['domain'] ?? ''),
            'secure' => !empty($params['secure']),
            'httponly' => !empty($params['httponly']),
            'samesite' => (string)($params['samesite'] ?? 'Lax'),
        ];

        if (PHP_VERSION_ID >= 70300) {
            setcookie(session_name(), $valor, $opciones);
            return;
        }

        setcookie(
            session_name(),
            $valor,
            $expires,
            $opciones['path'],
            $opciones['domain'],
            $opciones['secure'],
            $opciones['httponly']
        );
    }

    public static function respondSessionExpired(): void {
        $isAjax = self::esPeticionAjax();

        if ($isAjax) {
            if (!headers_sent()) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            }
            echo json_encode([
                'success' => false,
                'ok' => false,
                'session_expired' => true,
                'mensaje' => 'Tu sesión se cerró por inactividad (más de 30 minutos). Vuelve a iniciar sesión.',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $loginUrl = self::loginUrlConSesionExpirada();
        if (!headers_sent()) {
            header('Location: ' . $loginUrl);
        }
        exit;
    }

    public static function loginUrlConSesionExpirada(): string {
        if (function_exists('public_app_url')) {
            return public_app_url('auth/login', ['sesion' => 'expirada']);
        }

        $base = defined('PUBLIC_URL') ? rtrim(PUBLIC_URL, '/') : '';
        return $base . '/index.php?url=auth/login&sesion=expirada';
    }

    private static function sesionAutenticada(): bool {
        return isset($_SESSION['auth_user_id']) || isset($_SESSION['usuario_id']);
    }

    private static function esPeticionAjax(): bool {
        $xhr = strtolower(trim((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')));
        if ($xhr === 'xmlhttprequest') {
            return true;
        }

        $accept = strtolower(trim((string)($_SERVER['HTTP_ACCEPT'] ?? '')));
        return strpos($accept, 'application/json') !== false;
    }

    /**
     * Rutas donde pudo quedar una cookie vieja. La vigente es siempre "/".
     *
     * @return list<string>
     */
    private static function rutasCookie(): array {
        $rutas = ['/', '/public/'];
        $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
        $dir = rtrim(dirname($script), '/');
        if ($dir !== '' && $dir !== '.' && $dir !== '/') {
            $rutas[] = $dir . '/';
        }

        return array_values(array_unique($rutas));
    }
}
