<?php

// Variables del elemento
$title = $props['title'];
$audio_url = $props['audio_url'];
$show_title = $props['show_title'];
$custom_controls = $props['custom_controls'];
$show_progress = $props['show_progress'];
$show_time = $props['show_time'];
$autoplay = $props['autoplay'];
$loop = $props['loop'];
$volume = $props['volume'] ?: 0.8;
$cover_image = isset($props['cover_image']) ? $props['cover_image'] : '';
$style_variant = isset($props['style_variant']) ? $props['style_variant'] : 'audioyoo';


$uniqid = uniqid('audio_');

// Atributos del contenedor
$el = $this->el($props['html_element'] ?: 'div', [
    'class' => [
        'el-element',
        'simple-audio-player-custom',
        'sap--' . $style_variant,
        $props['class']
    ]
]);

?>

<style>
/* Reproductor de Audio Moderno */
.simple-audio-player-custom {
    max-width: 100%;
    margin: 20px auto;
    padding: 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    position: relative;
    overflow: hidden;
}

/* Efecto de cristal */
.simple-audio-player-custom::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    z-index: 1;
}

.simple-audio-player-custom > * {
    position: relative;
    z-index: 2;
}

.simple-audio-player-custom .audio-title {
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 1.4em;
    text-align: center;
    color: #ffffff;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    letter-spacing: 0.5px;
}

.simple-audio-player-custom .native-audio {
    width: 100%;
    margin: 15px 0;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

/* ===== Custom controls (AudioYoo) ===== */
.ay-player {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 10px 0;
}

.ay-cover {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    overflow: hidden;
    flex: 0 0 64px;
    box-shadow: 0 6px 20px rgba(0,0,0,.15);
    border: 1px solid rgba(255,255,255,.25);
}
.ay-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }

.ay-btn {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.95);
    color: #667eea;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0,0,0,.12);
    transition: transform .2s ease, box-shadow .2s ease;
}

.ay-btn:hover { transform: scale(1.04); box-shadow: 0 8px 24px rgba(0,0,0,.16); }

.ay-icon { width: 0; height: 0; border-style: solid; display: inline-block; }
.ay-icon-play { border-width: 10px 0 10px 16px; border-color: transparent transparent transparent currentColor; }
.ay-icon-pause { position: relative; width: 16px; height: 16px; display: inline-block; }
.ay-icon-pause::before, .ay-icon-pause::after { content: ''; position: absolute; top: 0; width: 4px; height: 16px; background: currentColor; }
.ay-icon-pause::before { left: 0; }
.ay-icon-pause::after { right: 0; }

.ay-progress { position: relative; flex: 1; height: 8px; background: rgba(255,255,255,.35); border-radius: 6px; cursor: pointer; overflow: hidden; }
.ay-progress-fill { position: absolute; left: 0; top: 0; bottom: 0; width: 0%; background: rgba(255,255,255,.95); border-radius: 6px; transition: width .1s linear; }

.ay-time { display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,.95); font-weight: 600; font-size: .9em; }
.ay-sep { opacity: .75; }

.ay-volume { display: flex; align-items: center; gap: 8px; }
.ay-volume-slider { width: 90px; accent-color: #667eea; }

/* Visual state when playing */
.ay-player.is-playing .ay-btn {
    box-shadow: 0 0 0 3px rgba(255,255,255,.55), 0 8px 24px rgba(0,0,0,.18);
}
.ay-player.is-playing .ay-progress-fill {
    background: #fff;
}

/* ===== Variantes de estilo ===== */
/* AudioYoo (moderno) ya coincide con los estilos por defecto */
.sap--audioyoo .ay-volume-slider { accent-color: #667eea; }

/* SimpleYoo (minimalista) */
.sap--simpleyoo {
    background: transparent;
    box-shadow: none;
    padding: 0;
}
.sap--simpleyoo::before { display: none; }
.sap--simpleyoo .audio-title { color: #222; text-shadow: none; margin-bottom: 10px; }

/* Layout square cover */
.sap--simpleyoo .ay-player { position: relative; display: block; padding: 0; max-width: 480px; margin: 0 auto; }
.sap--simpleyoo .ay-cover { width: 100%; height: auto; border-radius: 12px; overflow: hidden; flex: none; box-shadow: none; border: none; aspect-ratio: 1 / 1; }
.sap--simpleyoo .ay-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }

/* Centered play button over cover */
.sap--simpleyoo .ay-btn { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 72px; height: 72px; background: rgba(0,0,0,.6); color: #fff; box-shadow: 0 8px 24px rgba(0,0,0,.25); }
.sap--simpleyoo .ay-btn:hover { transform: translate(-50%, -50%) scale(1.04); }
.sap--simpleyoo .ay-icon-play { border-color: transparent transparent transparent currentColor; }

/* Hide all other controls */
.sap--simpleyoo .ay-progress,
.sap--simpleyoo .ay-time,
.sap--simpleyoo .ay-volume { display: none !important; }

/* Playing state glow */
.sap--simpleyoo .ay-player.is-playing .ay-btn { box-shadow: 0 0 0 6px rgba(255,255,255,.25), 0 8px 24px rgba(0,0,0,.35); }

.audio-error {
    background: rgba(231, 76, 60, 0.15);
    color: #ffffff;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border: 1px solid rgba(231, 76, 60, 0.3);
    backdrop-filter: blur(10px);
    font-weight: 500;
}

/* Animación sutil */
.simple-audio-player-custom {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .simple-audio-player-custom {
        margin: 15px auto;
        padding: 20px;
        border-radius: 12px;
    }
    
    .simple-audio-player-custom .audio-title {
        font-size: 1.2em;
        margin-bottom: 15px;
    }
}

/* Hover effect */
.simple-audio-player-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
}
/* Hover más sutil para SimpleYoo */
.sap--simpleyoo:hover { box-shadow: 0 10px 24px rgba(0,0,0,.10); }
</style>

<?= $el($props, $attrs) ?>

    <?php if ($show_title && $title): ?>
        <div class="audio-title">
            <?= $title ?>
        </div>
    <?php endif ?>

    <?php if ($audio_url): ?>

        <!-- AudioYoo: audio + custom controls -->
        <div class="ay-player" data-volume="<?= floatval($volume) ?>">
            <?php if (!empty($cover_image)): ?>
            <div class="ay-cover" aria-hidden="true">
                <img src="<?= $cover_image ?>" alt="Carátula del audio">
            </div>
            <?php endif; ?>
            <button class="ay-btn ay-play" aria-label="Play/Pause">
                <span class="ay-icon ay-icon-play"></span>
                <span class="ay-icon ay-icon-pause" style="display:none;"></span>
            </button>

            <div class="ay-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <div class="ay-progress-fill"></div>
            </div>

            <div class="ay-time">
                <span class="ay-current">0:00</span>
                <span class="ay-sep">/</span>
                <span class="ay-duration">0:00</span>
            </div>

            <div class="ay-volume">
                <input type="range" class="ay-volume-slider" min="0" max="1" step="0.01" value="<?= floatval($volume) ?>">
            </div>

            <audio 
                class="ay-audio"
                preload="metadata"
                <?= $autoplay ? 'autoplay' : '' ?>
                <?= $loop ? 'loop' : '' ?>
            >
                <source src="<?= $audio_url ?>" type="audio/mpeg">
                <source src="<?= $audio_url ?>" type="audio/wav">
                <source src="<?= $audio_url ?>" type="audio/ogg">
                Tu navegador no soporta el elemento de audio.
            </audio>
        </div>
        
    <?php else: ?>
        <div class="audio-error">
            📁 Por favor, selecciona un archivo de audio en la configuración del elemento.
        </div>
    <?php endif ?>

<?= $el->end() ?>

