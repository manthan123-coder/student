<?php

const STUDENT_JWT_ISSUER = "student-registration-app";
const STUDENT_JWT_LIFETIME = 900;

function student_jwt_secret(): string
{
    $secret = getenv("STUDENT_JWT_SECRET");
    if (!is_string($secret) || $secret === "") {
        $secret = require __DIR__ . "/jwt-secret.php";
    }
    if (!is_string($secret) || strlen($secret) < 48) {
        throw new RuntimeException("JWT signing key is missing or too short.");
    }

    return $secret;
}

function jwt_base64url_encode(string $value): string
{
    return rtrim(strtr(base64_encode($value), "+/", "-_"), "=");
}

function jwt_base64url_decode(string $value)
{
    $remainder = strlen($value) % 4;
    if ($remainder === 1) {
        return false;
    }

    $decoded = base64_decode(strtr($value, "-_", "+/") . str_repeat("=", (4 - $remainder) % 4), true);
    return $decoded === false ? false : $decoded;
}

function create_student_jwt(int $studentId, string $email): string
{
    $issuedAt = time();
    $header = ["typ" => "JWT", "alg" => "HS256"];
    $payload = [
        "iss" => STUDENT_JWT_ISSUER,
        "sub" => $studentId,
        "email" => $email,
        "iat" => $issuedAt,
        "exp" => $issuedAt + STUDENT_JWT_LIFETIME,
    ];

    $unsignedToken = jwt_base64url_encode(json_encode($header, JSON_THROW_ON_ERROR)) . "."
        . jwt_base64url_encode(json_encode($payload, JSON_THROW_ON_ERROR));
    $signature = hash_hmac("sha256", $unsignedToken, student_jwt_secret(), true);

    return $unsignedToken . "." . jwt_base64url_encode($signature);
}

function verify_student_jwt(string $token): ?array
{
    $parts = explode(".", $token);
    if (count($parts) !== 3) {
        return null;
    }

    [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;
    $headerJson = jwt_base64url_decode($encodedHeader);
    $payloadJson = jwt_base64url_decode($encodedPayload);
    $signature = jwt_base64url_decode($encodedSignature);

    if ($headerJson === false || $payloadJson === false || $signature === false) {
        return null;
    }

    try {
        $header = json_decode($headerJson, true, 512, JSON_THROW_ON_ERROR);
        $claims = json_decode($payloadJson, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return null;
    }

    if (!is_array($header) || ($header["alg"] ?? null) !== "HS256"
        || !is_array($claims) || ($claims["iss"] ?? null) !== STUDENT_JWT_ISSUER) {
        return null;
    }

    $unsignedToken = $encodedHeader . "." . $encodedPayload;
    $expectedSignature = jwt_base64url_encode(hash_hmac("sha256", $unsignedToken, student_jwt_secret(), true));
    if (!hash_equals($expectedSignature, $encodedSignature)) {
        return null;
    }

    $now = time();
    if (!isset($claims["sub"], $claims["iat"], $claims["exp"])
        || !is_numeric($claims["sub"]) || (int) $claims["sub"] < 1
        || !is_numeric($claims["iat"]) || !is_numeric($claims["exp"])
        || (int) $claims["iat"] > $now + 60 || (int) $claims["exp"] <= $now
        || (int) $claims["exp"] <= (int) $claims["iat"]
        || (int) $claims["exp"] - (int) $claims["iat"] > STUDENT_JWT_LIFETIME) {
        return null;
    }

    return $claims;
}

function student_jwt_cookie_path(): string
{
    $directory = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "/"));
    return rtrim($directory, "/") . "/" ?: "/";
}

function set_student_jwt_cookie(string $token): void
{
    setcookie("student_token", $token, [
        "expires" => time() + STUDENT_JWT_LIFETIME,
        "path" => student_jwt_cookie_path(),
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function clear_student_jwt_cookie(): void
{
    setcookie("student_token", "", [
        "expires" => time() - 3600,
        "path" => student_jwt_cookie_path(),
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function require_student_jwt(): array
{
    $token = $_COOKIE["student_token"] ?? "";
    $claims = is_string($token) ? verify_student_jwt($token) : null;

    if ($claims === null) {
        clear_student_jwt_cookie();
        header("Location: login.html?error=auth");
        exit;
    }

    return $claims;
}
