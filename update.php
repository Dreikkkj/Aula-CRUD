<?php
require_once 'crud.php';

$idLivro = 674; // ID do livro a ser atualizado

$dadosAtualizados = [
    'titulo' => 'Magia Negra for Dummies',
    'isbn' => '1234567890',
    'autor' => 'Leticia',
    'preco' => 299.99,
    'situacao' => 'disponível',
    'categoria' => 'Outros'
];

$linhasAfetadas = update($pdo, 'livros', $dadosAtualizados, 'id = '.$idLivro);

if ($linhasAfetadas > 0) {
    echo "Livro atualizado com sucesso!";
} else {
    echo "Não foi possível atualizar o livro!";
}