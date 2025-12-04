<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u521485282_G8roS' );

/** Database username */
define( 'DB_USER', 'u521485282_SJVkx' );

/** Database password */
define( 'DB_PASSWORD', 'OHt0LXIPpt' );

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
define( 'AUTH_KEY',          'P}oQv|<a!b,-ZUlwi,$n9F% ik4W5/+]$ ]vUs3e4l-9~oA(S_=UAzqI*M(Q`b67' );
define( 'SECURE_AUTH_KEY',   '),.koa{<r=W8y~yxx/~8&Wc+)wz8w]m((5T;b(~IYeh4SPMLr3sn0:?Rw|%@i$)v' );
define( 'LOGGED_IN_KEY',     '#U&*!#=wa{Eqkdw|hcFs1$6WQA_ffJh1@C`e~p%],<wjv`p/g)5%nT-ExWu_YAj>' );
define( 'NONCE_KEY',         's_<%P1T&io^Z04j#7ejQ^gry3`;y, La;->j@ZONGsDbtEBaUKExn0T8E|f:?C*l' );
define( 'AUTH_SALT',         'j<{ =7eI#bC[Ol$`/&{E_H=9G+(fMwHCmRO9y-=:RTCM1dnt$m1mG/725!HDhVRh' );
define( 'SECURE_AUTH_SALT',  '[_ e_l98!K=L2q$6{5uhRZKC@g3D&B_jObo#&:|O5x^JQI:Z,dt=xnhsn^>>E&fX' );
define( 'LOGGED_IN_SALT',    'W/Cb0L}=g;<F*Yx`4JQPkcKxrk.K:51W<vwWi3@<=v{k)qKp5iSa&]ImP?#~8ID#' );
define( 'NONCE_SALT',        'W4j9HFFK@`$z]:liX-^<[(R5TQFeOn{E&u]NnTbIF`Q  iuIch0ADD,B^l0yFwp)' );
define( 'WP_CACHE_KEY_SALT', '}up:n-]Ya;#(v)ekVAyOs~gF*` Rymh@h4m>oI-0Fz)0j?R)/$syT|v1Y-jA=ZCt' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
