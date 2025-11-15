<section class="card">
  <div class="section-title">
    <i class="fas fa-briefcase"></i>
    <h2>Riwayat Pengalaman</h2>
  </div>

  <div class="timeline">
    <?php foreach($experiences as $exp): ?>
      <div class="timeline-item">
        <h3><?= esc($exp['title']) ?> — <?= esc($exp['company']) ?></h3>
        <small style="color:var(--muted);">
          <?= esc($exp['start_date']) ?> - <?= esc($exp['end_date']) ?>  
          • <?= esc($exp['location']) ?>
        </small>
        <p><?= nl2br(esc($exp['description'])) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
