<?php
/**
 * Block Content Handler
 */

function edma_block_image_process($img) {
    global $CFG;
    $old_url_1 = 'https://edma.ddev.site/';
    $old_url_2 = 'http://localhost/moodle/edma/';
    $new_url = $CFG->wwwroot.'/';

    if (strpos($img, $old_url_1) !== false) {
        $img = str_replace($old_url_1, $new_url, $img);
        return $img;
    } elseif (strpos($img, $old_url_2) !== false) {
        $img = str_replace($old_url_2, $new_url, $img);
        return $img;
    } else {
        return $img;
    }
}
