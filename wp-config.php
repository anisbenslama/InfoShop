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
define( 'DB_NAME', 'Infoshop' );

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
define( 'AUTH_KEY',         'Vq[/y@ERQ[LXgp?Q.QM5k3(5Y]Wr_s)*QA~TA Ae,)i`5Oyu GPF5BJ~vLtUexi[' );
define( 'SECURE_AUTH_KEY',  '1h}oblm|HviqQCP9v5W*#}Aq5`.OT? kUhpgH8=cicc^wAd%.3:n7$3w8X:q+gPD' );
define( 'LOGGED_IN_KEY',    '_Pz{XP:YwA)/B>9!OSU0bE%qb20~7svf.e)V`&3PLtu$jIxUxX$}`JX,Dz&_Z~1`' );
define( 'NONCE_KEY',        '?PqGVn,GT1JjSGb]q;Xu16Ghf&g=8xRE]Ndr[_0BAU!w{Qn(yx,c^^nXWyKOgaT]' );
define( 'AUTH_SALT',        'k>3[ULoXThv0)-@il:Ha OrK lj|[:a6Jqb(_G jjq^:@,*X)RR>NqH0co^.0O^x' );
define( 'SECURE_AUTH_SALT', 'FjqG0h_uN3p)VO~D>z9+&wI?8LR)$o*PQ|8^u,bvSEBe4:8`gU#-PfVUxGDs]nzt' );
define( 'LOGGED_IN_SALT',   '~cQ5Q4E:1BtM[b2#_qK^ S>*?7LO/=*|ueGM=/?/k>>eq8|f+!Q#PPgBDy9 ;sIu' );
define( 'NONCE_SALT',       'WrI?Db4P4{RTT21w|fdV4`C{47xF =}_27bF)_7O ,lyA)Gb~n85uL}OOW(L^?4O' );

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
