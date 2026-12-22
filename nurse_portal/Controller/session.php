<?php

// The nurse pages share one cookie path and a separate session from the other portals.
$nurseCookiePath = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/") . "/";
$nurseUsesHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
$nurseCookieOptions = [
    "path" => $nurseCookiePath,
    "secure" => $nurseUsesHttps,
    "httponly" => true,
    "samesite" => "Lax",
];

session_name("NURSESESSID");
session_set_cookie_params($nurseCookieOptions);
session_start(["use_strict_mode" => 1, "use_only_cookies" => 1]);

function nursePost(string $field): string
{
    $value = $_POST[$field] ?? "";
    return is_string($value) ? $value : "";
}

function nurseHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// A submitted form must carry the token from the same browser session.
function nurseFormToken(): string
{
    if (!isset($_SESSION["nurse_form_token"])) {
        $_SESSION["nurse_form_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["nurse_form_token"];
}

function nurseFormIsValid(): bool
{
    return hash_equals(nurseFormToken(), nursePost("form_token"));
}
