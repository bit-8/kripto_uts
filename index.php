<?php
// Aplikasi Kriptografi Multi-Fungsi
$result = '';
$error = '';
$action = $_GET['action'] ?? 'caesar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'caesar':
            $text = $_POST['text'] ?? '';
            $shift = (int)($_POST['shift'] ?? 0);
            $mode = $_POST['mode'] ?? 'encrypt';
            
            $result = '';
            foreach (str_split($text) as $char) {
                if (ctype_alpha($char)) {
                    $offset = ctype_upper($char) ? 65 : 97;
                    if ($mode === 'encrypt') {
                        $shifted = (ord($char) - $offset + $shift) % 26;
                    } else {
                        $shifted = (ord($char) - $offset - $shift) % 26;
                    }
                    if ($shifted < 0) $shifted += 26;
                    $result .= chr($shifted + $offset);
                } else {
                    $result .= $char;
                }
            }
            break;

        case 'xor':
            $text = $_POST['text'] ?? '';
            $key = $_POST['key'] ?? '';
            $mode = $_POST['mode'] ?? 'encrypt';
            
            if ($key === '') {
                $error = "Kunci (Key) tidak boleh kosong.";
                break;
            }

            if ($mode === 'encrypt') {
                $xorResult = '';
                for ($i = 0; $i < strlen($text); $i++) {
                    $xorResult .= $text[$i] ^ $key[$i % strlen($key)];
                }
                $result = bin2hex($xorResult);
            } else {
                $text = trim($text);
                if (ctype_xdigit($text) && strlen($text) % 2 === 0) {
                    $binaryText = hex2bin($text);
                    $xorResult = '';
                    for ($i = 0; $i < strlen($binaryText); $i++) {
                        $xorResult .= $binaryText[$i] ^ $key[$i % strlen($key)];
                    }
                    $result = $xorResult;
                } else {
                    $error = "Error: Input untuk dekripsi XOR harus berupa Hexadecimal yang valid (berasal dari proses enkripsi).";
                }
            }
            break;

        case 'sha256':
            $text = $_POST['text'] ?? '';
            $result = hash('sha256', $text);
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kripto Web App - Premium Tools</title>
    <!-- Modern Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.75);
            --primary: #6366f1;
            --secondary: #a855f7;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border: rgba(255, 255, 255, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top left, #1e1b4b, var(--bg-dark), #020617);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.5;
            animation: float 6s ease-in-out infinite alternate;
        }
        .orb-1 {
            width: 300px; height: 300px;
            background: var(--primary);
            top: -100px; left: -100px;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: var(--secondary);
            bottom: -150px; right: -100px;
            animation-delay: -3s;
        }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(30px) scale(1.05); }
        }

        .container {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2.5rem;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        h1 {
            font-weight: 700;
            font-size: 2.2rem;
            background: linear-gradient(to right, #818cf8, #d8b4fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        .tools-menu {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .tool-btn {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tool-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .tool-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .form-group { margin-bottom: 1.5rem; }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
        }

        input[type="text"], input[type="number"], textarea, select {
            width: 100%;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 1rem;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }
        
        input:focus, textarea:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        select option {
            background: var(--bg-dark);
            color: var(--text-main);
        }

        button[type="submit"] {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            width: 100%;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 1rem;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
        }

        .result-card, .error-card {
            margin-top: 2rem;
            padding: 1.5rem;
            border-radius: 12px;
            animation: fadeIn 0.5s ease;
        }

        .result-card {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .error-card {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .result-card h3 { color: #34d399; margin-bottom: 0.5rem; font-size: 1rem; }
        .error-card h3 { color: #f87171; margin-bottom: 0.5rem; font-size: 1rem; }

        .output-text {
            word-break: break-all;
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.05rem;
            line-height: 1.5;
            white-space: pre-wrap;
        }

        .flex-row { display: flex; gap: 1rem; }
        .flex-1 { flex: 1; }

        @media (max-width: 600px) {
            .flex-row { flex-direction: column; }
            .tools-menu { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="container">
    <header>
        <h1>Kripto Vault</h1>
        <p style="color: var(--text-muted)">Secure Cryptography Toolkit</p>
    </header>

    <div class="tools-menu">
        <a href="?action=caesar" class="tool-btn <?= $action === 'caesar' ? 'active' : '' ?>">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Caesar
        </a>
        <a href="?action=xor" class="tool-btn <?= $action === 'xor' ? 'active' : '' ?>">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            XOR Cipher
        </a>
        <a href="?action=sha256" class="tool-btn <?= $action === 'sha256' ? 'active' : '' ?>">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            SHA-256
        </a>
    </div>
    <form method="POST" action="?action=<?= htmlspecialchars($action) ?>">
        <?php if ($action === 'caesar'): ?>
            <div class="form-group">
                <label>Teks Pesan</label>
                <textarea name="text" rows="4" required placeholder="Masukkan teks rahasia di sini..."><?= htmlspecialchars($_POST['text'] ?? '') ?></textarea>
            </div>
            <div class="form-group flex-row">
                <div class="flex-1">
                    <label>Shift (Jumlah Pergeseran)</label>
                    <input type="number" name="shift" required value="<?= htmlspecialchars($_POST['shift'] ?? '3') ?>">
                </div>
                <div class="flex-1">
                    <label>Mode Operasi</label>
                    <select name="mode">
                        <option value="encrypt" <?= (($_POST['mode'] ?? '') === 'encrypt') ? 'selected' : '' ?>>Enkripsi</option>
                        <option value="decrypt" <?= (($_POST['mode'] ?? '') === 'decrypt') ? 'selected' : '' ?>>Dekripsi</option>
                    </select>
                </div>
            </div>
            
        <?php elseif ($action === 'xor'): ?>
            <div class="form-group">
                <label>Teks Pesan / Ciphertext (Gunakan Hex untuk Dekripsi)</label>
                <textarea name="text" rows="4" required placeholder="Masukkan teks atau hex string..."><?= htmlspecialchars($_POST['text'] ?? '') ?></textarea>
            </div>
            <div class="form-group flex-row">
                <div class="flex-1">
                    <label>Secret Key (String)</label>
                    <input type="text" name="key" required value="<?= htmlspecialchars($_POST['key'] ?? '') ?>" placeholder="Misal: KUNCIKU">
                </div>
                <div class="flex-1">
                    <label>Mode Operasi</label>
                    <select name="mode">
                        <option value="encrypt" <?= (($_POST['mode'] ?? '') === 'encrypt') ? 'selected' : '' ?>>Enkripsi (Teks &rarr; Hex)</option>
                        <option value="decrypt" <?= (($_POST['mode'] ?? '') === 'decrypt') ? 'selected' : '' ?>>Dekripsi (Hex &rarr; Teks)</option>
                    </select>
                </div>
            </div>

        <?php elseif ($action === 'sha256'): ?>
            <div class="form-group">
                <label>Data untuk di-Hash (SHA-256)</label>
                <textarea name="text" rows="4" required placeholder="Masukkan data yang ingin di-hash..."><?= htmlspecialchars($_POST['text'] ?? '') ?></textarea>
            </div>
        <?php endif; ?>

        <button type="submit">Jalankan Proses</button>
    </form>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php if ($error !== ''): ?>
            <div class="error-card">
                <h3><svg style="vertical-align: middle; margin-right: 5px;" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Terjadi Kesalahan:</h3>
                <div class="output-text"><?= htmlspecialchars($error) ?></div>
            </div>
        <?php elseif ($result !== ''): ?>
            <div class="result-card">
                <h3><svg style="vertical-align: middle; margin-right: 5px;" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Hasil Output:</h3>
                <div class="output-text"><?= htmlspecialchars($result) ?></div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

</div>

</body>
</html>
