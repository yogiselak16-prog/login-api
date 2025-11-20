<?php
require 'config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function getAuthorizationHeader()
{
   
    if (isset($_SERVER['Authorization'])) {
        return trim($_SERVER["Authorization"]);
    }
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        return trim($_SERVER["HTTP_AUTHORIZATION"]);
    }

    $headers = function_exists('getallheaders') ? getallheaders() : [];

    if (isset($headers['Authorization'])) {
        return trim($headers['Authorization']);
    }

    return null;
}

function verifyToken()
{
    global $secret_key;

    $authHeader = getAuthorizationHeader();

    if (!$authHeader) {
        http_response_code(401);
        echo json_encode(["message" => "Token tidak ditemukan"]);
        exit;
    }

    $token = str_replace("Bearer ", "", $authHeader);

    try {
        $decoded = JWT::decode($token, new Key($secret_key, 'HS256'));
        return $decoded;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["message" => "Token tidak valid", "error" => $e->getMessage()]);
        exit;
    }
}
