<?php
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular</title>
</head>
<body>

    <h1>Calculadora Simples</h1>
    <form method="POST">
        <label for="numero_a">Número A:</label>
        <input type="number" id="numero_a" name="numero_a" required><br><br>

        <label for="numero_b">Número B:</label>
        <input type="number" id="numero_b" name="numero_b" required><br><br>

        <label for="operacao">Selecione a operação:</label>
        <select name="operacao" id="operacao" required>
            <option value="adicionar">Adicionar</option>
            <option value="subtrair">Subtrair</option>
            <option value="multiplicar">Multiplicar</option>
            <option value="dividir">Dividir</option>
        </select><br><br>
        
    
    

</body>
</html>
?>