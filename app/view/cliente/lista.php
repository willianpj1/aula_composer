<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista cliente</title>
  <?php include_once '/usr/share/nginx/app/view/css.php' ?>
</head>

<body>
  <h1>Pesquisa de cliente</h1>
  <form id="cadastro-cliente">

    <a class="btn btn-success" href="/home"> Pagina inicial</a>
    <a class="btn btn-success" href="/cliente/cadastrados"> clientes Cadastrados</a>

    <input type="text" name="nome" id="nome" placeholder="Digite seu nome">
    <br>
    <br>
    <input type="text" name="sobrenome" id="sobrenome" placeholder="Digite seu sobrenome">
    <br>
    <br>
    <input type="text" name="cpf" id="cpf" placeholder="Digite seu cpf">
    <br>
    <br>
    <input type="text" name="cep" id="cep" placeholder="Digite seu cep">
    <br>
    <br>
    <input type="text" name="numero" id="numero" placeholder="Digite numero do imovel">
    <br>
    <br>
    <input type="text" name="logradouro" id="logradouro" placeholder="Digite nome da rua">
    <br>
    <br>
    <input type="text" name="bairro" id="bairro" placeholder="Digite o bairro">
    <br>
    <br>
    <select id="estado" name="estado">
      <option value="AC">Acre</option>
      <option value="AL">Alagoas</option>
      <option value="AP">Amapá</option>
      <option value="AM">Amazonas</option>
      <option value="BA">Bahia</option>
      <option value="CE">Ceará</option>
      <option value="DF">Distrito Federal</option>
      <option value="ES">Espírito Santo</option>
      <option value="GO">Goiás</option>
      <option value="MA">Maranhão</option>
      <option value="MT">Mato Grosso</option>
      <option value="MS">Mato Grosso do Sul</option>
      <option value="MG">Minas Gerais</option>
      <option value="PA">Pará</option>
      <option value="PB">Paraíba</option>
      <option value="PR">Paraná</option>
      <option value="PE">Pernambuco</option>
      <option value="PI">Piauí</option>
      <option value="RJ">Rio de Janeiro</option>
      <option value="RN">Rio Grande do Norte</option>
      <option value="RS">Rio Grande do Sul</option>
      <option value="RO">Rondônia</option>
      <option value="RR">Roraima</option>
      <option value="SC">Santa Catarina</option>
      <option value="SP">São Paulo</option>
      <option value="SE">Sergipe</option>
      <option value="TO">Tocantins</option>
      <option value="EX">Estrangeiro</option>
    </select>
    <button type="button" id="salvar">salvar</button>
  </form>
  <script defer type="module" src="/js/listacliente.js"></script>
   <?php include_once '/usr/share/nginx/app/view/script.php' ?>
</body>

</html>