<?php
define( 'WP_CACHE', true );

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
define( 'AUTH_KEY',          'v2N$/.0vqZZM`Zp>SSNe3Y[5cG&7jV0tOUs AdQF}Jyjx1/GB%DV.UT))%X<LgJe' );
define( 'SECURE_AUTH_KEY',   '[zDcW1zKy4(rWXX&3A] A,z)*m]MJoE+f+  i&%X~TwgfLW{YH~7%sJqp5P,uuGC' );
define( 'LOGGED_IN_KEY',     '20MV4YUV_=Q^I?cYb24cW<@xSOiix!.(wrm@um(UXwmK^q_O475bhA3aePQ+jyX|' );
define( 'NONCE_KEY',         'rzw;Q12zyx3I|3(SV,J~!M RSm^W|f=tVcho1?!q=<IV?#o>1dxBAa-OCVDx%+;{' );
define( 'AUTH_SALT',         'wKJ1W<.;fb!U|)9}elkF9?jor&Y9Pd_);9p* ~|!;i-96Yy.)vKsh?p9uKYs=?HW' );
define( 'SECURE_AUTH_SALT',  'AP3Cq=cf1Sz=KCc>M|mf9-ok!Mdt6KUiw21:!K3,YA#uz/K)`W!lVK^@SL{?HKA6' );
define( 'LOGGED_IN_SALT',    'Nt Vm:f9wg6:(K8iVb.=8x8;8%-wQia3[6/=3{cyOpPzbta`0&l=fMt1`H=>5`Yk' );
define( 'NONCE_SALT',        '&2bCD.5|lgiNa 2{01N1C#f6(sIJJ=7/k%6xURw@plR+>~hO&w7<w| iMqz`oU;P' );
define( 'WP_CACHE_KEY_SALT', '&<;>AV$qEe+[wjexyj0/}EZjc*%^V8ba@dAfo0f -}*m~)klmwDZko$7m?LP#@ M' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */


define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);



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
