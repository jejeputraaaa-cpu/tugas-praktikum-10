<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Cyber Punk Theme</title>
    <style>
        body {
            background: linear-gradient(135deg, #0a0a0a, #1a1a2e);
            color: #00ff41;
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            padding: 50px 0;
            background: rgba(0, 255, 65, 0.1);
            border-bottom: 2px solid #00ff41;
            box-shadow: 0 0 20px #00ff41;
        }
        .header h1 {
            font-size: 3em;
            text-shadow: 0 0 10px #00ff41, 0 0 20px #00ff41;
            margin: 0;
        }
        .content {
            padding: 40px 0;
        }
        .section {
            margin-bottom: 40px;
            background: rgba(255, 0, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #ff00ff;
            box-shadow: 0 0 15px #ff00ff;
        }
        .section h2 {
            color: #ff00ff;
            text-shadow: 0 0 10px #ff00ff;
            border-bottom: 1px solid #ff00ff;
            padding-bottom: 10px;
        }
        .neon-text {
            animation: neon 1.5s ease-in-out infinite alternate;
        }
        @keyframes neon {
            from { text-shadow: 0 0 5px #00ff41, 0 0 10px #00ff41, 0 0 15px #00ff41; }
            to { text-shadow: 0 0 10px #00ff41, 0 0 20px #00ff41, 0 0 30px #00ff41; }
        }
        .cyber-grid {
            background-image: linear-gradient(rgba(0, 255, 65, 0.1) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(0, 255, 65, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        .btn-cyber {
            background: #00ff41;
            color: #000;
            border: none;
            padding: 10px 20px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 0 10px #00ff41;
            transition: all 0.3s;
        }
        .btn-cyber:hover {
            box-shadow: 0 0 20px #00ff41, 0 0 30px #00ff41;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="cyber-grid"></div>
    <div class="container">
        <div class="header">
            <h1 class="neon-text">Tentang Kami</h1>
            <p>Masuki dunia cyber punk di mana teknologi bertemu dengan masa depan.</p>
        </div>
        <div class="content">
            <div class="section">
                <h2>Visi Kami</h2>
                <p>Menciptakan pengalaman digital yang revolusioner dengan estetika cyber punk yang memukau. Kami percaya bahwa masa depan adalah sekarang, dan kami membawanya ke layar Anda.</p>
            </div>
            <div class="section">
                <h2>Misi Kami</h2>
                <p>Menggabungkan inovasi teknologi dengan desain futuristik untuk memberikan solusi yang tidak hanya fungsional, tetapi juga visually stunning. Bergabunglah dengan revolusi cyber punk kami.</p>
            </div>
            <div class="section">
                <h2>Tim Kami</h2>
                <p>Tim ahli kami terdiri dari hacker, desainer, dan visioner yang siap membawa Anda ke era baru. Setiap anggota tim adalah bagian dari jaringan cyber punk global.</p>
                <button class="btn-cyber">Bergabung Sekarang</button>
            </div>
        </div>
    </div>
</body>
</html>