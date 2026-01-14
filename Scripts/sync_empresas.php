<?php
/**
 * SINCRONIZACIÓN DE EMPRESAS
 * SQL Server (Azure)  →  MySQL (llamadas)
 */

require_once(__DIR__ . '/../include/config.php');
require_once(__DIR__ . '/../include/database.php');

/* ======================================================
   1. CONEXIÓN A SQL SERVER (AZURE)
====================================================== */

$connectionInfo = array(
    "Database" => sqlsrv_database,
    "UID" => sqlsrv_user,
    "PWD" => sqlsrv_pass,
    "CharacterSet" => "UTF-8"
);
$conn = sqlsrv_connect($server, $connectionInfo);
$sqlsrvConn = sqlsrv_connect(SQLSRV_SERVER, $connectionInfo);

if (!$sqlsrvConn) {
    die("❌ Error conexión SQL Server: " . print_r(sqlsrv_errors(), true));
}

/* ======================================================
   2. OBTENER EMPRESAS VÁLIDAS (LA VERDAD ABSOLUTA)
====================================================== */

$sql = "
    SELECT
        ID_EMPRESA,
        NOM_EMPRESA,
        ID_CIUDAD,
        ESTADO
    FROM dbo.empresas
    WHERE ESTADO = 1
      AND ID_CIUDAD IN (9,17)
";

$stmt = sqlsrv_query($sqlsrvConn, $sql);
if (!$stmt) {
    die("❌ Error consulta SQL Server");
}

/* ======================================================
   3. MARCAR TODAS COMO INACTIVAS EN MYSQL
====================================================== */

$mydbLlamadas->setQuery("UPDATE empresas_cache SET ESTADO = 0");
$mydbLlamadas->executeQuery();

/* ======================================================
   4. UPSERT DESDE SQL SERVER A MYSQL
====================================================== */

$contador = 0;

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

    $id = (int) $row['ID_EMPRESA'];
    $nombre = $mydbLlamadas->escape_value($row['NOM_EMPRESA']);
    $ciudad = (int) $row['ID_CIUDAD'];
    $estado = (int) $row['ESTADO'];

    $sqlMy = "
        INSERT INTO empresas_cache
            (ID_EMPRESA, NOM_EMPRESA, ID_CIUDAD, ESTADO, FECHA_SYNC)
        VALUES
            ($id, '$nombre', $ciudad, $estado, NOW())
        ON DUPLICATE KEY UPDATE
            NOM_EMPRESA = VALUES(NOM_EMPRESA),
            ID_CIUDAD   = VALUES(ID_CIUDAD),
            ESTADO      = 1,
            FECHA_SYNC  = NOW()
    ";

    $mydbLlamadas->setQuery($sqlMy);
    $mydbLlamadas->executeQuery();

    $contador++;
}

/* ======================================================
   5. LIMPIEZA FINAL 
====================================================== */

$mydbLlamadas->setQuery("DELETE FROM empresas_cache WHERE ESTADO <> 1");
$mydbLlamadas->executeQuery();

/* ======================================================
   6. CIERRE Y LOG
====================================================== */

sqlsrv_free_stmt($stmt);
sqlsrv_close($sqlsrvConn);

echo "✅ Sincronización completada. Empresas procesadas: {$contador}\n";
