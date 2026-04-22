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
define( 'DB_NAME', 'trishawordpress' );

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
define( 'AUTH_KEY',         '!f;Q,bdZ,m%Ek`x3tY&z}y/f`I|h#I;-n.Y{zu!Y>(N0Q|kmj&Gh+ZYi`,!jfJ`c' );
define( 'SECURE_AUTH_KEY',  'g_|6=R$}Y.h T4noG[*%cfb?(*f!z[vp9@8VsWQO@]]C&r1cV73G_e0WH4vc4>[~' );
define( 'LOGGED_IN_KEY',    'vD4jU9vB#uRvCWl 6lw*!{U!o,hQ3bfkk7Q]9s%_ZS(03_G@16c:P[ew9e~8=NWd' );
define( 'NONCE_KEY',        '~2(7&UnojB:~zL}=+ gp1JOl!UX|:boo=.Wg_)3^~YjD9A^-xhV8JNTo`!l^>H7O' );
define( 'AUTH_SALT',        '(@{]!)yO5rf]IPp}Ts#J0}/Z2s4tz9]f5 Y3vydeCdES+2? {)[Cn=4hcP=Z[OL$' );
define( 'SECURE_AUTH_SALT', 'z$e}7i+]QWj:sS/Tz<V@kR|fpA0[JTv6G3gT!<:N`iqo/x#>x%vauN%&0k_$[f|9' );
define( 'LOGGED_IN_SALT',   '?L!08T6H2Y&6527D,D1KdQO8Wb.A9OiImNCKsX#$2Qe8xAs`bIJAT4fY`C7B@{U%' );
define( 'NONCE_SALT',       '@i>/_g5LAm&$%##yn {x_+c(i|s=@h4Df]^[h2rS%Y36q)Ub|:SOs*<,=.:aUF2K' );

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
