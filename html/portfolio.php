<?php
$conn = new mysqli('localhost', 'root', '', 'linkmedb');
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$user_id = $_GET['id'] ?? 0;
$username_url = trim($_GET['u'] ?? '');

if (!$user_id) { 
    header('Location: index.html'); 
    exit; 
}

$stmt = $conn->prepare('SELECT id, name FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) { 
    http_response_code(404); 
    die('<h1>404 — Portfolio not found</h1>'); 
}

$uid = $user['id'];

// جلب باقي البيانات
$stmt = $conn->prepare('SELECT * FROM profiles WHERE user_id = ?');
$stmt->bind_param('i', $uid); $stmt->execute();
$profile = $stmt->get_result()->fetch_assoc() ?? [];

$stmt = $conn->prepare('SELECT * FROM projects WHERE user_id = ? ORDER BY is_featured DESC');
$stmt->bind_param('i', $uid); $stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT * FROM skills WHERE user_id = ?');
$stmt->bind_param('i', $uid); $stmt->execute();
$skills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT * FROM social_links WHERE user_id = ?');
$stmt->bind_param('i', $uid); $stmt->execute();
$socials = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// تجهيز المتغيرات
$name     = htmlspecialchars($profile['full_name'] ?? $user['name']);
$title    = htmlspecialchars($profile['job_title'] ?? '');
$bio      = htmlspecialchars($profile['bio'] ?? '');
$location = htmlspecialchars($profile['location'] ?? '');
$phone    = htmlspecialchars($profile['phone'] ?? '');
$email    = htmlspecialchars($profile['public_email'] ?? '');
$avatar   = htmlspecialchars($profile['avatar'] ?? '');
$initials = strtoupper(substr($name, 0, 1) . (strpos($name,' ') !== false ? substr($name, strpos($name,' ')+1, 1) : ''));

$socialIcons = [
    'github'    => ['icon'=>'fab fa-github',    'label'=>'GitHub'],
    'linkedin'  => ['icon'=>'fab fa-linkedin',  'label'=>'LinkedIn'],
    'twitter'   => ['icon'=>'fab fa-twitter',   'label'=>'Twitter'],
    'facebook'  => ['icon'=>'fab fa-facebook',  'label'=>'Facebook'],
    'behance'   => ['icon'=>'fab fa-behance',   'label'=>'Behance'],
    'dribbble'  => ['icon'=>'fab fa-dribbble',  'label'=>'Dribbble'],
    'instagram' => ['icon'=>'fab fa-instagram', 'label'=>'Instagram'],
    'youtube'   => ['icon'=>'fab fa-youtube',   'label'=>'YouTube'],
    'website'   => ['icon'=>'fas fa-globe',     'label'=>'Website'],
    'email'     => ['icon'=>'fas fa-envelope',  'label'=>'Email'],
];

function get_user_ip(){
  if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
    $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
    return trim($ips[0]);
  }
  elseif(!empty($_SERVER['HTTP_CLIENT_IP'])){
    return $_SERVER['HTTP_CLIENT_IP'];
  }
  else{
    return $_SERVER['REMOTE_ADDR'];
  }
}
$viewer_ip= get_user_ip();
$stmt= $conn->prepare('SELECT id FROM portfolio_views WHERE user_id = ? and viewer_ip = ? and viewed_at >= NOW() - INTERVAL 6 HOUR');
$stmt->bind_param('is', $user_id, $viewer_ip);
$stmt->execute();
if($stmt->get_result()->num_rows == 0){
    $stmt= $conn->prepare('INSERT INTO portfolio_views (user_id, viewer_ip) VALUES (?, ?)');
    $stmt->bind_param('is', $user_id, $viewer_ip);
    $stmt->execute();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $name ?> | Link Me Portfolio</title>
  <meta name="description" content="<?= $bio ?>"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../css/portfolio.css"/>
</head>
<body>

<!-- شريط التنقل الجديد -->
<nav class="port-nav">
  <div class="brand">Link<span>Me</span></div>
  <div class="nav-links">
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#projects">Projects</a>
    <a href="#contact">Contact</a>
  </div>
</nav>

<!-- 1. واجهة الموقع (الصورة والاسم والوظيفة بس) -->
<section id="home" class="fullscreen-sec port-hero">
  <div class="port-avatar">
    <?php if ($avatar): ?>
      <img src="<?= $avatar ?>" alt="<?= $name ?>"/>
    <?php else: ?>
      <span><?= $initials ?></span>
    <?php endif; ?>
  </div>
  <h1><?= $name ?></h1>
  <?php if ($title): ?><p class="port-job"><?= $title ?></p><?php endif; ?>
  
  <div class="hero-btns">
    <a href="#projects" class="btn-primary">View My Work</a>
    <a href="#contact" class="btn-secondary">Contact Me</a>
  </div>
</section>

<!-- 2. قسم من أنا (About Me) -->
<?php if ($bio): ?>
<section id="about" class="fullscreen-sec">
  <h2 class="sec-title">About Me</h2>
  <div class="about-content">
    <p><?= nl2br($bio) ?></p>
  </div>
</section>
<?php endif; ?>

<!-- 3. قسم المهارات -->
<?php if ($skills): ?>
<section id="skills" class="fullscreen-sec">
  <h2 class="sec-title">My Skills</h2>
  <div class="skill-tag-container">
    <?php foreach ($skills as $skill): ?>
       <span class="skill-tag"><?= htmlspecialchars($skill['skill_name']) ?></span>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- 4. قسم المشاريع (أكثر تنظيماً) -->
<?php if ($projects): ?>
<section id="projects" class="fullscreen-sec">
  <h2 class="sec-title">My Projects</h2>
  <div class="port-projects-grid">
    <?php foreach ($projects as $proj): ?>
    <div class="port-proj-card <?= $proj['is_featured'] ? 'featured' : '' ?>">
      <?php if ($proj['image']): ?>
        <div class="proj-img"><img src="<?= htmlspecialchars($proj['image']) ?>" alt="<?= htmlspecialchars($proj['title']) ?>"/></div>
      <?php else: ?>
        <div class="proj-img placeholder"></div>
      <?php endif; ?>
      
      <div class="proj-body">
        <?php if ($proj['is_featured']): ?><span class="feat-badge">Featured</span><?php endif; ?>
        <h3><?= htmlspecialchars($proj['title']) ?></h3>
        <p><?= htmlspecialchars($proj['description']) ?></p>
        
        <?php if ($proj['tags']): ?>
        <div class="proj-tags">
          <?php foreach (explode(',', $proj['tags']) as $tag): ?>
            <span><?= htmlspecialchars(trim($tag)) ?></span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($proj['project_url']): ?>
        <a href="<?= htmlspecialchars($proj['project_url']) ?>" target="_blank" class="proj-link">View Project →</a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- 5. قسم التواصل (تليفون، إيميل، لوكيشن، وروابط السوشيال) -->
<section id="contact" class="fullscreen-sec">
  <h2 class="sec-title">Contact Me</h2>
  
  <div class="contact-grid">
    <!-- الإيميل -->
    <?php if($email): ?>
    <div class="contact-card">
      <div class="contact-icon"><i class="fas fa-envelope"></i></div>
      <div class="contact-info">
        <h4>Email</h4>
        <a href="mailto:<?= $email ?>"><?= $email ?></a>
      </div>
    </div>
    <?php endif; ?>

    <!-- التليفون -->
    <?php if($phone): ?>
    <div class="contact-card">
      <div class="contact-icon"><i class="fas fa-phone"></i></div>
      <div class="contact-info">
        <h4>Phone</h4>
        <p><?= $phone ?></p>
      </div>
    </div>
    <?php endif; ?>

    <!-- اللوكيشن -->
    <?php if($location): ?>
    <div class="contact-card">
      <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
      <div class="contact-info">
        <h4>Location</h4>
        <p><?= $location ?></p>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- الفوتر (يحتوي على روابط السوشيال ميديا) -->
  <footer class="port-footer">
    <?php if ($socials): ?>
    <div class="port-socials">
      <?php foreach ($socials as $s):
        $info = $socialIcons[strtolower($s['platform'])] ?? ['icon'=>'fas fa-link','label'=>$s['platform']]; ?>
      <a href="<?= htmlspecialchars($s['url']) ?>" target="_blank" rel="noopener" title="<?= $info['label'] ?>">
        <i class="<?= $info['icon'] ?>"></i>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <p class="powered">Powered by <a href="index.html">LinkMe</a></p>
    <p style="margin-top: 10px; font-size: 0.8rem; color: var(--muted);">
       &copy; <?= date('Y') ?> <?= $name ?>. All Rights Reserved.
    </p>
  </footer>
</section>

</body>
</html>