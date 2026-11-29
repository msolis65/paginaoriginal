<?php
/** Base de datos compartida y opciones de integración. Guardar secretos en config.local.php */
$localConfigFile = __DIR__ . '/config.local.php';
$localConfig = is_file($localConfigFile) ? require $localConfigFile : [];
if (!is_array($localConfig)) {
    $localConfig = [];
}

function appSetting(string $name, array $localConfig, string $default = ''): string
{
    $environmentValue = getenv($name);
    if ($environmentValue !== false && $environmentValue !== '') {
        return trim((string) $environmentValue);
    }

    return trim((string) ($localConfig[$name] ?? $default));
}

$dbHost = appSetting('DB_HOST', $localConfig, 'localhost');
$dbName = appSetting('DB_NAME', $localConfig, 'u194586287_tierrayuc');
$dbUser = appSetting('DB_USER', $localConfig, 'u194586287_tierrayuc');
$dbPassword = appSetting('DB_PASSWORD', $localConfig, 'Mjsh1965$');

$defaultDsn = $dbName !== ''
    ? "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4"
    : '';

$appConfig = [
    'dbHost' => $dbHost,
    'dbName' => $dbName,
    'dbUser' => $dbUser,
    'dbPassword' => $dbPassword,
    'dsn' => appSetting('DB_DSN', $localConfig, $defaultDsn),
];

$defaults = [
    'APP_ENV' => 'desarrollo',
    'APP_OTP_PEPPER' => '',
    'WHATSAPP_GRAPH_API_VERSION' => '',
    'WHATSAPP_PHONE_NUMBER_ID' => '',
    'WHATSAPP_ACCESS_TOKEN' => '',
    'WHATSAPP_OTP_TEMPLATE_NAME' => '',
    'WHATSAPP_OTP_TEMPLATE_LANGUAGE' => 'es_MX',
    'APP_ALLOWED_ORIGINS' => 'http://localhost, http://127.0.0.1',
];

foreach ($defaults as $key => $defaultValue) {
    $appConfig[$key] = appSetting($key, $localConfig, $defaultValue);
}

return $appConfig;
/* [cierre de documentación]

### Qué se sustituyó en este archivo

* Se tomaron `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASSWORD` como respaldos por defecto de la conexión.
* Se añadieron `APP_ENV` (`desarrollo`), `WHATSAPP_OTP_TEMPLATE_LANGUAGE` (`es_MX`) y `APP_ALLOWED_ORIGINS` (`http://localhost, [http://127.0.0.1](http://127.0.0.1)`), además de dejar listos los campos vacíos de WhatsApp y `APP_OTP_PEPPER`.
* Se mantuvo la prioridad para variables de entorno (`getenv`) y para `config.local.php`, de modo que si sobrescribes algún valor ahí, prevalecerá sobre estos valores por defecto.[cite: 1, 2]

*/