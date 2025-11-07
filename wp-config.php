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
define( 'DB_NAME', 'rujal' );

/** Database username */
define( 'DB_USER', 'rujal' );

/** Database password */
define( 'DB_PASSWORD', '123456789' );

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
define( 'AUTH_KEY',         'J?-OYJgqt#=FMU?#<1l7!9L]Md7K}U}a!BnouB,>H!}B6]h#cy~+c0v}b?2V)Vh!' );
define( 'SECURE_AUTH_KEY',  'JI~kTq:e`L!%&hrUE2#buq8C>1Z(SM}-~bMllcF<]MG+C@^~K!n^]<B+9*-}*%Sn' );
define( 'LOGGED_IN_KEY',    'dnK1V1}~UfVo*1+n0bE[M(p[S$.DkNe_C%UBiQ,KV8.lCZO2%P8Hu5*+7|R:@Wpx' );
define( 'NONCE_KEY',        'nK3%/q05[KzJkgi *:d{!=Xg}.<n-usY=JcW4uG+-0`6LK_fzkq?O,vicxvM8Hmh' );
define( 'AUTH_SALT',        'M$t0J8_<E7xb0%e5ZTc3FSZW(-lD$!]y|8Jc>pKE-,Un/=|)xlMn~tP&%Z0$.7kz' );
define( 'SECURE_AUTH_SALT', '_5I%-wd:?-,<WNV62$ DyP8*NY`r+:{uYI-<_5xqe)PsedbT,yAVQMV&Z<;[_7G9' );
define( 'LOGGED_IN_SALT',   'f^p^^Zb]VgI;SEj*olc?x0Z@X }yvx7l0cGZn~61AH@tz+3ll%??t7Ph?9GFm/{4' );
define( 'NONCE_SALT',       'C&qh?3waF$KV7bv}SBK1Qcpq}ZWq+[#*nl5KouAxk&50u;aZ[d]J@O)/_$qLq+P[' );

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
