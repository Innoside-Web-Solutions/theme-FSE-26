<?php


/**
 * Video Header Block template.
 *
 * @param array $block The block settings and attributes.
 */


/**
 * Anker übergeben, der im Gutenberg-Editor eingegeben werden kann
 */
$anchor = '';
if (isset($block['anchor'])) {
    $anchor = 'id="' . esc_attr($block['anchor']) . '" ';
}


/**
 * CSS Klassen übergeben, die im Gutenberg Editor eingegeben werden können
 */


$lighed_menu = get_field('lighted_menu');


$class_name = 'tsc-video-header alignfull';
if ($lighed_menu == true) {
    $class_name .= " no-body-spacing";
}
if (isset($block['className'])) {
    $class_name .= ' ' . $block['className'];
}
/**
 * Block Attribute übergeben
 * Overlay Attribute übergeben
 */
$overlay_class_name = "video-overlay";


if (isset($block['backgroundColor'])) {
    $class_name .= ' has-' . $block['backgroundColor'] . '-background-color';
}
if (isset($block['textColor'])) {
    $class_name .= ' has-' . $block['textColor'] . '-color';
}

?>


    <div <?php echo esc_attr($anchor); ?>class="<?php echo esc_attr($class_name); ?>"
        <?php
        /**
         * hole die Spacing Values aus dem Array Block und setze diese nach Modifikation als Inline Style
         */
        if (isset($block['style'])) {
            if ($spacing_values = get_spacing_values($block)) {
                echo "style='{$spacing_values}'";
            }
        }
        ?>>


        <?php
        $header_video = get_field('header_video');
        if ($header_video): ?>
            <video autoplay muted loop playsinline>
                <source src="<?php echo esc_url($header_video['url']); ?>"
                        type="<?php echo esc_attr($header_video['mime_type']); ?>">
            </video>

            <?php if ($overlay_color = get_field('overlay_color')): ?>
                <span class="<?php echo $overlay_class_name; ?>" style="background-color: <?php echo $overlay_color ?>"></span>
            <?php endif; ?>


            <div class="video-content">
                <InnerBlocks/>
            </div>
        <?php endif; ?>

    </div>

<?php if ($lighed_menu == true): ?>

    <script>
        // klasse setzen für lighted main-nav
        document.addEventListener('DOMContentLoaded', function () {
            const nav = document.getElementById('navbar'); // Dein Menü
            if (nav) {
                nav.classList.add('full-size-pageheader-menu');
                nav.classList.add('lighted');
            }
        });
    </script>

<?php endif; ?>