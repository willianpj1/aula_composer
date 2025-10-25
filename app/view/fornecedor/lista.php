<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro Fornecedores</title>
  <link href="/css/bootstrap.css" rel="stylesheet">
  <link href="/css/cdn.css" rel="stylesheet">
</head>

<body>
  <form id="form">
    <input type="hidden" id="acao" name="acao">
    <input type="hidden" id="id_fornecedor" name="id_fornecedor">
    <div class="modal fade" id="excluirRegistro" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="excluirRegistroLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="excluirRegistroLabel">
              Atenção
            </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              Deseja realmente excluir o registro?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                <i class="fa-solid fa-ban"></i>
                Cancelar
              </button>
              <button id="excluirRegistro" type="button" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i>
                Excluir
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="cadastrofornecedor" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="cadastrofornecedorLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="cadastrofornecedorLabel">
              Cadastro Fornecedor
            </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-6 mt-3">
                <div class="form-floating mb-3">
                  <input type="search" class="form-control fs" id="nome_fantasia" name="nome_fantasia" placeholder="nome_fantasia">
                  <label for="nome_fantasia"><i class="fa-solid fa-magnifying-glass"></i>
                    Digite Nome Fantasia
                  </label>
                </div>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-6 mt-3">
                    <div class="form-floating mb-3">
                      <input type="search" class="form-control fs" id="razao_social" name="razao_social" placeholder="razao_social">
                      <label for="razao_social">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Digite a Razão Social
                      </label>
                    </div>
                  </div>
                  <div class="col-6 mt-3">
                    <div class="form-floating mb-3">
                      <input type="search" class="form-control fs" id="cnpj" name="cnpj" placeholder="cnpj">
                      <label for="cnpj">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Digite seu CNPJ
                      </label>
                    </div>
                  </div>
                </div>
                <div class="col-6 mt-3">
                  <div class="form-floating mb-3">
                    <input type="search" class="form-control fs" id="ie" name="ie" placeholder="ie">
                    <label for="ie"><i class="fa-solid fa-magnifying-glass"></i>
                      Digite a Inscrição Estadual
                    </label>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                  <i class="fa-solid fa-ban"></i>
                  Cancelar
                </button>
                <button id="salvarRegistro" type="button" class="btn btn-success">
                  <i class="fa-solid fa-floppy-disk"></i>
                  Salvar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container mt-5">
      <div class="row">
        <div class="col-12 mt-3 mb-3">
          <button type="button" class="btn btn-primary btn-sm btn-success" data-bs-toggle="modal"
            data-bs-target="#cadastrofornecedor"><i class="fa-solid fa-user-plus"></i>
            Novo Fornecedor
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
                Digite seu Nome
              </label>
            </div>
          </div>
          <table class="table table-striped">
            <thead>
              <tr>
                <th><i class="fa-solid fa-fingerprint"></i>Código ID</th>
                <th><i class="fa-solid fa-user"></i>Nome Fantasia </th>
                <th><i class="fa-solid fa-id-card"></i>Razao Social</th>
                <th><i class="fa-solid fa-wrench"></i>CNPJ</th>
                <th><i class="fa-solid fa-wrench"></i>Inscrição Estadual</th>
                <th><i class="fa-solid fa-wrench"></i>Ação</th>
              </tr>
            </thead>
            <tbody id="cadastrofornecedor"></tbody>
          </table>
        </div>
      </div>
    </div>
  </form>
  <script src="/js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="/js/cdn.js"></script>
  <script src="/js/cadastrofornecedor.js"></script>

</body>

</html>