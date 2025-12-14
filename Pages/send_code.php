<?php

if (!isset($_POST['email']) || !isset($_POST['codigo'])) {
    echo "ERROR";
    exit;
}

$email = $_POST['email'];
$codigo = $_POST['codigo'];

// Tu API Token de Mailtrap
$API_TOKEN = "f17199bddfbf4f0783d79103a2d3b7c1";

// Datos del correo
$data = [
    "from" => [
        "email" => "noreply@mailtrap.io",
        "name" => "Glow Riders"
    ],
    "to" => [
        ["email" => $email]
    ],
    "subject" => "Código de verificación - Glow Riders",
    "text" => "Tu código de verificación es: $codigo",
    "category" => "Recuperar Password"
];

// Inicializar CURL
$ch = curl_init("https://send.api.mailtrap.io/api/send");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $API_TOKEN",
    "Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Ejecutar
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Verificar respuesta
if ($httpCode == 200 || $httpCode == 202) {
    echo "OK";
} else {
    echo "ERROR";
}
?>
