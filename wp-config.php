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
define( 'DB_NAME', 'matsio_db' );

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
define( 'AUTH_KEY',         '&J1|D6uDu|%7n1?~DM@]fiO)?6gK?^y<Yalqy>5sK{z]NOn)H!D9P.>5z?l;r+Z-' );
define( 'SECURE_AUTH_KEY',  'UfXx XEZ;2#~)( en{VyuCFp,pZ~.A`X>pTeXUa;Wd,$>-QE`M5>.miCuaqvaVO%' );
define( 'LOGGED_IN_KEY',    'K:*9e;_s*GrkbKDj2_O+V>=xOtWiC+uf4xODt3O_?aQM3}uusvv33j^X4JB nZxF' );
define( 'NONCE_KEY',        '/}(ss7R2[yT!3Z(Rx3,c@7vD 5Uudp~knc`s%[iZ7?kfM<]R+pi4;|L{ +d|f0>k' );
define( 'AUTH_SALT',        '}}@2RVuEaY`mk]9%-BKn~bmljy$S2(_Z2j:n,f$HuG?qdcoP} PIcr3M)m*bo!NY' );
define( 'SECURE_AUTH_SALT', 'C}j-<N0W1&ei<4(Mpx|?O.bW`b8 P<sRjSDV%rb}&vq T30irKjg3+G?3Wm8a2$m' );
define( 'LOGGED_IN_SALT',   '~EF;.ZcT$pGy7kB)5DCT@g,1T^4i3U?fV8pqw>|za?[>474rtm%I>73OL=61=%QQ' );
define( 'NONCE_SALT',       '?^XadNVnD&2 P-z/l8e=/YJ>e{~U)`_ ^-{W`(Xd)=98[.#4+o(a>ESF_Q~3e:,@' );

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
