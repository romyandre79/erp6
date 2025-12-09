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
define( 'DB_NAME', 'wp-erp6' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '123456' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define( 'AUTH_KEY',         '/>/F+iN]`Yu5urOGQPhwir@lbZ,2s{!!,*8_8><oRQmeFgK3uiA(tXVTd#S/,FJ3' );
define( 'SECURE_AUTH_KEY',  '/{Wi`:ERspi0-c:GLW.a#%@M!s*PUw/pDD.6k5@qqGHBr#_;LkQ36!uiYBN.BrSR' );
define( 'LOGGED_IN_KEY',    '_J|3MB{1.@z=_8Eu>P#1i]mzu%wTDb)~[Mo/t[z&?*WSy8?tyYbPkv>y8:_1y3cr' );
define( 'NONCE_KEY',        'dR4N: @sH3q2;GpDwjN|]m|<LT=Xs-S>MJ>5#C(a[]W`O 5PT]_M)Ffc])fVj.|w' );
define( 'AUTH_SALT',        'g?1+b.~lYG}G&z#%g|V0mrVt5(cXHgt lnZM,03gF4x~m=/5WI63u`kdXgJ}>cMN' );
define( 'SECURE_AUTH_SALT', 'a8)A5,8$v-;[eu6V-F/C3r:?0@BX`A%z@YCGI,c{Z]Q2c(aGJ,PWX&9c>iQv<;O!' );
define( 'LOGGED_IN_SALT',   'WGk.cp~RXTRoS3;R|m`F08=Q~y:L5d?w_9 nK;,Tl.DD,H%H:O9:A]k`G(dUAQn@' );
define( 'NONCE_SALT',       '`.K&H?]tNB<tr{n&O+ 6wR`0D:7s]ZuaG{{4:;j09;8X G$ /G{eWbIg>6L9&/e+' );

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
