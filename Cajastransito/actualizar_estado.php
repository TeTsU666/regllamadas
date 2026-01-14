<?php
// 1. Cargamos initialize.php que ya trae sesiones, base de datos e instancias
// Ajustamos la ruta para subir un nivel y entrar a include
require_once("../include/initialize.php");

// 2. IMPORTANTE: Declarar global la variable que se crea dentro de database.php
global $mydbLlamadas;

// 3. Verificación de seguridad básica (usando la sesión de tu sistema)
if (!isset($_SESSION['ADMIN_USERID'])) {
    echo "ERROR: Sesion expirada";
    exit;
}

// 4. Procesar la actualización
if (isset($_POST['id_caja']) && isset($_POST['estado'])) {

    // Usamos el objeto ya instanciado por database.php
    $id_caja = $mydbLlamadas->escape_value($_POST['id_caja']);
    $estado = $mydbLlamadas->escape_value($_POST['estado']);

    // Consulta SQL
    $sql = "UPDATE cajas_transito SET estado = '$estado' WHERE id_caja = '$id_caja'";
    $mydbLlamadas->setQuery($sql);

    if ($mydbLlamadas->executeQuery()) {
        echo "EXITO";
    } else {
        echo "ERROR: No se pudo actualizar el registro";
    }
} else {
    echo "ERROR: Datos incompletos";
}
?>