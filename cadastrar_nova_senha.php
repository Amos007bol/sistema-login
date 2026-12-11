  <Style>
    body{
        background-color: #008080;
    }
    h2{
        color: white;
    }
    a{
        font-size: 18px;
        color: white;
    }
  </Style>

 <?php
 include('conexao.php');

 if($_SERVER['REQUEST_METHOD']=='POST'){
    $usuarios = htmlspecialchars($_POST['usuarios']);
    $cpf = htmlspecialchars($_POST['cpf']);
    $data_nascimento = htmlspecialchars($_POST['data_nascimento']);
    $data_sql=date('Y-m-d',strtotime($data_nascimento));

    // precisamos pegar as senhas
    $senha = htmlspecialchars($_POST['senha']);
    $conf_senha = htmlspecialchars($_POST['conf_senha']);

    $sql = "SELECT *FROM usuarios where usuarios='$usuarios'";
    $retorno = $con->query($sql);
    $dados = $retorno->fetch_assoc();
    $registro=$retorno->num_rows;

    // fazendo comparação de dados informados no Bco Dados
    if($registro>0){
        $id=$dados['id'];
        $usuarios_sql=$dados['usuarios'];
        $cpf_sql=$dados['cpf'];
        $data_nasc_sql=$dados['data_nascimento']; 
    if($senha===$conf_senha && $cpf===$cpf_sql && $usuarios===$usuarios_sql && $data_sql===$data_nasc_sql){
        // criptografando a senha no bco de dados
        $hashsenha = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET senha='$hashsenha' where id='$id'";
        $retorno = $con->query($sql);
        echo '<h2>Senha Altereda Com Sucesso!';
    }else{
        echo '<h2>As Senhas não conferem ou os dados informados estão incorretos!';
    }  

    }else{
         echo '<h2>Dados Não localizado no banco de dados!';
    }
 }
 ?>

 <hr>
 <a href="tela_inicial_login.php">Tela de Login</a>