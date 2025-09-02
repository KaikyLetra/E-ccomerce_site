<?php
    session_start();
    if (isset($_SESSION['sessaoConectado'])) {
        $sessaoConectado = $_SESSION['sessaoConectado'];
        $login = $_SESSION['sessaoLogin'];
        } else {
    $sessaoConectado = false;
    }
    if ($sessaoConectado ) {
    $idSessao = session_id();
    echo "<a href='logout.php'>Sair</a>
        <br>0la, $login (id sessao: <b>$idSessao<
        <br>
        <a href='produtos.php'>Produtos</a>
        <a href='usuarios.php'>Usuarios</a>";
    } else {
    echo "<a href='login.php'>Login</a>";
    }
    echo "<hr>";
?>


//lOGIN.PHP
<?php
    session_start();
    // inicia 'sessaoConectado com FALSE
    // inicia 'sessaoLogin' com vazio
    $_SESSION['sessaoConectado'] = false;
    $_SESSION['sessaologin'] = "";
    // recupera o valor do cookie com o usuario
    if (isset($_COOKIE['loginCookie'])) {
    $loginCookie = $_COOKIE['loginCookie'];
    } else {
    }
    $loginCookie = "";
    echo "
        <form name='formlogin' method='post' action=''>
        <br>Login<input type='text' name='login
        value='$loginCookie'>
        <br>Senha<input type='password' name='senha
        <br><input type='submit' value='Enviar'>
        </form>";
    if ($_POST) {
        // login que veio do form
        $login = $_POST['login'];
        $senha = $_POST['senha'];
        setcookie('loginCookie', $login, time()+86400);
        if ($login == 'admin@email' and $senha=='123') {
            $_SESSION['sessaoConectado'] = true;
        $_SESSION['sessaologin'] = $login;
        // header' salta sem esperar
        header('Location: index.php');
        } else {
            echo "<b>Usuario ou senha nao encontrado</b>
            <br><br><a ef='index.php'>Voltar</a>";
        }
    }
?>