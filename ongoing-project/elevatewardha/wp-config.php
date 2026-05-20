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
define( 'DB_NAME', "keystonewebvings" );

/** Database username */
define( 'DB_USER', "vings" );

/** Database password */
define( 'DB_PASSWORD', "fl2Y+SHm[Xq=" );

/** Database hostname */
define( 'DB_HOST', "localhost" );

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
define( 'AUTH_KEY',         'tdijtztixgpcu7xnss21igwj2vrypl9re0q0wwktbrqa7egvuell85s1cq4m1det' );
define( 'SECURE_AUTH_KEY',  '9jgwivrmb15vc7uppdx7kepuwmdbuiq2nomjvojtso0sqpftx2bpdfcqqq2fwdbt' );
define( 'LOGGED_IN_KEY',    'zt6mpd5x3swicnitklc8axvo0ywgrkp6xm5ci8gzcywvyxvpxscagxtgd0bxtklm' );
define( 'NONCE_KEY',        'gusfrricfgd5oboxiodqxljvbjwpwbc8qb8eaxlpbndys7sanfpska0glqi2yvnl' );
define( 'AUTH_SALT',        'pixjx8vh7hjpmipct051dmzmkzdna58cn3qk535xx6rol4nnr3ndfupcp74aqi5c' );
define( 'SECURE_AUTH_SALT', 'zi7jwv5wm5eeutykxo25yny5hfmy9xnscw5y1zzsxpsak5fmxzbauvg1gmcskqsl' );
define( 'LOGGED_IN_SALT',   'blwkpx4hpeb8qh9hujlslmjx9p9ias061yw1ikxlarlvphxvq8rkaesximtryqpf' );
define( 'NONCE_SALT',       '41jepi9jll2dcgdt6w5rp2tgvs1qet3vondhzp3ecxghftqluxhoykh2g6wjlyah' );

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
$table_prefix = 'wpai_';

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
