<?php

defined('server') ? null : define("server", "localhost");
defined('user') ? null : define("user", "root");
defined('pass') ? null : define("pass", "");
defined('database_name') ? null : define("database_name", "db_dentalclinic");

// ===============================
// CONEXIÓN ADICIONAL MySQL (llamadas)
// ===============================
defined('server_llamadas') ? null : define("server_llamadas", "localhost");
defined('user_llamadas') ? null : define("user_llamadas", "root");
defined('pass_llamadas') ? null : define("pass_llamadas", "");
defined('database_llamadas') ? null : define("database_llamadas", "llamadas");

// ===============================
// CONEXIÓN SQL SERVER AZURE (FILES)
// ===============================
defined('sqlsrv_server') ? null : define("sqlsrv_server", "20.163.140.152:4490");
defined('sqlsrv_database') ? null : define("sqlsrv_database", "FILES");
defined('sqlsrv_user') ? null : define("sqlsrv_user", "fileardisa");
defined('sqlsrv_pass') ? null : define("sqlsrv_pass", "fileardisa");

// ===============================
// WEB ROOT (ORIGINAL)
// ===============================
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$web_root = $protocol . "://" . $host . "/regllamadas/";
define('web_root', $web_root);
?>