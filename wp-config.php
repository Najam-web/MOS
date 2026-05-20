<?php
define( 'WP_CACHE', false /* Modified by NitroPack */ );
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
define( 'DB_NAME', 'mos' );

/** Database username */
define( 'DB_USER', 'mos' );

/** Database password */
define( 'DB_PASSWORD', 'vn[WUqZw%UV#' );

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
define( 'AUTH_KEY',         '5HbFfzy4k;Po)SgNv?RYA+l/V&iVvxIJ~F `98TWRt({H:3g;0p170W9$GTb6Ytf' );
define( 'SECURE_AUTH_KEY',  '+K-#ER+!Cej!}jGrfHiyUi<,uz|`(I0V8m,Y9IIjv3:ZBAZG6..>0&d.^( Y^|^%' );
define( 'LOGGED_IN_KEY',    ' *-m;LR-7:!;`B9CB>2yp7J%O]StyR,F;|K]&.Pywg qohbBi/oqw2 $9+{O*.8H' );
define( 'NONCE_KEY',        ',/,=Q1g]BLaO~H-;e]jT,8i9:~viy-@y^JymiY.Hk%>LA>PK2 ?6qf=f;uyv7.dj' );
define( 'AUTH_SALT',        '*!VifR*m5l I loeY.KCleqTEFo);[$a_`JTrwzfDl?)GE~O!O9f4>/1L9Vg=_^7' );
define( 'SECURE_AUTH_SALT', ':ey#NOr]6B.~rZ[F`<emY70rWY5?aSfS  B(tD%ZrUlu5$q@ @,l^*H fc(#7^{V' );
define( 'LOGGED_IN_SALT',   'q~0oq+#x3V+|LfY%tJ70a{f_qRkAy<CXj<-qoo]T/O@U~!6#+ <G3pK[/mypFG%Q' );
define( 'NONCE_SALT',       ';n[v%EOcBGr4gi* a}r<l>]S!-gHB4*),.nC+g~l,z~)5HRAjML[2U|03T_y=OCG' );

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

define('WP_MEMORY_LIMIT', '512M');
define('WP_MAX_MEMORY_LIMIT', '512M');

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
