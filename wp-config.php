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
define( 'DB_NAME', 'jadoo_travel' );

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
define( 'AUTH_KEY',         'jl69 >A06,*bVx~etgz/up:>)yCMlh`;(]n9OLsILsTpKn?a_c&w&;BK)>fdqZ8D' );
define( 'SECURE_AUTH_KEY',  '10`4tekPF2DK/{N[255SK}%}syX,]xC=#}|:qf]7m$l`o54}CRj6mf7?F!<;Ldp,' );
define( 'LOGGED_IN_KEY',    'Rc8t./rK/a(W4+{YTfzk[w=x38!gG}5B&113rBkzW4%S[g|8l]vPQqSlLT=9T5kx' );
define( 'NONCE_KEY',        '`D-n}M~Cjhk<9jQ.w7X(hmoYdl{sxqrX/K1G7Yl.bJ!lHGa|q$>C*Z^.Iq< KuZ+' );
define( 'AUTH_SALT',        '2KtfGI(9c(0;@KJ/@OapW]}%Ba?xu;%h EX=iN~./!:kz]^O2$$L8T=k*(bzt!GC' );
define( 'SECURE_AUTH_SALT', '9qyzQN76, q(y}apR>x^}.{JDDm>FP^U_IEOE+}.>rw:]n^4*Wwg6?F)TeW$0F6s' );
define( 'LOGGED_IN_SALT',   'Sd(+OZQ2}Ua3$H[#`KtXP~V.Jf)[_hc`5D{MPnnfGWcpLO5wTF/Oc<Wfi/1c(m7=' );
define( 'NONCE_SALT',       'FMOPNB,g?`@Zn&&Nx[?WhEZEP(]fQ@MN)d`F7!|1P:pRx9S]r6[95pH6X*j+[Dgy' );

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
