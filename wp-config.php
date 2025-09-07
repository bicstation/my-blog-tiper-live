<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'blog_tiper_db' );

/** Database username */
define( 'DB_USER', 'blog_tiper_user' );

/** Database password */
define( 'DB_PASSWORD', '1492nabe' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */

define('AUTH_KEY',         'tN Rl&ASXU]3/li+[.z{/+}>=[2Ma=u8qnCByQ[j)<8qlZm^38&Bmry4i9-#PRy{');
define('SECURE_AUTH_KEY',  ']6@uS%hv +h+/_W8amj+Q2[)Z|sG+G;UuB_8i-uz|:)jWweNZEsqKH[U|{h.b8x,');
define('LOGGED_IN_KEY',    '4y~6IA-lCSdbkUK!}(/Yt58OeVH:[2lzfW`bqVs-$-{Cenb|[w qK^sayz*K4Pqy');
define('NONCE_KEY',        'v1;ZF`4YRn~djwm*$OX9ONS}As#fAAO#^-SWwxa$gm[X_:F[`/uWh[-:rT|^X<5.');
define('AUTH_SALT',        '(bnOxoxLjr{dzInK6V7[+`,qj8MxQ~kaX ,l4|B|]E,VpuUdeA<@DoVN*h,h4CfI');
define('SECURE_AUTH_SALT', 'T8+],ql~kUL;J8lIO(WkTjE0w[WbCP+]L;[O;H$TWa0-Jxz=bIVT(:VISaXJ6$[)');
define('LOGGED_IN_SALT',   'gx||-,[T-:y9jCNK@+i>g0!o-f>LyN#cpP~=Gsy!736+KZ&.|CR+o,6$d6F1p6!D');
define('NONCE_SALT',       'r+CGFZdD%Kb$+[.ogb?rhV|Qj+]p*o),e*UK!`a25F79]O;-;EWHo3}*+Fq..uI1');
/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
