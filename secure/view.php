<?php
// Daftar file yang diizinkan dengan nama tampilan
$allowed = [
    'info.txt' => 'Informasi Umum',
    'panduan.txt' => 'Panduan Pengguna',
    'kontak.txt' => 'Informasi Kontak',
    'tentang.txt' => 'Tentang Kami',
    'faq.txt' => 'FAQ'
];

$baseDir = 'files/';
$file = $_GET['file'] ?? '';
$message = '';
$messageType = '';
$fileContent = '';

if ($file !== '') {
    // Validasi whitelist
    if (array_key_exists($file, $allowed)) {
        $fullPath = $baseDir . $file;
        
        // Validasi file exists
        if (file_exists($fullPath)) {
            // Validasi masih dalam direktori yang benar (extra security)
            $realBase = realpath($baseDir);
            $realPath = realpath($fullPath);
            
            if ($realPath && strpos($realPath, $realBase) === 0) {
                $fileContent = file_get_contents($fullPath);
                $message = "File berhasil dimuat: " . htmlspecialchars($allowed[$file]);
                $messageType = 'success';
            } else {
                $message = "Akses ditolak - Path tidak valid";
                $messageType = 'error';
            }
        } else {
            $message = "File tidak ditemukan di server";
            $messageType = 'error';
        }
    } else {
        $message = "Akses ditolak - File tidak ada dalam daftar yang diizinkan";
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Viewer - Whitelist System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .viewer-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 40px;
            margin-bottom: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 3px solid #1e3c72;
        }

        .header-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .header h1 {
            color: #1e3c72;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .header p {
            color: #777;
            font-size: 15px;
            font-style: italic;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 15px;
            animation: slideDown 0.4s ease;
            border-left: 5px solid;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .section-title {
            color: #1e3c72;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e0e0e0;
        }

        .file-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .file-button {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px 15px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: #333;
        }

        .file-button:hover {
            background: #ffffff;
            border-color: #1e3c72;
            box-shadow: 0 4px 15px rgba(30, 60, 114, 0.2);
            transform: translateY(-3px);
        }

        .file-button.active {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border-color: #1e3c72;
            color: white;
        }

        .file-button-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .file-button-name {
            font-size: 14px;
            font-weight: 600;
        }

        .content-viewer {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 25px;
            min-height: 200px;
        }

        .content-text {
            color: #333;
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #999;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        .empty-text {
            font-size: 16px;
            font-style: italic;
        }

        .security-badge {
            background: #e7f3ff;
            border-left: 5px solid #1e3c72;
            padding: 15px 20px;
            border-radius: 8px;
            margin-top: 25px;
            font-size: 14px;
            color: #1e3c72;
        }

        .security-badge strong {
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .security-badge ul {
            margin-left: 20px;
            margin-top: 8px;
        }

        .security-badge li {
            margin-bottom: 5px;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e8e8e8;
            color: #999;
            font-size: 12px;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .viewer-card {
                padding: 30px 25px;
            }

            .header h1 {
                font-size: 26px;
            }

            .file-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="viewer-card">
            <div class="header">
                <div class="header-icon">📋</div>
                <h1>File Viewer</h1>
                <p>Sistem akses file dengan whitelist protection</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $messageType === 'success' ? '✓' : '⚠️'; ?> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="section-title">📁 File yang Tersedia</div>
            
            <div class="file-grid">
                <?php foreach ($allowed as $filename => $displayName): ?>
                    <a 
                        href="?file=<?php echo urlencode($filename); ?>" 
                        class="file-button <?php echo ($file === $filename && $messageType === 'success') ? 'active' : ''; ?>"
                    >
                        <div class="file-button-icon">📄</div>
                        <div class="file-button-name"><?php echo htmlspecialchars($displayName); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="section-title">📖 Isi File</div>
            
            <div class="content-viewer">
                <?php if ($fileContent): ?>
                    <div class="content-text"><?php echo htmlspecialchars($fileContent, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📂</div>
                        <div class="empty-text">Pilih file dari daftar di atas untuk melihat isinya</div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="security-badge">
                <strong>🔒 Fitur Keamanan:</strong>
                <ul>
                    <li>Whitelist validation - Hanya file terdaftar yang dapat diakses</li>
                    <li>Path traversal protection - Mencegah akses ke direktori lain</li>
                    <li>Realpath validation - Memastikan file dalam direktori yang benar</li>
                    <li>File existence check - Validasi keberadaan file</li>
                    <li>Output sanitization - XSS protection</li>
                </ul>
            </div>

            <div class="footer-text">
                © 2024 Secure File Viewer. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>