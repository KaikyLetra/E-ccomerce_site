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
                        <a href='compras.php'>Compras</a>
                        <a href='carrinho.php' class='cart-icon'>
                        <img src='imagens/styles/carrinho.png' alt='Carrinho' height='30px' width='auto'></a>
                        <a href='logout.php'>Logout</a>";

                } else {
                    echo "<a href='index.php'>Início</a>";
                    echo "<a href='sobreNos.php'>Sobre nós</a>";
                    echo  "<a href='ajuda.php'>Ajuda</a>";
                    echo "<a href='login.php'>Login</a>";
                    echo "<a href='cadastro.php'>Cadastrar-se</a>";
                    echo "<a href='carrinho.php' class='cart-icon'>";
                    echo "<img src='imagens/styles/carrinho.png' alt='Carrinho' height='30px' width='auto'></a>";
                }
            ?>
            </div>
            </a>
        </nav>
    </header>