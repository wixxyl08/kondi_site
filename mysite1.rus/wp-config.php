<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'mysite' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'admin' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', '12345' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'o)frdu$9&.j ~ 9*y!:QgDW(Do! B^1p|ps5w&gzl(Dah{<pyqR!Iu*P$n$>b<2K' );
define( 'SECURE_AUTH_KEY',  'hXbrQ89f&!tbv0P%S>Xvk{_t/G4m1d;#;:4KJpCOhE7gg`<:x40<y2u<rMm6fUN!' );
define( 'LOGGED_IN_KEY',    ':%$Tp-Utw <vt{yS@lDpp}o]UJ*~@j-j%GYiB1lgLW@m?~!wd&>`Vp]Ck0B%P8xe' );
define( 'NONCE_KEY',        'Kl(pKsb!aW*Ngah@Zlo{dYAmUi`e*<.0Wo<P?oh<b2>=+%|~h>9u>t+~9vnBe);l' );
define( 'AUTH_SALT',        '_H=$u HE5Wt NLK!~kgUqwEG>+C%5)?+?wf,9.tZH+oWwJQT@E#:g>]b2c6m4+&a' );
define( 'SECURE_AUTH_SALT', ',`J2#jMvdn*2bFWvD(hqAVO#ABg<1zBYNs|eVH Q&*K=.v58x uhz%4}hxTD3lG&' );
define( 'LOGGED_IN_SALT',   '*,_/n~h502plzXi.6bDnRp@8Ct1V[dK;7kicLBcT`I{)`Q]l%-]Rhd.QK;aHxys~' );
define( 'NONCE_SALT',       ',-Bx#e}sAt&PeCWZS/:v=T*)IGR;Q-!{t{5@b+}WpOq[^9Bu1GK^L6vzr$bYQ2=O' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 *
 * В процессе установки указанный префикс добавляется к именам таблиц базы данных.
 * Если изменить это значение после установки WordPress, то сайт снова перейдёт
 * в режим установки.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
