<?php

/**

 * The base configuration for WordPress

 *

 * The wp-config.php creation script uses this file during the

 * installation. You don't have to use the web site, you can

 * copy this file to "wp-config.php" and fill in the values.

 *

 * This file contains the following configurations:

 *

 * * MySQL settings

 * * Secret keys

 * * Database table prefix

 * * ABSPATH

 *

 * @link https://wordpress.org/support/article/editing-wp-config-php/

 *

 * @package WordPress

 */



// ** MySQL settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

/*define( 'DB_NAME', 'keystone' );*/



/** MySQL database username */

/*define( 'DB_USER', 'keystone' );*/



/** MySQL database password */

/*define( 'DB_PASSWORD', 'r#frR9y[ySrE' );*/

define( 'DB_NAME', 'keystone-dummy' );



/** MySQL database username */

define( 'DB_USER', 'keystone-dummy' );



/** MySQL database password */

define( 'DB_PASSWORD', 'r#frR9y[ySrE' );



/** MySQL hostname */

define( 'DB_HOST', 'localhost' );



/** Database Charset to use in creating database tables. */

define( 'DB_CHARSET', 'utf8mb4' );



/** The Database Collate type. Don't change this if in doubt. */

define( 'DB_COLLATE', '' );



/**#@+

 * Authentication Unique Keys and Salts.

 *

 * Change these to different unique phrases!

 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}

 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.

 *

 * @since 2.6.0

 */

define( 'AUTH_KEY',         ',w,^eKweNY}}]FtUI6NQ&7&ReUH)`_l}y#8P;aB/?EMN9-h.Y+b+& 3 #e`f#/n/' );

define( 'SECURE_AUTH_KEY',  'o5P%8a)z@~7C~^h.[0M#~EH4F>u^h&vc<3Gu0qFq(b9u<t[chwb%IcCmDSmZftLA' );

define( 'LOGGED_IN_KEY',    'bVUT5nKEsF.K{<-*?5$:(p5d!Vr%)[-L8ZcX5VE]exgWiQ/FwKJ~}8LBdq4W/K4P' );

define( 'NONCE_KEY',        '?Wz[=o+7fy[}}Y[1m[U0kVf%B?U|StN/{>uAOerb1|HvG_<}J:>)C_WKzE6r5q8x' );

define( 'AUTH_SALT',        'jE(rp9WXyxPby&;I[I5MD4|#}D2UoE#KOgTbM(zQC:4K(YR) zQfQ.K/UDw(oVyk' );

define( 'SECURE_AUTH_SALT', '5Gs4.8hW[iNjs5y.p]S5`<l1$s~$C~5})PL8}>{nj0c2&:%a$HjeiLi_h<L]QYdz' );

define( 'LOGGED_IN_SALT',   'z#Y^ysl^N/zX#53cAD}|caZF;8dfb&*.uT:K3`1}(kB)_MpVRKC=`H:zz-3G*`^9' );

define( 'NONCE_SALT',       ')iVH*+CB`Xdc(j2Q;a-0i[xvBs x=@SXC2ZW]_.]JYgH4cwgd;[Uz;wgy%a}E=eo' );



/**#@-*/



/**

 * WordPress Database Table prefix.

 *

 * You can have multiple installations in one database if you give each

 * a unique prefix. Only numbers, letters, and underscores please!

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

 * @link https://wordpress.org/support/article/debugging-in-wordpress/

 */

define( 'WP_DEBUG', false );



define( 'AUTOSAVE_INTERVAL', 300 );
define( 'WP_POST_REVISIONS', 5 );
define( 'EMPTY_TRASH_DAYS', 7 );
define( 'WP_CRON_LOCK_TIMEOUT', 120 );
/* That's all, stop editing! Happy publishing. */



/** Absolute path to the WordPress directory. */

if ( ! defined( 'ABSPATH' ) ) {

	define( 'ABSPATH', __DIR__ . '/' );

}



/** Sets up WordPress vars and included files. */

require_once ABSPATH . 'wp-settings.php';

