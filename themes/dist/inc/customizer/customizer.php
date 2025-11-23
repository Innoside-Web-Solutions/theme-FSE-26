<?php

add_action('customize_register', function ($customizer) {
    $customizer->remove_section('custom_css');
});

