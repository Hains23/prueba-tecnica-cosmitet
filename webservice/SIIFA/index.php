<?php
session_start();

$apiBase = 'https://tu-api';

if (empty($_SESSION['siifa']['api_token'])) {
    $_SESSION['siifa']['api_token'] = api_login($apiBase);
}

$filter = $_GET['NitEmisor'] ?? '';
$response = api_get($apiBase, '/api/Factura', ['NitEmisor' => $filter]);

$facturas = json_decode($response, true) ?: [];
?>
<!DOCTYPE html>
<html>
<head><title>Listado de Facturas</title></head>
<body>
<form method="get">
  <input type="text" name="NitEmisor" value="<?php echo htmlspecialchars($filter); ?>">
  <button type="submit">Buscar</button>
</form>

<table border="1">
  <tr><th>ID</th><th>NitEmisor</th><th>Valor</th><th>Acci&oacute;</th></tr>
  <?php foreach ($facturas as $factura): ?>
    <tr>
      <td><?php echo htmlspecialchars($factura['idFactura']); ?></td>
      <td><?php echo htmlspecialchars($factura['NitEmisor']); ?></td>
      <td><?php echo htmlspecialchars($factura['Valor']); ?></td>
      <td>
        <a href="form_glosa.php?idFactura=<?php echo urlencode($factura['idFactura']); ?>">
          Crear Seguimiento
        </a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>

<?php
function api_login($baseUrl) {
    $loginData = ['usuario' => '...', 'password' => '...'];
    $ch = curl_init("$baseUrl/api/Auth/login");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
    $resp = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($resp, true);
    return $data['token'] ?? null;
}

function api_get($baseUrl, $path, $params = []) {
    $url = $baseUrl . $path . ($params ? '?' . http_build_query($params) : '');
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
      'Authorization: Bearer ' . $_SESSION['siifa']['api_token'],
      'Accept: application/json'
    ]);
    $resp = curl_exec($ch);
    curl_close($ch);
    return $resp;
}