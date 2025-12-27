<?php
$content = get_sub_field('full_width_block_content') ? get_sub_field('full_width_block_content') : '';
$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
?>

<section class="component--full-width-block">
    <div class="bg-color" style="<?php echo esc_attr($background_color); ?>">
        <?php echo $content; ?>
    </div>
</section>