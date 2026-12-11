 <style>
    body{
        background-color: #008080;
    }
    h2{
        color: white;
    }
    a{
        color: white;
    }
 </style>
 
 <?php

 session_start(); 

 include('conexao.php');

 if(empty($_POST['usuarios']) || empty($_POST['senha'])){
    header('Location: tela_inicial_login.php');
    exit();
 }

 $usuarios = htmlspecialchars($_POST['usuarios']);
 $senha = htmlspecialchars($_POST['senha']);

 $sql_usuarios = "SELECT usuarios from usuarios where usuarios = '{$usuarios}'";
 $retorno =$con->query($sql_usuarios);

 $num_registro = $retorno->num_rows;

   if($num_registro>0){
    $sql_senha = "SELECT senha from usuarios where usuarios = '{$usuarios}'";
    $retorno_de_senha = $con->query($sql_senha); 
    $senha_no_banco = $retorno_de_senha->fetch_assoc();

    if(password_verify($senha, $senha_no_banco['senha'])){
        
        $_SESSION['usuarios']=$usuarios;
        header('Location: painel_logado.php');
        exit();

    }else{
        $_SESSION['nao_autenticado'] = true;
        header('Location:tela_inicial_login.php');
    }


   }else{
       echo "<h2> Usuário não Cadastrado!</h2>";
       echo "<hr>";
       echo "<a href='tela_inicial_login.php'>Tela de Login</a>";
   }



 ?>