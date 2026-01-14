<?php
require_once("include/initialize.php");

if (isset($_POST['btnLogin'])) {
  $email = trim($_POST['user_email']);
  $upass = trim($_POST['user_pass']);
  $h_upass = sha1($upass);

  if ($email == '' OR $upass == '') {

    message("Usuario o Contraseña inválidos!", "error");
    redirect("login.php");

  } else {
    $user = new User();
    $res = $user->userAuthentication($email, $h_upass);
    if ($res == true) {


      redirect(web_root . "index.php");
    } else {
      message("Error de Usuario o Contraseña", "error");
      redirect(web_root . "login.php");
    }
  }
}
?>