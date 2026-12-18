<?php
declare(strict_types=1);
session_start();

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function load_json(string $path, array $fallback=[]): array {
    if (!is_file($path)) return $fallback;
    $data=json_decode((string)file_get_contents($path), true);
    return is_array($data) ? $data : $fallback;
}
function save_json(string $path, array $data): bool {
    return file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE), LOCK_EX)!==false;
}
function upload_image(string $field, string $prefix): ?string {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error']===UPLOAD_ERR_NO_FILE) return null;
    $file=$_FILES[$field];
    if ($file['error']!==UPLOAD_ERR_OK || $file['size']>5*1024*1024) throw new RuntimeException('Gambar gagal diunggah atau ukurannya lebih dari 5 MB.');
    $finfo=new finfo(FILEINFO_MIME_TYPE);
    $mime=$finfo->file($file['tmp_name']);
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    if (!getimagesize($file['tmp_name'])) throw new RuntimeException('File yang dipilih bukan gambar yang valid.');
    $name=$prefix.'-'.bin2hex(random_bytes(7)).'.'.$allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__.'/uploads/'.$name)) throw new RuntimeException('Tidak dapat menyimpan gambar.');
    return 'uploads/'.$name;
}
$settings=load_json(__DIR__.'/data/settings.json', [
    'name'=>'Sara Tesalonika Rajagukguk','role'=>'Software Quality Assurance','email'=>'rajagukguksaratesalonika@gmail.com',
    'location'=>'Toba, North Sumatra, Indonesia','cv'=>'assets/CV-Sara.pdf',
    'socials'=>[
        ['name'=>'GitHub','url'=>'https://github.com/SaraRajagukguk','icon'=>'GH'],
        ['name'=>'LinkedIn','url'=>'https://www.linkedin.com/in/saratesalonikarajagukguk-106332346','icon'=>'in'],
        ['name'=>'Instagram','url'=>'https://www.instagram.com/sarargg___?cnvx=Z216Z2Qwa3hqbHZi','icon'=>'IG']
    ],
    'photo'=>'assets/foto.webp'
]);
$defaultProjects=[
 ['title'=>'PosyanduCare – Offline-First Posyandu Information System','description'=>'Mobile application for monitoring child growth and health development. Built to support Posyandu activities, including offline data recording and synchronization.','tech'=>'Flutter · REST API · DeltaSync','image'=>'','url'=>'https://github.com/kennedipane30/TUGASA-AKHIR-18'],
 ['title'=>'Caldera Resto & Pool','description'=>'Application project for restaurant and pool services. Contributed to quality assurance testing and user interface design.','tech'=>'Quality Assurance · UI/UX · Appium','image'=>'','url'=>'https://github.com/SaraRajagukguk/website-dan-mobile-caldera-pool-resto'],
 ['title'=>'Sistem Informasi Desa Sibarani Nasampulu','description'=>'Village information system project. Contributed to interface design and frontend development.','tech'=>'React · Vite · Tailwind CSS','image'=>'','url'=>''],
 ['title'=>'GBI Balige Website','description'=>'Website development project with responsibilities in full-stack development and UI/UX design.','tech'=>'Web Development · UI/UX','image'=>'','url'=>'']
];
$projects=load_json(__DIR__.'/data/projects.json',$defaultProjects);
$certificates=[
    ['AWS Certified Cloud Practitioner','AWS','13 November 2026 · Valid until 13 November 2029','assets/certificates/certificate-01.pdf','assets/certificates/certificate-01.jpg'],
    ['Oracle Cloud Infrastructure Certified AI Foundations Associate','Oracle','3 November 2026 · Valid until 3 November 2028','assets/certificates/certificate-02.pdf','assets/certificates/certificate-02.jpg'],
    ['Oracle AI Database Certified Foundations Associate','Oracle','18 September 2026','assets/certificates/certificate-03.pdf','assets/certificates/certificate-03.jpg'],
    ['AWS Academy Graduate – Cloud Operations','AWS Academy','30 September 2026 · 40 hours','assets/certificates/certificate-04.pdf','assets/certificates/certificate-04.jpg'],
    ['AWS Academy Graduate – Cloud Foundations','AWS Academy','29 September 2026 · 20 hours','assets/certificates/certificate-05.pdf','assets/certificates/certificate-05.jpg'],
    ['HCIA-Cloud Computing V5.5 Course','Huawei ICT Academy','22 June 2026','assets/certificates/certificate-06.webp','assets/certificates/certificate-06.webp'],
    ['HCIA-Datacom V1.0 Course (Indonesian)','Huawei ICT Academy','22 November 2025','assets/certificates/certificate-07.webp','assets/certificates/certificate-07.webp'],
    ['R Fundamentals for Data Science','DQLab','24 August 2026','assets/certificates/certificate-08.pdf','assets/certificates/certificate-08.jpg'],
    ['Intro to Data Analytics','RevoU','28 August 2026 · 1-week mini course','assets/certificates/certificate-09.pdf','assets/certificates/certificate-09.jpg'],
    ['The Complete Full-Stack Web Development Bootcamp','Udemy','1 April 2026 · 62 total hours','assets/certificates/certificate-10.pdf','assets/certificates/certificate-10.jpg'],
    ['Automation Webinar: UiPath x Indosat Ooredoo Hutchison','Institut Teknologi Del · UiPath · Indosat','13 May 2026','assets/certificates/certificate-11.pdf','assets/certificates/certificate-11.jpg'],
    ['Contributor – Aljabar Linear 1 Book','CV. Eureka Media Aksara','1 August 2026 · ISBN 978-634-315-333-7','assets/certificates/certificate-12.pdf','assets/certificates/certificate-12.jpg'],
    ['AWS Official Practice Exam – Developer Associate','AWS Training & Certification','4 November 2026 · Practice exam completion','assets/certificates/certificate-13.pdf','assets/certificates/certificate-13.jpg'],
    ['AWS Official Practice Exam – Solutions Architect Associate','AWS Training & Certification','4 November 2026 · Practice exam completion','assets/certificates/certificate-14.pdf','assets/certificates/certificate-14.jpg'],
    ['AWS Official Practice Exam – Cloud Practitioner','AWS Training & Certification','4 November 2026 · Practice exam completion','assets/certificates/certificate-15.pdf','assets/certificates/certificate-15.jpg'],
    ['AWS Official Practice Exam – AI Practitioner','AWS Training & Certification','2 November 2026 · Practice exam completion','assets/certificates/certificate-16.pdf','assets/certificates/certificate-16.jpg'],
];
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $action=$_POST['action']??'';
        if ($action==='add_project') {
            $title=trim((string)($_POST['title']??''));
            $description=trim((string)($_POST['description']??''));
            if ($title==='' || $description==='') throw new RuntimeException('Judul dan deskripsi proyek wajib diisi.');
            $image=upload_image('project_image','project') ?? '';
            $url=trim((string)($_POST['url']??''));
            if ($url!=='' && !filter_var($url,FILTER_VALIDATE_URL)) throw new RuntimeException('URL proyek tidak valid.');
            $projects[]=['title'=>$title,'description'=>$description,'tech'=>trim((string)($_POST['tech']??'')),'image'=>$image,'url'=>$url];
            if (!save_json(__DIR__.'/data/projects.json',$projects)) throw new RuntimeException('Gagal menyimpan data proyek. Periksa izin folder data.');
            $message='Proyek berhasil ditambahkan.';
        } elseif ($action==='upload_profile') {
            $photo=upload_image('profile_image','profile');
            if (!$photo) throw new RuntimeException('Pilih foto terlebih dahulu.');
            $settings['photo']=$photo;
            if (!save_json(__DIR__.'/data/settings.json',$settings)) throw new RuntimeException('Gagal menyimpan foto. Periksa izin folder data.');
            $message='Foto profil berhasil diperbarui.';
        } elseif ($action==='update_links') {
            $settings['email']=trim((string)($_POST['email']??$settings['email']));
            foreach (['github','linkedin','instagram'] as $key) {
                $url=trim((string)($_POST[$key]??''));
                if ($url!=='' && filter_var($url,FILTER_VALIDATE_URL)) {
                    $label=['github'=>'GitHub','linkedin'=>'LinkedIn','instagram'=>'Instagram'][$key];
                    $icon=['github'=>'GH','linkedin'=>'in','instagram'=>'IG'][$key];
                    $found=false;
                    foreach ($settings['socials'] as &$social) if ($social['name']===$label) {$social['url']=$url;$found=true;}
                    unset($social);
                    if (!$found) $settings['socials'][]=['name'=>$label,'url'=>$url,'icon'=>$icon];
                }
            }
            save_json(__DIR__.'/data/settings.json',$settings);
            $message='Informasi kontak berhasil diperbarui.';
        }
    } catch (Throwable $ex) { $message=$ex->getMessage(); }
    $projects=load_json(__DIR__.'/data/projects.json',$projects);
    $settings=load_json(__DIR__.'/data/settings.json',$settings);
}
function social_url(array $social): string {
    $url=(string)($social['url']??'#');
    return preg_match('~^https?://~i',$url) ? $url : '#';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=e($settings['name'])?> | Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><a class="wordmark" href="#home">sara<span>.</span>dev</a>
<nav class="nav-pill"><a class="active" href="#home">Home</a><a href="#about">About</a><a href="#portfolio">Portfolio</a><a href="#contact">Contact</a></nav>
<a class="talk-link" href="#contact">Let's Talk <b>↗</b></a></header>
<main>
<section id="home" class="hero wrap">
 <div class="hero-copy"><p class="eyebrow">HELLO, WELCOME TO MY SPACE</p><h1><span>Welcome to</span><br>My Portfolio</h1><h2>Quality Assurance · UI/UX Design · Information Technology</h2>
 <p class="intro">Final-year Diploma III Information Technology student at Institut Teknologi Del with experience in Quality Assurance, web and mobile application testing, UI/UX design, and data administration. Skilled in functional testing, interface testing, test automation, bug reporting, and data validation.</p>
 <div class="hero-buttons"><a class="button primary" href="#portfolio">View Projects <b>↗</b></a><a class="button secondary" href="<?=e($settings['cv'])?>" target="_blank">Download CV <b>↓</b></a></div>
 <div class="social-icons"><?php foreach($settings['socials'] as $s): ?><a href="<?=e(social_url($s))?>" target="_blank" rel="noopener noreferrer" aria-label="<?=e($s['name'])?>" title="<?=e($s['name'])?>"><?=e($s['icon']??substr($s['name'],0,2))?></a><?php endforeach; ?></div>
 </div>
 <div class="hero-art"><span class="side-label">SOFTWARE QUALITY · PORTFOLIO · 2026</span><div class="profile-card"><div class="card-label"><span>PERSONAL PROFILE</span><span>✳</span></div><img src="<?=e($settings['photo'])?>" alt="Profile photo of <?=e($settings['name'])?>"><div class="card-band">QUALITY<br>ASSURANCE</div><div class="card-footer"><div><small>PORTFOLIO OF</small><strong><?=e($settings['name'])?></strong><span>QA · UI/UX · IT Student</span></div><b>ST.</b></div></div></div>
</section>

<section id="education" class="education-experience wrap">
 <div class="mini-block"><h3>Education</h3><div class="timeline-item"><b>Institut Teknologi Del</b><span>D-III Information Technology · GPA 3.08</span><small>Final-year student</small></div><div class="timeline-item"><b>SMAN 1 Balige</b><span>Natural Sciences (IPA)</span><small>Graduated 2024</small></div></div>
 <div class="mini-block"><h3>Experience</h3><div class="timeline-item"><b>Administrative Staff</b><span>Toba Regent Candidate’s Office · Mar–Aug 2024</span><small>Data administration, validation, and archiving</small></div><div class="timeline-item"><b>QA Tester & UI/UX Designer</b><span>Caldera Resto & Pool · Feb–Jun 2026</span><small>Web/mobile functional testing, UI review, and bug reporting</small></div><div class="timeline-item"><b>QA Tester & UI/UX Designer</b><span>Offline-First Posyandu · Sep–Nov 2025</span><small>Testing child data and growth-monitoring features</small></div></div>
</section>

<section id="about" class="about-section wrap">
 <div class="section-title"><h2>About Me</h2></div>
 <div class="about-layout"><div class="about-intro"><small>HI, I'M</small><h3>Sara Tesalonika<br><span>Rajagukguk</span></h3><p class="location">⌖ <?=e($settings['location'])?></p><div class="social-icons"><?php foreach($settings['socials'] as $s): ?><a href="<?=e(social_url($s))?>" target="_blank" rel="noopener"><?=e($s['icon']??'↗')?></a><?php endforeach; ?></div>
 <form class="upload-inline" method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="upload_profile"><label for="profile_image">Change profile photo</label><input id="profile_image" name="profile_image" type="file" accept="image/jpeg,image/png,image/webp" required><button type="submit">Upload Photo</button></form></div>
 <div class="about-photo"><img src="<?=e($settings['photo'])?>" alt="Sara profile photo"></div>
 <div class="about-description"><p>I am a final-year D-III Information Technology student at Institut Teknologi Del with experience in Quality Assurance, web and mobile application testing, UI/UX design, and data administration. I am familiar with functional testing, interface testing, test automation, bug identification and reporting, and data validation.</p><p>I am meticulous, analytical, and systematic, with the ability to work collaboratively. I continuously develop my skills through academic projects, professional certifications, and technology courses.</p><a href="#portfolio" class="inline-link">View Projects ↗</a></div></div>
</section>

<section id="portfolio" class="portfolio-section wrap">
 <div class="section-title"><h2>Portfolio</h2></div>
 <div class="tabs"><button class="tab active" data-tab="projects">▣ Projects</button><button class="tab" data-tab="certificates">♧ Certificates</button><button class="tab" data-tab="achievements">✧ Achievements</button><button class="tab" data-tab="tech">⌘ Tech Stack</button></div>
 <div id="projects" class="tab-content active"><div class="portfolio-heading"><div><h3>My Most Recent Work</h3><p>A look at some of the projects I have built, from mobile applications to web development.</p></div><button class="add-project" id="showProjectForm">+ Add Project</button></div>
 <div class="project-list"><?php foreach($projects as $i=>$p): ?><article class="project-row"><div class="project-info"><small>PROJECT <?=str_pad((string)($i+1),2,'0',STR_PAD_LEFT)?></small><h4><?=e($p['title'])?></h4><p><?=e($p['description'])?></p><span class="tech-label"><?=e($p['tech']??'')?></span><?php if(!empty($p['url'])): ?><a class="project-link" href="<?=e(social_url(['url'=>$p['url']]))?>" target="_blank" rel="noopener">View Project ↗</a><?php endif; ?></div><div class="project-visual"><?php if(!empty($p['image'])): ?><img src="<?=e($p['image'])?>" alt="<?=e($p['title'])?>"><?php else: ?><div class="project-placeholder">PROJECT<br>PREVIEW</div><?php endif; ?></div></article><?php endforeach; ?></div>
 <form class="add-form" id="projectForm" method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="add_project"><button type="button" class="form-close" id="hideProjectForm">×</button><h3>Add a New Project</h3><div class="form-grid"><label>Project name<input name="title" required></label><label>Technology<input name="tech" placeholder="Flutter, Laravel, MySQL"></label><label class="full">Description<textarea name="description" rows="3" required></textarea></label><label>Project image<input type="file" name="project_image" accept="image/jpeg,image/png,image/webp"></label><label>Project URL<input name="url" type="url" placeholder="https://github.com/..."></label></div><button class="button primary" type="submit">Save Project ↗</button><small>Maximum image size 5 MB. JPG, PNG, or WEBP.</small></form>
 </div>
 <div id="certificates" class="tab-content"><div class="portfolio-heading"><div><h3>Verified Skills & Credentials</h3><p>Certifications and professional learning paths.</p></div></div><div class="certificate-grid"><?php foreach($certificates as $c): ?><article class="certificate-card"><a class="certificate-preview" href="<?=e($c[3])?>" target="_blank" rel="noopener" aria-label="Open <?=e($c[0])?> certificate"><img src="<?=e($c[4])?>" alt="<?=e($c[0])?> certificate preview"><span>View certificate ↗</span></a><div class="certificate-meta"><small><?=e($c[1])?> · <?=e($c[2])?></small><h4><?=e($c[0])?></h4><a class="certificate-link" href="<?=e($c[3])?>" target="_blank" rel="noopener">Open original file ↗</a></div></article><?php endforeach; ?></div></div>
 <div id="achievements" class="tab-content"><div class="portfolio-heading"><div><h3>Achievements & Milestones</h3><p>Important steps in my academic and professional journey.</p></div></div><div class="achievement-list"><article><b>01</b><div><h4>Final-Year Project — PosyanduCare</h4><p>Developing an offline-first Android application for child growth and health monitoring, with local data storage and DeltaSync synchronization.</p></div></article><article><b>02</b><div><h4>Publication Contributor — Aljabar Linear 1</h4><p>Contributor to a book published by CV. Eureka Media Aksara, 1 August 2026 · ISBN 978-634-315-333-7.</p></div></article><article><b>03</b><div><h4>Radio Digital Club (RDC)</h4><p>Publication Division Member · February–June 2025.</p></div></article><article><b>04</b><div><h4>Class of 2026 Cadre Development Committee</h4><p>PIC Division · October 2026.</p></div></article><article><b>05</b><div><h4>HIMATIF KPU Committee</h4><p>Public Relations Division · November–December 2026.</p></div></article><article><b>06</b><div><h4>Soft Skills</h4><p>Personal branding, public speaking, growth mindset, attention to detail, problem solving, teamwork, discipline, time management, responsibility, initiative, adaptability, and willingness to learn.</p></div></article></div></div>
 <div id="tech" class="tab-content"><div class="portfolio-heading"><div><h3>Tech Stack</h3><p>Tools and technologies I use to build and test digital products.</p></div></div><div class="tech-grid"><article><h4>Testing</h4><p>Functional Testing · UI Testing · Selenium · Appium · Katalon Studio · JMeter · Postman</p></article><article><h4>Development</h4><p>Laravel · Flutter · Node.js · React · Git & GitHub · VS Code</p></article><article><h4>Database</h4><p>MySQL · MySQL Workbench</p></article><article><h4>Data Analysis</h4><p>Power BI · Microsoft Excel</p></article><article><h4>Tools & Design</h4><p>Figma · Draw.io · Bizagi Modeler · Microsoft Office</p></article></div></div>
</section>

<section id="contact" class="contact-section wrap"><div class="section-title"><h2>Contact</h2></div><div class="contact-grid"><form class="contact-box" action="mailto:<?=e($settings['email'])?>" method="post" enctype="text/plain"><h3>Send Message</h3><label>Your Name<input name="Name" placeholder="Your name" required></label><label>Email<input type="email" name="Email" placeholder="your@email.com" required></label><label>Message<textarea name="Message" rows="4" placeholder="Write your message here..." required></textarea></label><button class="button primary" type="submit">➤ Send Message</button></form>
 <form class="contact-box" method="post"><input type="hidden" name="action" value="update_links"><h3>Profile & Contact</h3><label>Email<input type="email" name="email" value="<?=e($settings['email'])?>"></label><label>GitHub URL<input type="url" name="github" value="https://github.com/SaraRajagukguk"></label><label>LinkedIn URL<input type="url" name="linkedin" value="https://www.linkedin.com/in/saratesalonikarajagukguk-106332346"></label><label>Instagram URL<input type="url" name="instagram" value="https://www.instagram.com/sarargg___?cnvx=Z216Z2Qwa3hqbHZi"></label><button class="button primary" type="submit">Save Contact Links</button><small>Masukkan URL akun sosial media agar ikon dapat mengarah ke profil kamu.</small></form></div></section>
</main>
<footer><a class="wordmark" href="#home">sara<span>.</span>dev</a><span>© 2026 <?=e($settings['name'])?></span><a href="#home">Back to top ↑</a></footer>
<?php if($message!==''): ?><div class="notice" id="notice"><?=e($message)?></div><?php endif; ?>
<script src="script.js"></script>
</body></html>