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
define( 'DB_NAME', 'wordchat' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', '192.168.0.146' );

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
define( 'AUTH_KEY',         'M2U,%,d]K.w]%o(!r*4*>GFjA&2XK!BHs#sb!@#xE@,|n;&{M![Qd4k_H5f!Fjjj' );
define( 'SECURE_AUTH_KEY',  'l]%WeYS=TXAI(< 2`QO}bARtQM.RF&D;/Gyu=@x_:T-A3e  =F#HrF2xQqNaN*qX' );
define( 'LOGGED_IN_KEY',    'eY<;.?}JZ{&k{(#+B8U:R#aO=(E^7CzM{.`A,-X(8 8u}q$KM{2sm:F,*@wfs;<D' );
define( 'NONCE_KEY',        'nTs1w^a;q49BrRTK#<%8K.*nvuuf}WKEra@|i VnA74J%c{kT|b_8l0,a<*SH`^7' );
define( 'AUTH_SALT',        'Pf|~jvbw5T@qY^.@>m5d}8A^1P2$c(,zG>,7beL}.#S-X_m~O/4Tv~$Lt2|;P%*<' );
define( 'SECURE_AUTH_SALT', 'SGo^wP7fO4}#m(Hm%5}m-`]D#g]VSDBqNXB#<R:<dg5S<0v&S,un?C@t7Ki #$md' );
define( 'LOGGED_IN_SALT',   '-5zB4wicA wD9Of15 ZH/p$%:Py>+rE#1LVV;-e>auui I&F`>>Qo4Hm!=6l#g5^' );
define( 'NONCE_SALT',       '#k?=<4w=G]$JFESs~H!cK/pZ/2DV*J1pBoVUaMO13Vgs9[LR-9ucv~_.pMN#{&Pg' );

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
$table_prefix = 'wp_chat_';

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
