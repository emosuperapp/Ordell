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
define( 'DB_NAME', 'ordell_wp987' );

/** Database username */
define( 'DB_USER', 'ordell_wp987' );

/** Database password */
define( 'DB_PASSWORD', 'pD(XSk!993' );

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
define( 'AUTH_KEY',         'czkovngger9qu2apheqxz6zyccwqppukvlykge95l6vlx7hws3auqcp8yij5ijet' );
define( 'SECURE_AUTH_KEY',  '89axlkqbfezacgib5owihkolsmegn2cxrjpz9lyyxrqyqjkh8vhizrewg8qyl6yw' );
define( 'LOGGED_IN_KEY',    'cqxgae1pe24p6tcrx1piolsin9zwavcwn6zd0zqcta82wrx7ddygjfavbzeg4xoi' );
define( 'NONCE_KEY',        'gjxorqvxmvzh1rjdnjzvvmharmezs5ezeykk3kz9iyygicuzyryok9vyiby6w1yx' );
define( 'AUTH_SALT',        '9gphux3tdxqlfcu5hdqjvu4bpzy8afs6phme10ojqz2xd9xxl5t056wtmecyfh2q' );
define( 'SECURE_AUTH_SALT', 'rdreukvifsnu5m7cei5nj5y7ek6nkchn2gtaf8hgximn5zazyuna8ahtoaptvd9b' );
define( 'LOGGED_IN_SALT',   'f5xlppvq8x2pkv6igytkg14fxyzunsb4wbhqmra69dzybjwxl4zrieljygeac4do' );
define( 'NONCE_SALT',       'kk4p6z4qdm91yr1ewtenidbgqadmyyiox3avljzn0w2ftkhzeh16spwbn3z1vydy' );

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
$table_prefix = 'wp7r_';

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
