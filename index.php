<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lovense Remote Control - Game Mode (Port 20010)</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        
        :root {
            --primary: #e91e63;
        }
        
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #eee;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: rgba(255,255,255,0.08);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        header {
            background: rgba(0,0,0,0.3);
            padding: 20px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(233,30,99,0.3);
        }
        
        h1 {
            margin: 0;
            font-size: 28px;
            color: #fff;
        }
        
        .main {
            padding: 30px;
        }
        
        .config {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            background: rgba(0,0,0,0.2);
            padding: 25px;
            border-radius: 16px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #ddd;
        }
        
        input, select, button {
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
        }
        
        input[type="text"], input[type="number"] {
            background: #222;
            color: #fff;
            width: 100%;
        }
        
        button {
            background: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        button:hover {
            background: #c2185b;
            transform: translateY(-2px);
        }
        
        button.secondary {
            background: #555;
        }
        
        .toys {
            margin-bottom: 30px;
        }
        
        .toy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }
        
        .toy-card {
            background: rgba(0,0,0,0.3);
            padding: 18px;
            border-radius: 14px;
            border: 2px solid transparent;
        }
        
        .toy-card.active {
            border-color: var(--primary);
        }
        
        .toy-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .toy-id {
            font-family: monospace;
            font-size: 13px;
            color: #aaa;
            background: rgba(0,0,0,0.4);
            padding: 4px 8px;
            border-radius: 6px;
            display: inline-block;
        }
        
        .control-panel {
            background: rgba(0,0,0,0.3);
            padding: 25px;
            border-radius: 16px;
        }
        
        .section {
            margin-bottom: 35px;
        }
        
        .section h2 {
            margin-top: 0;
            color: #e91e63;
            font-size: 20px;
            border-bottom: 1px solid rgba(233,30,99,0.2);
            padding-bottom: 10px;
        }
        
        .slider-container {
            margin: 20px 0;
        }
        
        input[type="range"] {
            width: 100%;
            accent-color: var(--primary);
        }
        
        .speed-value {
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            color: var(--primary);
            margin: 10px 0;
        }
        
        .pattern-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }
        
        .pattern-btn {
            padding: 16px 12px;
            text-align: center;
            font-weight: 600;
            border-radius: 12px;
            background: rgba(233,30,99,0.15);
            color: white;
            transition: all 0.2s;
        }
        
        .pattern-btn:hover {
            background: rgba(233,30,99,0.4);
            transform: scale(1.05);
        }
        
        .log {
            background: #111;
            border-radius: 10px;
            padding: 15px;
            max-height: 200px;
            overflow-y: auto;
            font-family: monospace;
            font-size: 13px;
            line-height: 1.4;
            color: #0f0;
        }
        
        .status {
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 500;
        }
        
        .success { background: rgba(76,175,80,0.2); color: #4caf50; }
        .error { background: rgba(244,67,54,0.2); color: #f44336; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>❤️ Lovense Remote Control</h1>
            <span style="background:#e91e63;color:white;padding:4px 12px;border-radius:9999px;font-size:13px;font-weight:600;">Game Mode • Port 20010</span>
        </header>
        
        <div class="main">
            <!-- Configuration -->
            <div class="config">
                <div>
                    <label>Lovense Remote IP Address (from Game Mode)</label>
                    <input type="text" id="ip" value="192.168.101.27" placeholder="e.g. 192.168.1.105">
                    <small style="color:#aaa">Open Lovense Remote → Discover → Game Mode → Enable LAN</small>
                </div>
                <div>
                    <label>Port</label>
                    <input type="text" id="port" value="20010" style="width:120px;">
                    <button onclick="getToys()" style="margin-left:10px;">🔍 Get Toys</button>
                </div>
                <div>
                    <label>Platform Name (for header)</label>
                    <input type="text" id="platform" value="PHPWebControl" style="width:200px;">
                </div>
            </div>

            <!-- Status -->
            <div id="status" class="status" style="display:none;"></div>

            <!-- Toys -->
            <div class="toys">
                <h2>Connected Toys <span id="toy-count" style="font-size:14px;font-weight:400;color:#aaa"></span></h2>
                <div id="toys-grid" class="toy-grid">
                    <!-- Populated by JS -->
                </div>
            </div>

            <!-- Controls -->
            <div class="control-panel">
                <h2>🎮 Controls</h2>
                
                <!-- Selected Toy -->
                <div style="margin-bottom:20px;">
                    <label>Target Toy</label>
                    <select id="selected-toy" style="width:100%;padding:12px;background:#222;color:white;">
                        <option value="">All Toys</option>
                    </select>
                </div>

                <!-- Basic Function / Speed -->
                <div class="section">
                    <h2>Basic Vibration</h2>
                    <div class="slider-container">
                        <label>Speed (0-20)</label>
                        <input type="range" id="vibrate-speed" min="0" max="20" value="10" oninput="updateSpeedValue(this.value)">
                        <div class="speed-value" id="speed-display">10</div>
                    </div>
                    
                    <div style="display:flex;gap:15px;margin-top:15px;">
                        <button onclick="sendVibrate()" style="flex:1;padding:18px;font-size:18px;">🚀 Start Vibration</button>
                        <button onclick="sendStop()" class="secondary" style="flex:1;padding:18px;font-size:18px;">⏹️ Stop All</button>
                    </div>
                    
                    <div style="margin-top:15px;display:flex;gap:10px;align-items:center;">
                        <label style="margin:0;white-space:nowrap;">Duration (sec):</label>
                        <input type="number" id="time-sec" value="0" style="width:100px;" placeholder="0 = indefinite">
                        <small style="color:#aaa">0 = keep running until stopped</small>
                    </div>
                </div>

                <!-- Quick Patterns -->
                <div class="section">
                    <h2>Quick Patterns</h2>
                    <div class="pattern-grid">
                        <div class="pattern-btn" onclick="sendPattern('pulse')">Pulse</div>
                        <div class="pattern-btn" onclick="sendPattern('wave')">Wave</div>
                        <div class="pattern-btn" onclick="sendPattern('earthquake')">Earthquake</div>
                        <div class="pattern-btn" onclick="sendPattern('fireworks')">Fireworks</div>
                        <div class="pattern-btn" onclick="sendPattern('bounce')">Bounce</div>
                        <div class="pattern-btn" onclick="sendPattern('heartbeat')">Heartbeat</div>
                    </div>
                </div>

                <!-- Advanced Pattern Builder -->
                <div class="section">
                    <h2>Custom Pattern (Pattern API)</h2>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div>
                            <label>Interval (ms)</label>
                            <input type="number" id="pattern-interval" value="500" style="width:100%;">
                        </div>
                        <div>
                            <label>Strength Sequence (0-20, separated by ;)</label>
                            <input type="text" id="pattern-strength" value="10;20;5;20;10" style="width:100%;">
                        </div>
                    </div>
                    <button onclick="sendCustomPattern()" style="width:100%;margin-top:15px;padding:16px;">Send Custom Pattern</button>
                </div>
            </div>

            <!-- Log -->
            <div style="margin-top:30px;">
                <h2>📡 Response Log</h2>
                <pre id="log" class="log">Ready. Click "Get Toys" to begin.</pre>
            </div>
        </div>
    </div>

    <script>
        let currentToys = {};
        
        function log(message, isError = false) {
            const logEl = document.getElementById('log');
            const timestamp = new Date().toLocaleTimeString();
            logEl.innerHTML += `<span style="color:${isError ? '#f66' : '#0f0'}">[${timestamp}] ${message}</span><br>`;
            logEl.scrollTop = logEl.scrollHeight;
        }
        
        function updateStatus(text, isSuccess) {
            const statusEl = document.getElementById('status');
            statusEl.textContent = text;
            statusEl.className = `status ${isSuccess ? 'success' : 'error'}`;
            statusEl.style.display = 'block';
            setTimeout(() => { statusEl.style.display = 'none'; }, 4000);
        }
        
        function updateSpeedValue(val) {
            document.getElementById('speed-display').textContent = val;
        }
        
        async function proxyCommand(commandJson) {
            const ip = document.getElementById('ip').value.trim();
            const port = document.getElementById('port').value.trim();
            const platform = document.getElementById('platform').value.trim();
            
            if (!ip || !port) {
                updateStatus('Please enter IP and Port', false);
                return null;
            }
            
            const url = `http://${ip}:${port}/command`;
            
            const formData = new FormData();
            formData.append('url', url);
            formData.append('platform', platform);
            formData.append('json', JSON.stringify(commandJson));
            
            try {
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.text();
                let json;
                try {
                    json = JSON.parse(data);
                } catch(e) {
                    json = { raw: data };
                }
                
                log(`✅ Sent: ${commandJson.command} → ${JSON.stringify(json)}`);
                return json;
            } catch(e) {
                log(`❌ Request failed: ${e.message}`, true);
                updateStatus('Cannot reach Lovense Remote. Check IP/port and that Game Mode is enabled.', false);
                return null;
            }
        }
        
        async function getToys() {
            const cmd = { command: "GetToys" };
            const result = await proxyCommand(cmd);
            
            if (result && result.code === 200) {
                try {
                    const toysData = JSON.parse(result.data.toys);
                    currentToys = toysData;
                    
                    const grid = document.getElementById('toys-grid');
                    grid.innerHTML = '';
                    
                    const select = document.getElementById('selected-toy');
                    select.innerHTML = '<option value="">All Toys</option>';
                    
                    let count = 0;
                    for (const [id, toy] of Object.entries(toysData)) {
                        count++;
                        
                        // Add to grid
                        const card = document.createElement('div');
                        card.className = 'toy-card';
                        card.innerHTML = `
                            <div class="toy-name">${toy.nickName || toy.name}</div>
                            <div class="toy-id">${id}</div>
                            <div style="margin-top:10px;font-size:13px;color:#aaa;">
                                Battery: ${toy.battery}% • ${toy.fullFunctionNames ? toy.fullFunctionNames.join(', ') : 'Vibrate'}
                            </div>
                        `;
                        grid.appendChild(card);
                        
                        // Add to dropdown
                        const opt = document.createElement('option');
                        opt.value = id;
                        opt.textContent = `${toy.nickName || toy.name} (${id})`;
                        select.appendChild(opt);
                    }
                    
                    document.getElementById('toy-count').textContent = `(${count} found)`;
                    updateStatus(`${count} toy(s) found!`, true);
                } catch(e) {
                    log('Error parsing toys', true);
                }
            }
        }
        
        async function sendVibrate() {
            const speed = parseInt(document.getElementById('vibrate-speed').value);
            const timeSec = parseFloat(document.getElementById('time-sec').value) || 0;
            let toy = document.getElementById('selected-toy').value;
            
            const cmd = {
                command: "Function",
                action: `Vibrate:${speed}`,
                timeSec: timeSec,
                apiVer: 1
            };
            
            if (toy) cmd.toy = toy;
            
            await proxyCommand(cmd);
        }
        
        async function sendStop() {
            let toy = document.getElementById('selected-toy').value;
            
            const cmd = {
                command: "Function",
                action: "Stop",
                timeSec: 0,
                apiVer: 1
            };
            
            if (toy) cmd.toy = toy;
            
            await proxyCommand(cmd);
        }
        
        // Quick patterns using Pattern command (apiVer 2)
        async function sendPattern(type) {
            let toy = document.getElementById('selected-toy').value;
            let rule = "";
            let strength = "";
            
            switch(type) {
                case 'pulse':
                    rule = "V:1;F:v;S:600#";
                    strength = "15;20;5;20;15";
                    break;
                case 'wave':
                    rule = "V:1;F:v;S:400#";
                    strength = "5;15;20;15;5";
                    break;
                case 'earthquake':
                    rule = "V:1;F:v;S:150#";
                    strength = "20;20;20;20;20;10";
                    break;
                case 'fireworks':
                    rule = "V:1;F:v;S:800#";
                    strength = "10;20;5;20;10";
                    break;
                case 'bounce':
                    rule = "V:1;F:v;S:300#";
                    strength = "20;0;20;0;20";
                    break;
                case 'heartbeat':
                    rule = "V:1;F:v;S:900#";
                    strength = "20;5;20;5";
                    break;
            }
            
            const cmd = {
                command: "Pattern",
                rule: rule,
                strength: strength,
                timeSec: 0,           // indefinite
                apiVer: 2
            };
            
            if (toy) cmd.toy = toy;
            
            await proxyCommand(cmd);
        }
        
        async function sendCustomPattern() {
            let toy = document.getElementById('selected-toy').value;
            const interval = parseInt(document.getElementById('pattern-interval').value) || 500;
            const strengthStr = document.getElementById('pattern-strength').value.trim();
            
            const cmd = {
                command: "Pattern",
                rule: `V:1;F:v;S:${interval}#`,
                strength: strengthStr,
                timeSec: 0,
                apiVer: 2
            };
            
            if (toy) cmd.toy = toy;
            
            await proxyCommand(cmd);
        }
        
        // Auto-load example on page load
        window.onload = function() {
            log('💡 PHP Lovense Game Mode Controller ready. Enter your phone\'s LAN IP and click "Get Toys".');
            // You can pre-fill a common IP if you want
            // document.getElementById('ip').value = "192.168.1.XXX";
        };
    </script>
</body>
</html>
<?php
// ====================== PHP PROXY BACKEND ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = $_POST['url'] ?? '';
    $platform = $_POST['platform'] ?? 'PHPWebControl';
    $json = $_POST['json'] ?? '';
    
    if (!$url || !$json) {
        echo json_encode(['error' => 'Missing parameters']);
        exit;
    }
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'X-platform: ' . $platform
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response === false) {
        echo json_encode(['error' => 'cURL failed', 'code' => $httpCode]);
    } else {
        // Pass through the Lovense response exactly
        header('Content-Type: application/json');
        echo $response;
    }
    exit;
}
?>

