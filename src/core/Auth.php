<?php

namespace App\Core;

use App\Models\Uzivatel;

// Práce s přihlášeným uživatelem a CSRF tokenem (vše uloženo v session)
class Auth {
    private static $user = null;

    public static function startSession() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        session_start();
    }

    // True pokud přihlášeno
    public static function check() {
        return self::user() !== null;
    }

    // Aktuálně přihlášený uživatel (čerstvě z DB – oprávnění se může měnit).
    public static function user() {
        if (self::$user !== null) {
            return self::$user;
        }
        if (empty($_SESSION['user_id'])) {
            return null;
        }

        $user = (new Uzivatel())->get($_SESSION['user_id']);

        if (!$user) {
            self::logout();
            return null;
        }

        return self::$user = $user;
    }

    // Ověří e-mail a heslo. Při úspěchu přihlásí uživatele a vrátí true.
    public static function attempt($email, $password) {
        $model = new Uzivatel();
        $user = $model->getByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['heslo'])) {
            return false;
        }

        if (password_needs_rehash($user['heslo'], PASSWORD_DEFAULT)) {
            $model->updatePasswordHash($user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        self::$user = null;

        return true;
    }

    public static function logout() {
        self::$user = null;
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function csrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf($token) {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    // 0 nepřihlášený, 1 strávník, 2 kuchař, 3 admin, 4 super admin
    public static function getAuthNum() {
        return self::user()['opravneni'] ?? 0;
    }

    // kuchař i admin spravují jídla a menu
    public static function jeKuchar() {
        return in_array(self::getAuthNum(), [2, 3]);
    }
}
