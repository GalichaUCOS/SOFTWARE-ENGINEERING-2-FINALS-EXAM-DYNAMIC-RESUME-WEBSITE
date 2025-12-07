// assets/js/script.js
document.addEventListener('DOMContentLoaded', function () {
  // utility to POST forms (supports files)
  async function postForm(form, extra = {}) {
    const fd = new FormData(form);
    for (const k in extra) fd.append(k, extra[k]);
    const res = await fetch('../core/centralcrud.php', {
      method: 'POST',
      body: fd,
    });
    return res.json();
  }

  // load lists
  async function loadAbout() {
    const fd = new FormData();
    fd.append('resource','about');
    fd.append('action','list');
    const res = await fetch('../core/centralcrud.php',{method:'POST', body: fd});
    const js = await res.json();
    const box = document.getElementById('about-list');
    box.innerHTML = '';
    if (js.success && js.data.length) {
      const a = js.data[0];
      document.getElementById('about-title').value = a.title || '';
      document.getElementById('about-content').value = a.content || '';
      document.getElementById('about-id').value = a.id;
      document.getElementById('about-action').value = 'update';
      document.getElementById('about-delete').style.display = 'inline-block';
      
      // Create display container with image and content
      const contentDiv = document.createElement('div');
      contentDiv.className = 'content-item';
      
      let imageHtml = '';
      if (a.image_path) {
        imageHtml = `<div class="content-item-image"><img src="../${a.image_path}" alt="${a.title}"></div>`;
      }
      
      contentDiv.innerHTML = `
        <div class="content-item-header">
          ${imageHtml}
          <div class="content-item-text">
            <h4>${a.title}</h4>
            <p>${a.content}</p>
          </div>
        </div>
        <div class="content-actions">
          <button type="button" class="btn" style="font-size: 12px; padding: 8px 12px;">Currently Saved</button>
        </div>
      `;
      box.appendChild(contentDiv);
    } else {
      document.getElementById('about-action').value = 'create';
      document.getElementById('about-delete').style.display = 'none';
    }
  }

  async function loadSkills() {
    const fd = new FormData();
    fd.append('resource','skills');
    fd.append('action','list');
    const res = await fetch('../core/centralcrud.php',{method:'POST', body: fd});
    const js = await res.json();
    const box = document.getElementById('skills-list');
    box.innerHTML = '';
    if (js.success) {
      js.data.forEach(s => {
        const el = document.createElement('div');
        el.className = 'content-item';
        el.innerHTML = `
          <div class="content-item-text">
            <h4>${s.name}</h4>
            <p class="skill-category">${s.category || 'Uncategorized'}</p>
            ${s.level ? `<p><strong>Level:</strong> ${s.level}</p>` : ''}
            ${s.notes ? `<p>${s.notes}</p>` : ''}
          </div>
          <div class="content-actions">
            <button data-id="${s.id}" class="edit-skill btn" style="font-size: 12px; padding: 8px 12px;">Edit</button>
            <button data-id="${s.id}" class="del-skill btn danger" style="font-size: 12px; padding: 8px 12px;">Delete</button>
          </div>
        `;
        box.appendChild(el);
      });
    }
  }

  async function loadProjects() {
    const fd = new FormData();
    fd.append('resource','projects');
    fd.append('action','list');
    const res = await fetch('../core/centralcrud.php',{method:'POST', body: fd});
    const js = await res.json();
    const box = document.getElementById('projects-list');
    box.innerHTML = '';
    if (js.success) {
      js.data.forEach(p => {
        const el = document.createElement('div');
        el.className = 'content-item';
        
        let imageHtml = '';
        if (p.image_path) {
          imageHtml = `<div class="content-item-image"><img src="../${p.image_path}" alt="${p.title}"></div>`;
        }
        
        el.innerHTML = `
          <div class="content-item-header">
            ${imageHtml}
            <div class="content-item-text">
              <h4>${p.title}</h4>
              <p>${p.description || ''}</p>
              ${p.tech_stack ? `<p><strong>Tech:</strong> ${p.tech_stack}</p>` : ''}
              ${p.demo_link ? `<p><a href="${p.demo_link}" target="_blank">Demo</a></p>` : ''}
              ${p.repo_link ? `<p><a href="${p.repo_link}" target="_blank">Repository</a></p>` : ''}
            </div>
          </div>
          <div class="content-actions">
            <button data-id="${p.id}" class="edit-project btn" style="font-size: 12px; padding: 8px 12px;">Edit</button>
            <button data-id="${p.id}" class="del-project btn danger" style="font-size: 12px; padding: 8px 12px;">Delete</button>
          </div>
        `;
        box.appendChild(el);
      });
    }
  }

  async function loadEducation() {
    const fd = new FormData();
    fd.append('resource','education');
    fd.append('action','list');
    const res = await fetch('../core/centralcrud.php',{method:'POST', body: fd});
    const js = await res.json();
    const box = document.getElementById('education-list');
    box.innerHTML = '';
    if (js.success) {
      js.data.forEach(e => {
        const el = document.createElement('div');
        el.className = 'content-item';
        el.innerHTML = `
          <div class="content-item-text">
            <h4>${e.institution}</h4>
            ${e.degree ? `<p><strong>${e.degree}</strong></p>` : ''}
            ${e.field ? `<p>${e.field}</p>` : ''}
            ${(e.start_year || e.end_year) ? `<p><strong>Years:</strong> ${e.start_year || ''} - ${e.end_year || ''}</p>` : ''}
            ${e.notes ? `<p>${e.notes}</p>` : ''}
            ${e.credential_file ? `<p><a href="../${e.credential_file}" target="_blank">View Certificate</a></p>` : ''}
          </div>
          <div class="content-actions">
            <button data-id="${e.id}" class="edit-edu btn" style="font-size: 12px; padding: 8px 12px;">Edit</button>
            <button data-id="${e.id}" class="del-edu btn danger" style="font-size: 12px; padding: 8px 12px;">Delete</button>
          </div>
        `;
        box.appendChild(el);
      });
    }
  }

  // initial load
  loadAbout(); loadSkills(); loadProjects(); loadEducation();

  // ABOUT form
  document.getElementById('about-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    try {
      const res = await postForm(this);
      console.log('Response:', res);
      if (res.message) {
        alert(res.message);
      }
      if (res.success) {
        this.reset();
        document.getElementById('about-title').value = '';
        document.getElementById('about-content').value = '';
        document.getElementById('about-image').value = '';
        document.getElementById('about-id').value = '';
        document.getElementById('about-action').value = 'create';
        await loadAbout();
      }
    } catch (error) {
      console.error('Error:', error);
      alert('Error saving about: ' + error.message);
    }
  });
  document.getElementById('about-delete').addEventListener('click', async function () {
    const id = document.getElementById('about-id').value;
    if (!confirm('Delete about?')) return;
    const fd = new FormData();
    fd.append('resource','about'); fd.append('action','delete'); fd.append('id', id);
    const r = await fetch('../core/centralcrud.php', {method:'POST', body:fd});
    const js = await r.json();
    alert(js.message);
    loadAbout();
  });

  // SKILLS form
  document.getElementById('skill-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const fd = new FormData(this);
    const res = await fetch('../core/centralcrud.php', {method:'POST', body: fd});
    const js = await res.json();
    alert(js.message || JSON.stringify(js));
    this.reset();
    loadSkills();
  });

  // project form
  document.getElementById('project-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const res = await postForm(this);
    alert(res.message || JSON.stringify(res));
    this.reset();
    loadProjects();
  });

  // education form
  document.getElementById('education-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const res = await postForm(this);
    alert(res.message || JSON.stringify(res));
    this.reset();
    loadEducation();
  });

  // delegated clicks for edit/delete
  document.body.addEventListener('click', async function (e) {
    // edit skill
    if (e.target.matches('.edit-skill')) {
      const id = e.target.dataset.id;
      // fetch single list and populate (simple approach)
      const fd = new FormData(); fd.append('resource','skills'); fd.append('action','list');
      const r = await fetch('../core/centralcrud.php',{method:'POST', body:fd}); const js = await r.json();
      const s = js.data.find(x=>x.id==id);
      if (s) {
        document.getElementById('skill-id').value = s.id;
        document.getElementById('skill-name').value = s.name;
        document.getElementById('skill-category').value = s.category;
        document.getElementById('skill-level').value = s.level;
        document.getElementById('skill-notes').value = s.notes;
        document.getElementById('skill-action').value = 'update';
      }
    }
    // delete skill
    if (e.target.matches('.del-skill')) {
      if (!confirm('Delete skill?')) return;
      const fd = new FormData(); fd.append('resource','skills'); fd.append('action','delete'); fd.append('id', e.target.dataset.id);
      const r = await fetch('../core/centralcrud.php',{method:'POST', body:fd}); const js = await r.json();
      alert(js.message); loadSkills();
    }

    // edit project
    if (e.target.matches('.edit-project')) {
      const id = e.target.dataset.id;
      const fd = new FormData(); fd.append('resource','projects'); fd.append('action','list');
      const r = await fetch('../core/centralcrud.php',{method:'POST', body:fd}); const js = await r.json();
      const p = js.data.find(x=>x.id==id);
      if (p) {
        document.getElementById('project-id').value = p.id;
        document.getElementById('project-title').value = p.title;
        document.getElementById('project-description').value = p.description;
        document.getElementById('project-tech').value = p.tech_stack;
        document.getElementById('project-demo').value = p.demo_link;
        document.getElementById('project-repo').value = p.repo_link;
        document.getElementById('project-action').value = 'update';
      }
    }
    // delete project
    if (e.target.matches('.del-project')) {
      if (!confirm('Delete project?')) return;
      const fd = new FormData(); fd.append('resource','projects'); fd.append('action','delete'); fd.append('id', e.target.dataset.id);
      const r = await fetch('../core/centralcrud.php',{method:'POST', body:fd}); const js = await r.json();
      alert(js.message); loadProjects();
    }

    // edit education
    if (e.target.matches('.edit-edu')) {
      const id = e.target.dataset.id;
      const fd = new FormData(); fd.append('resource','education'); fd.append('action','list');
      const r = await fetch('../core/centralcrud.php',{method:'POST', body:fd}); const js = await r.json();
      const ed = js.data.find(x=>x.id==id);
      if (ed) {
        document.getElementById('education-id').value = ed.id;
        document.getElementById('edu-institution').value = ed.institution;
        document.getElementById('edu-degree').value = ed.degree;
        document.getElementById('edu-field').value = ed.field;
        document.getElementById('edu-start').value = ed.start_year;
        document.getElementById('edu-end').value = ed.end_year;
        document.getElementById('edu-notes').value = ed.notes;
        document.getElementById('education-action').value = 'update';
      }
    }
    // delete education
    if (e.target.matches('.del-edu')) {
      if (!confirm('Delete education?')) return;
      const fd = new FormData(); fd.append('resource','education'); fd.append('action','delete'); fd.append('id', e.target.dataset.id);
      const r = await fetch('../core/centralcrud.php',{method:'POST', body:fd}); const js = await r.json();
      alert(js.message); loadEducation();
    }
  });

});
