<?php
function minify_html($buffer) {
    // Tüm yorum satırlarını (HTML yorumları) siler
    $buffer = preg_replace('/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s', '', $buffer);
    // Gereksiz boşlukları, tabları ve yeni satırları temizleyip her şeyi tek satır yapar.
    $buffer = str_replace(array("\r\n", "\r", "\n", "\t"), ' ', $buffer);
    while (strpos($buffer, '  ') !== false) {
        $buffer = str_replace('  ', ' ', $buffer);
    }
    
    $ascii = "<!--\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⣶⡄\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⡿⣿⡃\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⢿⣻⠇⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⣿⣿⠋⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣤⣶⣳⡽⠇⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠏⢻⣿⡇⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡰⠃⡴⠋⠉⠁⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠞⢠⡞⠁⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡰⢃⣴⠏⠁⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠎⣠⣾⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡔⢃⣴⠏⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡠⠊⣰⠟⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠞⣠⡾⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠞⣡⡾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠞⣡⡾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⠀⠀⣠⠞⣡⡾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⠀⠀⠀⡠⢊⣠⠞⠉⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠀⠀⢀⡴⣊⡴⠛⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n⠠⠶⠥⠾⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀\n        ─── ucanbayi───\n-->\n";
    
    return $ascii . trim($buffer);
}
ob_start("minify_html");
error_reporting(0);

class DiscordPortal {
    private $config;
    private $widgetData = [];
    private $cacheFile = 'cache/widget.json';
    private $cacheTime = 120;

    public function __construct($configFile = 'config.json') {
        if (!file_exists($configFile)) {
            die(json_encode(['status' => 'error', 'message' => 'Configuration is missing.']));
        }
        $this->config = json_decode(file_get_contents($configFile), true);
        $this->fetchData();
    }

    private function fetchData() {
        $serverId = $this->config['server']['id'] ?? '';
        if (!$serverId) return;

        if (file_exists($this->cacheFile) && (time() - filemtime($this->cacheFile)) < $this->cacheTime) {
            $this->widgetData = json_decode(file_get_contents($this->cacheFile), true);
        } else {
            $ch = curl_init("https://discord.com/api/guilds/{$serverId}/widget.json");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3);
            curl_setopt($ch, CURLOPT_USERAGENT, 'NexusPortal/2.0');
            $res = curl_exec($ch);
            curl_close($ch);
            if ($res) {
                $data = json_decode($res, true);
                if (isset($data['id'])) {
                    $this->widgetData = $data;
                    file_put_contents($this->cacheFile, $res);
                }
            }
        }
    }

    public function getConfig($key) {
        return $this->config[$key] ?? [];
    }

    public function getOnlineCount() {
        return $this->widgetData['presence_count'] ?? 0;
    }
}

$portal = new DiscordPortal('config.json');
$server = $portal->getConfig('server');
$theme = $portal->getConfig('theme');
$buttons = $portal->getConfig('buttons');
$socials = $portal->getConfig('socials');
$onlineCount = $portal->getOnlineCount();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?php echo htmlspecialchars($server['name']); ?> | Uçanbayi Premium Portal</title>
    
    <!-- KURUMSAL SEO ALTYAPISI (Basic SEO) -->
    <meta name="description" content="<?php echo htmlspecialchars($server['description']); ?>">
    <meta name="author" content="Uçanbayi Bilişim">
    <meta name="keywords" content="<?php echo htmlspecialchars(strtolower($server['name'])); ?>, discord, portal, sunucu, uçanbayi, premium, etkileşim, topluluk">
    <meta name="robots" content="index, follow">
    <meta name="language" content="Turkish">
    <meta name="revisit-after" content="1 days">
    <meta name="theme-color" content="<?php echo htmlspecialchars($theme['primary_color']); ?>">
    
    <!-- OPEN GRAPH (Discord, WhatsApp Yansımaları) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($server['name']); ?> | Kurumsal Topluluk">
    <meta property="og:description" content="<?php echo htmlspecialchars($server['description']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($theme['logo_url']); ?>">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:site_name" content="Uçanbayi Yazılım Altyapısı">
    
    <!-- TWITTER CARDS -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($server['name']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($server['description']); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($theme['logo_url']); ?>">

    <!-- CANONICAL & FAVICON -->
    <link rel="canonical" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/'; ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($theme['logo_url']); ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
    :root {
        --primary: <?php echo htmlspecialchars($theme['primary_color']); ?>;
        --secondary: <?php echo htmlspecialchars($theme['secondary_color']); ?>;
        --bg-img: url('<?php echo htmlspecialchars($theme['background_url']); ?>');
        --banner-img: url('<?php echo htmlspecialchars($theme['banner_url']); ?>');
    }
    </style>
</head>
<body>

<div class="video-bg"></div>
<div class="noise-overlay"></div>

<div class="container fade-in">
    <div class="glass-card" data-tilt>
        <!-- Dynamic Gradient Glow Behind Card -->
        <div class="card-glow-back"></div>

        <!-- Banner Section (Discord Style) -->
        <div class="card-banner">
            <div class="banner-overlay"></div>
        </div>

        <div class="card-main">
            <!-- Avatar Section Overlapping Banner -->
            <div class="avatar-wrapper">
                <div class="avatar-ring-outer"></div>
                <img src="<?php echo htmlspecialchars($theme['logo_url']); ?>" class="card-avatar" alt="Logo">
                <div class="status-indicator"></div>
            </div>
            
            <!-- Badges -->
            <div class="badges-container">
                <div class="badge-item" title="Premium Topluluk"><i class="fa-solid fa-crown"></i></div>
                <div class="badge-item" title="Onaylanmış"><i class="fa-solid fa-check-double"></i></div>
                <div class="badge-item" title="Aktif Sunucu"><i class="fa-brands fa-discord"></i></div>
            </div>

            <h1 class="card-title"><?php echo htmlspecialchars($server['name']); ?></h1>
            <p class="card-desc"><?php echo htmlspecialchars($server['description']); ?></p>
            
            <div class="online-pill">
                <div class="pulse-ring"></div>
                <span class="pill-text"><?php echo number_format($onlineCount); ?> AKTİF ÜYE</span>
            </div>
            
            <hr class="divider">

            <div class="action-buttons">
                <?php foreach ($buttons as $btn): ?>
                <a href="<?php echo htmlspecialchars($btn['url']); ?>" target="_blank" class="cyber-btn <?php echo $btn['highlight'] ? 'highlight' : ''; ?>">
                    <div class="btn-icon-wrapper">
                        <i class="<?php echo htmlspecialchars($btn['icon']); ?>"></i>
                    </div>
                    <div class="btn-content">
                        <span class="btn-title"><?php echo htmlspecialchars($btn['title']); ?></span>
                        <span class="btn-subtext"><?php echo htmlspecialchars($btn['subtext'] ?? ''); ?></span>
                    </div>
                    <i class="fa-solid fa-chevron-right btn-arrow"></i>
                    <div class="btn-glare"></div>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="social-tray">
                <?php foreach ($socials as $social): ?>
                <a href="<?php echo htmlspecialchars($social['url']); ?>" target="_blank" class="social-icon">
                    <i class="<?php echo htmlspecialchars($social['icon']); ?>"></i>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>
</html>
