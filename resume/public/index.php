<?php
// public/index.php
require_once __DIR__ . '/../core/db.php';
include __DIR__ . '/../includes/header.php';

// Fetch content
$about = $pdo->query("SELECT * FROM about ORDER BY id DESC LIMIT 1")->fetch();
$skills = $pdo->query("SELECT * FROM skills ORDER BY id DESC")->fetchAll();
$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();
$education = $pdo->query("SELECT * FROM education ORDER BY id DESC")->fetchAll();
?>

<section id="about" class="section">
  <h2>About Me</h2>
  <?php if ($about): ?>
    <div class="about-content">
      <?php if (!empty($about['image_path'])): ?>
        <div class="about-image">
          <img src="<?php echo htmlspecialchars('../' . $about['image_path']); ?>" alt="<?php echo htmlspecialchars($about['title']); ?>">
        </div>
      <?php endif; ?>
      <div class="about-text">
        <h3><?php echo htmlspecialchars($about['title']); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($about['content'])); ?></p>
      </div>
    </div>
  <?php else: ?>
    <p style="color: var(--gray-500); font-style: italic;">No about content yet. Admin can add this section.</p>
  <?php endif; ?>
</section>

<section id="skills" class="section">
  <h2>Technical Skills</h2>
  <?php if ($skills): ?>
    <div class="skills-container">
      <?php foreach ($skills as $s): ?>
        <div class="skill-item">
          <div class="skill-header">
            <h4><?php echo htmlspecialchars($s['name']); ?></h4>
            <?php if ($s['level']): ?>
              <span class="skill-level"><?php echo htmlspecialchars($s['level']); ?></span>
            <?php endif; ?>
          </div>
          <?php if ($s['category']): ?>
            <p class="skill-category"><?php echo htmlspecialchars($s['category']); ?></p>
          <?php endif; ?>
          <?php if ($s['notes']): ?>
            <p class="skill-notes"><?php echo nl2br(htmlspecialchars($s['notes'])); ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p style="color: var(--gray-500); font-style: italic;">No skills added yet.</p>
  <?php endif; ?>
</section>

<section id="projects" class="section">
  <h2>Featured Projects</h2>
  <?php if ($projects): ?>
    <div class="projects-grid">
      <?php foreach ($projects as $p): ?>
        <div class="project-card">
          <?php if ($p['image_path']): ?>
            <img src="<?php echo htmlspecialchars('../' . $p['image_path']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
          <?php else: ?>
            <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary-light), var(--primary)); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 48px;">
              💼
            </div>
          <?php endif; ?>
          <h3><?php echo htmlspecialchars($p['title']); ?></h3>
          <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
          <?php if ($p['tech_stack']): ?>
            <p class="tech-stack"><strong>Tech Stack:</strong> <?php echo htmlspecialchars($p['tech_stack']); ?></p>
          <?php endif; ?>
          <div class="project-links">
            <?php if ($p['demo_link']): ?><a href="<?php echo htmlspecialchars($p['demo_link']); ?>" target="_blank" class="btn">View Demo</a><?php endif; ?>
            <?php if ($p['repo_link']): ?><a href="<?php echo htmlspecialchars($p['repo_link']); ?>" target="_blank" class="btn">View Code</a><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p style="color: var(--gray-500); font-style: italic;">No projects added yet.</p>
  <?php endif; ?>
</section>

<section id="education" class="section">
  <h2>Education & Certifications</h2>
  <?php if ($education): ?>
    <div class="education-list">
      <?php foreach ($education as $e): ?>
        <div class="education-item">
          <div class="edu-header">
            <h3><?php echo htmlspecialchars($e['institution']); ?></h3>
            <?php if ($e['start_year'] || $e['end_year']): ?>
              <span class="edu-year">
                <?php echo htmlspecialchars($e['start_year'] ?? ''); ?>
                <?php echo ($e['start_year'] && $e['end_year']) ? ' — ' : ''; ?>
                <?php echo htmlspecialchars($e['end_year'] ?? ''); ?>
              </span>
            <?php endif; ?>
          </div>
          <?php if ($e['degree']): ?>
            <p class="edu-degree"><strong><?php echo htmlspecialchars($e['degree']); ?></strong>
              <?php if ($e['field']): ?> in <?php echo htmlspecialchars($e['field']); ?><?php endif; ?>
            </p>
          <?php endif; ?>
          <?php if ($e['notes']): ?>
            <p class="edu-notes"><?php echo nl2br(htmlspecialchars($e['notes'])); ?></p>
          <?php endif; ?>
          <?php if ($e['credential_file']): ?>
            <div class="edu-credential">
              <a href="<?php echo htmlspecialchars('../' . $e['credential_file']); ?>" target="_blank" class="btn secondary">View Certificate</a>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p style="color: var(--gray-500); font-style: italic;">No education records added yet.</p>
  <?php endif; ?>
</section>

</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
