<?php
/**
 * aaron-kr-wp-config-additions.php
 *
 * Paste these into your wp-config.php BEFORE the line:
 *   /* That's all, stop editing! Happy publishing. */
 *
 * KEY RULE: Never call add_filter() / add_action() / any WP function here.
 * wp-config.php loads before WordPress core — those functions don't exist yet.
 * Hooks belong in functions.php or the mu-plugin.
 */

// ════════════════════════════════════════════════════════════════
// ENVIRONMENT-AWARE — paste this WHOLE block as-is into wp-config.php
// on BOTH LocalWP and the Dreamhost VPS. It picks the right values
// itself from $_SERVER['HTTP_HOST'], so there is nothing to toggle
// by hand between environments.
//
// PREVIOUS BUG: this used to be two separate blocks (local active,
// production commented out) that had to be swapped manually. On the
// production server, the LOCAL block was left active — WP_HOME and
// WP_SITEURL were both set to the local value — which made every
// "View Post" link, preview link, and CPT permalink on the live site
// point at http://localhost:3000 for real visitors. mu-plugins/
// aaron-kr-api.php and the theme's index.php no longer trust
// WP_HOME/WP_SITEURL for environment detection at all (they check
// siteurl content directly) — but WP_HOME should still be set
// correctly here so WP core's own use of home_url() (feeds, sitemaps,
// RSS, etc.) is correct too.
// ════════════════════════════════════════════════════════════════

$aaron_kr_host     = $_SERVER['HTTP_HOST'] ?? '';
$aaron_kr_is_local = ( strpos( $aaron_kr_host, 'aaronkr.local' ) !== false )
                   || ( strpos( $aaron_kr_host, 'localhost' )    !== false );

if ( $aaron_kr_is_local ) {
    define( 'WP_SITEURL', 'http://aaronkr.local' );
    define( 'WP_HOME',    'http://aaronkr.local' );
} else {
    define( 'WP_SITEURL', 'https://notes.aaron.kr' );
    define( 'WP_HOME',    'https://aaron.kr' );
}
unset( $aaron_kr_host, $aaron_kr_is_local );

// ════════════════════════════════════════════════════════════════
// HEADLESS PREVIEW SECRET
//     Shared with Next.js WP_PREVIEW_SECRET env var. Lets WP admin
//     "Preview" links on drafts/scheduled posts route through Next's
//     /api/preview and actually render the unpublished post, instead
//     of hitting the public (published-only) REST API and 404ing.
//     Generate a real random value — e.g. `wp eval "echo wp_generate_password(32, false);"`
//     — and use the SAME value in both places. Do not commit the real value.
// ════════════════════════════════════════════════════════════════

define( 'AARON_KR_PREVIEW_SECRET', 'REPLACE_WITH_A_LONG_RANDOM_STRING' );

// ════════════════════════════════════════════════════════════════
// SHARED (both environments)
// ════════════════════════════════════════════════════════════════

define( 'DISALLOW_FILE_EDIT',        true  );
define( 'AUTOMATIC_UPDATER_DISABLED', true  );
define( 'WP_MEMORY_LIMIT',           '256M' );

// add_filter( 'show_admin_bar', '__return_false' ); ← in mu-plugin, not here

// ── aaron.kr instant refresh (mu-plugin → https://aaron.kr/api/revalidate) ──
// Same value as REVALIDATE_SECRET in Vercel → aaron.kr → Settings → Environment Variables.
// define( 'AARON_KR_REVALIDATE_SECRET', 'paste-a-long-random-string' );
