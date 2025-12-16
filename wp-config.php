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
define( 'DB_NAME', 'ahmadi-desktop' );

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
define( 'AUTH_KEY',         '>NNjee}Of>PQ,H#9t.JjHkgTdv|o!PuN*XBL?o_;O9_k(fsA9VVcQLv#US_^r8BV' );
define( 'SECURE_AUTH_KEY',  '-L2hNGyI1.Z ,JxXp=(0-Yp1du*0tSvXJ7P_b]c:l|.%5`Q5-$_]K1!w8vY3+ym<' );
define( 'LOGGED_IN_KEY',    ')^heRio3[n5.?8iWY{bpN5xD)Y~O*5p{)lW dz;E;5Ohs;GF.tar;di:_5t=)S^n' );
define( 'NONCE_KEY',        'm:TLXCTJf<.%T%loe8k9v@4Vlv+heeMb<L:=:6)gxeuugU4X{K1Y<Ls`:uwc:JtP' );
define( 'AUTH_SALT',        'P]jIi$m*]4 @y}v_&uo,zvzZ9,s>8fu,4tm8nk}JlQWdWBjS1gkIHY.fVNsvDH3L' );
define( 'SECURE_AUTH_SALT', 'N31c]f{f}QJ$X/(L;xFx%u:i8uAd`7hA|XHO7qcWY8)-H[.nZXnu-fA]}g9l1bz ' );
define( 'LOGGED_IN_SALT',   '*riTm7F.1l7@`(G@KMk{0]cfR}FRh8|p#:&l)}(-7<C>!`Qa(VsS8,ys;WPA;M]#' );
define( 'NONCE_SALT',       '{5g|B)K.$8h>|F7B0$D$NO{+wPvSSdF&BrOA/; U[,]#3)I#aOKarG,Sg6`>8kU$' );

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
