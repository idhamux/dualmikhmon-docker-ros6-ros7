<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mikhmon Gateway</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-ros6: #3b82f6;
            --accent-ros7: #10b981;
            --btn-bg: rgba(255, 255, 255, 0.1);
            --bg-grad-1: hsla(253,16%,7%,1);
            --bg-grad-2: hsla(225,39%,30%,0.2);
            --bg-grad-3: hsla(339,49%,30%,0.2);
            --border-color: rgba(255, 255, 255, 0.1);
            --icon-bg: rgba(255, 255, 255, 0.05);
        }

        body.light-mode {
            --bg-color: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.7);
            --text-main: #0f172a;
            --text-muted: #475569;
            --btn-bg: rgba(15, 23, 42, 0.05);
            --bg-grad-1: hsla(210, 40%, 96%, 1);
            --bg-grad-2: hsla(210, 40%, 90%, 0.5);
            --bg-grad-3: hsla(210, 40%, 94%, 0.5);
            --border-color: rgba(15, 23, 42, 0.1);
            --icon-bg: rgba(15, 23, 42, 0.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            background-image: 
                radial-gradient(at 0% 0%, var(--bg-grad-1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, var(--bg-grad-2) 0, transparent 50%), 
                radial-gradient(at 100% 0%, var(--bg-grad-3) 0, transparent 50%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
            transition: background-color 0.3s, color 0.3s;
        }

        .controls {
            position: absolute;
            top: 2rem;
            right: 2rem;
            display: flex;
            gap: 1rem;
            z-index: 20;
        }

        .control-btn {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
        }

        .control-btn:hover {
            background: var(--btn-bg);
            transform: translateY(-2px);
        }

        .container {
            max-width: 800px;
            width: 100%;
            text-align: center;
            z-index: 10;
        }

        h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 3rem;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            padding: 3rem 2rem;
            text-decoration: none;
            color: var(--text-main);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent);
            opacity: 0.8;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        body.light-mode .card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.05);
            border-color: rgba(0, 0, 0, 0.1);
        }

        .card.ros6 {
            --accent: var(--accent-ros6);
        }

        .card.ros7 {
            --accent: var(--accent-ros7);
        }

        .card:hover.ros6 {
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.2);
        }

        .card:hover.ros7 {
            box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.2);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--icon-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--accent);
        }

        .card h2 {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .btn {
            margin-top: 2rem;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            background: var(--btn-bg);
            color: var(--text-main);
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .card:hover .btn {
            background: var(--accent);
            color: white;
        }

        /* Ambient background glowing circles */
        .glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.1) 0%, rgba(0,0,0,0) 70%);
            top: -300px;
            left: -300px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }
        
        .glow-2 {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, rgba(0,0,0,0) 70%);
            bottom: -250px;
            right: -250px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.2rem;
            }
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="glow"></div>
    <div class="glow-2"></div>

    <div class="controls">
        <button id="langToggle" class="control-btn" title="Ubah Bahasa / Switch Language">ID</button>
        <button id="themeToggle" class="control-btn" title="Mode Terang / Gelap">🌙</button>
    </div>

    <div class="container">
        <h1>Mikhmon Gateway</h1>
        <p id="t-subtitle" class="subtitle">Pilih versi MikroTik RouterOS Anda untuk melanjutkan</p>

        <div class="cards">
            <a href="ros6/" class="card ros6">
                <div class="icon-wrapper">v6</div>
                <h2>Mikhmon ROS 6</h2>
                <p><span id="t-ros6-sup">Dukungan untuk MikroTik:</span> <strong>Router OS v6.3x.x - v7.9</strong></p>
                <div id="t-btn-ros6" class="btn">Hubungkan ke v6</div>
            </a>

            <a href="ros7/" class="card ros7">
                <div class="icon-wrapper">v7</div>
                <h2>Mikhmon ROS 7</h2>
                <p><span id="t-ros7-sup">Dukungan untuk MikroTik:</span> <strong>Router OS v7.15x.x - v7.x.x</strong></p>
                <div id="t-btn-ros7" class="btn">Hubungkan ke v7</div>
            </a>
        </div>
        
        <div style="margin-top: 3rem; color: var(--text-muted); font-size: 0.85rem; opacity: 0.8;">
            <p id="t-credits">Terima kasih khusus kepada <strong>Laksamadi Guko</strong> (Pembuat Mikhmon)</p>
        </div>
    </div>

    <script>
        const translations = {
            id: {
                subtitle: "Pilih versi MikroTik RouterOS Anda untuk melanjutkan",
                support: "Dukungan untuk MikroTik:",
                btn6: "Hubungkan ke v6",
                btn7: "Hubungkan ke v7",
                langBtn: "ID",
                credits: "Terima kasih khusus kepada <strong>Laksamadi Guko</strong> (Pembuat Mikhmon)"
            },
            en: {
                subtitle: "Select your MikroTik RouterOS version to continue",
                support: "Support for MikroTik:",
                btn6: "Connect to v6",
                btn7: "Connect to v7",
                langBtn: "EN",
                credits: "Special thanks to <strong>Laksamadi Guko</strong> (Creator of Mikhmon)"
            }
        };

        const themeToggleBtn = document.getElementById('themeToggle');
        const langToggleBtn = document.getElementById('langToggle');

        // Init language
        let currentLang = localStorage.getItem('mikhmon_lang') || 'id';
        updateLanguage(currentLang);

        // Init theme
        let currentTheme = localStorage.getItem('mikhmon_theme') || 'dark';
        if (currentTheme === 'light') {
            document.body.classList.add('light-mode');
            themeToggleBtn.innerText = '☀️';
        }

        // Theme Toggle Event
        themeToggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            if (document.body.classList.contains('light-mode')) {
                localStorage.setItem('mikhmon_theme', 'light');
                themeToggleBtn.innerText = '☀️';
            } else {
                localStorage.setItem('mikhmon_theme', 'dark');
                themeToggleBtn.innerText = '🌙';
            }
        });

        // Lang Toggle Event
        langToggleBtn.addEventListener('click', () => {
            currentLang = currentLang === 'id' ? 'en' : 'id';
            localStorage.setItem('mikhmon_lang', currentLang);
            updateLanguage(currentLang);
        });

        function updateLanguage(lang) {
            document.getElementById('t-subtitle').innerText = translations[lang].subtitle;
            document.getElementById('t-ros6-sup').innerText = translations[lang].support;
            document.getElementById('t-ros7-sup').innerText = translations[lang].support;
            document.getElementById('t-btn-ros6').innerText = translations[lang].btn6;
            document.getElementById('t-btn-ros7').innerText = translations[lang].btn7;
            document.getElementById('t-credits').innerHTML = translations[lang].credits;
            langToggleBtn.innerText = translations[lang].langBtn;
            document.documentElement.lang = lang;
        }
    </script>
</body>
</html>
