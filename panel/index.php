<?php
function minify_html($buffer) {
    if (trim($buffer) === "") return $buffer;
    $buffer = preg_replace('/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s', '', $buffer);
    $buffer = str_replace(array("\r\n", "\r", "\n", "\t"), ' ', $buffer);
    while (strpos($buffer, '  ') !== false) {
        $buffer = str_replace('  ', ' ', $buffer);
    }
    
    $ascii = "<!--\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⣶⡄\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⡿⣿⡃\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⢿⣻⠇⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⣿⣿⠋⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣤⣶⣳⡽⠇⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠏⢻⣿⡇⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡰⠃⡴⠋⠉⠁⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠞⢠⡞⠁⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡰⢃⣴⠏⠁⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠎⣠⣾⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡔⢃⣴⠏⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡠⠊⣰⠟⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠞⣠⡾⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠞⣡⡾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠞⣡⡾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⣠⠞⣡⡾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⡠⢊⣠⠞⠉⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⢀⡴⣊⡴⠛⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠠⠶⠥⠾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n        ─── ucanbayi───\n-->\n";
    
    return $ascii . trim($buffer);
}
ob_start("minify_html");
session_start();
error_reporting(0);

$adminFile = 'admin.json';
$configFile = '../config.json';
$themesFile = 'themes.php';
$uploadDir = '../assets/uploads/';

if (!file_exists($adminFile)) {
    file_put_contents($adminFile, json_encode(['password' => hash('sha256', 'admin')]));
}
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$adminConfig = json_decode(file_get_contents($adminFile), true);
$siteConfig = json_decode(file_get_contents($configFile), true);
$themes = include($themesFile);

function handleUpload($inputName) {
    global $uploadDir;
    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            $newName = $inputName . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $uploadDir . $newName)) {
                return 'assets/uploads/' . $newName; // URL for frontend
            }
        }
    }
    return false;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'login') {
        $pass = $_POST['password'] ?? '';
        if (hash('sha256', $pass) === $adminConfig['password']) {
            $_SESSION['admin_logged'] = true;
            header("Location: index.php");
            exit;
        } else {
            $errorMsg = "Sistem Yetkilendirmesi Başarısız.";
        }
    } elseif ($_POST['action'] === 'save' && isset($_SESSION['admin_logged'])) {
        
        // General & Appearance Saving
        if(isset($_POST['server_id'])) $siteConfig['server']['id'] = $_POST['server_id'];
        if(isset($_POST['server_name'])) $siteConfig['server']['name'] = $_POST['server_name'];
        if(isset($_POST['server_desc'])) $siteConfig['server']['description'] = $_POST['server_desc'];
        
        if(isset($_POST['primary_color'])) $siteConfig['theme']['primary_color'] = $_POST['primary_color'];
        if(isset($_POST['secondary_color'])) $siteConfig['theme']['secondary_color'] = $_POST['secondary_color'];
        
        // Manual URLs
        if(isset($_POST['banner_url']) && trim($_POST['banner_url']) !== '') $siteConfig['theme']['banner_url'] = $_POST['banner_url'];
        if(isset($_POST['logo_url']) && trim($_POST['logo_url']) !== '') $siteConfig['theme']['logo_url'] = $_POST['logo_url'];
        if(isset($_POST['bg_url']) && trim($_POST['bg_url']) !== '') $siteConfig['theme']['background_url'] = $_POST['bg_url'];
        
        // File Uploads (Overrides manual URLs if provided)
        $logoUp = handleUpload('logo_upload'); if ($logoUp) $siteConfig['theme']['logo_url'] = $logoUp;
        $bannerUp = handleUpload('banner_upload'); if ($bannerUp) $siteConfig['theme']['banner_url'] = $bannerUp;
        $bgUp = handleUpload('bg_upload'); if ($bgUp) $siteConfig['theme']['background_url'] = $bgUp;

        // Buttons Saving Array
        if(isset($_POST['btn_title']) && is_array($_POST['btn_title'])) {
            $buttons = [];
            foreach($_POST['btn_title'] as $i => $title) {
                if(!empty(trim($title))) {
                    $buttons[] = [
                        'icon' => $_POST['btn_icon'][$i] ?? 'fa-solid fa-link',
                        'title' => trim($title),
                        'url' => $_POST['btn_url'][$i] ?? '#',
                        'subtext' => $_POST['btn_subtext'][$i] ?? '',
                        'highlight' => isset($_POST['btn_highlight'][$i]) && $_POST['btn_highlight'][$i] == '1'
                    ];
                }
            }
            $siteConfig['buttons'] = $buttons;
        }

        // Socials Saving Array
        if(isset($_POST['soc_icon']) && is_array($_POST['soc_icon'])) {
            $socials = [];
            foreach($_POST['soc_icon'] as $i => $icon) {
                if(!empty(trim($icon)) && !empty(trim($_POST['soc_url'][$i]))) {
                    $socials[] = [
                        'icon' => trim($icon),
                        'url' => trim($_POST['soc_url'][$i])
                    ];
                }
            }
            $siteConfig['socials'] = $socials;
        }
        
        file_put_contents($configFile, json_encode($siteConfig, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        
        if (!empty($_POST['new_password'])) {
            $adminConfig['password'] = hash('sha256', $_POST['new_password']);
            file_put_contents($adminFile, json_encode($adminConfig));
        }
        $successMsg = "Sistem ayarları ve varsa yeni dosyalar (upload) başarıyla güncellendi.";
        
    } elseif ($_POST['action'] === 'apply_theme' && isset($_SESSION['admin_logged'])) {
         $tKey = $_POST['theme_key'];
         if(isset($themes[$tKey])) {
             $siteConfig['theme']['primary_color'] = $themes[$tKey]['primary_color'];
             $siteConfig['theme']['secondary_color'] = $themes[$tKey]['secondary_color'];
             $siteConfig['theme']['banner_url'] = $themes[$tKey]['banner_url'];
             $siteConfig['theme']['background_url'] = $themes[$tKey]['background_url'];
             file_put_contents($configFile, json_encode($siteConfig, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
             $successMsg = $themes[$tKey]['name'] . " teması başarıyla uygulandı.";
         }
    }
}
$isLogged = isset($_SESSION['admin_logged']);
$currentTab = $_GET['tab'] ?? 'general';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uçanbayi Admin | Sistem Yönetimi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body <?php if(!$isLogged) echo 'class="auth-body"'; ?>>

<?php if (!$isLogged): ?>
<!-- PREMIUM MINIMALIST LOGIN -->
<div class="auth-orb"></div>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-wrapper">
                <img src="https://www.ucanbayi.com.tr/ucanbayi.png" alt="Ucanbayi Logo" style="width: 32px; filter: drop-shadow(0 0 10px rgba(255,255,255,0.2));">
            </div>
            <h2>Uçanbayi Altyapısı</h2>
            <p>Sisteme erişmek için kimliğinizi doğrulayın.</p>
        </div>
        
        <?php if(isset($errorMsg)): ?>
            <div class="auth-alert error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?php echo htmlspecialchars($errorMsg); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <input type="hidden" name="action" value="login">
            <div class="auth-input-group">
                <label>Güvenlik Şifresi</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="login-pwd" required placeholder="••••••••">
                    <button type="button" class="pwd-toggle" onclick="togglePwd()"><i class="fa-solid fa-eye" id="eye-icon"></i></button>
                </div>
            </div>
            <button type="submit" class="auth-submit-btn">Sisteme Giriş Yap</button>
        </form>
        <div class="auth-footer">
            <p><i class="fa-solid fa-lock"></i> Uçtan uca şifrelenmiş bağlantı</p>
        </div>
    </div>
</div>

<script>
    function togglePwd() {
        const input = document.getElementById('login-pwd');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

<?php else: ?>

<!-- İKON KÜTÜPHANESİ (DATALIST) YÜZLERCE HAZIR İKON -->
<datalist id="icon-list">
    <option value="fa-brands fa-discord">Discord</option>
    <option value="fa-brands fa-instagram">Instagram</option>
    <option value="fa-brands fa-tiktok">TikTok</option>
    <option value="fa-brands fa-youtube">YouTube</option>
    <option value="fa-brands fa-twitter">X (Twitter)</option>
    <option value="fa-brands fa-twitch">Twitch</option>
    <option value="fa-brands fa-spotify">Spotify</option>
    <option value="fa-brands fa-steam">Steam</option>
    <option value="fa-brands fa-facebook">Facebook</option>
    <option value="fa-brands fa-whatsapp">WhatsApp</option>
    <option value="fa-brands fa-telegram">Telegram</option>
    <option value="fa-brands fa-reddit">Reddit</option>
    <option value="fa-brands fa-github">GitHub</option>
    
    <option value="fa-solid fa-store">Mağaza (Market)</option>
    <option value="fa-solid fa-cart-shopping">Alışveriş Sepeti</option>
    <option value="fa-solid fa-headset">Kulaklık (Destek)</option>
    <option value="fa-solid fa-crown">Taç (Premium/VIP)</option>
    <option value="fa-solid fa-star">Yıldız</option>
    <option value="fa-solid fa-fire">Ateş (Trend)</option>
    <option value="fa-solid fa-globe">Dünya (Web)</option>
    <option value="fa-solid fa-link">Bağlantı (Link)</option>
    <option value="fa-solid fa-bag-shopping">Çanta (Ürün)</option>
    <option value="fa-solid fa-shield-halved">Kalkan (Güvenlik)</option>
</datalist>

<div class="saas-dashboard">
    <aside class="sidebar">
        <div class="brand">
            <img src="https://www.ucanbayi.com.tr/ucanbayi.png" style="width:24px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.5));"> UÇANBAYİ
        </div>
        <nav class="sidebar-nav">
            <a href="?tab=general" class="<?php echo $currentTab === 'general' ? 'active' : ''; ?>">
                <i class="fa-solid fa-sliders"></i> Temel Ayarlar
            </a>
            <a href="?tab=appearance" class="<?php echo $currentTab === 'appearance' ? 'active' : ''; ?>">
                <i class="fa-solid fa-brush"></i> Görünüm & Yükleme
            </a>
            <a href="?tab=links" class="<?php echo $currentTab === 'links' ? 'active' : ''; ?>">
                <i class="fa-solid fa-link"></i> Etkileşimler (Link) <span class="badge">PRO</span>
            </a>
            <a href="?tab=themes" class="<?php echo $currentTab === 'themes' ? 'active' : ''; ?>">
                <i class="fa-solid fa-palette"></i> Tema Galerisi
            </a>
        </nav>
        <div class="sidebar-bottom">
            <a href="../" target="_blank" class="nav-item"><i class="fa-solid fa-arrow-up-right-from-square"></i> Portalı Görüntüle</a>
            <a href="?logout=true" class="nav-item danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> Çıkış Yap</a>
        </div>
    </aside>

    <main class="content-area">
        <header class="top-nav">
            <h1><?php 
                if($currentTab === 'themes') echo 'Tema Galerisi';
                elseif($currentTab === 'appearance') echo 'Medya Kaynakları ve Dosya Yükleme Merkezi';
                elseif($currentTab === 'links') echo 'Form ve Buton Yönetimi (Canlı Önizleme Aktif)';
                else echo 'Temel Sistem Ayarları';
            ?></h1>
        </header>

        <div class="content-wrapper">
            <?php if(isset($successMsg)): ?>
                <div class="alert success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($successMsg); ?></div>
            <?php endif; ?>

            <?php if($currentTab === 'themes'): ?>
                <div class="theme-grid">
                    <?php foreach($themes as $key => $t): ?>
                    <div class="theme-card">
                        <div class="theme-preview" style="background-image: url('<?php echo htmlspecialchars($t['preview']); ?>')">
                            <div class="color-palette">
                                <span class="dot" style="background: <?php echo htmlspecialchars($t['primary_color']); ?>"></span>
                                <span class="dot" style="background: <?php echo htmlspecialchars($t['secondary_color']); ?>"></span>
                            </div>
                        </div>
                        <div class="theme-info">
                            <h3><?php echo htmlspecialchars($t['name']); ?></h3>
                            <p><?php echo htmlspecialchars($t['desc']); ?></p>
                            <form method="POST" class="theme-apply-form">
                                <input type="hidden" name="action" value="apply_theme">
                                <input type="hidden" name="theme_key" value="<?php echo htmlspecialchars($key); ?>">
                                <button type="submit" class="saas-btn outline-btn">Bu Temayı Uygula</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <!-- ENCTYPE MULTIPART FOR IMAGE UPLOADS -->
                <form method="POST" class="settings-form" id="mainForm" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save">
                    
                    <?php if($currentTab === 'general'): ?>
                    <div class="form-section">
                        <h3>Topluluk Bilgileri</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Discord Sunucu ID <span class="req">*</span></label>
                                <input type="text" name="server_id" value="<?php echo htmlspecialchars($siteConfig['server']['id']); ?>" required>
                                <span class="help-text">Canlı Oyuncu Sayısı Widget'ı için zorunludur.</span>
                            </div>
                            <div class="form-group">
                                <label>Vitrin Başlığı <span class="req">*</span></label>
                                <input type="text" name="server_name" value="<?php echo htmlspecialchars($siteConfig['server']['name']); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Açıklama (Description)</label>
                                <textarea name="server_desc" rows="3"><?php echo htmlspecialchars($siteConfig['server']['description']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Sistem Güvenlik Şifresi</h3>
                        <div class="form-group">
                            <label>Yeni Admin Paneli Giriş Şifresi</label>
                            <input type="password" name="new_password" placeholder="İsterseniz bu alanı doldurarak kendi kalıcı gizli şifrenizi belirleyin...">
                            <span class="help-text">Eğer şifrenizi unutsanız, dosyalar içinden panel/admin.json silmeniz gerekir.</span>
                        </div>
                    </div>

                    <?php elseif($currentTab === 'appearance'): ?>
                    <div class="info-alert" style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3); color: #34d399;">
                       <i class="fa-solid fa-cloud-arrow-up"></i> 
                       <span><b>Otonom Resim Yükleyici:</b> Bilgisayarınızdan <b>png, jpg, gif, webp</b> yükleyebilirsiniz. Dosya seçerseniz siteniz sınırsız süreyle sizin dosyanızı kullanır, link kopması yaşamazsınız.</span>
                    </div>

                    <div class="form-section">
                        <h3>Renk Paleti Seçimleri</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Birincil Renk (Primary)</label>
                                <input type="color" name="primary_color" value="<?php echo htmlspecialchars($siteConfig['theme']['primary_color']); ?>" class="color-picker">
                            </div>
                            <div class="form-group">
                                <label>İkincil Renk (Secondary)</label>
                                <input type="color" name="secondary_color" value="<?php echo htmlspecialchars($siteConfig['theme']['secondary_color']); ?>" class="color-picker">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-header-flex">
                            <h3>Avatar / Profil Logosu (Meyda)</h3>
                        </div>
                        <div class="form-grid">
                            <div class="form-group file-group">
                                <label><i class="fa-solid fa-file-image"></i> Bilgisayardan Logo Yükle</label>
                                <input type="file" name="logo_upload" accept="image/*" class="file-input">
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-link"></i> VEYA Dışarıdan Link Ekle (URL)</label>
                                <input type="text" name="logo_url" value="<?php echo htmlspecialchars($siteConfig['theme']['logo_url']); ?>" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-header-flex">
                            <h3>Yatay Afiş (Banner)</h3>
                        </div>
                        <div class="form-grid">
                            <div class="form-group file-group">
                                <label><i class="fa-solid fa-file-image"></i> Bilgisayardan Banner Yükle (.gif destekli)</label>
                                <input type="file" name="banner_upload" accept="image/*" class="file-input">
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-link"></i> VEYA Dışarıdan Link Ekle (URL)</label>
                                <input type="text" name="banner_url" value="<?php echo htmlspecialchars($siteConfig['theme']['banner_url']); ?>" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-header-flex">
                            <h3>Ana Arka Plan 4K (Wallpaper/Sıvı Efekti vs.)</h3>
                        </div>
                        <div class="form-grid">
                            <div class="form-group file-group">
                                <label><i class="fa-solid fa-file-image"></i> Bilgisayardan Arka Plan Yükle</label>
                                <input type="file" name="bg_upload" accept="image/*" class="file-input">
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-link"></i> VEYA Dışarıdan Link Ekle (URL)</label>
                                <input type="text" name="bg_url" value="<?php echo htmlspecialchars($siteConfig['theme']['background_url']); ?>" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <?php elseif($currentTab === 'links'): ?>
                    
                    <div class="info-alert" style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3); color: #34d399;">
                       <i class="fa-solid fa-wand-magic-sparkles"></i> 
                       <span><b>Canlı Önizleme Aktif:</b> İkon Sınıfı kısmına ikonun adını (örn: fa-brands fa-discord) yazdığınız an sol kutucukta tasarımını anında görsel olarak görebilirsiniz! Açılır menüden otomatik seçebilirsiniz.</span>
                    </div>

                    <div class="form-section">
                        <div class="section-header-flex">
                            <h3>Ana Kart Butonları (Merkezi Bağlantılar)</h3>
                            <button type="button" class="saas-btn outline-btn sm-btn add-new-btn" onclick="addButton()">+ Yeni Kutu Ekle</button>
                        </div>
                        <div id="buttons-container">
                            <?php foreach($siteConfig['buttons'] as $btn): ?>
                            <div class="array-item-card">
                                <div class="item-header">
                                    <span class="drag-handle"><i class="fa-solid fa-cube"></i> Bağlantı Kartı</span>
                                    <button type="button" class="remove-btn" onclick="this.parentElement.parentElement.remove()"><i class="fa-solid fa-trash"></i> Sil</button>
                                </div>
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label>Buton Başlığı</label>
                                        <input type="text" name="btn_title[]" value="<?php echo htmlspecialchars($btn['title']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Hedef Yönlendirme Linki (URL)</label>
                                        <input type="text" name="btn_url[]" value="<?php echo htmlspecialchars($btn['url']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>İkon (Canlı Önizlemeli)</label>
                                        <div class="live-icon-group">
                                            <div class="icon-preview-box"><i class="<?php echo htmlspecialchars($btn['icon']); ?>"></i></div>
                                            <input type="text" name="btn_icon[]" value="<?php echo htmlspecialchars($btn['icon']); ?>" list="icon-list" autocomplete="off" oninput="this.previousElementSibling.firstChild.className = this.value || 'fa-solid fa-link'">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Alt Açıklama (Subtext)</label>
                                        <input type="text" name="btn_subtext[]" value="<?php echo htmlspecialchars($btn['subtext'] ?? ''); ?>">
                                    </div>
                                    <div class="form-group full-width checkbox-group">
                                        <label><input type="checkbox" name="btn_highlight[]" value="1" <?php if(isset($btn['highlight']) && $btn['highlight']) echo 'checked'; ?>> Bu butonu vurgulu (ana marka renginde yoğun) yap.</label>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-header-flex">
                            <h3>Sosyal Medya Logoları</h3>
                            <button type="button" class="saas-btn outline-btn sm-btn add-new-btn" onclick="addSocial()">+ Yeni İkon Ekle</button>
                        </div>
                        <div id="socials-container">
                            <?php foreach($siteConfig['socials'] as $soc): ?>
                            <div class="array-item-card soc-card">
                                <div class="form-grid" style="grid-template-columns: 1fr 2fr auto;">
                                    <div class="form-group">
                                        <label>Sosyal İkon (Önizleme)</label>
                                        <div class="live-icon-group">
                                            <div class="icon-preview-box"><i class="<?php echo htmlspecialchars($soc['icon']); ?>"></i></div>
                                            <input type="text" name="soc_icon[]" value="<?php echo htmlspecialchars($soc['icon']); ?>" list="icon-list" autocomplete="off" oninput="this.previousElementSibling.firstChild.className = this.value || 'fa-solid fa-link'">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Link (URL)</label>
                                        <input type="text" name="soc_url[]" value="<?php echo htmlspecialchars($soc['url']); ?>">
                                    </div>
                                    <button type="button" class="remove-btn solo-remove" onclick="this.parentElement.parentElement.remove()"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <script>
                    function addButton() {
                        const html = `
                        <div class="array-item-card new-item-anim">
                            <div class="item-header">
                                <span class="drag-handle"><i class="fa-solid fa-cube"></i> Yeni Kart</span>
                                <button type="button" class="remove-btn" onclick="this.parentElement.parentElement.remove()"><i class="fa-solid fa-trash"></i> Sil</button>
                            </div>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Buton Başlığı</label>
                                    <input type="text" name="btn_title[]" value="" required>
                                </div>
                                <div class="form-group">
                                    <label>Hedef Yönlendirme Linki (URL)</label>
                                    <input type="text" name="btn_url[]" value="" required>
                                </div>
                                <div class="form-group">
                                    <label>İkon (Canlı Önizlemeli)</label>
                                    <div class="live-icon-group">
                                        <div class="icon-preview-box"><i class="fa-solid fa-link"></i></div>
                                        <input type="text" name="btn_icon[]" value="fa-solid fa-link" list="icon-list" autocomplete="off" oninput="this.previousElementSibling.firstChild.className = this.value || 'fa-solid fa-link'">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Alt Açıklama (Subtext)</label>
                                    <input type="text" name="btn_subtext[]" value="">
                                </div>
                                <div class="form-group full-width checkbox-group">
                                    <label><input type="checkbox" name="btn_highlight[]" value="1"> Bu butonu vurgulu yap.</label>
                                </div>
                            </div>
                        </div>`;
                        document.getElementById('buttons-container').insertAdjacentHTML('beforeend', html);
                    }
                    function addSocial() {
                        const html = `
                        <div class="array-item-card soc-card new-item-anim">
                            <div class="form-grid" style="grid-template-columns: 1fr 2fr auto;">
                                <div class="form-group">
                                    <label>Sosyal İkon (Önizleme)</label>
                                    <div class="live-icon-group">
                                        <div class="icon-preview-box"><i class="fa-solid fa-link"></i></div>
                                        <input type="text" name="soc_icon[]" value="fa-solid fa-link" list="icon-list" autocomplete="off" oninput="this.previousElementSibling.firstChild.className = this.value || 'fa-solid fa-link'">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Link (URL)</label>
                                    <input type="text" name="soc_url[]" value="" placeholder="https://...">
                                </div>
                                <button type="button" class="remove-btn solo-remove" onclick="this.parentElement.parentElement.remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>`;
                        document.getElementById('socials-container').insertAdjacentHTML('beforeend', html);
                    }
                    </script>

                    <?php endif; ?>

                    <?php if($currentTab !== 'themes'): ?>
                    <div class="form-actions sticky-footer">
                        <button type="submit" class="saas-btn primary-btn pulse-glow"><i class="fa-solid fa-server"></i> Sistemi Kaydet & Uygula</button>
                    </div>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <!-- SAĞ REKLAM SÜTUNU / UÇANBAYİ AJANSI -->
    <aside class="right-ad-panel">
        <div class="ad-card-wrapper">
            <div class="ad-badge"><i class="fa-solid fa-bolt"></i> SPONSOR</div>
            <div class="ad-content">
                <h3>UÇANBAYİ BİLİŞİM</h3>
                <p>Bu premium altyapı kodlaması, Türkiye'nin lider geliştirici ajansı tarafından sizin için <strong style="color:var(--brand-accent)">tamamen ücretsiz</strong> üretildi ve açık kaynak hale getirildi.</p>
                <a href="https://discord.gg/J8eGqqty" target="_blank" class="saas-btn outline-btn ad-btn"><i class="fa-brands fa-discord"></i> Hemen Aramıza Katıl</a>
            </div>
            
            <div class="widget-live">
                <span class="live-dot"></span> Discord Canlı İstatistikler
            </div>
            <!-- Müşterinin (Senin) Sunucu ID'si olan 1330502381032702074 üzerinden Embed çekiyoruz -->
            <iframe src="https://discord.com/widget?id=1330502381032702074&theme=dark" width="100%" height="400" allowtransparency="true" frameborder="0" sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts"></iframe>
        </div>
    </aside>

</div>
<?php endif; ?>
</body>
</html>
