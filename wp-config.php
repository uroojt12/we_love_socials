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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'we_love_socials' );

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
define( 'AUTH_KEY',         '$4TQLUhQw]H4|fD~F]a}4V&|8O}6,1`zpDcAn&QX.evj~,?c^^0O#U4jUqF*V,[7' );
define( 'SECURE_AUTH_KEY',  'rPG .rp(5}nA&chQ2kn9MoJQFGny)p|iLMc)YNjS+oE__DuS~Q2X(WfM||?$Ie@r' );
define( 'LOGGED_IN_KEY',    '.gSFe0;;V<6ive8^yV9e0z5^siA3yRA)x:3]OzjBW-,%f~$?9zC>u!`tff TGux^' );
define( 'NONCE_KEY',        '{^Y*Jpg5>9w*|S`_FenrRMrc!0qqD6)>T:2?_oj>EdcV2T#aXR&9#iYE|Tr|Xbr~' );
define( 'AUTH_SALT',        '{bn,/7B7wUIL?vstNJOm@:Q&sVo2[.53-9^4lu_bYG+nk,O<3$@{iDEZWBw8~u,a' );
define( 'SECURE_AUTH_SALT', '4gYS# kvm#v3Cm@u{g}2O2Sq~jyz++RX+d@u0707TVu(6hZk&Crr8`W+`)|#3M{N' );
define( 'LOGGED_IN_SALT',   'jJr3`<$1_T)|25KM,9xtkJ|-h$JNSKC1xo!%X`x#;zPU~mQ./I9r8hZ:<C_Xz-7%' );
define( 'NONCE_SALT',       'yEZ92$;+)ITE/&hl.7(a4;l$2<ue%gWYp&[Zhy2-!E$K,b#;~w/Su_o<5EJcHyv?' );

/**#@-*/

/**
 * WordPress database table prefix.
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
