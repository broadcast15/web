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
define( 'DB_NAME', 'thinhphat_wp' );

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
define( 'AUTH_KEY',         '6-q4+Wqb}84+vH:L]yj7.9T7d[hx%-ECEBrb~f98$SndxX$a~W~Povw-v ak}jM|' );
define( 'SECURE_AUTH_KEY',  'L?!*yf+/xCTj$APVKk?#an5dV+J</FOcS{fyTx:SIt26.|y>R)217~Gcw!Q gZm@' );
define( 'LOGGED_IN_KEY',    ':-LRl:_I1_c:@eBz*X IWGr^a29zf|W(;/0>J*r~-C;GV7#~]y6#qD`p8ezk@|}K' );
define( 'NONCE_KEY',        '@QO.K4-)m._3~inSwUD~qqpXXrT y?|# &t+bfn(KVP* _V!2R7WH!rDp=E1(- ]' );
define( 'AUTH_SALT',        '70Zaqmrf{]@c1- }(dpZ2mRtq*5dQC&mqb<%Gd}/oCbU5Erv<?6d9TQ4Q*n)>Eq6' );
define( 'SECURE_AUTH_SALT', 'GE&v,cMKH`)2!kw`;A#{pfGjt9eMR85=?s:rk_d$ Wr/X-]gaobiHRmp!`:J0gc[' );
define( 'LOGGED_IN_SALT',   'o,+swq~5SD)kl!!ti|JhvK{?ry~dd$oAGA[s`cDp;5W~U}.WN;I~t!Zck.@62Mn(' );
define( 'NONCE_SALT',       '&pq:r&KNHh{)vF}b|tX_Lro^e|p@XmHBR].fbG$|Eq(+iUr[#T~F1vJ44.su,iF[' );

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
