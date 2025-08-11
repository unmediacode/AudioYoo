<?php

// Variables del elemento
$title = $props['title'];
$description = isset($props['description']) ? $props['description'] : '';
$audio_url = $props['audio_url'];
$show_title = $props['show_title'];
$custom_controls = $props['custom_controls'];
$show_progress = $props['show_progress'];
$show_time = $props['show_time'];
$autoplay = $props['autoplay'];
$loop = $props['loop'];
$volume = $props['volume'] ?: 0.8;
$cover_image = isset($props['cover_image']) ? $props['cover_image'] : '';
$style_variant = isset($props['style_variant']) ? strtolower($props['style_variant']) : 'audioyoo';


$uniqid = uniqid('audio_');

// Atributos del contenedor
$el = $this->el($props['html_element'] ?: 'div', [
    'class' => [
        'el-element',
        'simple-audio-player-custom',
        'sap--' . $style_variant,
        $props['class']
    ],
    'data-style-variant' => $style_variant,
]);

?>
<?php // estilos movidos a assets/audioyoo.css ?>

<?= $el($props, $attrs) ?>

    <?php if ($style_variant !== 'audioyoo'): ?>
        <?php if ($show_title && $title): ?>
            <div class="audio-title">
                <?= $title ?>
            </div>
        <?php endif ?>

        <?php if (!empty($description)): ?>
            <div class="audio-desc">
                <?= $description ?>
            </div>
        <?php endif ?>
    <?php endif; ?>

    <?php if ($audio_url): ?>

        <?php if ($custom_controls): ?>
            <!-- AudioYoo: audio + custom controls -->
            <div class="ay-player" data-volume="<?= floatval($volume) ?>" <?= !empty($cover_image) ? 'style="--ay-cover: url(\'' . htmlspecialchars($cover_image, ENT_QUOTES) . '\')"' : '' ?>>
                <?php if ($style_variant === 'audioyoo'): ?>
                    <?php if ($show_title && $title): ?>
                        <div class="audio-title">
                            <?= $title ?>
                        </div>
                    <?php endif ?>
                    <?php if (!empty($description)): ?>
                        <div class="audio-desc">
                            <?= $description ?>
                        </div>
                    <?php endif ?>
                <?php endif; ?>
                <?php if ($style_variant === 'simpleyoo'): ?>
                    <div class="ay-cover<?= empty($cover_image) ? ' no-image' : '' ?>" aria-hidden="true">
                        <?php if (!empty($cover_image)): ?>
                            <img src="<?= $cover_image ?>" alt="Carátula del audio">
                        <?php endif; ?>
                    </div>
                <?php elseif (!empty($cover_image)): ?>
                    <div class="ay-cover" aria-hidden="true">
                        <img src="<?= $cover_image ?>" alt="Carátula del audio">
                    </div>
                <?php endif; ?>
                <button class="ay-btn ay-play" aria-label="Play/Pause">
                    <span class="material-icons ay-icon ay-icon-play" aria-hidden="true">play_arrow</span>
                    <span class="material-icons ay-icon ay-icon-pause" style="display:none;" aria-hidden="true">pause</span>
                </button>

                <?php if ($show_progress): ?>
                <div class="ay-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                    <div class="ay-progress-fill"></div>
                    <div class="ay-progress-knob" aria-hidden="true"></div>
                </div>
                <?php endif; ?>

                <?php if ($show_time): ?>
                <div class="ay-time">
                    <span class="ay-current">0:00</span>
                    <span class="ay-sep">/</span>
                    <span class="ay-duration">0:00</span>
                </div>
                <?php endif; ?>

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
            <!-- Native controls fallback -->
            <audio controls preload="metadata" <?= $autoplay ? 'autoplay' : '' ?> <?= $loop ? 'loop' : '' ?> style="width:100%; margin: 10px 0;">
                <source src="<?= $audio_url ?>" type="audio/mpeg">
                <source src="<?= $audio_url ?>" type="audio/wav">
                <source src="<?= $audio_url ?>" type="audio/ogg">
                Tu navegador no soporta el elemento de audio.
            </audio>
        <?php endif; ?>
        
    <?php else: ?>
        <div class="audio-error">
            📁 Por favor, selecciona un archivo de audio en la configuración del elemento.
        </div>
    <?php endif ?>

<?= $el->end() ?>

