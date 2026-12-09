<?php

// Mga helper ni para parehas ang format sa tubag ug pag-validate sa API requests.
/** Magpadala ug JSON response nga adunay status code, dayon hunongon ang request. */
function sendResponse($success, $message, $data = null, $status = 200)
{

    http_response_code($status);

    header("Content-Type: application/json");

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;
}

/** Siguruhon nga ang request naggamit sa HTTP method nga gikinahanglan sa endpoint. */
function requireMethod($method)
{
    if (($_SERVER["REQUEST_METHOD"] ?? "") !== $method) {
        header("Allow: " . $method);
        sendResponse(false, "Method not allowed.", null, 405);
    }
}

/** Susiha ug limpyohi ang text input; ibalik ang null kung dili valid nga UTF-8 string. */
function sanitizeText($value)
{
    if (!is_string($value) || !mb_check_encoding($value, "UTF-8")) {
        return null;
    }

    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', "", $value);
    return trim($value);
}

/** Basaha ug i-validate ang JSON body sa request, unya ibalik kini isip array. */
function getJsonInput()
{
    $contentType = strtolower(trim(explode(";", $_SERVER["CONTENT_TYPE"] ?? "")[0]));
    if ($contentType !== "application/json") {
        sendResponse(false, "Content-Type must be application/json.", null, 415);
    }

    $body = file_get_contents("php://input");
    $input = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
        sendResponse(false, "Invalid JSON input.", null, 400);
    }

    return $input;
}
