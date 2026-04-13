<?php
// Proxy para Umami Analytics — evita bloqueo de CSP/NGINX
$url = 'https://cloud.umami.is/api/send';

$headers = [];
foreach (getallheaders() as $key => $value) {
    if (in_array(strtolower($key), ['content-type', 'user-agent', 'accept', 'accept-language'])) {
        $headers[] = "$key: $value";
    }
}

$body = file_get_contents('php://input');

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

http_response_code($httpCode ?: 200);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
echo $response;
