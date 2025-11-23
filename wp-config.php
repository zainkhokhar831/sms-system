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
define( 'DB_NAME', 'nestsmswpdb' );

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
define( 'AUTH_KEY',         'xRGwPefqzFv!GDs#0UB2#C!Ok&PO]vH;K#O_<y=+0GKANzj.LmkSZTV!mrE3(|m_' );
define( 'SECURE_AUTH_KEY',  'K,KCFDxYlNyc:a-P3=r:]ruNWuWVOo?mV*F>3t3h>S2W+<z{q?PgRh&#*r7-DHfo' );
define( 'LOGGED_IN_KEY',    '|XaKU8*NB$8o3>n~^*6]PMP|d3 s_tt)M5^sT7OB~,GD_#452CK5yg4~k&nOra1]' );
define( 'NONCE_KEY',        'll2A!@d)E:X5IwYO=I?v#?Yw%s{Ja_2V3h$|^8dQ&m7U`+SMmH=q)u; XTVa[&y!' );
define( 'AUTH_SALT',        'j-)!EFk{[Uyq49~Dbu%Mt}4u&n[&0s*!1zyTOw@oGIIMzfEPDtPHlETk~TTpSdJY' );
define( 'SECURE_AUTH_SALT', 'DQJ}Q[@(yR`Zp[#/gz_Jc;F&uK+8.*[PGLdWLk m`r=Y9}s9znHthk=[ZLM[FYbR' );
define( 'LOGGED_IN_SALT',   'i77UN;yq;=H`&*=8QX).@0oes2l* fk^T+v<T]iZ#Enz~Z^3j Dtao%H#yscRII|' );
define( 'NONCE_SALT',       'p>fP&~zkTFiH4D$ThbktM@.2u$=)vXbH rdQ >c0^iP?D=ULdI6O*4/F,(-rw<6U' );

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
$table_prefix = 'nestsmswp311_';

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
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
