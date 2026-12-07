<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteo Navideño</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<div class="max-w-5xl mx-auto px-4 py-10">

    <!-- Encabezado -->
    <div class="text-center mb-10">
        <div class="text-5xl mb-3">🎄</div>
        <h1 class="text-3xl font-black text-slate-800">
            Intercambio Navideño
        </h1>
        <p class="text-slate-500 mt-2">
            Administra los participantes y realiza el sorteo.
        </p>
    </div>

    <!-- Mensajes -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-5 p-4 bg-green-100 text-green-800 rounded-xl">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-xl">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Estadísticas -->
    <div class="grid grid-cols-2 gap-4 mb-6">

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Participantes</p>
            <p class="text-3xl font-black text-slate-800">
                <?= $total ?>
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Estado del sorteo</p>

            <?php if ($sorteo_realizado): ?>
                <p class="text-lg font-bold text-green-600 mt-1">
                    ✓ Realizado
                </p>
            <?php else: ?>
                <p class="text-lg font-bold text-amber-600 mt-1">
                    Pendiente
                </p>
            <?php endif; ?>
        </div>

    </div>

    <!-- Registrar participante -->
    <?php if (!$sorteo_realizado): ?>

        <div class="bg-white rounded-2xl p-6 shadow-sm mb-6">

            <h2 class="font-bold text-lg text-slate-800 mb-4">
                Agregar participante
            </h2>

            <form action="<?= base_url('sorteo/participantes') ?>"
                  method="POST"
                  class="flex flex-col sm:flex-row gap-3">

                <?= csrf_field() ?>

                <input
                    type="text"
                    name="nombre"
                    maxlength="150"
                    required
                    placeholder="Nombre del participante"
                    class="flex-1 border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-red-500"
                >

                <button
                    type="submit"
                    class="bg-red-700 hover:bg-red-800 text-white font-bold px-6 py-3 rounded-xl transition">
                    + Agregar
                </button>

            </form>

        </div>

    <?php endif; ?>

    <!-- Listado -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h2 class="font-bold text-lg text-slate-800">
                Lista de participantes
            </h2>
        </div>

        <?php if (empty($participantes)): ?>

            <div class="text-center py-12 text-slate-400">
                <div class="text-4xl mb-3">🎁</div>
                Todavía no hay participantes registrados.
            </div>

        <?php else: ?>

            <div class="divide-y divide-slate-100">

                <?php foreach ($participantes as $index => $participante): ?>

                    <div class="flex items-center justify-between px-6 py-4">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold">
                                <?= $index + 1 ?>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-800">
                                    <?= esc($participante['nombre']) ?>
                                </p>
                                <p class="text-xs text-slate-400">
                                    Participante registrado
                                </p>
                            </div>

                        </div>

                        <?php if (!$sorteo_realizado): ?>

                            <form action="<?= base_url('sorteo/eliminar/'.$participante['id']) ?>"
                                  method="POST"
                                  onsubmit="return confirm('¿Eliminar este participante?')">

                                <?= csrf_field() ?>

                                <button type="submit"
                                    class="text-red-500 hover:bg-red-50 px-3 py-2 rounded-lg text-sm">
                                    Eliminar
                                </button>

                            </form>
                        
                            <?php else: ?>

                                <?php
                                    $enlace = base_url('regalo/' . $participante['token']);

                                    $mensaje = "¡Hola! 🎄 Ya puedes descubrir a quién te toca regalar en nuestro intercambio navideño. Entra aquí: " . $enlace;
                                ?>

                                <div class="flex items-center gap-2">

                                    <button
                                        type="button"
                                        onclick="copiarEnlace(this)"
                                        data-url="<?= esc($enlace, 'attr') ?>"
                                        class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-sm font-semibold">
                                        <i class="fa fa-copy"></i>
                                        Copiar
                                    </button>

                                    <a
                                        href="https://wa.me/?text=<?= rawurlencode($mensaje) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="px-3 py-2 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 text-sm font-semibold">
                                        WhatsApp
                                    </a>

                                </div>

                            <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <!-- Botón sortear -->
        <?php if (!$sorteo_realizado && $total >= 2): ?>

            <div class="p-6 bg-slate-50 border-t border-slate-100">

                <form action="<?= base_url('sorteo/realizar') ?>"
                      method="POST"
                      onsubmit="return confirm('¿Estás seguro? Una vez realizado, el sorteo no podrá repetirse.')">

                    <?= csrf_field() ?>

                    <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-black py-4 rounded-xl transition shadow-lg">
                        🎁 REALIZAR SORTEO
                    </button>

                </form>

                <p class="text-center text-xs text-slate-400 mt-3">
                    Esta acción asignará aleatoriamente un destinatario a cada participante.
                </p>

            </div>

        <?php endif; ?>

        <?php if ($sorteo_realizado): ?>
            <div class="p-6 bg-green-50 text-center">
                <p class="text-green-800 font-bold">
                    🎉 ¡El sorteo ya está realizado!
                </p>
                <p class="text-green-700 text-sm mt-1">
                    Los participantes ya pueden consultar sus resultados.
                </p>
            </div>
        <?php endif; ?>

    </div>

</div>

<script>
    
async function copiarEnlace(boton) {
    const enlace = boton.dataset.url;

    try {
        await navigator.clipboard.writeText(enlace);

        const textoOriginal = boton.innerHTML;

        boton.innerHTML = '✓ Copiado';
        
        setTimeout(() => {
            boton.innerHTML = textoOriginal;
        }, 2000);

    } catch (error) {
        alert('No fue posible copiar el enlace.');
    }
}

</script>

</body>
</html>