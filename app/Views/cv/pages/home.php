<!-- Data Diri -->
<section class="card">
  <div class="section-title">
    <i class="fas fa-user"></i>
    <h2>Data Diri</h2>
  </div>

  <div style="display:flex; flex-wrap:wrap; gap:20px;">
    <div style="flex:1; min-width:220px;">
      <p><strong>Nama Lengkap</strong><br><?= esc($biodata['full_name']) ?></p>
      <p><strong>Telepon</strong><br><?= esc($biodata['phone']) ?></p>
      <p><strong>Email</strong><br><?= esc($biodata['email']) ?></p>
      <p><strong>Lokasi</strong><br><?= esc($biodata['location']) ?></p>
    </div>

    <div style="flex:2; min-width:250px;">
      <p><?= nl2br(esc($biodata['summary'])) ?></p>
    </div>
  </div>
</section>

<!-- Pengalaman -->
<section class="card">
  <div class="section-title">
    <i class="fas fa-briefcase"></i>
    <h2>Ringkasan Pengalaman</h2>
  </div>

  <div class="timeline">
    <?php foreach($experiences as $exp): ?>
      <div class="timeline-item">
        <h3>
          <?= esc($exp['title']) ?>
          <small style="color:var(--muted)">
            — <?= esc($exp['company']) ?> 
            (<?= esc($exp['start_date']) ?> - <?= esc($exp['end_date']) ?>)
          </small>
        </h3>
        <p><?= nl2br(esc($exp['description'])) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Pendidikan -->
<section class="card">
  <div class="section-title">
    <i class="fas fa-graduation-cap"></i>
    <h2>Pendidikan</h2>
  </div>

  <?php foreach($educations as $edu): ?>
    <p>
      <strong><?= esc($edu['institution']) ?></strong><br>
      <small style="color:var(--muted)">
        <?= esc($edu['study_program']) ?> • <?= esc($edu['year_graduated']) ?>
      </small>
    </p>
  <?php endforeach; ?>
</section>

<!-- Keahlian -->
<section class="card">
  <div class="section-title">
    <i class="fas fa-tools"></i>
    <h2>Keahlian</h2>
  </div>

  <div class="skills-grid">
    <!-- Hard Skills -->
    <div>
      <h3>Hard Skills</h3>
      <?php foreach($skills as $s): if($s['category'] !== 'Hard') continue; ?>
        <div class="skill">
          <div style="display:flex; justify-content:space-between;">
            <span><?= esc($s['name']) ?></span>
            <span style="color:var(--muted);"><?= esc($s['level']) ?>%</span>
          </div>

          <div class="bar">
            <div class="fill" data-level="<?= esc($s['level']) ?>"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Soft Skills -->
    <div>
      <h3>Soft Skills</h3>
      <?php foreach($skills as $s): if($s['category'] !== 'Soft') continue; ?>
        <div class="skill">
          <div style="display:flex; justify-content:space-between;">
            <span><?= esc($s['name']) ?></span>
            <span style="color:var(--muted);"><?= esc($s['level']) ?>%</span>
          </div>

          <div class="bar">
            <div class="fill" data-level="<?= esc($s['level']) ?>"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
