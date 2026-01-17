<?php
// Konfigurasi keamanan
$allowedFiles = [
    'dokumen1.php' => 'Dokumen Pertama',
    'dokumen2.php' => 'Dokumen Kedua',
    'artikel1.php' => 'Artikel Satu',
    'artikel2.php' => 'Artikel Dua',
    'halaman1.php' => 'Halaman Utama'
];

$baseDir = 'files/';
$error = '';
$success = '';
$fileContent = '';

if (isset($_GET['file'])) {
    $requestedFile = $_GET['file'];
    
    // Validasi 1: File harus ada dalam daftar yang diizinkan
    if (!array_key_exists($requestedFile, $allowedFiles)) {
        $error = "File tidak ditemukan atau tidak diizinkan untuk diakses.";
    } 
    // Validasi 2: Cegah path traversal (../, ..\, dll)
    elseif (strpos($requestedFile, '..') !== false || 
            strpos($requestedFile, './') !== false ||
            strpos($requestedFile, '\\') !== false) {
        $error = "Akses ditolak! Path tidak valid.";
    }
    // Validasi 3: File harus benar-benar ada di direktori
    elseif (!file_exists($baseDir . $requestedFile)) {
        $error = "File tidak ditemukan di server.";
    }
    // Jika semua validasi lolos, baca file
    else {
        $success = "File berhasil dimuat: " . htmlspecialchars($allowedFiles[$requestedFile]);
        ob_start();
        include($baseDir . $requestedFile);
        $fileContent = ob_get_clean();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Viewer - Secure System</title>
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
            max-width: 900px;
            margin: 0 auto;
        }

        .viewer-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 40px;
            margin-bottom: 30px;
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

        .file-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .file-item {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            display: block;
        }

        .file-item:hover {
            background: #ffffff;
            border-color: #1e3c72;
            box-shadow: 0 4px 15px rgba(30, 60, 114, 0.2);
            transform: translateY(-3px);
        }

        .file-item.active {
            background: #1e3c72;
            border-color: #1e3c72;
            color: white;
        }

        .file-icon {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .file-name {
            font-size: 15px;
            font-weight: 600;
        }

        .content-box {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 30px;
            min-height: 200px;
        }

        .content-header {
            color: #1e3c72;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }

        .content-body {
            color: #333;
            font-size: 15px;
            line-height: 1.8;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        .empty-state p {
            font-size: 16px;
            font-style: italic;
        }

        .security-info {
            background: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 15px 20px;
            border-radius: 8px;
            margin-top: 30px;
            font-size: 14px;
            color: #856404;
        }

        .security-info strong {
            color: #1e3c72;
            display: block;
            margin-bottom: 8px;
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

            .file-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="viewer-card">
            <div class="header">
                <div class="header-icon">📁</div>
                <h1>File Viewer System</h1>
                <p>Sistem penampil file yang aman dan terkontrol</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✓ <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="content-header">Pilih File untuk Ditampilkan</div>
            
            <div class="file-list">
                <?php foreach ($allowedFiles as $filename => $displayName): ?>
                    <a 
                        href="?file=<?php echo urlencode($filename); ?>" 
                        class="file-item <?php echo (isset($_GET['file']) && $_GET['file'] === $filename) ? 'active' : ''; ?>"
                    >
                        <div class="file-icon">📄</div>
                        <div class="file-name"><?php echo htmlspecialchars($displayName); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($fileContent): ?>
                <div class="content-box">
                    <div class="content-header">Isi File</div>
                    <div class="content-body">
                        <?php echo $fileContent; ?>
                    </div>
                </div>
            <?php elseif (!$error && !isset($_GET['file'])): ?>
                <div class="content-box">
                    <div class="empty-state">
                        <div class="empty-state-icon">📂</div>
                        <p>Silakan pilih file dari daftar di atas untuk melihat isinya</p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="security-info">
                <strong>🔒 Fitur Keamanan Aktif:</strong>
                • Whitelist file yang diizinkan<br>
                • Validasi path traversal (mencegah ../)<br>
                • Pengecekan keberadaan file di server<br>
                • Sanitasi output dengan htmlspecialchars()
            </div>

            <div class="footer-text">
                © 2024 Secure File Viewer System. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>