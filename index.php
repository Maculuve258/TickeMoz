<?php
// index.php — Página principal TicketMoz
require_once __DIR__ . '/includes/helpers.php';
$pdo = conectar();

$destaques = $pdo->query(
    'SELECT e.*, c.nome AS cat_nome FROM eventos e
     JOIN categorias c ON e.categoria_id = c.id
     WHERE e.activo = 1 AND e.destaque = 1
     ORDER BY e.data_evento ASC LIMIT 3'
)->fetchAll();

$recentes = $pdo->query(
    'SELECT e.*, c.nome AS cat_nome FROM eventos e
     JOIN categorias c ON e.categoria_id = c.id
     WHERE e.activo = 1
     ORDER BY e.criado_em DESC LIMIT 4'
)->fetchAll();

$cats = $pdo->query('SELECT * FROM categorias')->fetchAll();

$totalVendidos = $pdo->query('SELECT COALESCE(SUM(vendidos),0) FROM eventos')->fetchColumn();
$totalEventos  = $pdo->query('SELECT COUNT(*) FROM eventos WHERE activo=1')->fetchColumn();

$pageTitle = 'TicketMoz — Bilhetes Online em Moçambique';
include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section style="padding:5rem 2rem 4rem;background:radial-gradient(ellipse 80% 60% at 60% 40%,rgba(245,200,66,.06),transparent 70%),radial-gradient(ellipse 40% 50% at 20% 80%,rgba(232,64,64,.04),transparent);border-bottom:1px solid var(--border)">
  <div style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center">
    <div>
      <div style="font-family:Syne,sans-serif;font-weight:700;font-size:.72rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:1.5rem;display:flex;align-items:center;gap:.5rem">
        <span style="display:block;width:24px;height:1.5px;background:var(--gold)"></span>
        Plataforma #1 em Moçambique
      </div>
      <h1 style="font-family:'Bebas Neue',sans-serif;font-size:clamp(3.5rem,7vw,6rem);line-height:.95;letter-spacing:-1px;margin-bottom:1.5rem">
        Compre<br><span style="color:var(--gold)">Bilhetes</span><br>
        <span style="-webkit-text-stroke:1.5px var(--text);color:transparent">Online</span>
      </h1>
      <p style="color:var(--muted);font-size:1rem;line-height:1.7;max-width:420px;margin-bottom:2.5rem">
        Shows, jogos, festas e muito mais — encontre os melhores eventos em Moçambique e garanta o seu lugar com segurança.
      </p>
      <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap">
        <a href="<?= BASE_URL ?>/cliente/eventos.php" class="tm-btn-primary" style="padding:.9rem 2rem;font-size:.88rem">
          Ver Todos os Eventos
        </a>
        <?php if (!estaLogado()): ?>
          <a href="<?= BASE_URL ?>/auth/registar.php" class="tm-btn-ghost" style="padding:.9rem 1.8rem">
            Criar Conta Grátis
          </a>
        <?php endif; ?>
      </div>
      <div style="display:flex;gap:3rem;margin-top:3.5rem">
        <div>
          <div style="font-family:'Bebas Neue',sans-serif;font-size:2.4rem;color:var(--text);letter-spacing:1px;line-height:1">
            <?= number_format($totalVendidos) ?><span style="color:var(--gold)">+</span>
          </div>
          <div style="font-family:Syne,sans-serif;font-size:.72rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-top:.3rem">Bilhetes Vendidos</div>
        </div>
        <div>
          <div style="font-family:'Bebas Neue',sans-serif;font-size:2.4rem;color:var(--text);letter-spacing:1px;line-height:1">
            <?= $totalEventos ?><span style="color:var(--gold)">+</span>
          </div>
          <div style="font-family:Syne,sans-serif;font-size:.72rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-top:.3rem">Eventos Activos</div>
        </div>
        <div>
          <div style="font-family:'Bebas Neue',sans-serif;font-size:2.4rem;color:var(--text);letter-spacing:1px;line-height:1">
            98<span style="color:var(--gold)">%</span>
          </div>
          <div style="font-family:Syne,sans-serif;font-size:.72rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-top:.3rem">Satisfação</div>
        </div>
      </div>
    </div>
    <!-- Featured event card -->
    <?php if ($destaques): $ev = $destaques[0]; ?>
    <div style="display:flex;justify-content:center">
      <div class="tm-card reveal" style="width:340px;transform:rotate(2deg);transition:transform .4s;cursor:default"
           onmouseenter="this.style.transform='rotate(0deg) scale(1.02)'"
           onmouseleave="this.style.transform='rotate(2deg)'">
        <div class="tm-card-img" style="height:200px;font-size:6rem"><?= $ev['icone'] ?></div>
        <div class="tm-card-body">
          <div class="tm-card-cat"><?= limpar($ev['cat_nome']) ?></div>
          <div class="tm-card-title"><?= limpar($ev['titulo']) ?></div>
          <div class="tm-card-meta">
            <span>📅 <?= formatarData($ev['data_evento']) ?></span>
            <span>📍 <?= limpar($ev['local']) ?></span>
          </div>
          <div class="tm-card-footer">
            <div class="tm-price"><?= formatarMoeda($ev['preco_normal']) ?></div>
            <a href="<?= BASE_URL ?>/cliente/evento.php?id=<?= $ev['id'] ?>" class="tm-btn-primary">Comprar</a>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- CATEGORIAS -->
<section style="padding:5rem 2rem">
  <div style="max-width:1280px;margin:0 auto">
    <div class="tm-section-header reveal">
      <div>
        <div class="tm-section-tag">Explore</div>
        <h2 class="tm-section-title">Categorias</h2>
      </div>
      <a href="<?= BASE_URL ?>/cliente/eventos.php" style="color:var(--muted);font-family:Syne,sans-serif;font-size:.82rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;text-decoration:none;transition:color .2s"
         onmouseenter="this.style.color='var(--gold)'" onmouseleave="this.style.color='var(--muted)'">
        Ver tudo →
      </a>
    </div>
    <div class="tm-grid-4">
      <?php foreach ($cats as $cat): ?>
        <a href="<?= BASE_URL ?>/cliente/eventos.php?cat=<?= $cat['slug'] ?>" class="tm-card reveal"
           style="padding:2rem;text-decoration:none">
          <div style="font-size:2.5rem;margin-bottom:1rem"><?= $cat['icone'] ?></div>
          <div style="font-family:Syne,sans-serif;font-weight:800;font-size:.95rem;color:var(--text);margin-bottom:.4rem">
            <?= limpar($cat['nome']) ?>
          </div>
          <div style="font-size:.8rem;color:var(--muted);font-family:Syne,sans-serif">Explorar eventos →</div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- EVENTOS RECENTES -->
<section style="padding:4rem 2rem 6rem;background:var(--surface);border-top:1px solid var(--border)">
  <div style="max-width:1280px;margin:0 auto">
    <div class="tm-section-header reveal">
      <div>
        <div class="tm-section-tag">Em Destaque</div>
        <h2 class="tm-section-title">Eventos Populares</h2>
      </div>
      <a href="<?= BASE_URL ?>/cliente/eventos.php" style="color:var(--muted);font-family:Syne,sans-serif;font-size:.82rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;text-decoration:none"
         onmouseenter="this.style.color='var(--gold)'" onmouseleave="this.style.color='var(--muted)'">
        Todos os eventos →
      </a>
    </div>
    <div class="tm-grid-4">
      <?php foreach ($recentes as $ev): ?>
        <a href="<?= BASE_URL ?>/cliente/evento.php?id=<?= $ev['id'] ?>" class="tm-card reveal">
          <div class="tm-card-img"><?= $ev['icone'] ?></div>
          <div class="tm-card-body">
            <div class="tm-card-cat"><?= limpar($ev['cat_nome']) ?></div>
            <div class="tm-card-title"><?= limpar($ev['titulo']) ?></div>
            <div class="tm-card-meta">
              <span>📅 <?= formatarData($ev['data_evento']) ?></span>
              <span>📍 <?= limpar($ev['local']) ?></span>
            </div>
            <div class="tm-card-footer">
              <div class="tm-price"><?= formatarMoeda($ev['preco_normal']) ?></div>
              <span class="tm-badge tm-badge-green">Disponível</span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<?php if (!estaLogado()): ?>
<section style="padding:7rem 2rem;text-align:center;background:radial-gradient(ellipse 70% 60% at 50%,rgba(245,200,66,.06),transparent)">
  <div style="max-width:600px;margin:0 auto">
    <h2 style="font-family:'Bebas Neue',sans-serif;font-size:clamp(2.5rem,5vw,4.5rem);line-height:.95;margin-bottom:1.2rem">
      Não Perca Nenhum<br><span style="color:var(--gold)">Momento</span>
    </h2>
    <p style="color:var(--muted);font-size:1rem;margin-bottom:2.5rem;line-height:1.7">
      Crie a sua conta gratuitamente e tenha acesso a bilhetes exclusivos e ofertas antecipadas.
    </p>
    <div style="display:flex;justify-content:center;gap:1rem;flex-wrap:wrap">
      <a href="<?= BASE_URL ?>/auth/registar.php" class="tm-btn-primary" style="padding:.9rem 2.2rem">Criar Conta Grátis</a>
      <a href="<?= BASE_URL ?>/cliente/eventos.php" class="tm-btn-ghost" style="padding:.9rem 2rem">Ver Eventos</a>
    </div>
  </div>
</section>
<?php endif; ?>

<style>
.reveal { opacity:0; transform:translateY(24px); transition:opacity .8s,transform .8s; }
.reveal.visible { opacity:1; transform:translateY(0); }
@media(max-width:860px){
  section > div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr!important; }
  section > div[style*="grid-template-columns:1fr 1fr"] > div:last-child { display:none; }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
