// ============================================
//  Link Me — Dashboard JavaScript
//  js/dashboard.js
// ============================================

let userData = {};

document.addEventListener('DOMContentLoaded', async () => {
  await loadDashboardData();
  setupSidebar();
  showSection('overview');
});

// ── Load all data from server ───────────────
async function loadDashboardData() {
  try {
    const res  = await fetch('../php/save_profile.php');
    const data = await res.json();
    
    if (!data.success) { 
      // لو مش مسجل دخول يرجعه لصفحة اللوجين
      window.location.href = '../html/Login.php';    
      return; 
    }
    
    userData = data;
    renderTopbar();
    renderOverview();
    renderBuilder();
    renderProjects();
    renderSkills();
    renderLink();
  } catch (e) {
    console.error('Failed to load dashboard data:', e);
  }
}

// ── Topbar ──────────────────────────────────
function renderTopbar() {
  const name = userData.profile?.full_name || userData.user?.name || userData.user?.username || 'User';
  const nameElement = document.getElementById('topbarName');
  if (nameElement) nameElement.textContent = name;

  const avatarContainer = document.getElementById('topbarAvatar');
  const avatar = userData.profile?.avatar;

  if (avatar && avatar !== "") {
    avatarContainer.innerHTML = `<img src="${avatar}" alt="Avatar" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block;" />`;
    avatarContainer.style.padding = '0';
    avatarContainer.style.overflow = 'hidden';
  } else {
    const init = name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    avatarContainer.textContent = init;
    avatarContainer.style.padding = ''; 
  }
}

// ── Sidebar navigation ───────────────────────
function setupSidebar() {
  document.querySelectorAll('.nav-item[data-section]').forEach(item => {
    item.addEventListener('click', () => {
      showSection(item.dataset.section);
      document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
      item.classList.add('active');
      document.getElementById('topbarTitle').textContent = item.querySelector('span')?.textContent || '';
    });
  });
}

function showSection(name) {
  document.querySelectorAll('.dash-section').forEach(s => s.style.display = 'none');
  const el = document.getElementById('sec-' + name);
  if (el) el.style.display = 'block';
}

// ── Overview ─────────────────────────────────
function renderOverview() {
  document.getElementById('statLinks').textContent    = (userData.views || []).length;
  document.getElementById('statProjects').textContent = (userData.projects || []).length;
  document.getElementById('statSkills').textContent   = (userData.skills  || []).length;
  document.getElementById('lastViewInfo').textContent = userData.last_view || 'No views yet';
  
  const pct = calcProfilePct();
  document.getElementById('statProfile').textContent  = pct + '%';

  const username = userData.user?.username || '';
  const linkEl   = document.getElementById('myLinkUrl');
  if (linkEl) linkEl.textContent = `${window.location.origin}/linkme/portfolio.php?u=${username}`;
}

function calcProfilePct() {
  const p = userData.profile || {};
  const fields = ['full_name','job_title','bio','location','public_email'];
  const filled  = fields.filter(f => p[f] && p[f].trim()).length;
  const hasPic  = p.avatar ? 1 : 0;
  const hasProj = (userData.projects || []).length > 0 ? 1 : 0;
  const hasSkill= (userData.skills   || []).length > 0 ? 1 : 0;
  return Math.round(((filled + hasPic + hasProj + hasSkill) / (fields.length + 3)) * 100);
}

// ── Builder (Personal Info) ───────────────────
function renderBuilder() {
  const p = userData.profile || {};
  setValue('inp_full_name', p.full_name);
  setValue('inp_job_title', p.job_title);
  setValue('inp_bio',       p.bio);
  setValue('inp_location',  p.location);
  setValue('inp_email_pub', p.public_email);
  setValue('inp_phone',     p.phone);
  setValue('inp_website',   p.website);
  if (p.avatar) {
    const img = document.getElementById('avatarPreview');
    if (img) { img.src = p.avatar; img.style.display = 'block'; }
  }
}

function setValue(id, val) {
  const el = document.getElementById(id);
  if (el && val) el.value = val;
}

// Save profile
async function saveProfile() {
  try {
    const body = new FormData();
    body.append('action', 'save_profile');
    ['full_name','job_title','bio','location','email_pub','phone','website'].forEach(f => {
      body.append(f, document.getElementById('inp_' + f)?.value || '');
    });
    const res  = await fetch('../php/save_profile.php', { method: 'POST', body });
    const data = await res.json();
    showToast(data.message, data.success ? 'success' : 'error');
  } catch (e) {
    console.error("Error saving profile:", e);
    showToast("حدث خطأ أثناء الحفظ", "error");
  }
}

// ── معاينة ورفع الصورة ────────────────────────
// 1. عرض الصورة كمعاينة قبل الرفع
function previewLocalImage(input) {
  const file = input.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      const img = document.getElementById('avatarPreview');
      if (img) {
        img.src = e.target.result;
        img.style.display = 'block';
      }
    }
    reader.readAsDataURL(file);
  }
}
// 2. الدالة اللي الزرار بينده عليها لرفع الصورة
async function uploadAvatar() {
  const fileInput = document.getElementById('avatarInput');
  const file = fileInput?.files[0];
  if (!file) {
    showToast("Please select an image first!", "error");
    return;
  }
  const body = new FormData();
  body.append('action', 'upload_avatar');
  body.append('avatar', file);
  const res  = await fetch('../php/upload_avatar.php', { method: 'POST', body });
  // الفخ: هنقرأ الرد كنص الأول عشان نشوف لو فيه إيرور من الـ PHP
  const textResponse = await res.text();
    // بنحاول نحول النص لـ JSON
  const data = JSON.parse(textResponse);
  if (data.success) {
    if (!userData.profile) userData.profile = {};
    userData.profile.avatar = data.avatar;
      renderTopbar(); // تحديث الصورة فوق
      showToast(data.message, 'success');
      fileInput.value = ""; 
    } else {
      showToast(data.message, 'error');
    } 
}
async function removeAvatar() {
  if (!confirm("do you want to remove the avatar?")) return;
  const body = new FormData()
  body.append('action', 'remove_avatar');
  const res = await fetch('../php/remove_avatar.php', { method: 'POST', body });
  const data = await res.json();
  if (data.status === 'success') {
    if (userData.profile) userData.profile.avatar = '';
    renderTopbar();
    showToast(data.message, 'Avatar Removed Successfully');
  }
  else {
    showToast(data.message, 'Error Removing Avatar', 'error');
  }
}
// ── Projects ─────────────────────────────────
function renderProjects() {
  const list = document.getElementById('projectList');
  if (!list) return;
  list.innerHTML = '';
  (userData.projects || []).forEach(proj => {
    const row = document.createElement('div');
    row.className = 'proj-row';
    row.innerHTML = `
      <div class="proj-thumb">
        ${proj.image ? `<img src="${esc(proj.image)}" alt=""/>` : ''}
      </div>
      <div class="proj-info">
        <strong>${esc(proj.title)}</strong>
        <span>${esc(proj.tags || '')}</span>
      </div>
      <div class="proj-actions">
        <button class="btn btn-outline" onclick="editProject(${proj.id})" style="font-size:.76rem;padding:.3rem .8rem">Edit</button>
        <button class="btn btn-danger"  onclick="deleteProject(${proj.id})" style="font-size:.76rem;padding:.3rem .8rem">Delete</button>
        <button class="btn btn-danger"  onclick="deleteProjectPhoto(${proj.id})" style="font-size:.76rem;padding:.3rem .8rem">Delete Photo</button>      
      </div>`;
    list.appendChild(row);
  });
}

function openAddProject() {
  document.getElementById('projModal').style.display = 'flex';
  document.getElementById('projForm').reset();
  document.getElementById('projModalTitle').textContent = 'Add Project';
  document.getElementById('projId').value = '';
}

function closeProjectModal() {
  document.getElementById('projModal').style.display = 'none';
}

function editProject(id) {
  const proj = userData.projects.find(p => p.id === id);
  if (!proj) return showToast('Project not found', 'error');
  
  document.getElementById('projModal').style.display = 'flex';
  document.getElementById('projModalTitle').textContent = 'Edit Project';
  document.getElementById('projId').value = proj.id;
  document.getElementById('projTitle').value = proj.title;
  document.getElementById('projDesc').value = proj.description;
  document.getElementById('projTags').value = proj.tags;
  document.getElementById('projUrl').value = proj.project_url;
  document.getElementById('projFeat').checked = proj.is_featured === 1;

  // التعديل هنا: حصرنا البحث عن حقل الصورة داخل فورم المشاريع فقط لتجنب التأثير على أي فورم آخر
  const projForm = document.getElementById('projForm');
  const imageInput = projForm.querySelector('input[name="image"]');
  if (imageInput) {
      imageInput.value = ''; 
  }
}

async function saveProject() {
  try {
    const body = new FormData(document.getElementById('projForm'));
    const id   = document.getElementById('projId').value;
    body.append('action', id ? 'edit' : 'add');
    if (id) body.append('id', id);
    
    const res  = await fetch('../php/projects.php', { method: 'POST', body });
    const data = await res.json();
    
    if (data.success) {
      closeProjectModal();
      await loadDashboardData();
      showToast(data.message, 'success');
    } else {
      showToast(data.message, 'error');
    }
  } catch (error) {
    console.error("Error saving project:", error);
    showToast('حدث خطأ في الاتصال بالخادم', 'error');
  }
}

async function deleteProject(id) {
  if (!confirm('Delete this project?')) return;
  try {
    const body = new FormData();
    body.append('action', 'delete'); 
    body.append('id', id);
    
    const res  = await fetch('../php/projects.php', { method: 'POST', body });
    const data = await res.json();
    
    if (data.success) { 
      await loadDashboardData(); 
      showToast('Project deleted.', 'success'); 
    } else {
      showToast(data.message || 'Failed to delete project', 'error');
    }
  } catch (error) {
    console.error("Error deleting project:", error);
    showToast('حدث خطأ في الاتصال بالخادم', 'error');
  }
}

async function deleteProjectPhoto(id){
  if(!confirm('Delete Project Photo?')) return;
  try {
    const body = new FormData();
    body.append('action','deleteProjectPhoto');
    body.append('id',id);
    
    const res = await fetch('../php/projects.php',{method:'POST',body});
    const data = await res.json();
    
    if(data.success){
      await loadDashboardData();
      showToast('Project photo deleted successfully','success');
    } else {
      showToast(data.message || 'Failed to delete project photo','error');
    }
  } catch (error) {
    console.error("Error deleting project photo:", error);
    showToast('حدث خطأ في الاتصال بالخادم', 'error');
  }
}
// ── Skills ───────────────────────────────────
function renderSkills() {
  const wrap = document.getElementById('skillTags');
  if (!wrap) return;
  wrap.innerHTML = '';
  (userData.skills || []).forEach(sk => {
    const span = document.createElement('span');
    span.className = 'skill-tag';
    span.innerHTML = `${esc(sk.skill_name)}
      <button onclick="deleteSkill(${sk.id})" title="Remove">×</button>`;
    wrap.appendChild(span);
  });
}

async function addSkill() {
  const name  = document.getElementById('newSkillName')?.value.trim();
  if (!name) { showToast('Enter a skill name.', 'error'); return; }

  const body = new FormData();
  body.append('action', 'add'); body.append('name', name); 
  const res  = await fetch('../php/skills.php', { method: 'POST', body });
  const data = await res.json();
  if (data.success) {
    document.getElementById('newSkillName').value  = '';
    await loadDashboardData();
    showToast('Skill added!', 'success');
  }
}

async function deleteSkill(id) {
  const body = new FormData();
  body.append('action', 'delete'); body.append('id', id);
  const res  = await fetch('../php/skills.php', { method: 'POST', body });
  const data = await res.json();
  if (data.success) { await loadDashboardData(); showToast('Skill removed.', 'success'); }
}

// ── Social Links ─────────────────────────────
function renderSocials() {
  const wrap = document.getElementById('socialsList');
  if (!wrap) return;
  wrap.innerHTML = '';
  (userData.socials || []).forEach(s => addSocialRow(s.platform, s.url));
}

function addSocialRow(platform = '', url = '') {
  const wrap = document.getElementById('socialsList');
  const div  = document.createElement('div');
  div.className = 'social-row';
  div.innerHTML = `
    <div class="field" style="flex:0 0 140px;margin:0">
      <input type="text" name="platform[]" placeholder="github" value="${esc(platform)}" style="width:100%"/>
    </div>
    <div class="field" style="flex:1;margin:0">
      <input type="url" name="url[]" placeholder="https://..." value="${esc(url)}" style="width:100%"/>
    </div>
    <button class="btn btn-danger" onclick="this.parentElement.remove()" style="font-size:.76rem;padding:.35rem .8rem">✕</button>`;
  wrap.appendChild(div);
}

async function saveSocials() {
  const body = new FormData();
  body.append('action', 'save_socials');
  document.querySelectorAll('input[name="platform[]"]').forEach(el => body.append('platform[]', el.value));
  document.querySelectorAll('input[name="url[]"]').forEach(el => body.append('url[]', el.value));

  const res  = await fetch('../php/socials.php', { method: 'POST', body });
  const data = await res.json();
  showToast(data.message, data.success ? 'success' : 'error');
}

// ── Link section ─────────────────────────────

// 1. الدالة المساعدة (بتاخد البيانات المظبوطة)
function getCustomUrl(isRelative = false) {
  const username = userData.user?.name || '';
  const userID = userData.user?.id || '';
  const title = (userData.profile?.job_title || '').trim() || 'My Portfolio';
  
  const encodedTitle = encodeURIComponent(title);
  const params = `?u=${username}&id=${userID}&p=${encodedTitle}`;
  
  return isRelative ? `portfolio.php${params}` : `${window.location.origin}/Link_Me/html/portfolio.php${params}`;
}

// 2. دالة عرض اللينك في الشاشة
function renderLink() {
  const hel = document.getElementById('myLinkUrl');
  const el = document.getElementById('myLinkFull');
  if (el) el.textContent = getCustomUrl(false); // بتنادي الدالة
  if (hel) hel.textContent = getCustomUrl(false);
}

// 3. دالة نسخ اللينك
function copyLink() {
  navigator.clipboard.writeText(getCustomUrl(false)).then(() => showToast('Link copied!', 'success'));
}

// 4. دالة فتح اللينك للتجربة
function previewPortfolio() {
  window.open(getCustomUrl(true), '_blank'); // بتبعت true عشان يفتح المسار النسبي
}

// ── Logout ───────────────────────────────────
async function logout() {
  const body = new FormData();
  body.append('action', 'logout');
  await fetch('../php/auth.php', { method: 'POST', body });
  window.location.href = 'index.html';
}

// ── Helpers ───────────────────────────────────
function esc(str) {
  const d = document.createElement('div');
  d.appendChild(document.createTextNode(str || ''));
  return d.innerHTML;
}

function showToast(msg, type = 'success') {
  let toast = document.getElementById('toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast';
    toast.style.cssText = 'position:fixed;bottom:2rem;right:2rem;padding:.75rem 1.5rem;border-radius:8px;font-size:.88rem;font-weight:600;z-index:9999;transition:opacity .3s;';
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.style.background = type === 'success' ? '#27ae60' : '#e74c3c';
  toast.style.color       = '#fff';
  toast.style.opacity     = '1';
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => { toast.style.opacity = '0'; }, 3000);
}