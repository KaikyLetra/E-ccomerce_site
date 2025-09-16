<?php 

    function conecta($params = "")
    {
        if ($params == "") 
            $params = "pgsql:host=localhost;port=5432;dbname=LOJA;user=postgres;password=postgres";
    
        try {
            $varConn = new PDO($params);
            return $varConn;
        } catch (PDOException $e){
            header("Location: erroConexao.php");
            exit;
        }
    }
?>