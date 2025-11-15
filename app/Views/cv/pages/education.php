<section class="card">
  <div class="section-title">
    <i class="fas fa-graduation-cap"></i>
    <h2>Riwayat Pendidikan</h2>
  </div>

  <?php foreach($educations as $edu): ?>
    <div style="margin-bottom:16px;">
      <h3><?= esc($edu['institution']) ?></h3>
      <p><strong><?= esc($edu['study_program']) ?></strong> • <?= esc($edu['year_graduated']) ?></p>
    </div>
  <?php endforeach; ?>
</section>

