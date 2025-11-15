<section class="card">
  <div class="section-title">
    <i class="fas fa-folder-open"></i>
    <h2>Portofolio</h2>
  </div>

  <?php foreach($portfolio as $p): ?>
    <div style="margin-bottom:18px;">
      <h3><?= esc($p['title']) ?></h3>

      <?php if($p['year']): ?>
        <small style="color:var(--muted);"><?= esc($p['year']) ?></small><br>
      <?php endif; ?>

      <?php if($p['description']): ?>
        <p><?= nl2br(esc($p['description'])) ?></p>
      <?php endif; ?>

      <?php if($p['link']): ?>
        <a href="<?= esc($p['link']) ?>" target="_blank">Lihat Proyek</a>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</section>
