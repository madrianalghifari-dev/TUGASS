<?php
require_once 'db.php';

// alias koneksi database ke nama variabel baru
$koneksi = $conn;

// ─── AUTO CREATE TABLE ───────────────────────────────────────
$koneksi->query("CREATE TABLE IF NOT EXISTS projects (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100)  NOT NULL,
    deskripsi   TEXT          NOT NULL,
    teknologi   VARCHAR(200)  NOT NULL,
    link_github VARCHAR(255)  DEFAULT '',
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
)");

$hitungData = $koneksi->query("SELECT COUNT(*) as total FROM projects")->fetch_assoc();
if ($hitungData['total'] == 0) {
    $koneksi->query("INSERT INTO projects (nama, deskripsi, teknologi, link_github) VALUES
        ('Network Intrusion Detection','Sistem deteksi serangan jaringan real-time berbasis analisis paket dan signature matching','Python, Wireshark, Snort','https://github.com'),
        ('Smart Home Automation','Sistem kontrol rumah pintar berbasis IoT dengan protokol MQTT untuk monitoring jarak jauh','ESP32, Arduino, MQTT','https://github.com'),
        ('Line Follower Robot PID','Robot line follower dengan kontrol PID untuk navigasi presisi tinggi pada lintasan kompleks','C++, Arduino, Robotics','https://github.com'),
        ('VLAN & Routing Simulation','Simulasi perancangan jaringan kantor multi-VLAN dengan routing antar-departemen','Cisco Packet Tracer, Mikrotik','https://github.com')
    ");
}

// ─── CRUD ────────────────────────────────────────────────────
$pesan      = null;
$itemEdit   = null;

if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $namaProyek       = $koneksi->real_escape_string(trim($_POST['nama']));
    $deskripsiTeks    = $koneksi->real_escape_string(trim($_POST['deskripsi']));
    $stackTeknologi   = $koneksi->real_escape_string(trim($_POST['teknologi']));
    $tautanGithub     = $koneksi->real_escape_string(trim($_POST['link_github']));
    if ($namaProyek && $deskripsiTeks && $stackTeknologi) {
        $koneksi->query("INSERT INTO projects (nama,deskripsi,teknologi,link_github) VALUES ('$namaProyek','$deskripsiTeks','$stackTeknologi','$tautanGithub')");
        $pesan = ['ok', 'Proyek berhasil ditambahkan!'];
    } else {
        $pesan = ['err', 'Nama, deskripsi, dan teknologi wajib diisi.'];
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $idProyek         = (int)$_POST['id'];
    $namaProyek       = $koneksi->real_escape_string(trim($_POST['nama']));
    $deskripsiTeks    = $koneksi->real_escape_string(trim($_POST['deskripsi']));
    $stackTeknologi   = $koneksi->real_escape_string(trim($_POST['teknologi']));
    $tautanGithub     = $koneksi->real_escape_string(trim($_POST['link_github']));
    $koneksi->query("UPDATE projects SET nama='$namaProyek',deskripsi='$deskripsiTeks',teknologi='$stackTeknologi',link_github='$tautanGithub' WHERE id=$idProyek");
    $pesan = ['ok', 'Proyek berhasil diperbarui!'];
}

if (isset($_GET['delete'])) {
    $koneksi->query("DELETE FROM projects WHERE id=".(int)$_GET['delete']);
    $pesan = ['ok', 'Proyek berhasil dihapus.'];
}

if (isset($_GET['edit'])) {
    $queryEdit = $koneksi->query("SELECT * FROM projects WHERE id=".(int)$_GET['edit']);
    if ($queryEdit && $queryEdit->num_rows) $itemEdit = $queryEdit->fetch_assoc();
}

$listProyek = [];
$queryHasil = $koneksi->query("SELECT * FROM projects ORDER BY created_at DESC");
while ($baris = $queryHasil->fetch_assoc()) $listProyek[] = $baris;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Adrian Alghifari — Portofolio</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#fbf8f3;--sur:#ffffff;--card:#ffffff;--bdr:#e7e0d4;
  --ink:#262220;--sub:#6b6258;--mute:#a59c8e;
  --gold:#b8893f;--gold-soft:#f6ead4;--teal:#2f6f63;--teal-soft:#e6f1ed;
  --rose:#b5667a;--rose-soft:#f7e9ed;
  --ok:#3f8a5c;--ok-soft:#e7f4ec;--danger:#bb4a4a;--danger-soft:#fbeaea;
  --fd:'Cormorant Garamond',serif;--fb:'Manrope',sans-serif;
  --rad:16px;--shadow:0 2px 6px rgba(60,45,20,.05),0 18px 36px -18px rgba(60,45,20,.14);
}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--ink);font-family:var(--fb);min-height:100vh;
  background-image:radial-gradient(circle at 10% 0%,rgba(184,137,63,.07),transparent 42%),
                    radial-gradient(circle at 90% 12%,rgba(47,111,99,.06),transparent 40%);
  background-attachment:fixed}

/* NAV */
nav{position:sticky;top:0;z-index:200;background:rgba(251,248,243,.88);
  backdrop-filter:blur(14px);border-bottom:1px solid var(--bdr);
  padding:0 clamp(20px,5vw,80px);display:flex;align-items:center;
  justify-content:space-between;height:72px}
.nav-brand{font-family:var(--fd);font-size:22px;font-weight:700;letter-spacing:.5px;
  color:var(--ink);text-decoration:none}
.nav-brand em{font-style:italic;color:var(--gold)}
.nav-links{display:flex;gap:6px;list-style:none}
.nav-links a{font-family:var(--fb);font-size:13px;font-weight:600;color:var(--sub);
  text-decoration:none;padding:9px 18px;border-radius:99px;transition:all .2s}
.nav-links a:hover{color:var(--ink);background:var(--gold-soft)}

/* HERO */
.hero{min-height:92vh;display:flex;flex-direction:column;align-items:center;
  justify-content:center;text-align:center;padding:64px clamp(20px,5vw,80px)}
.hero-eye{font-family:var(--fb);font-size:12px;font-weight:600;letter-spacing:2.5px;
  color:var(--teal);text-transform:uppercase;margin-bottom:30px;
  padding:8px 20px;border:1px solid rgba(47,111,99,.3);border-radius:99px;
  background:var(--teal-soft)}

/* FOTO PROFIL */
.foto-wrap{position:relative;width:158px;height:158px;margin:0 auto 32px}
.foto-wrap::before{content:'';position:absolute;inset:-5px;border-radius:50%;
  background:conic-gradient(from 120deg,var(--gold),var(--rose),var(--teal),var(--gold));
  animation:spin-border 6s linear infinite}
@keyframes spin-border{to{transform:rotate(360deg)}}
.foto-profil{width:152px;height:152px;border-radius:50%;object-fit:cover;object-position:center top;
  position:relative;z-index:1;border:5px solid var(--bg);display:block;margin:3px auto 0}
.foto-placeholder{width:152px;height:152px;border-radius:50%;background:var(--card);
  border:5px solid var(--bg);display:flex;flex-direction:column;align-items:center;justify-content:center;
  position:relative;z-index:1;margin:3px auto 0;
  font-family:var(--fb);font-size:11px;color:var(--mute);text-align:center;line-height:1.6}

.hero-name{font-family:var(--fd);font-size:clamp(38px,7vw,68px);font-weight:700;
  line-height:1.08;letter-spacing:.5px;color:var(--ink);margin-bottom:10px}
.hero-name em{font-style:italic;color:var(--gold)}
.hero-role{font-family:var(--fb);font-size:clamp(13px,2vw,16px);color:var(--sub);
  font-weight:600;letter-spacing:.5px;margin-bottom:26px}
.hero-role span{color:var(--teal)}
.hero-desc{max-width:540px;font-size:16px;line-height:1.85;color:var(--sub);margin-bottom:38px}
.divider-tech{width:70px;height:2px;margin:0 auto 38px;background:var(--gold)}
.stats{display:flex;gap:16px;flex-wrap:wrap;justify-content:center;margin-bottom:44px}
.stat-box{background:var(--card);border:1px solid var(--bdr);border-radius:16px;
  padding:20px 32px;box-shadow:var(--shadow)}
.stat-num{font-family:var(--fd);font-size:34px;font-weight:700;color:var(--gold);display:block}
.stat-lbl{font-family:var(--fb);font-size:11px;font-weight:600;letter-spacing:1.5px;
  color:var(--mute);text-transform:uppercase;margin-top:2px}
.btns{display:flex;gap:14px;flex-wrap:wrap;justify-content:center}
.btn{font-family:var(--fb);font-size:13.5px;font-weight:700;letter-spacing:.3px;
  padding:15px 32px;border:none;cursor:pointer;text-decoration:none;border-radius:99px;
  display:inline-flex;align-items:center;gap:8px;transition:all .25s}
.btn-p{background:var(--ink);color:#fff}
.btn-p:hover{background:var(--gold);transform:translateY(-2px);box-shadow:0 12px 26px -10px rgba(184,137,63,.55)}
.btn-g{background:var(--card);color:var(--ink);border:1px solid var(--bdr)}
.btn-g:hover{border-color:var(--gold);color:var(--gold);transform:translateY(-2px)}

/* SECTION */
section{padding:clamp(60px,7vw,104px) clamp(20px,7vw,110px)}
.sec-eye{font-family:var(--fb);font-size:12px;font-weight:700;letter-spacing:2px;
  color:var(--gold);text-transform:uppercase;margin-bottom:12px;display:block}
.sec-title{font-family:var(--fd);font-size:clamp(30px,4vw,46px);font-weight:700;
  color:var(--ink);letter-spacing:.3px;margin-bottom:48px}
.sec-title em{font-style:italic;color:var(--teal)}

/* ABOUT */
#about{background:var(--sur)}
.about-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:56px;align-items:start}
@media(max-width:768px){.about-grid{grid-template-columns:1fr}}
.about-text p{font-size:16px;line-height:1.9;color:var(--sub);margin-bottom:16px}
.skills{display:flex;flex-wrap:wrap;gap:9px;margin-top:22px}
.sk{font-family:var(--fb);font-size:12.5px;font-weight:600;padding:8px 17px;border-radius:99px}
.sk.a{background:var(--teal-soft);color:var(--teal)}
.sk.b{background:var(--gold-soft);color:#9a6b27}
.sk.c{background:var(--rose-soft);color:#9c4b62}
.sk.d{background:#eef0fb;color:#5a5fc7}
.info-list{display:flex;flex-direction:column;gap:11px}
.info-row{display:flex;gap:14px;padding:17px 19px;background:var(--card);
  border:1px solid var(--bdr);border-radius:14px;align-items:flex-start;box-shadow:var(--shadow)}
.info-lbl{font-family:var(--fb);font-size:11px;font-weight:700;color:var(--gold);
  text-transform:uppercase;letter-spacing:.5px;min-width:110px}
.info-val{font-size:14.5px;color:var(--ink);font-weight:500}

/* PROJECTS */
#projects{background:var(--bg)}
.proj-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px}
.proj-card{background:var(--card);border:1px solid var(--bdr);border-radius:var(--rad);
  padding:28px;position:relative;box-shadow:var(--shadow);transition:transform .25s,border-color .25s}
.proj-card:hover{transform:translateY(-5px);border-color:var(--gold)}
.proj-id{font-family:var(--fb);font-size:11px;font-weight:700;color:var(--mute);
  letter-spacing:1.5px;margin-bottom:10px}
.proj-name{font-family:var(--fd);font-size:21px;font-weight:700;color:var(--ink);margin-bottom:10px}
.proj-desc{font-size:14px;line-height:1.75;color:var(--sub);margin-bottom:16px}
.proj-tech{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:18px}
.tbadge{font-family:var(--fb);font-size:11.5px;font-weight:600;padding:5px 13px;
  background:var(--teal-soft);border-radius:99px;color:var(--teal)}
.proj-acts{display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.ab{font-family:var(--fb);font-size:12.5px;font-weight:700;padding:9px 17px;
  border:none;cursor:pointer;text-decoration:none;display:inline-flex;
  border-radius:99px;transition:all .2s}
.ab-edit{background:var(--rose-soft);color:#9c4b62}
.ab-edit:hover{background:#f0d3dc}
.ab-del{background:var(--danger-soft);color:var(--danger)}
.ab-del:hover{background:#f5d2d2}
.ab-gh{background:var(--gold-soft);color:#9a6b27}
.ab-gh:hover{background:#eedcb8}

/* CRUD FORM */
#crud{background:var(--sur)}
.form-wrap{max-width:700px}
.form-panel{background:var(--card);border:1px solid var(--bdr);border-radius:var(--rad);
  padding:40px;box-shadow:var(--shadow);position:relative;overflow:hidden}
.form-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;
  background:linear-gradient(90deg,var(--gold),var(--rose),var(--teal))}
.form-head{font-family:var(--fd);font-size:23px;font-weight:700;color:var(--ink);margin-bottom:30px}
.form-head em{font-style:italic;color:var(--gold)}
.fgrid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}
@media(max-width:560px){.fgrid{grid-template-columns:1fr}}
.fg{display:flex;flex-direction:column;gap:7px}
.fg.full{grid-column:1/-1}
.flbl{font-family:var(--fb);font-size:12.5px;font-weight:700;color:var(--ink)}
.finp,.ftxt{background:var(--bg);border:1px solid var(--bdr);border-radius:10px;color:var(--ink);
  font-family:var(--fb);font-size:14px;padding:12px 16px;outline:none;
  transition:border-color .2s,box-shadow .2s;resize:vertical;width:100%}
.finp:focus,.ftxt:focus{border-color:var(--gold);box-shadow:0 0 0 4px var(--gold-soft)}
.form-acts{display:flex;gap:12px;margin-top:24px;flex-wrap:wrap}
.alert{padding:15px 19px;font-family:var(--fb);font-size:14px;font-weight:600;border-radius:12px;
  margin-bottom:22px;max-width:700px}
.alert-ok{background:var(--ok-soft);color:var(--ok)}
.alert-err{background:var(--danger-soft);color:var(--danger)}

/* FOOTER */
footer{background:var(--sur);border-top:1px solid var(--bdr);
  padding:38px clamp(20px,7vw,110px);display:flex;align-items:center;
  justify-content:space-between;flex-wrap:wrap;gap:14px}
.foot-brand{font-family:var(--fd);font-size:18px;font-weight:700;color:var(--gold)}
.foot-copy{font-family:var(--fb);font-size:12.5px;color:var(--mute);font-weight:500}
</style>
</head>
<body>
<div class="page">

<!-- NAV -->
<nav>
  <a class="nav-brand" href="#">Adrian <em>Alghifari</em></a>
  <ul class="nav-links">
    <li><a href="#about">Tentang</a></li>
    <li><a href="#projects">Proyek</a></li>
    <li><a href="#crud">Kelola</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <span class="hero-eye">Jaringan &amp; Robotika</span>

  <div class="foto-wrap">
    <img
      class="foto-profil"
      src="ianpoenya.jpeg"
      alt="Foto Adrian Alghifari"
      onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
    >
    <div class="foto-placeholder" style="display:none">
      📷<br>Pasang<br>Foto di sini
    </div>
  </div>

  <h1 class="hero-name">Adrian<br><em>Alghifari</em></h1>
  <p class="hero-role">Mahasiswa <span>Teknik Informatika</span> · Peminatan Jaringan &amp; Robotika</p>
  <p class="hero-desc">Merancang infrastruktur jaringan yang andal dan membangun sistem robotika cerdas. Fokus pada keamanan jaringan, IoT, embedded system, dan kontrol otomatis.</p>
  <div class="divider-tech"></div>
  <div class="stats">
    <div class="stat-box"><span class="stat-num"><?= count($listProyek) ?></span><span class="stat-lbl">Proyek</span></div>
    <div class="stat-box"><span class="stat-num">5+</span><span class="stat-lbl">Sertifikasi</span></div>
    <div class="stat-box"><span class="stat-num">3</span><span class="stat-lbl">Tahun Belajar</span></div>
  </div>
  <div class="btns">
    <a class="btn btn-p" href="#projects">Lihat Proyek</a>
    <a class="btn btn-g" href="#about">Tentang Saya</a>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <span class="sec-eye">01 · Tentang</span>
  <h2 class="sec-title">Siapa <em>Saya?</em></h2>
  <div class="about-grid">
    <div class="about-text">
      <p>Saya adalah mahasiswa Teknik Informatika dengan peminatan Jaringan dan Robotika. Saya tertarik merancang sistem yang menghubungkan perangkat fisik dengan infrastruktur jaringan yang aman dan efisien.</p>
      <p>Pengalaman proyek saya mencakup perancangan dan simulasi jaringan (routing, VLAN, keamanan), hingga pengembangan robot otonom dan sistem IoT berbasis mikrokontroler untuk otomasi dan monitoring jarak jauh.</p>
      <div class="skills">
        <span class="sk a">Cisco Networking</span><span class="sk b">Mikrotik</span>
        <span class="sk c">Arduino / ESP32</span><span class="sk d">C++</span>
        <span class="sk a">Python</span><span class="sk b">MQTT / IoT</span>
        <span class="sk c">Linux Server</span><span class="sk d">PID Control</span>
      </div>
    </div>
    <div class="info-list">
      <div class="info-row"><span class="info-lbl">Nama</span><span class="info-val">Adrian Alghifari</span></div>
      <div class="info-row"><span class="info-lbl">Program Studi</span><span class="info-val">Teknik Informatika</span></div>
      <div class="info-row"><span class="info-lbl">Peminatan</span><span class="info-val">Jaringan &amp; Robotika</span></div>
      <div class="info-row"><span class="info-lbl">Lokasi</span><span class="info-val">Pekanbaru, Riau</span></div>
      <div class="info-row"><span class="info-lbl">Fokus</span><span class="info-val">Network Security, IoT, Embedded Robotics</span></div>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects">
  <span class="sec-eye">02 · Proyek</span>
  <h2 class="sec-title">Hasil <em>Karya</em></h2>

  <?php if ($pesan && isset($_GET['delete'])): ?>
  <div class="alert alert-<?= $pesan[0]==='ok'?'ok':'err' ?>"><?= htmlspecialchars($pesan[1]) ?></div>
  <?php endif; ?>

  <div class="proj-grid">
    <?php if (empty($listProyek)): ?>
    <p style="color:var(--mute);font-family:var(--fb);font-size:13px;">Belum ada proyek.</p>
    <?php else: ?>
    <?php foreach ($listProyek as $idx => $proy): ?>
    <div class="proj-card">
      <div class="proj-id">PROJ_<?= str_pad($idx+1,3,'0',STR_PAD_LEFT) ?></div>
      <h3 class="proj-name"><?= htmlspecialchars($proy['nama']) ?></h3>
      <p class="proj-desc"><?= htmlspecialchars($proy['deskripsi']) ?></p>
      <div class="proj-tech">
        <?php foreach (explode(',', $proy['teknologi']) as $tekItem): ?>
        <span class="tbadge"><?= htmlspecialchars(trim($tekItem)) ?></span>
        <?php endforeach; ?>
      </div>
      <div class="proj-acts">
        <?php if ($proy['link_github']): ?>
        <a class="ab ab-gh" href="<?= htmlspecialchars($proy['link_github']) ?>" target="_blank">GitHub</a>
        <?php endif; ?>
        <a class="ab ab-edit" href="?edit=<?= $proy['id'] ?>#crud">Edit</a>
        <a class="ab ab-del" href="?delete=<?= $proy['id'] ?>#projects"
           onclick="return confirm('Hapus proyek ini?')">Hapus</a>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<!-- CRUD FORM -->
<section id="crud">
  <span class="sec-eye">03 · Kelola</span>
  <h2 class="sec-title"><?= $itemEdit ? 'Edit' : 'Tambah' ?> <em>Proyek</em></h2>

  <?php if ($pesan && !isset($_GET['delete'])): ?>
  <div class="alert alert-<?= $pesan[0]==='ok'?'ok':'err' ?>"><?= htmlspecialchars($pesan[1]) ?></div>
  <?php endif; ?>

  <div class="form-wrap">
    <div class="form-panel">
      <p class="form-head">
        <?= $itemEdit
          ? '<em>Edit</em> Data Proyek #'.$itemEdit['id']
          : '<em>Input</em> Data Proyek Baru' ?>
      </p>
      <form method="POST" action="<?= $itemEdit ? '?edit='.$itemEdit['id'] : '' ?>#crud">
        <input type="hidden" name="action" value="<?= $itemEdit ? 'update' : 'create' ?>">
        <?php if ($itemEdit): ?>
        <input type="hidden" name="id" value="<?= $itemEdit['id'] ?>">
        <?php endif; ?>
        <div class="fgrid">
          <div class="fg">
            <label class="flbl" for="nama">Nama Proyek *</label>
            <input class="finp" type="text" id="nama" name="nama"
              placeholder="ex: Smart Home Automation"
              value="<?= $itemEdit ? htmlspecialchars($itemEdit['nama']) : '' ?>" required>
          </div>
          <div class="fg">
            <label class="flbl" for="tek">Teknologi *</label>
            <input class="finp" type="text" id="tek" name="teknologi"
              placeholder="ex: ESP32, MQTT"
              value="<?= $itemEdit ? htmlspecialchars($itemEdit['teknologi']) : '' ?>" required>
          </div>
          <div class="fg full">
            <label class="flbl" for="desk">Deskripsi *</label>
            <textarea class="ftxt" id="desk" name="deskripsi" rows="4"
              placeholder="Jelaskan proyek secara singkat..." required><?= $itemEdit ? htmlspecialchars($itemEdit['deskripsi']) : '' ?></textarea>
          </div>
          <div class="fg full">
            <label class="flbl" for="link">Link GitHub</label>
            <input class="finp" type="url" id="link" name="link_github"
              placeholder="https://github.com/username/repo"
              value="<?= $itemEdit ? htmlspecialchars($itemEdit['link_github']) : '' ?>">
          </div>
        </div>
        <div class="form-acts">
          <button class="btn btn-p" type="submit"><?= $itemEdit ? '💾 Simpan' : '+ Tambah' ?></button>
          <?php if ($itemEdit): ?>
          <a class="btn btn-g" href="#crud">✕ Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <span class="foot-brand">Adrian Alghifari</span>
  <span class="foot-copy">© 2025 · Jaringan &amp; Robotika</span>
</footer>

</div>
</body>
</html>