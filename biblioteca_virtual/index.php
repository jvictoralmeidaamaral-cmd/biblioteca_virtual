<?php
require_once "config/conexao.php";
// Consultar os livros cadastrados
$sql = "SELECT * FROM livros ORDER BY cod DESC";
$resultado = $conexao->query($sql);
$total_livros = $conexao->query(
    "SELECT COUNT(*) FROM livros"
    //fetchColumn e um metodo PDO que ajuda a deixar a consulta mais simples
)->fetchColumn();
?> 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca_Virtual</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
 <style>

        /* Configurações gerais */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: whitesmoke;
            color: black;
        }

        /* Cabeçalho */
        header {
            background-color: green;
            color: white;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav {
            display: flex;
            gap: 25px;
        }
        nav a {
            color: white;
            text-decoration: none;
        }
        nav a:hover {
            color: lightgray;
        }

        /* Conteúdo */
        main {
            padding: 50px 8%;
        }
        main section:first-child {
            background-color: white;
            padding: 60px 40px;
            border-left: 5px solid red;
            margin-bottom: 40px;
        }
        h2, h3 {
            color: green;
            margin-bottom: 20px;
        }

        /* Livros */
        article {
            background-color: white;
            padding: 25px;
            border: 1px solid lightgray;
            margin-bottom: 15px;
        }
        article h4 {
            color: green;
            margin-bottom: 12px;
        }

        /*Rodapé*/
        footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 25px;
        }

        /*Responsividade */
        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 20px;
            }
            nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            main {
                padding: 25px 5%;
            }
        }

    </style>

<body>
    <header>
        <h1>Biblioteca Virtual</h1>

        <nav>
            <a href="index.php">Início</a>
            <a href="listar.php">Acervo</a>
            <a href="login.php">Entrar</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Bem-vindo à Biblioteca Virtual</h2>
            <p>
                Um espaço dedicado à leitura, ao conhecimento
                e à descoberta de novas histórias.
            </p>
            <a href="listar.php">Explorar livros</a>
        </section>

        <section>
            <h2>Nosso acervo</h2>
            <p>
                Atualmente temos
                <strong><?php echo $total_livros; ?></strong>
                livros cadastrados.
            </p>
            <h3>Livros disponíveis</h3>
            <?php if ($resultado->rowCount() > 0): ?>
                <?php while ($livro = $resultado->fetch(PDO::FETCH_ASSOC)): ?>

                    <article>
                        <h4>
                            <?php echo htmlspecialchars($livro['titulo']); ?>
                        </h4>
                        <p>
                            Autor:
                            <?php echo htmlspecialchars($livro['autor']); ?>
                        </p>
                        <p>
                            Categoria:
                            <?php echo htmlspecialchars($livro['categoria']); ?>
                        </p>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Nenhum livro cadastrado.</p>
            <?php endif; ?>
        </section>
    </main>
     <footer>
        <p>Instituto Federal do Rio de Janeiro - Campus Arraial do Cabo</p>
        <p>Biblioteca Virtual - Trabalho de Tecnologias Computacionais</p>
        <p> Aluno:João Victor Almeida de Amaral </p>
    </footer>
</body>

</html>