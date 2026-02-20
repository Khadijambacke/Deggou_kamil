<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Degglou Kaamil - Écoute du Coran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #c9a84c;
            --gold-light: #f0d080;
            --green-dark: #0a2e1a;
            --green-mid: #0f3d25;
            --card-bg: #ffffff;
            --shadow: 0 8px 32px rgba(0,0,0,0.18);
        }

        * { box-sizing: border-box; }

        body {
            background: linear-gradient(160deg, #0a2e1a 0%, #0f3d25 50%, #0a2e1a 100%);
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            padding-bottom: 120px;
        }

        /* ── HEADER ── */
        .site-header {
            text-align: center;
            padding: 60px 20px 40px;
        }

        .site-header .moon {
            font-size: 2.5rem;
            display: block;
            margin-bottom: 8px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }

        .site-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            color: var(--gold-light);
            letter-spacing: 1px;
            margin: 0;
        }

        .site-header p {
            color: rgba(255,255,255,0.45);
            font-size: 0.9rem;
            margin-top: 6px;
        }

        /* ── CARDS ── */
        .juz-card {
            background: #fff;
            border-radius: 20px;
            padding: 24px 20px 18px;
            box-shadow: var(--shadow);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .juz-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
            border-radius: 20px 20px 0 0;
        }

        .juz-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.25);
        }

        .juz-card .badge-juz {
            display: inline-block;
            background: linear-gradient(135deg, var(--green-mid), #1a5c35);
            color: var(--gold-light);
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 30px;
            margin-bottom: 10px;
        }

        .juz-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            color: #1a1a1a;
            margin-bottom: 6px;
        }

        .juz-card .time-info {
            font-size: 0.75rem;
            color: #aaa;
            margin-bottom: 14px;
        }

        /* ── CUSTOM AUDIO PLAYER ── */
        .player-wrap {
            background: #f7f7f7;
            border-radius: 14px;
            padding: 12px 14px;
        }

        .player-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .btn-play {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0f3d25, #1a5c35);
            border: none;
            color: var(--gold-light);
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 12px rgba(15,61,37,0.3);
        }

        .btn-play:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 18px rgba(15,61,37,0.4);
        }

        .btn-play:active { transform: scale(0.96); }

        .time-display {
            font-size: 0.72rem;
            color: #888;
            white-space: nowrap;
            min-width: 80px;
            text-align: right;
        }

        /* Progress bar */
        .progress-wrap {
            position: relative;
            height: 6px;
            background: #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #0f3d25, var(--gold));
            border-radius: 10px;
            width: 0%;
            transition: width 0.1s linear;
            pointer-events: none;
        }

        .progress-thumb {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 14px;
            height: 14px;
            background: var(--gold);
            border-radius: 50%;
            left: 0%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .progress-wrap:hover .progress-thumb { opacity: 1; }

        /* Bottom volume row */
        .player-bottom {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }

        .volume-icon { font-size: 0.85rem; color: #aaa; }

        .volume-slider {
            -webkit-appearance: none;
            height: 3px;
            border-radius: 10px;
            background: #ddd;
            width: 70px;
            cursor: pointer;
            outline: none;
        }

        .volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 12px;
            height: 12px;
            background: #0f3d25;
            border-radius: 50%;
            cursor: pointer;
        }

        .playing-indicator {
            display: none;
            align-items: center;
            gap: 3px;
            margin-left: auto;
        }

        .playing-indicator.active { display: flex; }

        .playing-indicator span {
            display: block;
            width: 3px;
            background: var(--gold);
            border-radius: 2px;
            animation: bar 0.8s ease-in-out infinite;
        }

        .playing-indicator span:nth-child(1) { height: 8px;  animation-delay: 0s; }
        .playing-indicator span:nth-child(2) { height: 14px; animation-delay: 0.15s; }
        .playing-indicator span:nth-child(3) { height: 6px;  animation-delay: 0.3s; }
        .playing-indicator span:nth-child(4) { height: 12px; animation-delay: 0.1s; }

        @keyframes bar {
            0%, 100% { transform: scaleY(0.4); }
            50%       { transform: scaleY(1); }
        }

        /* ── MINI PLAYER (barre fixe en bas) ── */
        #mini-player {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: rgba(10, 46, 26, 0.97);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(201,168,76,0.3);
            padding: 12px 24px;
            display: none;
            align-items: center;
            gap: 16px;
            z-index: 1000;
            box-shadow: 0 -4px 24px rgba(0,0,0,0.4);
        }

        #mini-player.visible { display: flex; }

        #mini-player .mini-title {
            font-family: 'Playfair Display', serif;
            color: var(--gold-light);
            font-size: 0.9rem;
            min-width: 80px;
        }

        #mini-player .mini-progress-wrap {
            flex: 1;
            height: 4px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            cursor: pointer;
        }

        #mini-player .mini-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #1a5c35, var(--gold));
            border-radius: 10px;
            width: 0%;
            pointer-events: none;
        }

        #mini-player .mini-time {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.5);
            white-space: nowrap;
        }

        #mini-player .mini-btn {
            background: none;
            border: none;
            color: var(--gold-light);
            font-size: 1.3rem;
            cursor: pointer;
            padding: 0 4px;
            transition: transform 0.15s;
        }

        #mini-player .mini-btn:hover { transform: scale(1.15); }

        /* Stagger animation on load */
        .juz-col {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.5s ease forwards;
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <div class="site-header">
        <span class="moon">🌙</span>
        <h1>Degglou Kaamil</h1>
        <p>30 Juz • Récitation complète du Saint Coran</p>
    </div>

    <div class="container">
        <div class="row g-4">
            @foreach($juzs as $index => $item)
            <div class="col-md-4 col-sm-6 juz-col" style="animation-delay: {{ $index * 0.05 }}s">
                <div class="juz-card">
                    <div class="badge-juz">Juz {{ $index + 1 }}</div>
                    <h5>{{ $item->titre }}</h5>
                    <div class="time-info" id="saved-{{ $index }}">Chargement...</div>

                    {{-- Audio caché --}}
                    <audio id="audio-{{ $index }}"
                           data-index="{{ $index }}"
                           preload="metadata">
                        <source src="{{ asset('storage/audio/' . $item->audio_file) }}" type="audio/mpeg">
                    </audio>

                    <div class="player-wrap">
                        {{-- Contrôles --}}
                        <div class="player-controls">
                            <button class="btn-play" data-index="{{ $index }}" title="Lecture / Pause">
                                ▶
                            </button>

                            <div class="progress-wrap" data-index="{{ $index }}">
                                <div class="progress-fill" id="fill-{{ $index }}"></div>
                                <div class="progress-thumb" id="thumb-{{ $index }}"></div>
                            </div>

                            <div class="time-display" id="time-{{ $index }}">0:00 / 0:00</div>
                        </div>

                        {{-- Volume + indicator --}}
                        <div class="player-bottom">
                            <span class="volume-icon">🔊</span>
                            <input type="range" class="volume-slider"
                                   data-index="{{ $index }}"
                                   min="0" max="1" step="0.05" value="1">

                            <div class="playing-indicator" id="indicator-{{ $index }}">
                                <span></span><span></span><span></span><span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- MINI PLAYER fixe en bas --}}
    <div id="mini-player">
        <div class="mini-title" id="mini-title">—</div>
        <div class="mini-progress-wrap" id="mini-progress-wrap">
            <div class="mini-progress-fill" id="mini-progress-fill"></div>
        </div>
        <div class="mini-time" id="mini-time">0:00 / 0:00</div>
        <button class="mini-btn" id="mini-prev">⏮</button>
        <button class="mini-btn" id="mini-play">▶</button>
        <button class="mini-btn" id="mini-next">⏭</button>
    </div>

    <script>
        // ── Utilitaires ──
        const fmt = s => {
            if (!s || isNaN(s)) return '0:00';
            const m = Math.floor(s / 60);
            const sec = Math.floor(s % 60);
            return `${m}:${sec.toString().padStart(2, '0')}`;
        };

        const audios   = document.querySelectorAll('audio[data-index]');
        const total    = audios.length;
        let currentIdx = null;

        // ── Restaurer les positions sauvegardées ──
        audios.forEach((audio, i) => {
            const saved = parseFloat(localStorage.getItem(`juz_time_${i}`));
            const savedInfo = document.getElementById(`saved-${i}`);

            audio.addEventListener('loadedmetadata', () => {
                if (saved && saved > 0) {
                    audio.currentTime = saved;
                    savedInfo.textContent = `Reprise à ${fmt(saved)}`;
                } else {
                    savedInfo.textContent = `Durée : ${fmt(audio.duration)}`;
                }
                document.getElementById(`time-${i}`).textContent =
                    `${fmt(audio.currentTime)} / ${fmt(audio.duration)}`;
            });
        });

        // ── Lecture / Pause ──
        function playAudio(i) {
            // Pause l'audio actuellement joué
            if (currentIdx !== null && currentIdx !== i) {
                pauseAudio(currentIdx);
            }
            const audio = document.getElementById(`audio-${i}`);
            audio.play();
            currentIdx = i;
            document.querySelector(`.btn-play[data-index="${i}"]`).textContent = '⏸';
            document.getElementById(`indicator-${i}`).classList.add('active');

            // Mini player
            const miniPlayer = document.getElementById('mini-player');
            miniPlayer.classList.add('visible');
            document.getElementById('mini-title').textContent = `Juz ${i + 1}`;
            document.getElementById('mini-play').textContent = '⏸';
        }

        function pauseAudio(i) {
            const audio = document.getElementById(`audio-${i}`);
            audio.pause();
            document.querySelector(`.btn-play[data-index="${i}"]`).textContent = '▶';
            document.getElementById(`indicator-${i}`).classList.remove('active');
            document.getElementById('mini-play').textContent = '▶';
        }

        // ── Boutons play dans les cards ──
        document.querySelectorAll('.btn-play').forEach(btn => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.index);
                const audio = document.getElementById(`audio-${i}`);
                if (audio.paused) { playAudio(i); } else { pauseAudio(i); }
            });
        });

        // ── Mise à jour de la progression ──
        audios.forEach((audio, i) => {
            audio.addEventListener('timeupdate', () => {
                const pct = audio.duration ? (audio.currentTime / audio.duration) * 100 : 0;

                // Card progress
                document.getElementById(`fill-${i}`).style.width  = pct + '%';
                document.getElementById(`thumb-${i}`).style.left  = pct + '%';
                document.getElementById(`time-${i}`).textContent  =
                    `${fmt(audio.currentTime)} / ${fmt(audio.duration)}`;

                // Sauvegarder la position (toutes les 5s environ)
                localStorage.setItem(`juz_time_${i}`, audio.currentTime);

                // Mini player
                if (i === currentIdx) {
                    document.getElementById('mini-progress-fill').style.width = pct + '%';
                    document.getElementById('mini-time').textContent =
                        `${fmt(audio.currentTime)} / ${fmt(audio.duration)}`;
                }
            });

            // Fin de lecture → passer au suivant
            audio.addEventListener('ended', () => {
                localStorage.removeItem(`juz_time_${i}`);
                document.getElementById(`saved-${i}`).textContent = 'Terminé ✓';
                pauseAudio(i);
                if (i + 1 < total) { playAudio(i + 1); }
            });
        });

        // ── Clic sur la barre de progression (cards) ──
        document.querySelectorAll('.progress-wrap').forEach(bar => {
            bar.addEventListener('click', e => {
                const i = parseInt(bar.dataset.index);
                const audio = document.getElementById(`audio-${i}`);
                if (!audio.duration) return;
                const rect = bar.getBoundingClientRect();
                const pct  = (e.clientX - rect.left) / rect.width;
                audio.currentTime = pct * audio.duration;
            });
        });

        // ── Volume ──
        document.querySelectorAll('.volume-slider').forEach(slider => {
            slider.addEventListener('input', () => {
                const i = parseInt(slider.dataset.index);
                document.getElementById(`audio-${i}`).volume = slider.value;
            });
        });

        // ── Mini player contrôles ──
        document.getElementById('mini-play').addEventListener('click', () => {
            if (currentIdx === null) return;
            const audio = document.getElementById(`audio-${currentIdx}`);
            if (audio.paused) { playAudio(currentIdx); } else { pauseAudio(currentIdx); }
        });

        document.getElementById('mini-prev').addEventListener('click', () => {
            if (currentIdx > 0) { pauseAudio(currentIdx); playAudio(currentIdx - 1); }
        });

        document.getElementById('mini-next').addEventListener('click', () => {
            if (currentIdx < total - 1) { pauseAudio(currentIdx); playAudio(currentIdx + 1); }
        });

        // Clic sur la barre du mini player
        document.getElementById('mini-progress-wrap').addEventListener('click', e => {
            if (currentIdx === null) return;
            const audio = document.getElementById(`audio-${currentIdx}`);
            if (!audio.duration) return;
            const rect = e.currentTarget.getBoundingClientRect();
            audio.currentTime = ((e.clientX - rect.left) / rect.width) * audio.duration;
        });
    </script>

</body>
</html>