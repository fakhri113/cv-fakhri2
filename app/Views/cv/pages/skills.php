<section class="card">
  <div class="section-title">
    <i class="fas fa-tools"></i>
    <h2>Keahlian</h2>
  </div>

  <div class="skills-grid">
    <div>
      <h3>Hard Skills</h3>
      <?php foreach($skills as $s): if($s['category'] !== 'Hard') continue; ?>
        <div class="skill">
          <div style="display: flex; justify-content: space-between;">
            <?= esc($s['name']) ?>
            <span style="color:var(--muted);"><?= esc($s['level']) ?>%</span>
          </div>
          <div class="bar"><div class="fill" data-level="<?= esc($s['level']) ?>"></div></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div>
      <h3>Soft Skills</h3>
      <?php foreach($skills as $s): if($s['category'] !== 'Soft') continue; ?>
        <div class="skill">
          <div style="display: flex; justify-content: space-between;">
            <?= esc($s['name']) ?>
            <span style="color:var(--muted);"><?= esc($s['level']) ?>%</span>
          </div>
          <div class="bar"><div class="fill" data-level="<?= esc($s['level']) ?>"></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
