<?php
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
    'use_strict_mode' => true,
]);

function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function authorize($id, $role_id)
{
    session_regenerate_id(true);
    $_SESSION['authorized'] = true;
    $_SESSION['id'] = $id;
    $_SESSION['role_id'] = $role_id;
}

function unauthorize()
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function is_authorized()
{
    return !empty($_SESSION['authorized']);
}

function get_session_user_id()
{
    return $_SESSION['id'] ?? false;
}

function get_session_user_role()
{
    return $_SESSION['role_id'] ?? false;
}
