<?php
// admin/admin.php
require_once __DIR__ . '/../core/db.php';

// require login
if (empty($_SESSION['user_id'])) {
    header('Location: ../public/login.php');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>

<div class="admin-header">
  <h2>Admin Dashboard</h2>
  <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
  <div class="dashboard-grid">
  </div>
</div>

<!-- ABOUT -->
<section class="admin-section">
  <h3>📝 About Section</h3>
  <form id="about-form" enctype="multipart/form-data">
    <input type="hidden" name="resource" value="about">
    <input type="hidden" name="action" value="create" id="about-action">
    <input type="hidden" name="id" value="" id="about-id">
    
    <div class="form-group">
      <label for="about-title">Title</label>
      <input id="about-title" name="title" type="text" placeholder="e.g., Full Stack Developer">
    </div>

    <div class="form-group">
      <label for="about-content">Content</label>
      <textarea id="about-content" name="content" placeholder="Write a compelling bio about yourself..."></textarea>
    </div>

    <div class="form-group">
      <label for="about-image">Profile Image</label>
      <input id="about-image" name="image" type="file" accept="image/*">
      <small style="color: var(--gray-500); display: block; margin-top: 8px;">Upload a profile photo (PNG, JPG, or WEBP)</small>
    </div>

    <div style="display: flex; gap: 12px;">
      <button type="submit">Save About</button>
      <button type="button" id="about-delete" class="danger" style="display:none">Delete</button>
    </div>
  </form>

  <div id="about-list" class="content-display-container"></div>
</section>

<!-- SKILLS -->
<section class="admin-section">
  <h3>🛠️ Technical Skills</h3>
  <form id="skill-form">
    <input type="hidden" name="resource" value="skills">
    <input type="hidden" name="action" value="create" id="skill-action">
    <input type="hidden" name="id" value="" id="skill-id">
    
    <div class="form-row">
      <div class="form-group">
        <label for="skill-name">Skill Name</label>
        <input id="skill-name" name="name" type="text" required placeholder="e.g., JavaScript">
      </div>

      <div class="form-group">
        <label for="skill-category">Category</label>
        <input id="skill-category" name="category" type="text" placeholder="e.g., Programming Language">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="skill-level">Proficiency Level</label>
        <input id="skill-level" name="level" type="text" placeholder="e.g., Advanced">
      </div>
    </div>

    <div class="form-group">
      <label for="skill-notes">Notes</label>
      <textarea id="skill-notes" name="notes" placeholder="Additional details about this skill..."></textarea>
    </div>

    <button type="submit">Add Skill</button>
  </form>
  
  <div id="skills-list" class="content-display-container"></div>
</section>

<!-- PROJECTS -->
<section class="admin-section">
  <h3>💼 Projects</h3>
  <form id="project-form" enctype="multipart/form-data">
    <input type="hidden" name="resource" value="projects">
    <input type="hidden" name="action" value="create" id="project-action">
    <input type="hidden" name="id" value="" id="project-id">
    
    <div class="form-group">
      <label for="project-title">Project Title</label>
      <input id="project-title" name="title" type="text" required placeholder="e.g., E-Commerce Platform">
    </div>

    <div class="form-group">
      <label for="project-description">Description</label>
      <textarea id="project-description" name="description" placeholder="Describe your project and what makes it special..."></textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="project-tech">Technology Stack</label>
        <input id="project-tech" name="tech_stack" placeholder="e.g., React, Node.js, MongoDB">
      </div>

      <div class="form-group">
        <label for="project-image">Project Image</label>
        <input id="project-image" name="image" type="file" accept="image/*">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="project-demo">Live Demo Link</label>
        <input id="project-demo" name="demo_link" placeholder="https://...">
      </div>

      <div class="form-group">
        <label for="project-repo">Repository Link</label>
        <input id="project-repo" name="repo_link" placeholder="https://github.com/...">
      </div>
    </div>

    <button type="submit">Add Project</button>
  </form>
  
  <div id="projects-list" class="content-display-container"></div>
</section>

<!-- EDUCATION -->
<section class="admin-section">
  <h3>🎓 Education & Certifications</h3>
  <form id="education-form" enctype="multipart/form-data">
    <input type="hidden" name="resource" value="education">
    <input type="hidden" name="action" value="create" id="education-action">
    <input type="hidden" name="id" value="" id="education-id">
    
    <div class="form-group">
      <label for="edu-institution">Institution Name</label>
      <input id="edu-institution" name="institution" type="text" required placeholder="e.g., University of Technology">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="edu-degree">Degree</label>
        <input id="edu-degree" name="degree" type="text" placeholder="e.g., Bachelor's, Master's">
      </div>

      <div class="form-group">
        <label for="edu-field">Field of Study</label>
        <input id="edu-field" name="field" type="text" placeholder="e.g., Computer Science">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="edu-start">Start Year</label>
        <input id="edu-start" name="start_year" type="number" min="1900" max="2100" placeholder="2020">
      </div>

      <div class="form-group">
        <label for="edu-end">End Year</label>
        <input id="edu-end" name="end_year" type="number" min="1900" max="2100" placeholder="2024">
      </div>
    </div>

    <div class="form-group">
      <label for="edu-notes">Additional Notes</label>
      <textarea id="edu-notes" name="notes" placeholder="Honors, GPA, relevant coursework..."></textarea>
    </div>

    <div class="form-group">
      <label for="edu-credential">Certificate/Document</label>
      <input id="edu-credential" name="credential" type="file" accept=".pdf,image/*">
    </div>

    <button type="submit">Add Education</button>
  </form>
  
  <div id="education-list" class="content-display-container"></div>
</section>

</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
