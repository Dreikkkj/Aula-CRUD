<?php

require_once 'crud.php';

$livro = read($pdo, 'livros', 'id = ' . $_GET['id']);
if ($livro) {
        echo "Livro encontrado: ID = ".$livro['id'] . "<br>Título = " . $livro['titulo'] . "<br> Autor = " . $livro['autor'] . "<br> Preço = R$ "   . $livro['preco'] . "<br>
        Situação: " . $livro['situacao'] ."<br>Categoria: " . $livro['categoria'] . '</p>';
    
    if (!empty($livro['capa'])) {
        echo '<img src="' . $livro['capa'] . '" width="100" height="150" />';
    } else {
        echo 'Sem capa';
    }
}
