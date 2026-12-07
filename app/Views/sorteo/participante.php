<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tu regalo navideño 🎁</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-deep: #071b16;
            --bg-mid: #0f352b;
            --gold: #f6c453;
            --gold-bright: #ffe08a;
            --red-base: #c62828;
            --red-light: #e53935;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 50% 18%, rgba(246, 196, 83, 0.14), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(229, 57, 53, 0.14), transparent 45%),
                linear-gradient(160deg, var(--bg-mid) 0%, var(--bg-deep) 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .font-display {
            font-family: 'Fraunces', Georgia, serif;
        }

        /* Resplandor detrás de la caja */
        .gift-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .gift-glow {
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(246, 196, 83, 0.28) 0%, rgba(246, 196, 83, 0) 70%);
            filter: blur(12px);
            transition: transform 0.6s ease, opacity 0.6s ease;
            pointer-events: none;
        }

        .gift-wrapper:hover .gift-glow {
            transform: scale(1.15);
            opacity: 1;
        }

        .gift {
            width: 190px;
            height: 160px;
            position: relative;
            margin: auto;
            cursor: pointer;
            animation: floatGift 3.2s ease-in-out infinite;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            user-select: none;
        }

        .gift:hover {
            animation-play-state: paused;
            transform: scale(1.06) rotate(-1.5deg);
        }

        @keyframes floatGift {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }

        .gift-box {
            position: absolute;
            bottom: 0;
            width: 190px;
            height: 122px;
            background: linear-gradient(135deg, #d32f2f 0%, #9e1b1b 100%);
            border-radius: 8px;
            box-shadow:
                0 18px 35px rgba(0, 0, 0, 0.45),
                inset 0 2px 4px rgba(255, 255, 255, 0.2);
        }

        /* Cinta vertical */
        .gift-box::before {
            content: "";
            position: absolute;
            width: 30px;
            height: 100%;
            background: linear-gradient(90deg, #e0a82e 0%, var(--gold-bright) 50%, #d49b22 100%);
            left: 80px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
        }

        .gift-lid {
            position: absolute;
            top: 20px;
            left: -10px;
            width: 210px;
            height: 38px;
            background: linear-gradient(135deg, #ef5350 0%, #c62828 100%);
            border-radius: 7px;
            z-index: 2;
            box-shadow:
                0 6px 14px rgba(0, 0, 0, 0.3),
                inset 0 2px 3px rgba(255, 255, 255, 0.35);
            transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.6s ease;
        }

        .gift-lid::before {
            content: "";
            position: absolute;
            left: 90px;
            width: 30px;
            height: 100%;
            background: linear-gradient(90deg, #e0a82e 0%, var(--gold-bright) 50%, #d49b22 100%);
        }

        /* Moño dorado con dos lazadas */
        .ribbon {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            width: 84px;
            height: 34px;
            z-index: 3;
            pointer-events: none;
        }

        .ribbon::before,
        .ribbon::after {
            content: "";
            position: absolute;
            top: 2px;
            width: 38px;
            height: 26px;
            border: 6px solid var(--gold);
            border-radius: 50% 50% 10% 50%;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.25);
        }

        .ribbon::before {
            left: 2px;
            transform: rotate(-18deg);
        }

        .ribbon::after {
            right: 2px;
            border-radius: 50% 50% 50% 10%;
            transform: rotate(18deg);
        }

        .ribbon-knot {
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 18px;
            background: linear-gradient(180deg, var(--gold-bright), #d49b22);
            border-radius: 5px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .gift.open {
            animation: none;
            pointer-events: none;
        }

        .gift.open .gift-lid {
            transform: translateY(-105px) translateX(-12px) rotate(-18deg);
            opacity: 0;
        }

        .gift.open .gift-box {
            transform: scale(0.95);
            opacity: 0.35;
            transition: transform 0.7s ease, opacity 0.7s ease;
        }

        /* Tarjeta de resultado */
        .result {
            opacity: 0;
            transform: translateY(24px) scale(0.97);
            transition: all 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .result.show {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .result-card {
            background: linear-gradient(180deg, #ffffff 0%, #fff9f5 100%);
            border: 2px solid rgba(246, 196, 83, 0.65);
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.55),
                0 0 0 6px rgba(255, 255, 255, 0.06);
        }

        /* Nieve */
        .snow {
            position: fixed;
            top: -24px;
            color: rgba(255, 255, 255, 0.75);
            animation: fall linear infinite;
            pointer-events: none;
            z-index: 5;
        }

        @keyframes fall {
            0% {
                transform: translateY(0) translateX(0);
            }
            50% {
                transform: translateY(55vh) translateX(14px);
            }
            100% {
                transform: translateY(112vh) translateX(-10px);
            }
        }

        /* Partículas festivas al abrir */
        .sparkle {
            position: fixed;
            pointer-events: none;
            z-index: 30;
            animation: popOut 1.1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes popOut {
            0% {
                opacity: 1;
                transform: translate(0, 0) scale(0.5) rotate(0deg);
            }
            100% {
                opacity: 0;
                transform: translate(var(--dx), var(--dy)) scale(1.2) rotate(var(--rot));
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center text-white px-5 py-10">

    <div id="snow-container" aria-hidden="true"></div>

    <main class="text-center max-w-md w-full relative z-20">

        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-amber-300/30 text-amber-200 uppercase tracking-widest text-[11px] font-bold mb-5 backdrop-blur-sm">
            <span>🎄</span>
            <span>Intercambio navideño</span>
        </div>

        <h1 class="font-display text-3xl sm:text-4xl font-black mb-3 tracking-tight text-white">
            ¡Hola, <span class="text-amber-300"><?= esc($participante['nombre']) ?></span>!
        </h1>

        <p id="subtitle" class="text-emerald-100/90 text-sm sm:text-base mb-8 leading-relaxed">
            Tu amigo secreto ya tiene listo su detalle.
            ¿Estás listo para descubrir a quién te toca?
        </p>

        <!-- Regalo -->
        <div id="giftStage" class="transition-all duration-500">
            <div class="gift-wrapper">
                <div class="gift-glow"></div>
                <div id="gift" class="gift" role="button" tabindex="0" aria-label="Abrir regalo" onclick="abrirRegalo()" onkeydown="if(event.key==='Enter'||event.key===' ') { event.preventDefault(); abrirRegalo(); }">
                    <div class="gift-box"></div>
                    <div class="gift-lid"></div>
                    <div class="ribbon">
                        <div class="ribbon-knot"></div>
                    </div>
                </div>
            </div>

            <p id="instruction" class="mt-4 text-amber-200 font-semibold text-sm sm:text-base">
                🎁 Haz clic en la caja para abrir tu regalo
            </p>
        </div>

        <!-- Resultado -->
        <div id="result" class="result mt-6 hidden">

            <p class="text-amber-200/90 text-xs uppercase tracking-widest font-bold mb-3">
                ¡Te toca regalarle a...!
            </p>

            <div class="result-card text-red-700 rounded-3xl px-7 py-8">

                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center text-3xl shadow-inner">
                    🎅
                </div>

                <h2 id="nombreResultado" class="font-display text-3xl sm:text-4xl font-black text-red-700 break-words">
                </h2>

            </div>

            <div class="mt-6 space-y-2">
                <p class="text-emerald-100 text-sm font-medium">
                    ¡No olvides guardar el secreto! 🤫
                </p>
                <p class="text-emerald-200/75 text-xs">
                    Puedes volver a entrar a este enlace cuando quieras para consultar tu resultado.
                </p>
            </div>

        </div>

        <p id="error" role="alert" class="mt-5 px-4 py-2.5 rounded-xl bg-red-950/70 border border-red-400/40 text-red-200 text-sm hidden"></p>

        <footer class="text-emerald-200/60 text-xs mt-12">
            Hecho con ❤️ para esta Navidad
        </footer>

    </main>

    <script>
        const token = <?= json_encode($participante['token']) ?>;
        const csrfName = <?= json_encode(csrf_token()) ?>;
        let csrfHash = <?= json_encode(csrf_hash()) ?>;

        let procesando = false;

        async function abrirRegalo() {
            if (procesando) return;
            procesando = true;

            const gift = document.getElementById('gift');
            const instruction = document.getElementById('instruction');
            const error = document.getElementById('error');

            error.classList.add('hidden');
            error.textContent = '';

            gift.classList.add('open');
            instruction.textContent = '✨ Preparando tu sorpresa...';

            try {
                const formData = new FormData();
                formData.append('token', token);
                formData.append(csrfName, csrfHash);

                const response = await fetch(
                    '<?= base_url('regalo/descubrir') ?>',
                    {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                const data = await response.json();

                // Si tu backend devuelve un nuevo hash CSRF, lo actualizamos
                if (data.csrfHash) {
                    csrfHash = data.csrfHash;
                }

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'No se pudo obtener el resultado.');
                }

                setTimeout(() => {
                    document.getElementById('giftStage').classList.add('hidden');
                    document.getElementById('subtitle').textContent = '¡Aquí tienes el nombre de tu intercambio!';
                    document.getElementById('nombreResultado').textContent = data.nombre;

                    const result = document.getElementById('result');
                    result.classList.remove('hidden');

                    lanzarDestellos();

                    setTimeout(() => {
                        result.classList.add('show');
                    }, 50);

                    instruction.textContent = '🎉 ¡Tu amigo secreto es!';
                }, 750);

            } catch (e) {
                gift.classList.remove('open');
                instruction.textContent = '🎁 Intenta abrir tu regalo nuevamente';

                error.textContent = e.message;
                error.classList.remove('hidden');

                procesando = false;
            }
        }

        function lanzarDestellos() {
            const emojis = ['✨', '🎄', '⭐', '🎁', '❄️'];
            const originX = window.innerWidth / 2;
            const originY = window.innerHeight * 0.45;

            for (let i = 0; i < 22; i++) {
                const el = document.createElement('span');
                el.className = 'sparkle text-lg sm:text-xl';
                el.textContent = emojis[i % emojis.length];

                const angle = (Math.PI * 2 * i) / 22 + (Math.random() * 0.3);
                const distance = 90 + Math.random() * 140;
                const dx = Math.cos(angle) * distance + 'px';
                const dy = Math.sin(angle) * distance - 30 + 'px';
                const rot = (Math.random() * 180 - 90) + 'deg';

                el.style.left = originX + 'px';
                el.style.top = originY + 'px';
                el.style.setProperty('--dx', dx);
                el.style.setProperty('--dy', dy);
                el.style.setProperty('--rot', rot);

                document.body.appendChild(el);
                setTimeout(() => el.remove(), 1150);
            }
        }

        function crearNieve() {
            const container = document.getElementById('snow-container');

            for (let i = 0; i < 32; i++) {
                const snow = document.createElement('div');
                snow.className = 'snow';
                snow.textContent = i % 3 === 0 ? '•' : '❄';

                snow.style.left = Math.random() * 100 + '%';
                snow.style.animationDuration = (6 + Math.random() * 8) + 's';
                snow.style.animationDelay = (Math.random() * 8) + 's';
                snow.style.fontSize = (10 + Math.random() * 14) + 'px';

                container.appendChild(snow);
            }
        }

        crearNieve();
    </script>

</body>
</html>