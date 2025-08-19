
<main>
<h2>Área Administrativa</h2>
<p>Bem-vindo, <?= htmlspecialchars($_SESSION['admin'] ?? '') ?>!</p>
<ul>
  <li><a href="index.php?pagina=crud_monitoria_D" class="link-primary">Gerenciar Monitoria</a></li>
  <li><a href="index.php?pagina=crud_info_D" class="link-primary">Gerenciar Informações Úteis</a></li>
  <li><a href="index.php?pagina=upload_imagens_D" class="link-primary">Upload de Imagens</a></li>

  <li><a href="index.php?pagina=crud_suporte_D" class="link-primary">Gerenciar Suporte</a></li>
  <li><a href="index.php?pagina=mensagens_D" class="link-primary">Mensagens Recebidas</a></li>
  <li><a href="index.php?pagina=conteudo_apresentacao_D" class="link-primary">Conteúdo Fixo – Apresentação</a></li>
  <li><a href="index.php?pagina=conteudo_salas_D" class="link-primary">Conteúdo Fixo – Salas</a></li>
  <li><a href="index.php?pagina=conteudo_infra_D" class="link-primary">Conteúdo Fixo – Infraestrutura</a></li>

</ul>
</main>
