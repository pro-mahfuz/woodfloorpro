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
define( 'DB_NAME', 'db_wordpress' );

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
define( 'AUTH_KEY',         'RJ@Ck0+w@3c;Do:];=4p*o_l~% ^t?0oY {.Rgtc~j0hhz^&L+%9sMCqbk~Jdx4x' );
define( 'SECURE_AUTH_KEY',  ']`<j4iq+_,TG&:]!zR?NAmc7wU{S!<qg4en}Ap:+Qaef8*58,(Xi=E#CPsDVH-CZ' );
define( 'LOGGED_IN_KEY',    ':(,1(:oMG4PLao$$b/nNtRXNuMA<7UdLKp$a=1k1d42h>kra*U@]Ery_W|Ioj]it' );
define( 'NONCE_KEY',        'PtXz$mAGLN zK 1|1uu2/-eHp- [WD:y=[5U8/&2`}q0?FVI4:vU&^4i*snm?6n]' );
define( 'AUTH_SALT',        'I`|`wL@m6`,yBk.yvxTvs6wMe%n&Mh:-}ns-hn^rvO(n:8Chh=YI{;FOS/#H>g.U' );
define( 'SECURE_AUTH_SALT', 'g];#zcM&D7lL;.bkxv0>.&O_CHd-T7IL]:Shl[3iLN#HOtqr=}`8~USH@;^O^*&N' );
define( 'LOGGED_IN_SALT',   '.~R.Pn<ri+Hz-qpED<NIA2 vsQ&J( wRDWW#]<x$pxSD%$IQtOPb(0NL)2~W|9YS' );
define( 'NONCE_SALT',       'q5C:=M!$U4rsVM. y&z[1o=[DMfj^d6NDvZB517NvU9L<r%9HYH%:3@q<8SI|Um~' );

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
