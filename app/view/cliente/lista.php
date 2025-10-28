<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista cliente</title>
  <?php include_once '/usr/share/nginx/app/view/css.php' ?>
</head>

<body>
  <h1>Pesquisa de clinte</h1>
  <form id="cadastro-cliente">
    
    <input type="text" name="nome" id="nome" placeholder="Digite seu nome"><br>
    <input type="text" name="sobrenome" id="sobrenome" placeholder="Digite seu sobrenome"><br>
    <input type="text" name="cpf" id="cpf" placeholder="Digite seu cpf"><br>
    <button type="button" id="salvar">salvar</button>
  </form>
    <script defer type="module" src="/js/listacliente.js"></script>
</body>

</html>