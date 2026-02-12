<?php
// auth.php
require_once "config.php";

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

// Optional: role-based page restriction
function require_role($role) {
    if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== $role) {
        http_response_code(403);
        echo "403 Forbidden - You do not have permission to access this page.";
        exit;
    }
}
