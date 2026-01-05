<?php 

if(!isset($_SESSION)){
    session_start();
}
    require "conexao.php";

    if(isset($_POST["enviar"])){
        $login = $_POST["login"];
        $senha = $_POST["senha"];
        $select = "SELECT * FROM login WHERE login_nome = '$login' AND login_senha ='$senha' ";
        $puxa = $conecta->query($select);

        if ($puxa->num_rows > 0) {
            $login = $puxa->fetch_assoc();

            if(!isset($_SESSION)){
                session_start();     
            } 

            $_SESSION['id'] = $login['id'];
            $_SESSION['login'] = $login['login_nome'];

            header("Location: dashboard.php"); 
            exit;

            } else {
                echo "<p> Falha ao logar: Login ou senha incorretos. </p>" ;
            }
                    

    }
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        .painelEsquerda {
            background-image: url('assets/img/CONTADOR.png');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-light">
    
    <div class="container-fluid vh-100 p-0"> 
        <div class="row g-0 h-100">
            <div class="painelEsquerda position-relative d-none d-lg-flex flex-column justify-content-center col-lg-8">
            </div>
            <div class="bg-white d-flex flex-column justify-content-center align-items-center p-4 col-12 col-lg-4">
                <div class="p-3 w-100" style="max-width: 350px;">
                    <h2 class="mb-3 text-center">Bem vindo(a)!</h2>
                    <hr class="mt-0 mb-4">
                    <form action="" method="POST">
                        <!-- action temporario -->
                        <div class="mb-2">
                            <input type="text" class="form-control py-2" id="login" name="login" placeholder="loginsupersecreto" aria-label="loginsupersecreto" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-control py-2" id="senha" name="senha" placeholder="senhasupersecreta" aria-label="senhasupersecreta" required>
                        </div>
                        <div class="d-grid">
                            <input type="submit" name="enviar" value="ENTRAR" class="btn btn-primary btn-lg py-2">
                        </div>
                    </form>
                    <div class="text-center text-muted mt-3" style="font-size: 0.75rem;">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>