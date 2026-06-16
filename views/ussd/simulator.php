<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<?php require GAMS_ROOT . '/views/partials/navbar.php'; ?>

<style>
/* ===== USSD SIMULATOR HERO ===== */
.ussd-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
    padding: 60px 0 80px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.ussd-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 30% 50%, rgba(34,197,94,0.08) 0%, transparent 50%),
                radial-gradient(circle at 70% 50%, rgba(59,130,246,0.06) 0%, transparent 50%);
    animation: heroFloat 20s ease-in-out infinite;
}

@keyframes heroFloat {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(-20px, 10px); }
}

.ussd-hero h1 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 12px;
    position: relative;
    z-index: 1;
}

.ussd-hero h1 span {
    background: linear-gradient(135deg, #22c55e, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.ussd-hero p {
    font-size: 1.1rem;
    color: #94a3b8;
    max-width: 600px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* ===== SIMULATOR LAYOUT ===== */
.simulator-section {
    padding: 60px 0 100px;
    background: #f8fafc;
    min-height: 60vh;
}

.simulator-grid {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 24px;
    display: grid;
    grid-template-columns: 360px 1fr;
    gap: 48px;
    align-items: start;
}

/* ===== PHONE DEVICE ===== */
.phone-device {
    background: #1a1a2e;
    border-radius: 40px;
    padding: 16px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.1);
    position: sticky;
    top: 100px;
}

.phone-notch {
    width: 120px;
    height: 6px;
    background: #333;
    border-radius: 10px;
    margin: 0 auto 12px;
}

.phone-screen {
    background: #111827;
    border-radius: 24px;
    overflow: hidden;
    min-height: 520px;
    display: flex;
    flex-direction: column;
}

.phone-status-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 20px 8px;
    font-size: 0.7rem;
    color: #94a3b8;
    font-weight: 600;
}

.phone-status-bar .signal {
    display: flex;
    gap: 2px;
    align-items: flex-end;
}

.phone-status-bar .signal span {
    width: 3px;
    background: #22c55e;
    border-radius: 1px;
}

.phone-display {
    flex: 1;
    padding: 20px;
    font-family: 'Courier New', 'Lucida Console', monospace;
    font-size: 0.88rem;
    line-height: 1.6;
    color: #e2e8f0;
    white-space: pre-wrap;
    word-wrap: break-word;
    overflow-y: auto;
    max-height: 320px;
}

.phone-display .ussd-con { color: #22c55e; font-weight: bold; }
.phone-display .ussd-end { color: #ef4444; font-weight: bold; }

.phone-input-area {
    padding: 16px 20px;
    background: #1f2937;
    border-top: 1px solid #374151;
}

.phone-input-row {
    display: flex;
    gap: 8px;
}

.phone-input-row input {
    flex: 1;
    background: #111827;
    border: 1px solid #374151;
    border-radius: 12px;
    padding: 12px 16px;
    color: white;
    font-family: 'Courier New', monospace;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.2s;
    box-sizing: border-box;
}

.phone-input-row input:focus {
    border-color: #22c55e;
}

.phone-input-row input::placeholder {
    color: #4b5563;
}

.btn-send {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    border: none;
    border-radius: 12px;
    padding: 12px 20px;
    color: white;
    font-weight: 700;
    cursor: pointer;
    font-size: 0.85rem;
    transition: transform 0.15s, box-shadow 0.2s;
}

.btn-send:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(34,197,94,0.4);
}

.btn-send:active {
    transform: scale(0.98);
}

.phone-actions {
    display: flex;
    gap: 8px;
    margin-top: 10px;
}

.phone-actions button {
    flex: 1;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #374151;
    background: #1f2937;
    color: #94a3b8;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.phone-actions button:hover {
    background: #374151;
    color: white;
}

.phone-actions .btn-end {
    border-color: #7f1d1d;
    color: #ef4444;
}

.phone-actions .btn-end:hover {
    background: #7f1d1d;
    color: white;
}

/* Phone Number + Lookup Section */
.phone-config {
    padding: 14px 20px 18px;
    background: #1f2937;
    border-top: 1px solid #374151;
    border-radius: 0 0 24px 24px;
}

.phone-config label {
    font-size: 0.68rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
    margin-bottom: 6px;
    display: block;
}

.phone-config-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
}

.phone-config-row input {
    flex: 1;
    background: #111827;
    border: 1px solid #374151;
    border-radius: 8px;
    padding: 8px 12px;
    color: #22c55e;
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
    outline: none;
    box-sizing: border-box;
}

.btn-lookup {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    color: white;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: transform 0.15s, box-shadow 0.2s;
}

.btn-lookup:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(59,130,246,0.4);
}

/* User Info Card (inside phone) */
.user-info-card {
    background: #0f172a;
    border: 1px solid #1e3a5f;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 0.72rem;
    color: #94a3b8;
    line-height: 1.6;
    animation: fadeSlideIn 0.3s ease;
}

.user-info-card .user-name {
    color: #22c55e;
    font-weight: 700;
    font-size: 0.82rem;
    margin-bottom: 4px;
}

.user-info-card .user-role {
    display: inline-block;
    background: #1e3a5f;
    color: #60a5fa;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.user-info-card .user-stat {
    display: flex;
    justify-content: space-between;
    padding: 3px 0;
    border-bottom: 1px solid #1e293b;
}

.user-info-card .user-stat:last-child {
    border-bottom: none;
}

.user-info-card .not-found {
    color: #f87171;
    font-weight: 600;
}

@keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== INFO PANEL (Right Side) ===== */
.info-panel h2 {
    font-size: 1.6rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
}

.info-panel .subtitle {
    color: #64748b;
    font-size: 1rem;
    margin-bottom: 32px;
    line-height: 1.6;
}

.info-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 16px;
    border: 1px solid #e2e8f0;
    transition: box-shadow 0.3s;
}

.info-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.info-card h3 {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-card h3 .icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.info-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-card li {
    padding: 8px 0;
    color: #475569;
    font-size: 0.9rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-card li:last-child {
    border-bottom: none;
}

.info-card li .step-num {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #f0fdf4;
    color: #16a34a;
    font-size: 0.7rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.session-log {
    background: #0f172a;
    border-radius: 12px;
    padding: 16px;
    margin-top: 16px;
    max-height: 250px;
    overflow-y: auto;
    font-family: 'Courier New', monospace;
    font-size: 0.76rem;
    color: #64748b;
    line-height: 1.8;
}

.session-log .log-entry { padding: 2px 0; }
.session-log .log-entry.sent { color: #3b82f6; }
.session-log .log-entry.received { color: #22c55e; }
.session-log .log-entry.info { color: #f59e0b; }

/* DB Sessions table */
.db-sessions-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.78rem;
    margin-top: 12px;
}

.db-sessions-table th {
    background: #f1f5f9;
    padding: 8px 10px;
    text-align: left;
    font-weight: 700;
    color: #475569;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.db-sessions-table td {
    padding: 8px 10px;
    border-bottom: 1px solid #f1f5f9;
    color: #64748b;
}

.db-sessions-table .state-badge {
    display: inline-block;
    background: #f0fdf4;
    color: #16a34a;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.68rem;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 900px) {
    .simulator-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
    }
    .phone-device { position: static; }
    .ussd-hero h1 { font-size: 1.8rem; }
}
</style>

<!-- Hero -->
<div class="ussd-hero">
    <h1>📱 USSD <span>Simulator</span></h1>
    <p>Experience how farmers interact with GAMS using basic mobile phones — connected to your real database</p>
</div>

<!-- Simulator -->
<div class="simulator-section">
    <div class="simulator-grid">
        <!-- LEFT: Phone Device -->
        <div class="phone-device">
            <div class="phone-notch"></div>
            <div class="phone-screen">
                <div class="phone-status-bar">
                    <span>Ethio Telecom</span>
                    <div class="signal">
                        <span style="height:6px"></span>
                        <span style="height:9px"></span>
                        <span style="height:12px"></span>
                        <span style="height:15px"></span>
                    </div>
                    <span id="clock"></span>
                </div>

                <div class="phone-display" id="phoneScreen">
<span class="ussd-con">●</span> Dial *805# to start...
                </div>

                <div class="phone-input-area">
                    <div class="phone-input-row">
                        <input type="text" id="ussdInput" placeholder="Enter option..." autofocus>
                        <button class="btn-send" onclick="sendInput()">Send</button>
                    </div>
                    <div class="phone-actions">
                        <button onclick="dialUssd()">📞 Dial *805#</button>
                        <button class="btn-end" onclick="endSession()">📕 End Call</button>
                    </div>
                </div>

                <!-- Phone Number + Lookup -->
                <div class="phone-config">
                    <label>Simulated Phone Number</label>
                    <div class="phone-config-row">
                        <input type="text" id="phoneNumber" value="+251912000000" placeholder="+251...">
                        <button class="btn-lookup" onclick="lookupUser()">🔍 Lookup</button>
                    </div>
                    <div id="userInfoBox"></div>
                </div>
            </div>
        </div>

        <!-- RIGHT: Info Panel -->
        <div class="info-panel">
            <h2>How It Works</h2>
            <p class="subtitle">This simulator connects to your live GAMS database. Every action here is real — prices are fetched live, products get listed, and sessions are tracked.</p>

            <div class="info-card">
                <h3><span class="icon" style="background:#f0fdf4;">📊</span> Check Market Prices</h3>
                <ul>
                    <li><span class="step-num">1</span> Click "📞 Dial *805#" to start</li>
                    <li><span class="step-num">2</span> Type "1" and click Send</li>
                    <li><span class="step-num">3</span> Choose a category number</li>
                    <li><span class="step-num">4</span> View live prices from daily_prices table</li>
                </ul>
            </div>

            <div class="info-card">
                <h3><span class="icon" style="background:#eff6ff;">🌾</span> Sell Produce (Farmers Only)</h3>
                <ul>
                    <li><span class="step-num">1</span> Enter a farmer's phone in the box below</li>
                    <li><span class="step-num">2</span> Click "🔍 Lookup" to verify the account</li>
                    <li><span class="step-num">3</span> Dial and select "2. Sell Produce"</li>
                    <li><span class="step-num">4</span> Enter crop, quantity, price → it's listed!</li>
                </ul>
            </div>

            <div class="info-card">
                <h3><span class="icon" style="background:#fefce8;">👤</span> Account & Wallet</h3>
                <ul>
                    <li><span class="step-num">1</span> Select "5. My Account Info" for details</li>
                    <li><span class="step-num">2</span> Select "4. Check Wallet" for balance</li>
                    <li><span class="step-num">3</span> New users can register via option 2!</li>
                </ul>
            </div>

            <!-- Session Log -->
            <div class="info-card">
                <h3><span class="icon" style="background:#f1f5f9;">📋</span> Live Session Log</h3>
                <div class="session-log" id="sessionLog">
                    <div class="log-entry info">Waiting for session...</div>
                </div>
            </div>

            <!-- DB Sessions -->
            <div class="info-card">
                <h3><span class="icon" style="background:#fef2f2;">🗄️</span> Database Sessions (ussd_sessions)</h3>
                <p style="font-size:0.85rem; color:#64748b; margin-bottom:8px;">Recent sessions stored in your database:</p>
                <button onclick="loadDbSessions()" style="background:#3b82f6; color:white; border:none; padding:8px 16px; border-radius:8px; font-size:0.8rem; font-weight:600; cursor:pointer; margin-bottom:8px;">🔄 Refresh from DB</button>
                <div id="dbSessionsContainer">
                    <p style="font-size:0.8rem; color:#94a3b8;">Click refresh to load sessions...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const API_URL = '<?= $appUrl ?>/api/ussd';
const LOOKUP_URL = '<?= $appUrl ?>/api/ussd/lookup';
const SESSIONS_URL = '<?= $appUrl ?>/api/ussd/sessions';

let sessionId = 'SIM_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
let currentText = '';
let sessionActive = false;

// Clock
function updateClock() {
    const now = new Date();
    document.getElementById('clock').textContent = now.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
}
updateClock();
setInterval(updateClock, 30000);

// ===== DIAL =====
function dialUssd() {
    sessionId = 'SIM_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
    currentText = '';
    sessionActive = true;
    addLog('📞 Dialing *805#...', 'sent');
    sendRequest('');
}

// ===== SEND INPUT =====
function sendInput() {
    const input = document.getElementById('ussdInput').value.trim();
    if (input === '' || !sessionActive) return;

    currentText = currentText === '' ? input : currentText + '*' + input;
    addLog('➡️ Sent: ' + input + '  (text="' + currentText + '")', 'sent');
    document.getElementById('ussdInput').value = '';
    sendRequest(currentText);
}

// ===== END SESSION =====
function endSession() {
    sessionActive = false;
    currentText = '';
    const screen = document.getElementById('phoneScreen');
    screen.innerHTML = '<span class="ussd-end">● Session ended.</span>\n\nDial *805# to start again.';
    addLog('📕 Session ended by user', 'sent');
}

// ===== API REQUEST =====
async function sendRequest(text) {
    const phone = document.getElementById('phoneNumber').value;
    const screen = document.getElementById('phoneScreen');
    screen.innerHTML = '<span style="color:#6b7280;">Connecting...</span>';

    try {
        const formData = new FormData();
        formData.append('sessionId', sessionId);
        formData.append('phoneNumber', phone);
        formData.append('text', text);

        const response = await fetch(API_URL, { method: 'POST', body: formData });
        const rawText = await response.text();

        let displayText = rawText;
        let isEnd = false;

        if (rawText.startsWith('CON ')) {
            displayText = rawText.substring(4);
        } else if (rawText.startsWith('END ')) {
            displayText = rawText.substring(4);
            isEnd = true;
        }

        const prefix = isEnd
            ? '<span class="ussd-end">●</span>'
            : '<span class="ussd-con">●</span>';

        screen.innerHTML = prefix + ' ' + escapeHtml(displayText);

        addLog('⬅️ ' + (isEnd ? '[END]' : '[CON]') + ' Response received', 'received');

        if (isEnd) {
            sessionActive = false;
            currentText = '';
            screen.innerHTML += '\n\n<span style="color:#6b7280;font-size:0.78rem;">Session ended. Dial again.</span>';
        }
    } catch (e) {
        screen.innerHTML = '<span class="ussd-end">● Connection failed.</span>\n\nMake sure WAMP is running.';
        addLog('❌ Error: ' + e.message, 'sent');
    }
}

// ===== LOOKUP USER =====
async function lookupUser() {
    const phone = document.getElementById('phoneNumber').value.trim();
    const box = document.getElementById('userInfoBox');
    box.innerHTML = '<div class="user-info-card" style="color:#6b7280;">Looking up...</div>';
    addLog('🔍 Looking up user: ' + phone, 'info');

    try {
        const res = await fetch(LOOKUP_URL + '?phone=' + encodeURIComponent(phone));
        const data = await res.json();

        if (data.found) {
            const u = data.user;
            box.innerHTML = `
                <div class="user-info-card">
                    <div class="user-name">${escapeHtml(u.full_name)}</div>
                    <span class="user-role">${escapeHtml(u.role)}</span>
                    <div class="user-stat"><span>Phone</span><span>${escapeHtml(u.phone)}</span></div>
                    <div class="user-stat"><span>Status</span><span>${escapeHtml(u.status)}</span></div>
                    <div class="user-stat"><span>Wallet</span><span>${u.balance} ETB</span></div>
                    <div class="user-stat"><span>Products</span><span>${u.products}</span></div>
                    <div class="user-stat"><span>Joined</span><span>${escapeHtml(u.joined)}</span></div>
                </div>`;
            addLog('✅ Found: ' + u.full_name + ' (' + u.role + ')', 'received');
        } else {
            box.innerHTML = '<div class="user-info-card"><span class="not-found">❌ ' + escapeHtml(data.message) + '</span></div>';
            addLog('❌ User not found', 'sent');
        }
    } catch (e) {
        box.innerHTML = '<div class="user-info-card"><span class="not-found">Connection error</span></div>';
        addLog('❌ Lookup error: ' + e.message, 'sent');
    }
}

// ===== LOAD DB SESSIONS =====
async function loadDbSessions() {
    const phone = document.getElementById('phoneNumber').value.trim();
    const container = document.getElementById('dbSessionsContainer');
    container.innerHTML = '<p style="font-size:0.8rem; color:#94a3b8;">Loading...</p>';

    try {
        const res = await fetch(SESSIONS_URL + '?phone=' + encodeURIComponent(phone));
        const data = await res.json();

        if (data.sessions && data.sessions.length > 0) {
            let html = '<table class="db-sessions-table"><thead><tr><th>Session ID</th><th>State</th><th>Time</th></tr></thead><tbody>';
            data.sessions.forEach(s => {
                html += `<tr>
                    <td style="font-family:monospace; font-size:0.7rem;">${escapeHtml(s.session_id.substring(0, 16))}...</td>
                    <td><span class="state-badge">${escapeHtml(s.current_state)}</span></td>
                    <td style="font-size:0.72rem;">${escapeHtml(s.updated_at || s.created_at)}</td>
                </tr>`;
            });
            html += '</tbody></table>';
            container.innerHTML = html;
        } else {
            container.innerHTML = '<p style="font-size:0.8rem; color:#94a3b8;">No sessions found for this phone number.</p>';
        }
    } catch (e) {
        container.innerHTML = '<p style="font-size:0.8rem; color:#f87171;">Error loading sessions.</p>';
    }
}

// ===== HELPERS =====
function addLog(message, type) {
    const log = document.getElementById('sessionLog');
    const entry = document.createElement('div');
    entry.className = 'log-entry ' + type;
    const time = new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit', second:'2-digit'});
    entry.textContent = '[' + time + '] ' + message;
    log.appendChild(entry);
    log.scrollTop = log.scrollHeight;
}

document.getElementById('ussdInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') sendInput();
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?php require GAMS_ROOT . '/views/partials/footer.php'; ?>
