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
define( 'AUTH_KEY',          '-})oUs%=VQ;O5!itE%w]NwO}hFIEU}7Gu!*r=,wB?6<(D{xG0hhVk]24F@g%>/X?' );
define( 'SECURE_AUTH_KEY',   'qXK9eE@ddr;.z`u/7FqUX|Q#XV{ZS~R]MciU=|N @^7LU,<jn,y@>w~-Z(f./m^t' );
define( 'LOGGED_IN_KEY',     'yF&#!az5HZOD/3qdfsW,Pz**H#Kmzht;&H=g/Mq`t{[82|}Bh&0*Vl#;=VkweN-E' );
define( 'NONCE_KEY',         '8gG!zGj^PI.vu*`J>$r$G?:5C{#9k*jD`C=@HoAiE19S>l;j2_+Qp;=Wv@Wdpez3' );
define( 'AUTH_SALT',         'iM#*lPb]~yLf~`>6yz~iYDAq7O t_mZ~6}{+kTEMSQ7=6C5]*jG1uMEH>]s5%T(r' );
define( 'SECURE_AUTH_SALT',  'F]wkP|6d>mFJUMj*>m3lp*`q#~wWKesV`X3;r)S/G ]}0%a$(Unv(P;*xy7|=C]C' );
define( 'LOGGED_IN_SALT',    'zhs1eic>ew>Xr 9H{m&siD@JvPbHp|]z3~D&pC9-dPe?-s|x|`$=]hpIs$tC9 Ir' );
define( 'NONCE_SALT',        'KzAu~i%w{@-$.U4kZ-~4db2CHrQRZRX-,8[c3tqG)q9dV]p7:VOa.L;%vMptg#3Y' );
define( 'WP_CACHE_KEY_SALT', 'TOH2.iRq|RSvt&yk;Z%KV$dojQ>x`k%AC~xX{{J.>XTHYNYN*=:{jj<_H0dL~nTA' );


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
