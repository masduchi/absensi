<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner QR Code Absensi</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
    var BASE_URL = "<?php
        if (function_exists('base_url')) {
            echo rtrim(base_url(), '/').'/';
        } else {
            $scriptName = $_SERVER['SCRIPT_NAME'];
            $base = str_replace('index.php', '', $scriptName);
            echo $base;
        }
    ?>";
    </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 8px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .scanner-section {
            padding: 30px 20px;
        }
        
        .scanner-container {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px dashed #dee2e6;
            text-align: center;
        }
        
        #qr-reader {
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .scanner-placeholder {
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .scanner-placeholder svg {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .controls {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #e9ecef;
            color: #495057;
        }
        
        .btn-secondary:hover {
            background: #dee2e6;
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .result-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            display: none;
        }
        
        .result-section.show {
            display: block;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .result-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .result-header svg {
            width: 24px;
            height: 24px;
            margin-right: 10px;
            color: #28a745;
        }
        
        .result-content {
            background: white;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #28a745;
        }
        
        .result-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .result-value {
            font-size: 16px;
            font-weight: 600;
            color: #212529;
            word-break: break-all;
        }
        
        .timestamp {
            font-size: 12px;
            color: #6c757d;
            margin-top: 10px;
        }
        
        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .status-scanning {
            background: #ffc107;
            animation: pulse 2s infinite;
        }
        
        .status-success {
            background: #28a745;
        }
        
        .status-error {
            background: #dc3545;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
            border-left: 4px solid #dc3545;
            display: none;
        }
        
        .camera-select {
            margin-bottom: 15px;
        }
        
        .camera-select select {
            width: 100%;
            padding: 10px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }
        
        @media (max-width: 480px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .header {
                padding: 20px 15px;
            }
            
            .scanner-section {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Scanner Absensi</h1>
            <p>Arahkan kamera ke QR code untuk melakukan absensi</p>
        </div>
        
        <div class="scanner-section">
            <div class="camera-select">
                <select id="camera-select">
                    <option value="">Pilih Kamera...</option>
                </select>
            </div>
            
            <div class="scanner-container">
                <div id="qr-reader"></div>
                <div class="scanner-placeholder" id="scanner-placeholder">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9.5 6.5v3h-3v-3h3M11 5H5v6h6V5zm-1.5 9.5v3h-3v-3h3M11 13H5v6h6v-6zm6.5-6.5v3h-3v-3h3M19 5h-6v6h6V5zm-6.5 9.5v3h-3v-3h3M13 13h6v6h-6v-6zm-2-8V3H9v2H7V3H5v2H3v2h2v2h2V7h2V5zm0 8v-2H9v2H7v-2H5v2H3v2h2v2h2v-2h2v-2zm8-8V3h-2v2h-2V3h-2v2h-2v2h2v2h2V7h2V5z"/>
                    </svg>
                    <p>Klik "Mulai Scanner" untuk memulai</p>
                </div>
            </div>
            
            <div class="controls">
                <button class="btn btn-primary" id="start-btn">
                    <span class="status-indicator status-scanning" id="status-indicator" style="display: none;"></span>
                    Mulai Scanner
                </button>
                <button class="btn btn-secondary" id="stop-btn" disabled>Berhenti</button>
            </div>
            
            <div class="error-message" id="error-message"></div>
            
            <div class="result-section" id="result-section">
                <div class="result-header">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <h3>QR Code Berhasil Dibaca</h3>
                </div>
                <div class="result-content">
                    <div class="result-label">Data QR Code:</div>
                    <div class="result-value" id="qr-result"></div>
                    <div class="timestamp" id="scan-timestamp"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let html5QrcodeScanner = null;
        let isScanning = false;
        
        const startBtn = document.getElementById('start-btn');
        const stopBtn = document.getElementById('stop-btn');
        const resultSection = document.getElementById('result-section');
        const qrResult = document.getElementById('qr-result');
        const scanTimestamp = document.getElementById('scan-timestamp');
        const errorMessage = document.getElementById('error-message');
        const statusIndicator = document.getElementById('status-indicator');
        const scannerPlaceholder = document.getElementById('scanner-placeholder');
        const cameraSelect = document.getElementById('camera-select');
        
        // Load available cameras
        async function loadCameras() {
            try {
                const devices = await Html5Qrcode.getCameras();
                cameraSelect.innerHTML = '<option value="">Pilih Kamera...</option>';
                
                devices.forEach((device, index) => {
                    const option = document.createElement('option');
                    option.value = device.id;
                    option.textContent = device.label || `Kamera ${index + 1}`;
                    cameraSelect.appendChild(option);
                });
                
                // Auto select first camera if available
                if (devices.length > 0) {
                    cameraSelect.value = devices[0].id;
                }
            } catch (err) {
                console.error('Error loading cameras:', err);
                showError('Tidak dapat mengakses kamera. Pastikan browser memiliki izin kamera.');
            }
        }
        
        let hasScanned = false;
        function onScanSuccess(decodedText, decodedResult) {
            if (hasScanned) return;
            hasScanned = true;
            // Ambil NISN dari hasil QR (format: NISN:xxxx...)
            let nisn = '';
            let match = decodedText.match(/NISN:\s*(\d+)/i);
            if (match) {
                nisn = match[1];
            } else {
                showError('QR code tidak valid! Pastikan scan dari halaman generate QR.');
                stopScanner();
                setTimeout(() => { startScanner(); }, 2000);
                return;
            }
            // Kirim langsung ke endpoint controller qr/scan_absen
            fetch(BASE_URL + 'index.php?url=qr/scan_absen', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'nisn=' + encodeURIComponent(nisn)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') {
                    qrResult.textContent = `NISN: ${nisn}\nNama: ${data.nama}\nStatus: ${data.event}`;
                    scanTimestamp.textContent = `Dipindai pada: ${new Date().toLocaleString('id-ID')}`;
                    resultSection.classList.add('show');
                    statusIndicator.className = 'status-indicator status-success';
                } else {
                    qrResult.textContent = '';
                    scanTimestamp.textContent = '';
                    resultSection.classList.remove('show');
                    showError(data.msg || 'Absensi gagal.');
                }
                setTimeout(() => {
                    stopScanner();
                    setTimeout(() => { startScanner(); }, 1500); // auto mulai ulang
                }, 1500);
            })
            .catch(() => {
                showError('Gagal menghubungi server absensi.');
                stopScanner();
                setTimeout(() => { startScanner(); }, 2000);
            });
            errorMessage.style.display = 'none';
            console.log('QR Code scanned:', decodedText);
        }
        
        function onScanFailure(error) {
            // Handle scan failure silently - this is normal during scanning
            console.log('Scan attempt:', error);
        }
        
        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            statusIndicator.className = 'status-indicator status-error';
        }
        
        function startScanner() {
            hasScanned = false;
            const selectedCamera = cameraSelect.value;
            if (!selectedCamera) {
                showError('Silakan pilih kamera terlebih dahulu.');
                return;
            }
            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };
            html5QrcodeScanner = new Html5Qrcode("qr-reader");
            html5QrcodeScanner.start(
                selectedCamera,
                config,
                onScanSuccess,
                onScanFailure
            ).then(() => {
                isScanning = true;
                startBtn.disabled = true;
                stopBtn.disabled = false;
                startBtn.innerHTML = '<span class="status-indicator status-scanning"></span>Sedang Memindai...';
                statusIndicator.style.display = 'inline-block';
                statusIndicator.className = 'status-indicator status-scanning';
                scannerPlaceholder.style.display = 'none';
                errorMessage.style.display = 'none';
                cameraSelect.disabled = true;
            }).catch(err => {
                console.error('Error starting scanner:', err);
                showError('Gagal memulai scanner. Pastikan kamera dapat diakses dan tidak digunakan aplikasi lain.');
            });
        }
        
        function stopScanner() {
            if (html5QrcodeScanner && isScanning) {
                html5QrcodeScanner.stop().then(() => {
                    isScanning = false;
                    startBtn.disabled = false;
                    stopBtn.disabled = true;
                    startBtn.innerHTML = 'Mulai Scanner';
                    statusIndicator.style.display = 'none';
                    scannerPlaceholder.style.display = 'block';
                    cameraSelect.disabled = false;
                }).catch(err => {
                    console.error('Error stopping scanner:', err);
                });
            }
        }
        
        // Event listeners
        startBtn.addEventListener('click', startScanner);
        stopBtn.addEventListener('click', stopScanner);

        // Load cameras and auto start scanner on page load
        window.addEventListener('load', async () => {
            await loadCameras();
            // Otomatis pilih kamera pertama jika ada
            if (cameraSelect.options.length > 1) {
                cameraSelect.selectedIndex = 1;
                setTimeout(() => { startScanner(); }, 500); // beri jeda agar kamera siap
            }
        });

        // Handle page visibility change
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && isScanning) {
                stopScanner();
            }
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9782e90d427cc4af',t:'MTc1NjcxMDIzMy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
