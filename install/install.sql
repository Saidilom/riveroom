-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Май 23 2024 г., 12:24
-- Версия сервера: 5.7.27-30
-- Версия PHP: 8.1.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `agwdru39_tecama`
--

-- --------------------------------------------------------

--
-- Структура таблицы `onr_additional`
--

CREATE TABLE `onr_additional` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` json NOT NULL,
  `description` json NOT NULL,
  `icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `url` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `target` int(1) NOT NULL,
  `attr` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `onr_articles`
--

CREATE TABLE `onr_articles` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `meta-title` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `meta-description` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `noindex` int(1) NOT NULL,
  `nosearch` int(1) NOT NULL,
  `announcement` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `photo` json NOT NULL,
  `thumbnail` json NOT NULL,
  `category` json NOT NULL,
  `content` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `webparts_before` json NOT NULL,
  `webparts_after` json NOT NULL,
  `additional_menu` json NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Дамп данных таблицы `onr_articles`
--

INSERT INTO `onr_articles` (`id`, `title`, `description`, `meta-title`, `meta-description`, `noindex`, `nosearch`, `announcement`, `photo`, `thumbnail`, `category`, `content`, `webparts_before`, `webparts_after`, `additional_menu`, `created`, `changed`, `author`, `editor`, `active`, `sort`) VALUES
('c51ce4a64e4e896782dc6c575e6069cb', '{\"ru\":\"Статья 1\"}', '[]', '[]', '[]', 0, 0, '[]', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '[]', '{\"ru\":\"\"}', '[]', '[]', '[]', 1716456115, 0, '{\"id\": \"system\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/install/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', 1, '1716456115.3152'),
('362603b429e25f52ddecb10d8e4feb15', '{\"ru\":\"Статья 2\"}', '[]', '[]', '[]', 0, 0, '[]', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '[]', '{\"ru\":\"\"}', '[]', '[]', '[]', 1716456115, 0, '{\"id\": \"system\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/install/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', 1, '1716456115.3191'),
('61924ca2f843584c46c5ddea1d0dca88', '{\"ru\":\"Статья 3\"}', '[]', '[]', '[]', 0, 0, '[]', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '[]', '{\"ru\":\"\"}', '[]', '[]', '[]', 1716456115, 0, '{\"id\": \"system\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/install/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', 1, '1716456115.3224');

-- --------------------------------------------------------

--
-- Структура таблицы `onr_category`
--

CREATE TABLE `onr_category` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `meta-title` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `meta-description` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `noindex` int(1) NOT NULL,
  `nosearch` int(1) NOT NULL,
  `icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `photo` json NOT NULL,
  `thumbnail` json NOT NULL,
  `content` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `thumbs` int(1) NOT NULL,
  `articles_order` int(1) NOT NULL,
  `webparts_before` json NOT NULL,
  `webparts_after` json NOT NULL,
  `additional_menu` json NOT NULL,
  `booking` int(1) NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Дамп данных таблицы `onr_category`
--

INSERT INTO `onr_category` (`id`, `title`, `description`, `meta-title`, `meta-description`, `noindex`, `nosearch`, `icon`, `photo`, `thumbnail`, `content`, `thumbs`, `articles_order`, `webparts_before`, `webparts_after`, `additional_menu`, `booking`, `created`, `changed`, `author`, `editor`, `active`, `sort`) VALUES
('1eb0efcf6431251d4836955557849f18', '{\"ru\":\"Категория 1\"}', '[]', '[]', '[]', 0, 0, '', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '{\"ru\":\"\"}', 0, 0, '[]', '[]', '[]', 0, 1716456115, 0, '{\"id\": \"system\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/install/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', 1, '1716456115.3076');

-- --------------------------------------------------------

--
-- Структура таблицы `onr_conveniences`
--

CREATE TABLE `onr_conveniences` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` json NOT NULL,
  `description` json NOT NULL,
  `icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `onr_currencies`
--

CREATE TABLE `onr_currencies` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` json NOT NULL,
  `code` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `position` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `onr_groups`
--

CREATE TABLE `onr_groups` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `name` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `tables` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `accessrightsactions` json NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `onr_orders`
--

CREATE TABLE `onr_orders` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `name` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `phone` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `email` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `booking_range` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `booking_range_dates` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `rooms` json NOT NULL,
  `adults` json NOT NULL,
  `children` json NOT NULL,
  `extra` json NOT NULL,
  `rates` json NOT NULL,
  `total` int(100) NOT NULL,
  `paid` float NOT NULL,
  `status` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `located` json NOT NULL,
  `aggregator` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `cancelled` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `confirmation_code` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `payment_date` int(100) NOT NULL,
  `check_in` int(100) NOT NULL,
  `check_out` int(100) NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `onr_rates`
--

CREATE TABLE `onr_rates` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` json NOT NULL,
  `description` json NOT NULL,
  `price` double NOT NULL,
  `icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `onr_rooms`
--

CREATE TABLE `onr_rooms` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` json NOT NULL,
  `description` json NOT NULL,
  `meta-title` json NOT NULL,
  `meta-description` json NOT NULL,
  `noindex` int(1) NOT NULL,
  `nosearch` int(1) NOT NULL,
  `announcement` json NOT NULL,
  `content` json NOT NULL,
  `spots` int(100) NOT NULL,
  `extra` int(100) NOT NULL,
  `rooms` int(100) NOT NULL,
  `photo` json NOT NULL,
  `thumbnail` json NOT NULL,
  `conveniences` json NOT NULL,
  `quantity` int(100) NOT NULL,
  `price` double NOT NULL,
  `extra_price` double NOT NULL,
  `rates` json NOT NULL,
  `address` json NOT NULL,
  `location` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `webparts_before` json NOT NULL,
  `webparts_after` json NOT NULL,
  `additional_menu` json NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Дамп данных таблицы `onr_rooms`
--

INSERT INTO `onr_rooms` (`id`, `title`, `description`, `meta-title`, `meta-description`, `noindex`, `nosearch`, `announcement`, `content`, `spots`, `extra`, `rooms`, `photo`, `thumbnail`, `conveniences`, `quantity`, `price`, `extra_price`, `rates`, `address`, `location`, `webparts_before`, `webparts_after`, `additional_menu`, `created`, `changed`, `author`, `editor`, `active`, `sort`) VALUES
('242777e5e0cc9169cbd67b8aa9bfa044', '{\"ru\": \"Новая запись [~1716456145~]\"}', '{\"ru\": \"\"}', '{\"ru\": \"\"}', '{\"ru\": \"\"}', 0, 0, '{\"ru\": \"\"}', '{\"ru\": \"\"}', 1, 0, 1, '[{\"alt\": {\"ru\": [\"\"]}, \"src\": \"\"}]', '{\"alt\": {\"ru\": \"\"}, \"src\": \"\"}', '[\"\"]', 1, 0, 0, '[\"\"]', '{\"ru\": \"\"}', '', '[\"\"]', '[\"\"]', '[\"\"]', 1716456145, 0, '{\"id\": \"df3f8bdda91fd3ffd6c5bacb186dafcc\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/adm/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', 0, '1716456145.604');

-- --------------------------------------------------------

--
-- Структура таблицы `onr_settings`
--

CREATE TABLE `onr_settings` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `name` json NOT NULL,
  `description` json NOT NULL,
  `location` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `location_in_page` json NOT NULL,
  `timezone` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `limit_page_items` int(100) NOT NULL,
  `limit_search_items` int(100) NOT NULL,
  `footer` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `js` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `language_selection` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `logo` json NOT NULL,
  `logo_dark` json NOT NULL,
  `favicon` json NOT NULL,
  `ogimage` json NOT NULL,
  `color` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `header_color` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `footer_color` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `footer_bending` int(1) NOT NULL,
  `css` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `additional_menu` json NOT NULL,
  `photo` json NOT NULL,
  `opacity` int(100) NOT NULL,
  `video` json NOT NULL,
  `opacity_video` int(100) NOT NULL,
  `no_video_mob` int(1) NOT NULL,
  `cover_title` json NOT NULL,
  `cover_description` json NOT NULL,
  `top_buttons` json NOT NULL,
  `cover_center` int(1) NOT NULL,
  `menu_on_cover` int(1) NOT NULL,
  `cover_bending` int(1) NOT NULL,
  `no_header` int(1) NOT NULL,
  `content` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `webparts_before` json NOT NULL,
  `webparts_after` json NOT NULL,
  `content_before_form` int(1) NOT NULL,
  `no_booking_form` int(1) NOT NULL,
  `currency` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `status_webparts_before` json NOT NULL,
  `status_webparts_after` json NOT NULL,
  `menu` json NOT NULL,
  `menu_home` int(1) NOT NULL,
  `breadcrumbs_home` int(1) NOT NULL,
  `menu_rooms` int(1) NOT NULL,
  `top_search_form_menu` int(1) NOT NULL,
  `home_name` json NOT NULL,
  `home_description` json NOT NULL,
  `home_icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `rooms_name` json NOT NULL,
  `rooms_description` json NOT NULL,
  `rooms_icon` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `share` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `max_rooms` int(100) NOT NULL,
  `max_adults` int(100) NOT NULL,
  `max_children` int(100) NOT NULL,
  `children_age` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `max_age_children` int(100) NOT NULL,
  `min_calendar_days` int(100) NOT NULL,
  `max_calendar_days` int(100) NOT NULL,
  `min_booking_nights` int(100) NOT NULL,
  `max_booking_nights` int(100) NOT NULL,
  `allow_cancelled` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `aggregator` int(1) NOT NULL,
  `siteslist` json NOT NULL,
  `siteslistsort` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `smtp_on` int(1) NOT NULL,
  `smtp_username` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `smtp_host` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `smtp_port` int(100) NOT NULL,
  `smtp_password` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `signature` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `attachment` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `notifications` json NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `languages` json NOT NULL,
  `language` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Дамп данных таблицы `onr_settings`
--

INSERT INTO `onr_settings` (`id`, `name`, `description`, `location`, `location_in_page`, `timezone`, `limit_page_items`, `limit_search_items`, `footer`, `js`, `language_selection`, `logo`, `logo_dark`, `favicon`, `ogimage`, `color`, `header_color`, `footer_color`, `footer_bending`, `css`, `additional_menu`, `photo`, `opacity`, `video`, `opacity_video`, `no_video_mob`, `cover_title`, `cover_description`, `top_buttons`, `cover_center`, `menu_on_cover`, `cover_bending`, `no_header`, `content`, `webparts_before`, `webparts_after`, `content_before_form`, `no_booking_form`, `currency`, `status_webparts_before`, `status_webparts_after`, `menu`, `menu_home`, `breadcrumbs_home`, `menu_rooms`, `top_search_form_menu`, `home_name`, `home_description`, `home_icon`, `rooms_name`, `rooms_description`, `rooms_icon`, `share`, `max_rooms`, `max_adults`, `max_children`, `children_age`, `max_age_children`, `min_calendar_days`, `max_calendar_days`, `min_booking_nights`, `max_booking_nights`, `allow_cancelled`, `aggregator`, `siteslist`, `siteslistsort`, `smtp_on`, `smtp_username`, `smtp_host`, `smtp_port`, `smtp_password`, `signature`, `attachment`, `notifications`, `created`, `changed`, `author`, `editor`, `sort`, `languages`, `language`) VALUES
('fcfe283bc31bdb7fa9c58c3182df7fd0', '{\"ru\": \"Название\"}', '[]', '', '[]', 'Europe/Moscow', 0, 0, '[]', '', '0', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '{\"alt\": \"\", \"src\": \"\"}', '', '', '', 0, '', '[]', '{\"alt\": \"\", \"src\": \"\"}', 0, '{\"alt\": \"\", \"src\": \"\"}', 0, 0, '[]', '[]', '[]', 0, 0, 0, 0, '[]', '[]', '[]', 0, 0, '', '[]', '[]', '[]', 0, 0, 0, 0, '[]', '[]', '', '[]', '[]', '', '1', 1, 3, 1, '', 3, 1, 365, 1, 90, '1', 0, '[{\"region\": \"\", \"country\": \"\", \"locality\": \"\", \"url_address\": \"\"}]', '1', 0, '', '', 465, '', '[]', '[]', '[]', 1716456115, 0, '{\"id\": \"system\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/install/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', '1716456115.3442', '[]', 'en');

-- --------------------------------------------------------

--
-- Структура таблицы `onr_users`
--

CREATE TABLE `onr_users` (
  `id` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `name` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `login` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `password` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `hash` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `email` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `phone` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `hidecontact` int(1) NOT NULL,
  `photo` json NOT NULL,
  `description` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `job` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `groups` json NOT NULL,
  `admin` int(1) NOT NULL,
  `created` int(100) NOT NULL,
  `changed` int(100) NOT NULL,
  `author` json NOT NULL,
  `editor` json NOT NULL,
  `active` int(1) NOT NULL,
  `sort` text COLLATE utf8mb4_unicode_520_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Дамп данных таблицы `onr_users`
--

INSERT INTO `onr_users` (`id`, `name`, `login`, `password`, `hash`, `email`, `phone`, `hidecontact`, `photo`, `description`, `job`, `groups`, `admin`, `created`, `changed`, `author`, `editor`, `active`, `sort`) VALUES
('df3f8bdda91fd3ffd6c5bacb186dafcc', 'Администратор', 'admin', '4aHlb0ED6y7Hc', '', '', '', 0, '{\"alt\": \"\", \"src\": \"\"}', '[]', '[]', '[]', 1, 1716456115, 0, '{\"id\": \"system\", \"client\": {\"ip\": \"93.185.204.229\", \"referer\": \"https://onriv.ru/tecama/install/\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36\"}}', '[]', 1, '1716456115.2994');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `onr_additional`
--
ALTER TABLE `onr_additional`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_articles`
--
ALTER TABLE `onr_articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_category`
--
ALTER TABLE `onr_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_conveniences`
--
ALTER TABLE `onr_conveniences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_currencies`
--
ALTER TABLE `onr_currencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_groups`
--
ALTER TABLE `onr_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_orders`
--
ALTER TABLE `onr_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_rates`
--
ALTER TABLE `onr_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_rooms`
--
ALTER TABLE `onr_rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_settings`
--
ALTER TABLE `onr_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Индексы таблицы `onr_users`
--
ALTER TABLE `onr_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
