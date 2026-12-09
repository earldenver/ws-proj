<?php

// Kini nga file nagdumala sa login session ug mga security check sa backend.
if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}

require_once __DIR__ . "/response.php";

/** Siguruhon nga naka-login ang user ug ibalik ang iyang user ID. */
function requireLogin()
{
    if (!isset($_SESSION["user_id"])) {
        sendResponse(
            false,
            "Unauthorized. Please log in first.",
            null,
            401
        );
    }

    return $_SESSION["user_id"];
}

/** Susiha ang CSRF token aron mapugngan ang peke nga request. */
function verifyCsrf()
{
    $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

    if (
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        sendResponse(false, "Invalid security token.", null, 403);
    }
}

/** Maghimo ug random nga CSRF token ug ibutang kini sa session. */
function createCsrfToken()
{
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    return $_SESSION["csrf_token"];
}
