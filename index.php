<!DOCTYPE html>
<html lang="tp-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="imagens_taxis/logo 80x80.png" type="image/x-icon">
    <title>Index </title>
   
    
     <style>
        /*
         SIMBOLOS NAS CSS:
        - # = ID
        . = CLASS
        : PSEUDO-CLASS
        :: PSEUDO-ELEMENT
        > = FILHO DIRETO (clildren)
        */
        body{
            background-color: dimgray;
            font-family: Arial, Helvetica, sans-serif;   
            margin: 0px;                 
        }
        header{
            background-color: white;
            padding: 10px;
            margin: 10px;
            border-radius: 20px 20px 0px 0px;
        }
        nav{
            background-color: rgb(105, 102, 102);
            padding: 3px; 
            box-shadow: 2px 2px 4px 1px rgba(0, 0, 0, 0.315);                 
        }
        nav > a{
            text-decoration: none;
            color: white;
            font-weight: bold;
            margin-right: 30px; 
        }
        nav > a:hover{
           text-decoration: underline;
       
        }
        main{
            background-color: white;
            padding: 10px;
            margin: 10px;
            border-radius: 0px 0px 20px 20px;
        }
        article{
         background-color: lightgray; 
         padding: 5px; 

        }
        article > aside{
            background-color: rgba(165, 165, 165);
          
        }
        footer{
            background-color: black;
            color: white;
            text-align: center;
            padding: 4px;
            margin: 0px;
        }        
        footer > p{
            margin: 0px;
        }
        /*
        div#bola{
            width: 100px;
            height: 100px;
            margin: 10px;
            background-color: white;
            border-radius: 50%;           
        }
        */
       
    </style>
</head>
<body>
     <!-- Viedeo 26 Mod 2  Próximo 29 FIM -->
        <header>
        <h1>FAST TÁXI</h1>
        <nav>  
        <a href="index.php">Home</a>            
        <a href="tela_inicial_login.php">Tela Inicial Login</a> 
        <a href="painel_logado.php">Painel Logado</a>        
        <!--
        <a href="cad_usuarios.php">Cadastro de Usuário 2º</a>
        <a href="painel_logado.php">Painel Logado 3º </a> 
        <a href="trocar_senha.php">Trocar Senha 4º</a>
        -->
        </nav>
        </header>  
    
    <main>
        <section id="assuntos">
            <p>Esporte Política Tecnologia</p>
        </section>
        <section id="notícias">
          <article>
            <h2>Notícia Sobre O Brasil</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quisquam, voluptatum!</p>
            <aside>
                  <p>Artigo Escrito Por José</p> 
            </aside>

          </article>

          <article>

          </article>
        </section>
    </main>

    <footer>
        <p>Todos os direitos reservados &copy; Fast Táxi 2026</p>
    </footer>
<!-- <div id="bola"></div>-->
    

</body>
</html>