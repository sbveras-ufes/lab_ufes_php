<main>
<h2>Login Administrativo</h2>
<form method="post" action="../controlers/controlerAdmin.php?opcao=2" class="row gy-2">
  <div class="col-12">
    <label class="form-label">Matrícula</label>
    <input name="matricula" class="form-control" required>
  </div>
  <div class="col-12">
    <label class="form-label">Senha</label>
    <input type="password" name="senha" class="form-control" required>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Entrar</button>
  </div>
</form>
</main>