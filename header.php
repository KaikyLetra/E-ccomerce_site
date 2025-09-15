<header>
        <div class="logo-section">
            <img src="imagens/styles/Brace Cup new logo transparente.png" alt="Logo Brace & Cup" class="logo">
        </div>
        <nav>
            <div class="nav-buttons">
            <?php
                session_start();
                if ( isset($_SESSION['statusConectado'] ) and 
                ( $_SESSION['statusConectado'] == true )) {
                    
                    echo "<br>Ola, ".$_SESSION['login']."<br>";

                    // opcoes restritas
                    if ( $_SESSION['admin'] == true ) { 
                        echo "<a href='produtos.php'>Produtos</a>
                            <a href='usuarios.php'>Usuarios</a>";
                    }

                    // opcoes comuns
                    echo "<a href='index.php'>Início</a>
                        <a href='sobreNos.php'>Sobre nós</a>
                        <a href='ajuda.php'>Ajuda</a>
                        <a href='carrinho.php' class='cart-icon'>
                        <img src='imagens/styles/carrinho.png' alt='Carrinho' height='30px' width='auto'></a>
                        <a href='logout.php'>Logout</a>";

                } else {
                    echo "<a href='index.php'>Início</a>";
                    echo "<a href='login.php'>Login</a>";
                    echo "<a href='cadastro.php'>Cadastrar-se</a>";
                }
            ?>
            </div>
            
            <?php 
                if ( isset($_SESSION['statusConectado'] ) and 
                ( $_SESSION['statusConectado'] == true ))
                {
                    echo "<a href='logout.php' class='btn-logout' onclick='return confirm('Deseja se deslogar?')'>
                    <img src='imagens/styles/perfil desconectado.jpg' alt='Perfil' height='30px' width='auto'></a>";
                } else {
                    echo "<a href='login.php' class='profile-icon'>
                <img src='imagens/styles/perfil desconectado.jpg' alt='Perfil' height='30px' width='auto'>";
                }
            ?>
            </a>
        </nav>
    </header>