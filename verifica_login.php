
 <?php

  session_start();
  if(!$_SESSION['usuarios']){
 // ('Location: Obs. N esta na pasta arquivo de login)
 // header('Location:tela_inicial_login.php');
  header('Location:senha_esquecida.php');
  exit();
  }


 ?>