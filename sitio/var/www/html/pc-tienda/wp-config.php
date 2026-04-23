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
define( 'DB_NAME', 'pc_tienda_db' );

/** Database username */
define( 'DB_USER', 'wp_user' );

/** Database password */
define( 'DB_PASSWORD', 'SecurePass2026!' );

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
define( 'AUTH_KEY',         '?nt^C]qva6mnBR3}.#$Jx#-]qJ9}oRUF-(ZC|LBSh:Y[bxw{*9*}B7#m[;G^G-fj' );
define( 'SECURE_AUTH_KEY',  ']TN7mZ9jif-M:mKYWMBXYH9kX@NaLElI_#_JO`*l2Z1hrCk7x|#QqS5v!.6wa_:k' );
define( 'LOGGED_IN_KEY',    'ehYkVN%c7H=iJ/XhcIUQ/D+#m(rOXcyhj<NMfIp+m8Ll.0|6Mz<O{LF9K^6?Q#x+' );
define( 'NONCE_KEY',        '=s9bOD=XpmDnvx~UJ8R*%ErB%+(+.]Z +K/OKI>Lx3NRJ9h6:2(#+$Xx~cV`t{+^' );
define( 'AUTH_SALT',        'INTy_kg_ziPALro]zZ4yp5F-NgcCeJ%[*U[>^}cT!~6~%1y8(EtAuWwMsQBPqDX5' );
define( 'SECURE_AUTH_SALT', 'tu]`]@ #yX]DE~{7ec3BV8wj9E61|F?zFDhr|Ot7~I~c@H*@Czlsmv#U;/O_LEhM' );
define( 'LOGGED_IN_SALT',   '?yd4@0{JHEL1QR@2pB#$n*kaO=aH+i+r$|ygTX1_01h++bS(0MeA253#g*{2A41~' );
define( 'NONCE_SALT',       '(f<i/p>v~iZi`#vp}0k2c39~-{H rx6#Npxhv[)0@3aR#~2)v)ON@%u~E5aQ=< 5' );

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
