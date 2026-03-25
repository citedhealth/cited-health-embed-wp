<?php
/**
 * Plugin Name: CITED Health Embed
 * Plugin URI: https://widget.citedhealth.com
 * Description: Embed evidence-based health supplement widgets from CITED Health. Evidence grades, ingredient profiles, safety ratings — all with zero configuration.
 * Version: 1.0.0
 * Author: Cited Health Inc.
 * Author URI: https://citedhealth.com
 * License: MIT
 * Text Domain: cited-health-embed
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ---------------------------------------------------------------------------
// oEmbed Provider Registration
// Registers all 9 CITED sites so WordPress auto-embeds pasted URLs.
// ---------------------------------------------------------------------------
function cited_health_register_oembed_providers() {
    $sites = array(
        'citedhealth.com',
        'haircited.com',
        'sleepcited.com',
        'gutcited.com',
        'immunecited.com',
        'braincited.com',
        'weightcited.com',
        'heartcited.com',
        'skincited.com',
    );

    foreach ( $sites as $domain ) {
        wp_oembed_add_provider(
            "https://{$domain}/*",
            "https://{$domain}/oembed",
            false // not regex
        );
        // www variant
        wp_oembed_add_provider(
            "https://www.{$domain}/*",
            "https://{$domain}/oembed",
            false
        );
    }
}
add_action( 'init', 'cited_health_register_oembed_providers' );

// ---------------------------------------------------------------------------
// Helper: enqueue embed script from jsDelivr (once per site per page)
// ---------------------------------------------------------------------------
function cited_health_enqueue_script( $site ) {
    $handle = 'cited-embed-' . $site;
    if ( ! wp_script_is( $handle, 'enqueued' ) ) {
        wp_enqueue_script(
            $handle,
            "https://cdn.jsdelivr.net/npm/{$site}-embed@1/dist/embed.min.js",
            array(),
            null,
            true // load in footer
        );
    }
}

// ---------------------------------------------------------------------------
// Shortcode: [cited-evidence]
// Usage: [cited-evidence site="haircited" ingredient="biotin" condition="hair-loss"
//         style="modern" theme="auto" size="default"]
// ---------------------------------------------------------------------------
function cited_evidence_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'site'       => 'citedhealth',
            'ingredient' => '',
            'condition'  => '',
            'style'      => 'modern',
            'theme'      => 'auto',
            'size'       => 'default',
        ),
        $atts,
        'cited-evidence'
    );

    if ( empty( $atts['ingredient'] ) ) {
        return '<!-- cited-evidence: missing required attribute "ingredient" -->';
    }

    $site = sanitize_text_field( $atts['site'] );
    $attr = 'data-' . $site;

    $html = sprintf(
        '<div %s="evidence" data-ingredient="%s" data-condition="%s" data-style="%s" data-theme="%s" data-size="%s"></div>',
        esc_attr( $attr ),
        esc_attr( $atts['ingredient'] ),
        esc_attr( $atts['condition'] ),
        esc_attr( $atts['style'] ),
        esc_attr( $atts['theme'] ),
        esc_attr( $atts['size'] )
    );

    cited_health_enqueue_script( $site );
    return $html;
}
add_shortcode( 'cited-evidence', 'cited_evidence_shortcode' );

// ---------------------------------------------------------------------------
// Shortcode: [cited-ingredient]
// Usage: [cited-ingredient site="haircited" slug="biotin" style="modern" theme="auto" size="default"]
// ---------------------------------------------------------------------------
function cited_ingredient_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'site'  => 'citedhealth',
            'slug'  => '',
            'style' => 'modern',
            'theme' => 'auto',
            'size'  => 'default',
        ),
        $atts,
        'cited-ingredient'
    );

    if ( empty( $atts['slug'] ) ) {
        return '<!-- cited-ingredient: missing required attribute "slug" -->';
    }

    $site = sanitize_text_field( $atts['site'] );
    $attr = 'data-' . $site;

    $html = sprintf(
        '<div %s="ingredient" data-slug="%s" data-style="%s" data-theme="%s" data-size="%s"></div>',
        esc_attr( $attr ),
        esc_attr( $atts['slug'] ),
        esc_attr( $atts['style'] ),
        esc_attr( $atts['theme'] ),
        esc_attr( $atts['size'] )
    );

    cited_health_enqueue_script( $site );
    return $html;
}
add_shortcode( 'cited-ingredient', 'cited_ingredient_shortcode' );

// ---------------------------------------------------------------------------
// Shortcode: [cited-safety]
// Usage: [cited-safety site="haircited" ingredient="biotin" style="modern" theme="auto" size="default"]
// ---------------------------------------------------------------------------
function cited_safety_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'site'       => 'citedhealth',
            'ingredient' => '',
            'style'      => 'modern',
            'theme'      => 'auto',
            'size'       => 'default',
        ),
        $atts,
        'cited-safety'
    );

    if ( empty( $atts['ingredient'] ) ) {
        return '<!-- cited-safety: missing required attribute "ingredient" -->';
    }

    $site = sanitize_text_field( $atts['site'] );
    $attr = 'data-' . $site;

    $html = sprintf(
        '<div %s="safety" data-ingredient="%s" data-style="%s" data-theme="%s" data-size="%s"></div>',
        esc_attr( $attr ),
        esc_attr( $atts['ingredient'] ),
        esc_attr( $atts['style'] ),
        esc_attr( $atts['theme'] ),
        esc_attr( $atts['size'] )
    );

    cited_health_enqueue_script( $site );
    return $html;
}
add_shortcode( 'cited-safety', 'cited_safety_shortcode' );
