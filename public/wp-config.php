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
define( 'AUTH_KEY',          'PiKO{6aay9?d 6Cv/i3=50p@tJLQ@aY1f=Y`h-`;nT0F83Hw,x0!X9t7}/GVLpc5' );
define( 'SECURE_AUTH_KEY',   'Ox)i%*!mY|u$<`d8iBJGcoFCQ>|Y,-jUxoFmQ07q6xu /.E<Jv9lEu)8wm(R]REP' );
define( 'LOGGED_IN_KEY',     'e(X)YJLHBq7f3}_Qdn5<Nd&[*QU:;a0y|nY#yGvTt1r@Utl$;T*EcW%`uGs<FkW$' );
define( 'NONCE_KEY',         'iKfWQ#u;Dc#QUH|sb}w`p-ep-J#7E2c+9E;wcQqs_^o*-}|gxAE(Kt(Ppy!7< sS' );
define( 'AUTH_SALT',         '~O}@Izn|,eC(vCjr(,jHSCkWZ,A?|Fi_UFs,7XcXb&oUTidhV{`[H(DyCVtpEQY4' );
define( 'SECURE_AUTH_SALT',  'IR0Fwn4GH[`+&bojL@B$>CJT$Rdf(lyV:[mc(Yn+hv2xP4HNAk>dc8<r[a0L[ULW' );
define( 'LOGGED_IN_SALT',    ']9~LT0Yb8i5Ndq]}nu.C#YHjny^e~2=>j662h{z?vqA[]];zq*aD4oQN@z/dG>6n' );
define( 'NONCE_SALT',        'y$<*RlKB2?4Ys(/qY,.H+NfCY!_boBohM{44-,XmhhU>i_n9scSuoC~/-{YG(7eF' );
define( 'WP_CACHE_KEY_SALT', '=7RUG`Zmj1E?qrs VfhA#MbkgS8(<-6%)G!,]qA@F5cSq{7ZN-%t!J:RXDE)qz&^' );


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
