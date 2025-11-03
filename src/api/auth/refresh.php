<!-- TODO: THIS IS NOT IMPLEMENTED -->
<?php
header('Content-Type: application/json');
$secret = 'your-secret-key'; // Store in env file
$refreshToken = $_COOKIE['refresh'] ?? '';
list($payload, $signature) = explode('.', $refreshToken);
$expected = base64_encode(hash_hmac('sha256', base64_decode($payload), $secret, true));
if ($signature === $expected) {
  $data = json_decode(base64_decode($payload), true);
  if ($data['exp'] > time()) {
    $newAccessPayload = ['sub' => $data['sub'], 'exp' => time() + 1800];
    $newAccessToken = base64_encode(json_encode($newAccessPayload)) . '.' . base64_encode(hash_hmac('sha256', json_encode($newAccessPayload), $secret, true));
    echo json_encode(['access' => $newAccessToken]);
    exit;
  }
}
echo json_encode(['error' => 'Invalid or expired refresh token']);
?>