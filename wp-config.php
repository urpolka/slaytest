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
define( 'DB_NAME', 'slay' );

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
define( 'AUTH_KEY',         '|^~OLtBVZV@I/rG0wB6Bo89no&UeO$G69w(G[&OVj!G89:~@kB?A5H|V@rz9@&=1' );
define( 'SECURE_AUTH_KEY',  '(Keq@Ihmm):K*.H.u}zjvdZ$7D%J$t:9NtwSze[$:2afOT;O]@E:Sb8;M:dvWG]a' );
define( 'LOGGED_IN_KEY',    'bpcGQvWLG8.)^H`4olU`]p&UXUQwHX_OO<Y$t^*4Be?`wg5Q>0PJn-rE9nj^V~R_' );
define( 'NONCE_KEY',        '#A8X+|(#K=sN6< Vah72twS<|w<kvW!;&r5Ug/pW{(lDHrhwVE/pJ&j7;O.}!Ne;' );
define( 'AUTH_SALT',        't.6y{+-.dJ_&g>N[%=J-b7*Ev]n:j=s ^|f}( D&CT1YiVAOsz} A8tyQ2hqST98' );
define( 'SECURE_AUTH_SALT', 'C6I97uj`&Z-R2RsJ(W9qMFWE@73+dG2RCsKIuS,YUF8?g?^`A:pZvg?H!Kl1Yk5a' );
define( 'LOGGED_IN_SALT',   ',K3m]7DXk4DO6.13mRi|#FI@b5nX5NRK3n*#0ds7/Og#)d-HfCFRWhJ}Bt>()jx7' );
define( 'NONCE_SALT',       ' zyTN.1qL$:q(HcU8j;b}{Kjazr<(ex%94hv<Db>k~xsG?yu48hFZdq-:X;$X+u=' );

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
