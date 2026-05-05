<html>
<head>
    <title>Form Example</title>
</head>
<body>
    <h1>Formulário simples</h1>
    <form action="insert.php" method="post" enctype="multipart/form-data">

        <label for="titulo">Titulo:</label>
        <input type="text" id="titulo" name="titulo" require ><br><br>
        
        <label for="idlivro">ISBN:</label>
        <input type="text" id="idlivro" name="idlivro" require><br><br>
    
        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" require><br><br>

        <label for="preco">Preço:</label>
        <input type="text" id="preco" name="preco" require><br><br>

        <label for="status">Situação:</label>
        <select id="status" name="status">
            <option value="disponível">Disponível</option>
            <option value="indisponível">Indisponível</option>
        </select><br><br>

        <label for="categoria">Categoria:</label>
        <input type="text" id="categoria" name="categoria" require><br><br>

        
        <label for="message">Selecione uma imagem da capa:</label><br>
        <input type="file" id="file" name="arquivo" accept="image/*" required><br><br>
        <input type="submit" value="Inserir Livro">
    </form>
</body>
</html>