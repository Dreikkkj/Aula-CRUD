<?php
require_once 'crud.php';

$novoLivro = [
    'titulo' => 'PHP for Dummies',
    'isbn' => '1234567890',
    'autor' => 'John Doe',
    'preco' => 299.99,
    'situacao' => 'disponível',
    'categoria' => 'programação' 
];

$idLivroNovo = create($pdo, 'livros', $novoLivro);
echo 'novo livro inserido com ID: ' . $idLivroNovo;