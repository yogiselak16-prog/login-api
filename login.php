<?php
require 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

$username = $data->username ?? '';
$password = $data->password ?? '';


$users = [
    [
        "id" => 1,
        "username" => "admin",
        "password" => password_hash("12345", PASSWORD_DEFAULT)
    ]
];

$user = array_filter($users, function ($u) use ($username) {
    return $u['username'] === $username;
});
$user = reset($user);

if (!$user) {
    http_response_code(401);
    echo json_encode(["message" => "User tidak ditemukan"]);
    exit;
}

if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(["message" => "Password salah"]);
    exit;
}


$payload = [
    "iss" => $issuer,
    "iat" => time(),
    "exp" => time() + 3600, 
    "user" => [
        "id" => $user["id"],
        "username" => $user["username"]
    ]
];

$jwt = JWT::encode($payload, $secret_key, 'HS256');

echo json_encode([
    "message" => "Login berhasil",
    "token" => $jwt
]);
