<main>
<h2>Solicitar Suporte</h2>
<form method="post" action="../controlers/controlerSuporte.php?opcao=2" class="row gy-2">
  <div class="col-md-6">
    <label class="form-label">Nome</label>
    <input name="nome" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Matrícula</label>
    <input name="matricula" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Laboratório</label>
    <input name="laboratorio" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Dia</label>
    <input type="date" name="dia" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Horário</label>
    <input type="time" name="horario" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Tipo de Suporte</label>
    <select name="tipo" class="form-select" required>
      <option value="">Selecione</option>
      <option>Hardware</option>
      <option>Software</option>
      <option>Rede</option>
      <option>Outro</option>
    </select>
  </div>
  <div class="col-12">
    <label class="form-label">Descrição</label>
    <textarea name="descricao" class="form-control" required></textarea>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Enviar Solicitação</button>
  </div>
</form>
</main>
