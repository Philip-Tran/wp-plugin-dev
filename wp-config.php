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
define('DB_NAME', 'wp_wp-plugin-dev');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', '');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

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
define('AUTH_KEY',          '|;Y)qI;@rjva+s|4(f0]]=bytI45B0s$2b 9B<epM)XC-YMf{F({T=)dHG+`(-wI');
define('SECURE_AUTH_KEY',   'PDj/[ZGo[BdT`@F:E9TTrP gQeg <:?K,!KhS!ki}hc(nWVrX#`uo:jL8VRZG70[');
define('LOGGED_IN_KEY',     'b4>rl[-AM_JrUt}n/5}Xj7up Kx3,ITLH=l51*xf!601`$d<@7#oW2j1_ztlM=&u');
define('NONCE_KEY',         'ITb{Wx9H4-QwVsZOTVcE?@3V{#d%wPV2mIBAS0LetXs!JNRd/dSB3Um33CcE(Cnc');
define('AUTH_SALT',         '^DK2V#P;pnq.[=9d}A[w!0GfnU@Yd e[?#hJ Q#/,ZzLI%2_pL9<OH[GkT/T!=t ');
define('SECURE_AUTH_SALT',  '_}WS%GcSK3oqY9k:)<i?@9u,22N%DoSJ<GuO|EDs:/h7}FBT$0n<btb_;)2c-COt');
define('LOGGED_IN_SALT',    '_vMwaq;}dK`$$7cc*rLiy>BQGNK>0K-f3!k??#L0<IM0be/2M?kOVZB8gC^4WQme');
define('NONCE_SALT',        'h:7-&y(sDVIUugzM{m8S}S67Ej-=yRCf,7~!a[W]xFUTk[0YGoH5cN0[j<`C:RR}');
define('WP_CACHE_KEY_SALT', 'tNyPl@`umR>Z7pQM SNT9fl+Yh>0Z&ti=pqf8,G% $dyM!U=)XwmXA/wJU!l[1v%');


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
if (! defined('WP_DEBUG')) {
	define('WP_DEBUG', true);
	if (WP_DEBUG) {
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG_LOG', true);
	}
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
