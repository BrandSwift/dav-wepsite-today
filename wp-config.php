<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '?&npTpw.eei>G!eH$Yqa)|{ {kE|+Qqh?IAiID7u}7:#5@FD}fS+7$Ow)-=Ad6h*' );
define( 'SECURE_AUTH_KEY',   '~Jt(TK<Wgzhtr7A>4-:.t%fx00 vK7[2u#/:i0-r04cK&:a/f_x.Rq(J@U]E.@UM' );
define( 'LOGGED_IN_KEY',     'Qt`b(T!{Bp@HP+(l$r$T7P;Zoy!h!ix4bRW*>yJ|o(>b3a.hEkn;~v5xTxHpoF|M' );
define( 'NONCE_KEY',         '6yU{;)^k~R~w~gNuxZh>,w{{4k{JR[1;b{;,w$H9LgE7a!dTa~t|}/hf4Z$YoYtV' );
define( 'AUTH_SALT',         'f~uIXwIanqQK>4?8SZy`ydt3G/5iF8 bD{QfOAyu?Mw>$cIE&wxF~ByJ+uB0,a8B' );
define( 'SECURE_AUTH_SALT',  '{.F{-Iv+3FLXJEZ$fLNi|8>gGCdOO2-heajQ8W,7@xU]3Jy .J4E-g0j.$O%qBD*' );
define( 'LOGGED_IN_SALT',    'evLYSx13-aW3;dE?V6^{gMjGD+))/ N:!y$iB`l;G K._1b<R}BIHj0f(A:d$;iZ' );
define( 'NONCE_SALT',        '50GY*7X6&G~?jLQ+^MO2u`!eItoupW$Jd/k_-prHA}9hcs.@EPu}&Rz^nV(k/z*G' );
define( 'WP_CACHE_KEY_SALT', ']00}BP$^2el@Btuk8-*1 [`IMqDKAnmWuq)@TQ]ssO9A91sPRyG<%`~quj]u>>2h' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
