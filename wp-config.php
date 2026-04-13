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
define( 'DB_NAME', 'bdd_wp_gb' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         ':[epKU*q}iy~VGg-/GP[%W.kLO^3A# Y0qwSH9q8)w`9IjCW:0oq`%hrb^QOe52R' );
define( 'SECURE_AUTH_KEY',  'DJ;;t7zfxnmAie%H]RzMNHG-dG({er>j`T7[{P14@z+ n8*{=WNLWfxUF5?;-;70' );
define( 'LOGGED_IN_KEY',    'hNQCO155$=uz)HU/i#|$:bxk_%p4:j=+{%60]sagPU.YAEcuA8 ] ^k3F>0qa#1y' );
define( 'NONCE_KEY',        '5ILD?K #/Qe<(q!;Zk4G2FU4Lu`}IA;D=9-hxsIyGUYyN6#_X=pe]w>yHW )L{xH' );
define( 'AUTH_SALT',        'E5mf9zWH,%svei=#(f,EGLj K`jP_RT*`Z>o[0[3B*h$?Y`,EmW$;fd`C&O_5iw`' );
define( 'SECURE_AUTH_SALT', 'xc)f>xcR9W!|6`XK]*%qdG__2n}D#kW8]YWTril+9Hpc6QiL&%2g^L|90v`cQ`^o' );
define( 'LOGGED_IN_SALT',   ',v,8j^vTD}x+T!@]8:niq(9*]k&DGM- tZ]LCd5Z]oz1X-F$u5u!F6t==qpe7N=!' );
define( 'NONCE_SALT',       'jkGto$.&3rCV*-6msWqzgPs/&~I<ghz*k-DjQkL[[R=jvrqrZ)|:EVl|y>gfG,`X' );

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
