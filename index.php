<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Lanchonete</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="p-4">
        <h2 class="text-center ">Seu pedido:</h2>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nome:</label>
                <input type="text" name="nome" class="form-control" >
            </div>

            <div class="mb-6">
                <label class="form-label">LANCHE:</label>
                <select name="produto" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Hambúrguer ">x-Hambúrguer</option>
                    <option value="X-lasanha">X-lasanha</option>
                    <option value="X-bacon">x-bacon</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tamanho do lanchão</label><br>

                <input type="radio" name="tamanho" value="Grande" > GRANDE
                <input type="radio" name="tamanho" value="GGrande"> GGRANDÃO
                <input type="radio" name="tamanho" value="Giga"> Giga
            </div>

          
            <div class="mb-6">
                <label class="form-label">Adicionais</label><br>

                <input type="checkbox" name="adicionais[]" value="Catupiry"> Catupiry
                <input type="checkbox" name="adicionais[]" value="Bacon"> Bacon
                <input type="checkbox" name="adicionais[]" value="Cheddar"> Cheddar
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success">Finalizar Pedido</button>
            </div>

        </form>
    </div>

</div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $produto = $_POST["produto"];
    $tamanho = $_POST["tamanho"];
    $adicionais = $_POST["adicionais"]
}
?>


</body>
</html>