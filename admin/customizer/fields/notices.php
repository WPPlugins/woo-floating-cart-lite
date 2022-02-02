<?php
$fields[] = array(
    'id'          => 'override_woo_notices',
    'section'     => 'notices',
    'label'       => esc_html__( 'Override WooCommerce Notice Colors', 'woo-floating-cart' ),
    'type'        => 'radio-buttonset',
    'choices'     => array(
        '1' => esc_attr__( 'Enable', 'woo-floating-cart' ),
        '0' => esc_attr__( 'Disable', 'woo-floating-cart' )
    ),
    'default'     => '1'
);

$fields[] = array(
    'id'        => 'woo_notice_font_size',
    'section'   => 'notices',
    'label'   => esc_html__( 'Woo Notice Font Size', 'woo-floating-cart' ),
    'type'      => 'slider',
    'choices'   => array(
        'min'  => '9',
        'max'  => '20',
        'step' => '1',
        'suffix' => 'px'
    ),
    'default'   => '13',
    'transport' => 'auto',
    'output' => array(
        array(
            'element' => ':root',
            'property' => '--xt-woofc-notice-font-size',
            'value_pattern' => '$px'
        )
    ),
    'active_callback' => array(
        array(
            'setting' => 'override_woo_notices',
            'operator' => '==',
            'value' => '1',
        ),
    )
);


$fields[] = array(
    'id' => 'woo_error_notice',
    'section' => 'notices',
    'label'   => esc_html__( 'Woo Error Notice', 'woo-floating-cart' ),
    'type' => 'custom',
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_error_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Error Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-error-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_error_bg_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Error Bg Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-error-bg-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_error_icon_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Error Icon Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-error-icon-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id' => 'woo_success_notice',
    'section' => 'notices',
    'label'   => esc_html__( 'Woo Success Notice', 'woo-floating-cart' ),
    'type' => 'custom',
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_success_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Success Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-success-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_success_bg_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Success Bg Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-success-bg-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_success_icon_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Success Icon Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-success-icon-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id' => 'woo_info_notice',
    'section' => 'notices',
    'label'   => esc_html__( 'Woo Info Notice', 'woo-floating-cart' ),
    'type' => 'custom',
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_info_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Info Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-info-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_info_bg_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Info Bg Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-info-bg-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);

$fields[] = array(
    'id'        => 'woo_info_icon_color',
    'section'   => 'notices',
    'label'     => esc_html__( 'Notice Info Icon Color', 'woo-floating-cart' ),
    'type'      => 'color',
    'priority'  => 10,
    'default'   => '',
    'transport' => 'auto',
    'output'    => array(
        array(
            'element'       => ':root',
            'property' => '--xt-woofc-notice-info-icon-color',
        )
    ),
    'active_callback' => array(
        array(
            'setting'  => 'override_woo_notices',
            'operator' => '==',
            'value'    => '1',
        ),
    ),
);