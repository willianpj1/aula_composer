<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cliente cadastrador</title>
    <?php include_once '/usr/share/nginx/app/view/css.php' ?>
</head>
<body>
    <div class="container mt-5">
      <div class="row">
        <div class="col-12 mt-3 mb-3">
          <button type="button" class="btn btn-primary btn-sm btn-success" data-bs-toggle="modal"
            data-bs-target="#cadastroCliente"><i class="fa-solid fa-user-plus"></i>
            Novo Cliente
          </button>
        </div>
        <div class="col-12">
          <h1><i class="fa-regular fa-user"></i>
            Fornecedores Cadastrados
          </h1>
          <div class="col-6 mt-3">
            <div class="form-floating mb-3">
              <input type="search" class="form-control fs" id="pesquisa" name="pesquisa" placeholder="Pesquisar">
              <label for="pesquisa"><i class="fa-solid fa-magnifying-glass"></i>
                Digite o Nome Fantasia
              </label>
            </div>
          </div>
          <table class="table table-striped">
            <thead>
              <tr>
                <th><i class="fa-solid fa-fingerprint"></i>Código</th>
                <th><i class="fa-solid fa-user"></i>Nome Fantasia</th>
                <th><i class="fa-solid fa-id-card"></i>CNPJ</th>
                <th><i class="fa-solid fa-wrench"></i>Ação</th>
              </tr>
            </thead>
            <tbody id="listacliente">
              <tr>
                <td>Código</td>
                <td>Nome Fantasia</td>
                <td>CNPJ</td>
                <td>
                  <button class="btn btn-primary btn-sm btn-warning"><i
                      class="fa-solid fa-pen"></i>Editar</button>
                  <button class="btn btn-danger btn-sm btn-danger"><i
                      class="fa-solid fa-trash"></i>Excluir</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </form>
  <?php include_once '/usr/share/nginx/app/view/script.php' ?>
</body>
</html>