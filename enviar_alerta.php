<?php
function enviarNotificacion($destinatario, $mensaje) {
    
    $apiKey = 're_5nYmY7CN_69EvX5a8Phnnptk8Cgw1dCLj'; 

    $data = [
        "from" => "ExchangeAlerts <onboarding@resend.dev>",
        "to" => [$destinatario],
        "subject" => "¡Alerta de Cambio de Divisa! 📈",
        "html" => "<p>$mensaje</p><p>Consulta más detalles en tu Dashboard.</p>"
    ];

    $ch = curl_init("https://api.resend.com/emails");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

   // ... código anterior de curl_init ...

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);


if (curl_errno($ch)) {
    echo 'Error de conexión: ' . curl_error($ch);
} else {
    echo "Respuesta de Resend: " . $response;
}


  

    return $response;
}
?>