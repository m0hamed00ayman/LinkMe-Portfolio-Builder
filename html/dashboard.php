<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard — Link Me</title>
  <link rel="stylesheet" href="../css/style.css"/>
  <link rel="stylesheet" href="../css/dashboard.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    /* Modal */
    .modal-overlay {
      display:none; position:fixed; inset:0;
      background:rgba(0,0,0,.5); z-index:200;
      align-items:center; justify-content:center;
    }
    .modal {
      background:#fff; border-radius:16px; padding:2rem;
      width:100%; max-width:520px; max-height:90vh; overflow-y:auto;
    }
    .modal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; }
    .modal-header h3 { font-size:1.1rem; font-weight:700; }
    .modal-close { background:none; border:none; font-size:1.4rem; cursor:pointer; color:#888; }
    .dash-section { display:none; }
    
  </style>
</head>
<body>
<div class="dash-layout">

  <!-- ── SIDEBAR ── -->
  <aside class="sidebar">
    <div class="brand">Link<span>Me</span></div>
    <nav class="sidebar-nav">
      <button class="nav-item active" data-section="overview">
        <span class="icon"><i class="fas fa-chart-bar"></i></span>
        <span>Overview</span>
      </button>
      <button class="nav-item" data-section="builder">
        <span class="icon"><i class="fas fa-user-edit"></i></span>
        <span>My Profile</span>
      </button>
      <button class="nav-item" data-section="projects">
        <span class="icon"><i class="fas fa-briefcase"></i></span>
        <span>Projects</span>
      </button>
      <button class="nav-item" data-section="skills">
        <span class="icon"><i class="fas fa-tools"></i></span>
        <span>Skills</span>
      </button>
      <button class="nav-item" data-section="socials">
        <span class="icon"><i class="fas fa-share-alt"></i></span>
        <span>Social Links</span>
      </button>
      <button class="nav-item" data-section="mylink">
        <span class="icon"><i class="fas fa-link"></i></span>
        <span>My Link</span>
      </button>
    </nav>
    <div class="sidebar-foot">
      <button class="nav-item" onclick="previewPortfolio()">
        <span class="icon"><i class="fas fa-eye"></i></span>
        <span>Preview</span>
      </button>
      <button class="nav-item" onclick="logout()">
        <span class="icon"><i class="fas fa-sign-out-alt"></i></span>
        <span>Logout</span>
      </button>
    </div>
  </aside>

  <!-- ── MAIN ── -->
  <main class="main-content">
    <div class="topbar">
      <h2 id="topbarTitle">Overview</h2>
      <div class="user-chip" onclick="showSection('builder')">
        <div class="avatar-sm" id="topbarAvatar">🔗</div>
        <span id="topbarName">loading...</span>
      </div>
    </div>

    <div class="content-area">

      <!-- OVERVIEW -->
      <section id="sec-overview" class="dash-section">
        <div class="stat-grid">
          <div class="stat-card">
            <h4>Views</h4>
            <div class="big" id="statLinks">0</div>
            <div class="sub">Total Views</div>
            <p>last view: <span id="lastViewInfo">No views yet</span></p>
          </div>
          <div class="stat-card">
            <h4>Projects</h4>
            <div class="big" id="statProjects">0</div>
            <div class="sub">Added</div>
          </div>
          <div class="stat-card">
            <h4>Skills</h4>
            <div class="big" id="statSkills">0</div>
            <div class="sub">Listed</div>
          </div>
          <div class="stat-card">
            <h4>Profile Complete</h4>
            <div class="big" id="statProfile">0%</div>
            <div class="sub">Fill in more info</div>
          </div>
        </div>
        <div class="builder-card">
          <div class="builder-body">
            <h3 style="font-size:.95rem;font-weight:700;margin-bottom:1rem">Your Portfolio Link</h3>
            <div class="link-box">
              <span class="link-url" id="myLinkUrl">Loading...</span>
              <button class="copy-btn" onclick="copyLink()">Copy Link</button>
            </div>
          </div>
        </div>
      </section>

      <!-- PROFILE BUILDER -->
      <section id="sec-builder" class="dash-section">
        <div class="builder-card">
          <div class="builder-tabs">
            <button class="btab active" onclick="switchTab(this,'tab-info')">Personal Info</button>
            <button class="btab"        onclick="switchTab(this,'tab-avatar')">Profile Photo</button>
          </div>
          <div class="builder-body">
            <!-- Info Tab -->
            <div id="tab-info">
              <div class="form-row">
                <div class="field"><label>Full Name</label ><input id="inp_full_name" placeholder="Ahmed Mohamed"/></div>
                <div class="field"><label>Job Title</label><input id="inp_job_title" placeholder="Full Stack Developer"/></div>
              </div>
              <div class="field"><label>Bio</label><textarea id="inp_bio" placeholder="Tell visitors about yourself..."></textarea></div>
              <div class="form-row">
                <div class="field"><label>Location</label><input id="inp_location" placeholder="Cairo, Egypt"/></div>
                <div class="field"><label>Public Email</label><input id="inp_email_pub" placeholder="ahmed@example.com"/></div>
              </div>
              <div class="form-row">
                <div class="field"><label>Phone</label><input id="inp_phone" placeholder="+20 100..."/></div>
                <div class="field"><label>Website</label><input id="inp_website" placeholder="https://..."/></div>
              </div>
              <button class="btn btn-primary" onclick="saveProfile()">Save Profile</button>
            </div>
            <!-- Avatar Tab -->
            <div id="tab-avatar" style="display:none">
              <div style="margin-bottom:1.2rem">
                <img id="avatarPreview" src="" alt="Avatar" style="display:none;width:100px;height:100px;border-radius:50%;object-fit:cover;margin-bottom:1rem;border:3px solid #e8f0ff"/>
              </div>
              <div class="field">
                <label>Upload Profile Photo</label>
                <input id="avatarInput" type="file" accept="image/*" onchange="previewLocalImage(this)"/>
              </div>
              <button type="button" class="btn btn-primary" onclick="uploadAvatar()">Upload Avatar</button>
              <button type="button" class="btn btn-primary" onclick="removeAvatar()" style="margin-left:1rem; color:#fff; background-color:#dc3545; border-color:#dc3545;">Remove Avatar</button>
            </div>
        </div>
      </section>

      <!-- PROJECTS -->
      <section id="sec-projects" class="dash-section">
        <div class="builder-card">
          <div class="builder-body">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem">
              <h3 style="font-size:.95rem;font-weight:700">My Projects</h3>
              <button class="btn btn-primary" onclick="openAddProject()" style="font-size:.82rem">+ Add Project</button>
            </div>
            <div id="projectList" class="proj-list"></div>
          </div>
        </div>
      </section>

      <!-- SKILLS -->
      <section id="sec-skills" class="dash-section">
        <div class="builder-card">
          <div class="builder-body">
            <h3 style="font-size:.95rem;font-weight:700;margin-bottom:1.2rem">My Skills</h3>
            <div id="skillTags" class="skill-tags"></div>
            <div class="add-skill-row">
              <div class="field" style="flex:1;margin:0">
                <label>Skill Name</label>
                <input id="newSkillName" placeholder="e.g. JavaScript"/>
              </div>
              <button class="btn btn-primary" onclick="addSkill()" style="align-self:flex-end">Add</button>
            </div>
          </div>
        </div>
      </section>

      <!-- SOCIAL LINKS -->
      <section id="sec-socials" class="dash-section">
        <div class="builder-card">
          <div class="builder-body">
            <h3 style="font-size:.95rem;font-weight:700;margin-bottom:1.2rem">Social Links</h3>
            <p style="font-size:.82rem;color:#888;margin-bottom:1rem">Platform names: github, linkedin, twitter, facebook, behance, instagram</p>
            <div id="socialsList"></div>
            <button class="btn btn-outline" onclick="addSocialRow()" style="font-size:.82rem;margin-bottom:1.2rem">+ Add Link</button>
            <br/>
            <button class="btn btn-primary" onclick="saveSocials()">Save Social Links</button>
          </div>
        </div>
      </section>

      <!-- MY LINK -->
      <section id="sec-mylink" class="dash-section">
        <div class="builder-card">
          <div class="builder-body" style="text-align:center;padding:3rem">
            <div style="font-size:3rem;margin-bottom:1rem">🔗</div>
            <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:.5rem">Your Portfolio Link is Live!</h3>
            <p style="color:#888;font-size:.9rem;margin-bottom:2rem">Share this link anywhere to let people view your portfolio</p>
            <div class="link-box" style="max-width:500px;margin:0 auto 1.5rem">
              <span class="link-url" id="myLinkFull">Loading...</span>
              <button class="copy-btn" onclick="copyLink()">Copy</button>
            </div>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
              <button class="btn btn-outline" onclick="previewPortfolio()">👁️ Preview Portfolio</button>
              <button class="btn btn-primary" onclick="copyLink()">📋 Copy Link</button>
            </div>
          </div>
        </div>
      </section>

    </div><!-- /content-area -->
  </main>
</div>

<!-- PROJECT MODAL -->
<div id="projModal" class="modal-overlay" style="background-drop-shadow:blur(5px) rgba(0,0,0,0.3);">
  <div class="modal" style="background-color:black;">
    <div class="modal-header" style="margin-bottom:1rem; background-color:black;">
      <h3 id="projModalTitle">Add Project</h3>
      <button class="modal-close" onclick="closeProjectModal()">×</button>
    </div background-color:black;>
    <form id="projForm" style="background-color:black;padding:1.5rem;border-radius:8px">
      <input type="hidden" id="projId"/>
      <div class="field"><label>Project Title *</label><input name="title" id="projTitle" style="background-color:#f3f4f6; color:#111827;" required placeholder="My Awesome Project"/></div>
      <div class="field"><label>Description</label><textarea name="description" id="projDesc" style="background-color:#f3f4f6; color:#111827;" placeholder="What is this project about?"></textarea></div>
      <div class="field"><label>Tags (comma separated)</label><input name="tags" id="projTags" style="background-color:#f3f4f6; color:#111827;" placeholder="PHP,MySQL,JavaScript"/></div>
      <div class="field"><label>Project URL</label><input name="project_url" id="projUrl" style="background-color:#f3f4f6; color:#111827;" placeholder="https://github.com/..."/></div>
      <div class="field"><label>Project Image</label><input name="image" type="file" accept="image/*"/></div>
      <div class="field" style="display:flex;align-items:center;gap:.5rem">
        <input name="is_featured" type="checkbox" id="projFeat" style="width:auto"/>
        <label for="projFeat" style="margin:0">Featured Project</label>
      </div>
      <button type="button" class="btn btn-primary" onclick="saveProject()" style="width:100%;padding:.8rem">Save Project</button>
    </form>
  </div>
</div>

<script src="../js/dashboard.js"></script>
<script>
function switchTab(btn, tabId) {
  document.querySelectorAll('.btab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
  document.getElementById(tabId).style.display = 'block';
}

// Load socials when section opens
document.querySelectorAll('.nav-item[data-section]').forEach(item => {
  item.addEventListener('click', () => {
    if (item.dataset.section === 'socials') {
      setTimeout(() => { if (userData.socials) renderSocials(); }, 100);
    }
  });
});
</script>
</body>
</html>
