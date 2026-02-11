<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("../modelo/iasports.php");

/* ======================
   PROTEGER ACCESO
====================== */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso inválido");
}

/* ======================
   CAPTURA DATOS
====================== */
$nombre   = trim($_POST['nombre'] ?? "");
$usuario  = trim($_POST['usuario'] ?? "");
$correo   = trim($_POST['correo'] ?? "");
$password_plain = $_POST['password'] ?? "";
$confirmar = $_POST['confirmar'] ?? "";
$edad     = intval($_POST['edad'] ?? 0);
$sexo     = $_POST['sexo'] ?? "";
$altura   = floatval($_POST['altura'] ?? 0) / 100; // cm → m
$peso     = floatval($_POST['peso'] ?? 0);
$objetivo = $_POST['objetivo'] ?? "";

/* ======================
   VALIDACIONES
====================== */

// Contraseñas iguales
if ($password_plain !== $confirmar) {
    echo "<script>
        alert('Las contraseñas no coinciden');
        history.back();
    </script>";
    exit;
}

// Regex contraseña segura
$regex = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[#\$%&@!]).{8,}$/";

if (!preg_match($regex, $password_plain)) {
    echo "<script>
        alert('La contraseña debe tener mínimo 8 caracteres, mayúscula, minúscula, número y símbolo (# \$ % & @ !)');
        history.back();
    </script>";
    exit;
}

/* ======================
   REGISTRO
====================== */

$bd = new iasports();

$registrado = $bd->altaSocio(
    $nombre,
    $usuario,
    $correo,
    $password_plain,
    $edad,
    $sexo,
    $altura,
    $peso,
    $objetivo
);

if ($registrado) {
    echo "<script>
        alert('Registro exitoso');
        window.location.href='../index.html';
    </script>";
    exit;
} else {
    echo "<script>
        alert('El usuario o correo ya existe');
        history.back();
    </script>";
    exit;
}
?>

