-- phpMyAdmin SQL Dump
-- version 4.6.6deb1+deb.cihar.com~trusty.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 11, 2018 at 04:08 PM
-- Server version: 5.7.20
-- PHP Version: 7.1.11-1+ubuntu14.04.1+deb.sury.org+1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bangles_store_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_rules`
--

CREATE TABLE `access_rules` (
  `id` int(10) UNSIGNED NOT NULL,
  `requestor_id` int(10) UNSIGNED NOT NULL,
  `requestor_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address1` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address2` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_code` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `zip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `userable_id` int(10) UNSIGNED NOT NULL,
  `userable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attribute_values`
--

CREATE TABLE `attribute_values` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attribute_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attribute_values_ref`
--

CREATE TABLE `attribute_values_ref` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `attribute_value_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attributable_id` int(11) NOT NULL,
  `attributable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `token` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` double(8,2) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `cart_id` int(11) NOT NULL,
  `cartable_id` int(10) UNSIGNED DEFAULT NULL,
  `cartable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` double(8,2) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `core_attribute_logs`
--

CREATE TABLE `core_attribute_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `attribute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_value` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_value` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `change_set` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loggable_id` int(10) UNSIGNED NOT NULL,
  `loggable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `set` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_code` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `created_at`, `updated_at`, `title`, `country_code`) VALUES
(1, NULL, NULL, 'Afghanistan', 'AF'),
(2, NULL, NULL, 'Albania', 'AL'),
(3, NULL, NULL, 'Algeria', 'DZ'),
(4, NULL, NULL, 'American Samoa', 'DS'),
(5, NULL, NULL, 'Andorra', 'AD'),
(6, NULL, NULL, 'Angola', 'AO'),
(7, NULL, NULL, 'Anguilla', 'AI'),
(8, NULL, NULL, 'Antarctica', 'AQ'),
(9, NULL, NULL, 'Antigua and Barbuda', 'AG'),
(10, NULL, NULL, 'Argentina', 'AR'),
(11, NULL, NULL, 'Armenia', 'AM'),
(12, NULL, NULL, 'Aruba', 'AW'),
(13, NULL, NULL, 'Australia', 'AU'),
(14, NULL, NULL, 'Austria', 'AT'),
(15, NULL, NULL, 'Azerbaijan', 'AZ'),
(16, NULL, NULL, 'Bahamas', 'BS'),
(17, NULL, NULL, 'Bahrain', 'BH'),
(18, NULL, NULL, 'Bangladesh', 'BD'),
(19, NULL, NULL, 'Barbados', 'BB'),
(20, NULL, NULL, 'Belarus', 'BY'),
(21, NULL, NULL, 'Belgium', 'BE'),
(22, NULL, NULL, 'Belize', 'BZ'),
(23, NULL, NULL, 'Benin', 'BJ'),
(24, NULL, NULL, 'Bermuda', 'BM'),
(25, NULL, NULL, 'Bhutan', 'BT'),
(26, NULL, NULL, 'Bolivia', 'BO'),
(27, NULL, NULL, 'Bosnia and Herzegovina', 'BA'),
(28, NULL, NULL, 'Botswana', 'BW'),
(29, NULL, NULL, 'Bouvet Island', 'BV'),
(30, NULL, NULL, 'Brazil', 'BR'),
(31, NULL, NULL, 'British Indian Ocean Territory', 'IO'),
(32, NULL, NULL, 'Brunei Darussalam', 'BN'),
(33, NULL, NULL, 'Bulgaria', 'BG'),
(34, NULL, NULL, 'Burkina Faso', 'BF'),
(35, NULL, NULL, 'Burundi', 'BI'),
(36, NULL, NULL, 'Cambodia', 'KH'),
(37, NULL, NULL, 'Cameroon', 'CM'),
(38, NULL, NULL, 'Canada', 'CA'),
(39, NULL, NULL, 'Cape Verde', 'CV'),
(40, NULL, NULL, 'Cayman Islands', 'KY'),
(41, NULL, NULL, 'Central African Republic', 'CF'),
(42, NULL, NULL, 'Chad', 'TD'),
(43, NULL, NULL, 'Chile', 'CL'),
(44, NULL, NULL, 'China', 'CN'),
(45, NULL, NULL, 'Christmas Island', 'CX'),
(46, NULL, NULL, 'Cocos (Keeling) Islands', 'CC'),
(47, NULL, NULL, 'Colombia', 'CO'),
(48, NULL, NULL, 'Comoros', 'KM'),
(49, NULL, NULL, 'Congo', 'CG'),
(50, NULL, NULL, 'Cook Islands', 'CK'),
(51, NULL, NULL, 'Costa Rica', 'CR'),
(52, NULL, NULL, 'Croatia (Hrvatska)', 'HR'),
(53, NULL, NULL, 'Cuba', 'CU'),
(54, NULL, NULL, 'Cyprus', 'CY'),
(55, NULL, NULL, 'Czech Republic', 'CZ'),
(56, NULL, NULL, 'Denmark', 'DK'),
(57, NULL, NULL, 'Djibouti', 'DJ'),
(58, NULL, NULL, 'Dominica', 'DM'),
(59, NULL, NULL, 'Dominican Republic', 'DO'),
(60, NULL, NULL, 'East Timor', 'TP'),
(61, NULL, NULL, 'Ecuador', 'EC'),
(62, NULL, NULL, 'Egypt', 'EG'),
(63, NULL, NULL, 'El Salvador', 'SV'),
(64, NULL, NULL, 'Equatorial Guinea', 'GQ'),
(65, NULL, NULL, 'Eritrea', 'ER'),
(66, NULL, NULL, 'Estonia', 'EE'),
(67, NULL, NULL, 'Ethiopia', 'ET'),
(68, NULL, NULL, 'Falkland Islands (Malvinas)', 'FK'),
(69, NULL, NULL, 'Faroe Islands', 'FO'),
(70, NULL, NULL, 'Fiji', 'FJ'),
(71, NULL, NULL, 'Finland', 'FI'),
(72, NULL, NULL, 'France', 'FR'),
(73, NULL, NULL, 'France, Metropolitan', 'FX'),
(74, NULL, NULL, 'French Guiana', 'GF'),
(75, NULL, NULL, 'French Polynesia', 'PF'),
(76, NULL, NULL, 'French Southern Territories', 'TF'),
(77, NULL, NULL, 'Gabon', 'GA'),
(78, NULL, NULL, 'Gambia', 'GM'),
(79, NULL, NULL, 'Georgia', 'GE'),
(80, NULL, NULL, 'Germany', 'DE'),
(81, NULL, NULL, 'Ghana', 'GH'),
(82, NULL, NULL, 'Gibraltar', 'GI'),
(83, NULL, NULL, 'Guernsey', 'GK'),
(84, NULL, NULL, 'Greece', 'GR'),
(85, NULL, NULL, 'Greenland', 'GL'),
(86, NULL, NULL, 'Grenada', 'GD'),
(87, NULL, NULL, 'Guadeloupe', 'GP'),
(88, NULL, NULL, 'Guam', 'GU'),
(89, NULL, NULL, 'Guatemala', 'GT'),
(90, NULL, NULL, 'Guinea', 'GN'),
(91, NULL, NULL, 'Guinea-Bissau', 'GW'),
(92, NULL, NULL, 'Guyana', 'GY'),
(93, NULL, NULL, 'Haiti', 'HT'),
(94, NULL, NULL, 'Heard and Mc Donald Islands', 'HM'),
(95, NULL, NULL, 'Honduras', 'HN'),
(96, NULL, NULL, 'Hong Kong', 'HK'),
(97, NULL, NULL, 'Hungary', 'HU'),
(98, NULL, NULL, 'Iceland', 'IS'),
(99, NULL, NULL, 'India', 'IN'),
(100, NULL, NULL, 'Isle of Man', 'IM'),
(101, NULL, NULL, 'Indonesia', 'ID'),
(102, NULL, NULL, 'Iran (Islamic Republic of)', 'IR'),
(103, NULL, NULL, 'Iraq', 'IQ'),
(104, NULL, NULL, 'Ireland', 'IE'),
(105, NULL, NULL, 'Israel', 'IL'),
(106, NULL, NULL, 'Italy', 'IT'),
(107, NULL, NULL, 'Ivory Coast', 'CI'),
(108, NULL, NULL, 'Jersey', 'JE'),
(109, NULL, NULL, 'Jamaica', 'JM'),
(110, NULL, NULL, 'Japan', 'JP'),
(111, NULL, NULL, 'Jordan', 'JO'),
(112, NULL, NULL, 'Kazakhstan', 'KZ'),
(113, NULL, NULL, 'Kenya', 'KE'),
(114, NULL, NULL, 'Kiribati', 'KI'),
(115, NULL, NULL, 'Korea, Democratic People\'s Republic of', 'KP'),
(116, NULL, NULL, 'Korea, Republic of', 'KR'),
(117, NULL, NULL, 'Kosovo', 'XK'),
(118, NULL, NULL, 'Kuwait', 'KW'),
(119, NULL, NULL, 'Kyrgyzstan', 'KG'),
(120, NULL, NULL, 'Lao People\'s Democratic Republic', 'LA'),
(121, NULL, NULL, 'Latvia', 'LV'),
(122, NULL, NULL, 'Lebanon', 'LB'),
(123, NULL, NULL, 'Lesotho', 'LS'),
(124, NULL, NULL, 'Liberia', 'LR'),
(125, NULL, NULL, 'Libyan Arab Jamahiriya', 'LY'),
(126, NULL, NULL, 'Liechtenstein', 'LI'),
(127, NULL, NULL, 'Lithuania', 'LT'),
(128, NULL, NULL, 'Luxembourg', 'LU'),
(129, NULL, NULL, 'Macau', 'MO'),
(130, NULL, NULL, 'Macedonia', 'MK'),
(131, NULL, NULL, 'Madagascar', 'MG'),
(132, NULL, NULL, 'Malawi', 'MW'),
(133, NULL, NULL, 'Malaysia', 'MY'),
(134, NULL, NULL, 'Maldives', 'MV'),
(135, NULL, NULL, 'Mali', 'ML'),
(136, NULL, NULL, 'Malta', 'MT'),
(137, NULL, NULL, 'Marshall Islands', 'MH'),
(138, NULL, NULL, 'Martinique', 'MQ'),
(139, NULL, NULL, 'Mauritania', 'MR'),
(140, NULL, NULL, 'Mauritius', 'MU'),
(141, NULL, NULL, 'Mayotte', 'TY'),
(142, NULL, NULL, 'Mexico', 'MX'),
(143, NULL, NULL, 'Micronesia, Federated States of', 'FM'),
(144, NULL, NULL, 'Moldova, Republic of', 'MD'),
(145, NULL, NULL, 'Monaco', 'MC'),
(146, NULL, NULL, 'Mongolia', 'MN'),
(147, NULL, NULL, 'Montenegro', 'ME'),
(148, NULL, NULL, 'Montserrat', 'MS'),
(149, NULL, NULL, 'Morocco', 'MA'),
(150, NULL, NULL, 'Mozambique', 'MZ'),
(151, NULL, NULL, 'Myanmar', 'MM'),
(152, NULL, NULL, 'Namibia', 'NA'),
(153, NULL, NULL, 'Nauru', 'NR'),
(154, NULL, NULL, 'Nepal', 'NP'),
(155, NULL, NULL, 'Netherlands', 'NL'),
(156, NULL, NULL, 'Netherlands Antilles', 'AN'),
(157, NULL, NULL, 'New Caledonia', 'NC'),
(158, NULL, NULL, 'New Zealand', 'NZ'),
(159, NULL, NULL, 'Nicaragua', 'NI'),
(160, NULL, NULL, 'Niger', 'NE'),
(161, NULL, NULL, 'Nigeria', 'NG'),
(162, NULL, NULL, 'Niue', 'NU'),
(163, NULL, NULL, 'Norfolk Island', 'NF'),
(164, NULL, NULL, 'Northern Mariana Islands', 'MP'),
(165, NULL, NULL, 'Norway', 'NO'),
(166, NULL, NULL, 'Oman', 'OM'),
(167, NULL, NULL, 'Pakistan', 'PK'),
(168, NULL, NULL, 'Palau', 'PW'),
(169, NULL, NULL, 'Palestine', 'PS'),
(170, NULL, NULL, 'Panama', 'PA'),
(171, NULL, NULL, 'Papua New Guinea', 'PG'),
(172, NULL, NULL, 'Paraguay', 'PY'),
(173, NULL, NULL, 'Peru', 'PE'),
(174, NULL, NULL, 'Philippines', 'PH'),
(175, NULL, NULL, 'Pitcairn', 'PN'),
(176, NULL, NULL, 'Poland', 'PL'),
(177, NULL, NULL, 'Portugal', 'PT'),
(178, NULL, NULL, 'Puerto Rico', 'PR'),
(179, NULL, NULL, 'Qatar', 'QA'),
(180, NULL, NULL, 'Reunion', 'RE'),
(181, NULL, NULL, 'Romania', 'RO'),
(182, NULL, NULL, 'Russian Federation', 'RU'),
(183, NULL, NULL, 'Rwanda', 'RW'),
(184, NULL, NULL, 'Saint Kitts and Nevis', 'KN'),
(185, NULL, NULL, 'Saint Lucia', 'LC'),
(186, NULL, NULL, 'Saint Vincent and the Grenadines', 'VC'),
(187, NULL, NULL, 'Samoa', 'WS'),
(188, NULL, NULL, 'San Marino', 'SM'),
(189, NULL, NULL, 'Sao Tome and Principe', 'ST'),
(190, NULL, NULL, 'Saudi Arabia', 'SA'),
(191, NULL, NULL, 'Senegal', 'SN'),
(192, NULL, NULL, 'Serbia', 'RS'),
(193, NULL, NULL, 'Seychelles', 'SC'),
(194, NULL, NULL, 'Sierra Leone', 'SL'),
(195, NULL, NULL, 'Singapore', 'SG'),
(196, NULL, NULL, 'Slovakia', 'SK'),
(197, NULL, NULL, 'Slovenia', 'SI'),
(198, NULL, NULL, 'Solomon Islands', 'SB'),
(199, NULL, NULL, 'Somalia', 'SO'),
(200, NULL, NULL, 'South Africa', 'ZA'),
(201, NULL, NULL, 'South Georgia South Sandwich Islands', 'GS'),
(202, NULL, NULL, 'Spain', 'ES'),
(203, NULL, NULL, 'Sri Lanka', 'LK'),
(204, NULL, NULL, 'St. Helena', 'SH'),
(205, NULL, NULL, 'St. Pierre and Miquelon', 'PM'),
(206, NULL, NULL, 'Sudan', 'SD'),
(207, NULL, NULL, 'Suriname', 'SR'),
(208, NULL, NULL, 'Svalbard and Jan Mayen Islands', 'SJ'),
(209, NULL, NULL, 'Swaziland', 'SZ'),
(210, NULL, NULL, 'Sweden', 'SE'),
(211, NULL, NULL, 'Switzerland', 'CH'),
(212, NULL, NULL, 'Syrian Arab Republic', 'SY'),
(213, NULL, NULL, 'Taiwan', 'TW'),
(214, NULL, NULL, 'Tajikistan', 'TJ'),
(215, NULL, NULL, 'Tanzania, United Republic of', 'TZ'),
(216, NULL, NULL, 'Thailand', 'TH'),
(217, NULL, NULL, 'Togo', 'TG'),
(218, NULL, NULL, 'Tokelau', 'TK'),
(219, NULL, NULL, 'Tonga', 'TO'),
(220, NULL, NULL, 'Trinidad and Tobago', 'TT'),
(221, NULL, NULL, 'Tunisia', 'TN'),
(222, NULL, NULL, 'Turkey', 'TR'),
(223, NULL, NULL, 'Turkmenistan', 'TM'),
(224, NULL, NULL, 'Turks and Caicos Islands', 'TC'),
(225, NULL, NULL, 'Tuvalu', 'TV'),
(226, NULL, NULL, 'Uganda', 'UG'),
(227, NULL, NULL, 'Ukraine', 'UA'),
(228, NULL, NULL, 'United Arab Emirates', 'AE'),
(229, NULL, NULL, 'United Kingdom', 'GB'),
(230, NULL, NULL, 'United States', 'US'),
(231, NULL, NULL, 'United States minor outlying islands', 'UM'),
(232, NULL, NULL, 'Uruguay', 'UY'),
(233, NULL, NULL, 'Uzbekistan', 'UZ'),
(234, NULL, NULL, 'Vanuatu', 'VU'),
(235, NULL, NULL, 'Vatican City State', 'VA'),
(236, NULL, NULL, 'Venezuela', 'VE'),
(237, NULL, NULL, 'Vietnam', 'VN'),
(238, NULL, NULL, 'Virgin Islands (British)', 'VG'),
(239, NULL, NULL, 'Virgin Islands (U.S.)', 'VI'),
(240, NULL, NULL, 'Wallis and Futuna Islands', 'WF'),
(241, NULL, NULL, 'Western Sahara', 'EH'),
(242, NULL, NULL, 'Yemen', 'YE'),
(243, NULL, NULL, 'Zaire', 'ZR'),
(244, NULL, NULL, 'Zambia', 'ZM'),
(245, NULL, NULL, 'Zimbabwe', 'ZW');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `default_billing_address_id` int(11) DEFAULT NULL,
  `default_shipping_address_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `order_id` int(11) NOT NULL,
  `transaction_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(11) NOT NULL,
  `link_text` varchar(3000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(3000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` int(11) NOT NULL DEFAULT '0',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` smallint(6) NOT NULL DEFAULT '0',
  `position` smallint(6) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2016_12_27_032455_create_roles_table', 1),
(3, '2016_12_27_032855_create_access_rules_table', 1),
(4, '2016_12_27_120250_create_role_associations_table', 1),
(5, '2016_12_29_141000_create_table_notification_templates', 1),
(6, '2018_01_01_000000_create_cart_items_table', 1),
(7, '2018_01_01_000000_create_carts_table', 1),
(8, '2018_01_01_000000_create_product_categories_table', 1),
(9, '2018_01_01_000000_create_product_images_table', 1),
(10, '2018_01_01_000000_create_product_variants_table', 1),
(11, '2018_01_01_000000_create_products_categories_ref_table', 1),
(12, '2018_01_01_000000_create_products_table', 1),
(13, '2018_01_16_000000_create_validation_tokens_table', 1),
(14, '2018_01_17_113636_create_customers_table', 1),
(15, '2018_01_22_000000_create_pages_table', 1),
(16, '2018_01_29_070146_create_attributes_table', 1),
(17, '2018_01_29_070216_create_attribute_values_table', 1),
(18, '2018_01_29_070227_create_attribute_values_ref_table', 1),
(19, '2018_01_30_062524_create_watches_table', 1),
(20, '2018_02_01_00000_alter_users_table', 1),
(21, '2018_02_01_110757_create_table_orders', 1),
(22, '2018_02_01_110822_create_table_order_items', 1),
(23, '2018_02_01_110846_create_table_invoices', 1),
(24, '2018_02_01_110911_create_table_transactions', 1),
(25, '2018_02_01_131618_create_table_newsletter_templates', 1),
(26, '2018_02_01_131647_create_table_newsletter_queues', 1),
(27, '2018_02_02_085240_create_table_order_addresses', 1),
(28, '2018_02_02_091249_create_table_countries', 1),
(29, '2018_02_02_092145_create_table_addresses', 1),
(30, '2018_02_02_101702_create_table_payment_methods', 1),
(31, '2018_02_02_114916_create_table_attribute_logs', 1),
(32, '2018_02_02_122451_alter_users_table_add_status_column', 1),
(33, '2018_02_03_114249_create_table_newsletter_subscribers', 1),
(34, '2018_02_05_00001_alter_customers_add_fulltext_index', 1),
(35, '2018_02_05_00001_alter_users_add_fulltext_index', 1),
(36, '2018_02_17_063843_create_table_tax_classes', 1),
(37, '2018_02_17_063912_create_table_tax_rules', 1),
(38, '2018_02_17_072207_create_shipments_table', 1),
(39, '2018_02_17_072459_create_shipment_items_table', 1),
(40, '2018_02_19_070848_create_table_settings', 1),
(41, '2018_02_20_061455_create_table_widgets', 1),
(42, '2018_02_20_112118_create_theme_banners_table', 1),
(43, '2018_02_23_075637_create_menus_table', 1),
(44, '2018_02_23_075947_create_menu_items_table', 1),
(45, '2018_02_23_110853_insert_notification_templates', 1),
(46, '2018_02_23_115821_customers_insert_notification_templates', 1),
(47, '2018_02_23_115821_users_insert_notification_templates', 1),
(48, '2018_02_26_073811_create_tasks_table', 1),
(49, '2018_02_26_074229_create_task_participants_table', 1),
(50, '2018_02_26_095711_create_contact_submissions_table', 1),
(51, '2018_02_27_080224_theme_migration', 1),
(52, '2018_02_28_084216_create_tags_table', 1),
(53, '2018_02_28_084235_create_taggables_table', 1),
(54, '2018_03_03_061330_alter_users_add_dob', 1),
(55, '2018_03_03_063932_create_notifications_table', 1),
(56, '2018_03_03_155004_alter_users_add_mobile', 1),
(57, '2018_03_07_173704_shipments_insert_notification_templates', 1),
(58, '2018_03_12_144829_insert_email_templates_to_notification_templates', 1),
(59, '2018_03_14_115000_insert_payment_methods', 1),
(60, '2018_03_20_114506_insert_banners_demo_data', 1),
(61, '2018_03_20_114929_insert_widgets_demo_data', 1),
(62, '2018_03_20_151714_alter_table_customers_add_default_address_ids', 1),
(63, '2018_04_02_120317_create_registrations_table', 1),
(64, '2021_02_27_084619_insert_admin_user', 1);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_queues`
--

CREATE TABLE `newsletter_queues` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subject` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `send_on_date` date DEFAULT NULL,
  `processed` tinyint(4) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `userable_id` int(10) UNSIGNED DEFAULT NULL,
  `userable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_templates`
--

CREATE TABLE `newsletter_templates` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subject` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` int(10) UNSIGNED NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_templates`
--

CREATE TABLE `notification_templates` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sender_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_templates`
--

INSERT INTO `notification_templates` (`id`, `created_at`, `updated_at`, `title`, `channel`, `subject`, `body`, `sender_name`, `sender_email`) VALUES
(1, NULL, NULL, 'sales::invoiceGeneratedNotification', 'mail', 'Invoice for your {{config(\"app.name\")}} order', 'Dear {{$user->name}}, <br/>\n\nWe have received your payment of {{$invoice->order->total_amount}} at {{$invoice->created_at}}. Please find the invoice attached with all the details.', NULL, NULL),
(2, NULL, NULL, 'sales::orderShippedNotification', 'mail', 'Order Shipped', 'Dear {{$user->name}}, <br/>\n\nWe have shipped following items\n\n<table id=\"order-details\" class=\"table table-responsive table-striped\">\n    <thead>\n    <tr>\n        <th>Items</th>\n        <th></th>\n        <th>Weight</th>\n        <th>Quantity</th>\n    </tr>\n    </thead>\n    <tbody>\n    @foreach($orderShipped->shipment->shipmentItems as $key => $item)\n        <tr>\n            <td>\n                <div class=\"aspect-ratio aspect-ratio--square aspect-ratio--square--50\">\n                    <img title=\"{{$item->item->title}}\" class=\"img-responsive\" src=\"{{$item->item->image?$item->item->image->file_thumbnails[\\Czone\\ECommerce\\Catalog\\Models\\ProductImage::THUMB_IMAGE_GALLERY_SMALL]:\\Czone\\ECommerce\\Catalog\\Models\\ProductImage::imageUrl(NULL)}}\" alt=\"{{$item->item->title}}\" />\n                </div>\n            </td>\n            <td>\n                <p>\n                    <a href=\"{{url($item->orderable_type==\'products\' ?\'/admin/catalog/products/edit/\'.$item->item->id: \'/admin/catalog/product_variants/edit/\'.$item->item->id)}}\">{{$item->item->title}}</a>\n                </p>\n                <p class=\"\">SKU: {{$item->item->sku}}</p>\n\n            </td>\n            <td>\n                {{$item->item->weight}} {{$item->item->weight_unit}}\n            </td>\n            <td>\n                {!! BsForm::staticField(\'order[shipments][0][shipmentItems][\'.$key.\'][quantity]\', \'Quantity\', $item->quantity) !!}\n            </td>\n        </tr>\n    @endforeach\n    </tbody>\n</table>\n<hr/>\n<div id=\"tracking-details\">\n    <h4>TRACKING INFORMATION</h4>\n    <div class=\"col-md-6\">\n        {!! BsForm::staticField(\'order[shipments][0][tracking_number]\', \'Tracking number\', $orderShipped->shipment->tracking_number) !!}\n    </div>\n    <div class=\"col-md-6\">\n        {!! BsForm::staticField(\'order[shipments][0][carrier]\', \'Shipping carrier\', $orderShipped->shipment->carrier) !!}\n    </div>\n\n</div>', NULL, NULL),
(3, NULL, NULL, 'sales::orderShippedNotification', 'database', 'Order Shipped', 'Dear {{$user->name}}, <br/>\n\nWe have shipped following items\n\n<table id=\"order-details\" class=\"table table-responsive table-striped\">\n    <thead>\n    <tr>\n        <th>Items</th>\n        <th></th>\n        <th>Weight</th>\n        <th>Quantity</th>\n    </tr>\n    </thead>\n    <tbody>\n    @foreach($orderShipped->shipment->shipmentItems as $key => $item)\n        <tr>\n            <td>\n                <div class=\"aspect-ratio aspect-ratio--square aspect-ratio--square--50\">\n                    <img title=\"{{$item->item->title}}\" class=\"img-responsive\" src=\"{{$item->item->image?$item->item->image->file_thumbnails[\\Czone\\ECommerce\\Catalog\\Models\\ProductImage::THUMB_IMAGE_GALLERY_SMALL]:\\Czone\\ECommerce\\Catalog\\Models\\ProductImage::imageUrl(NULL)}}\" alt=\"{{$item->item->title}}\" />\n                </div>\n            </td>\n            <td>\n                <p>\n                    <a href=\"{{url($item->orderable_type==\'products\' ?\'/admin/catalog/products/edit/\'.$item->item->id: \'/admin/catalog/product_variants/edit/\'.$item->item->id)}}\">{{$item->item->title}}</a>\n                </p>\n                <p class=\"\">SKU: {{$item->item->sku}}</p>\n\n            </td>\n            <td>\n                {{$item->item->weight}} {{$item->item->weight_unit}}\n            </td>\n            <td>\n                {!! BsForm::staticField(\'order[shipments][0][shipmentItems][\'.$key.\'][quantity]\', \'Quantity\', $item->quantity) !!}\n            </td>\n        </tr>\n    @endforeach\n    </tbody>\n</table>\n<hr/>\n<div id=\"tracking-details\">\n    <h4>TRACKING INFORMATION</h4>\n    <div class=\"col-md-6\">\n        {!! BsForm::staticField(\'order[shipments][0][tracking_number]\', \'Tracking number\', $orderShipped->shipment->tracking_number) !!}\n    </div>\n    <div class=\"col-md-6\">\n        {!! BsForm::staticField(\'order[shipments][0][carrier]\', \'Shipping carrier\', $orderShipped->shipment->carrier) !!}\n    </div>\n\n</div>', NULL, NULL),
(4, NULL, NULL, 'sales::orderCanceledNotification', 'mail', 'Order Canceled', 'Dear {{$user->name}}, <br/>\n\nOrder # {{$orderCanceled->order->id}} Canceled. Amount {{$orderCanceled->order->total_amount}} {{config(\'catalog.currency_symbol\')}} will be refunded soon.', NULL, NULL),
(5, NULL, NULL, 'sales::orderCanceledNotification', 'database', 'Order Canceled', 'Dear {{$user->name}}, <br/>\n\nOrder # {{$orderCanceled->order->id}} Canceled. Amount {{$orderCanceled->order->total_amount}} {{config(\'catalog.currency_symbol\')}} will be refunded soon.', NULL, NULL),
(6, NULL, NULL, 'sales::orderRefundedNotification', 'mail', 'Order Refunded', 'Dear {{$user->name}}, <br/>\n\nOrder # {{$orderRefunded->order->id}} that has been Canceled earlier. Amount {{$orderRefunded->order->total_amount}} {{config(\'catalog.currency_symbol\')}} refunded.', NULL, NULL),
(7, NULL, NULL, 'sales::orderRefundedNotification', 'database', 'Order Refunded', 'Dear {{$user->name}}, <br/>\n\nOrder # {{$orderRefunded->order->id}} that has been Canceled earlier. Amount {{$orderRefunded->order->total_amount}} {{config(\'catalog.currency_symbol\')}} refunded.', NULL, NULL),
(8, NULL, NULL, 'sales::orderConfirmationAdminNotification', 'mail', 'Order Placed', 'Dear {{$user->name}}, <br/>\n\nOrder # {{$orderConfirmed->order->id}} of Amount {{$orderConfirmed->order->total_amount}} {{config(\'catalog.currency_symbol\')}} is placed recently, kindly take appropriate action.', NULL, NULL),
(9, NULL, NULL, 'sales::orderCanceledAdminNotification', 'mail', 'Order Canceled', 'Dear {{$user->name}}, <br/>\n\nOrder # {{$orderCanceled->order->id}} of Amount {{$orderCanceled->order->total_amount}} {{config(\'catalog.currency_symbol\')}} has been canceled recently.', NULL, NULL),
(10, NULL, NULL, 'customers::emailConfirmationNotification', 'mail', 'Registered Successfully Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYou have successfully registered on {{config(\'app.name\')}}\n<br/><br/>\nPlease activate your account by clicking on this link-<a href=\"{{route(\'customer.selfActivate\', $validationToken->token)}}\">{{route(\'customer.selfActivate\', $validationToken->token)}}</a>', NULL, NULL),
(11, NULL, NULL, 'customers::emailUpdateConfirmationNotification', 'mail', 'Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYour email has been successfully changed on {{config(\'app.name\')}}\n<br/><br/>\nPlease verify it by clicking on this link-<a href=\"{{route(\'customer.selfActivate\', $validationToken->token)}}\">{{route(\'customer.selfActivate\', [\'token\' => $validationToken->token, \'purpose\' =>  $validationToken->purpose])}}</a>', NULL, NULL),
(12, NULL, NULL, 'customers::emailConfirmationNotification', 'database', 'Registered Successfully Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYou have successfully registered on {{config(\'app.name\')}}\n<br/><br/>\nPlease activate your account by clicking on this link-<a href=\"{{route(\'customer.selfActivate\', $validationToken->token)}}\">{{route(\'customer.selfActivate\', $validationToken->token)}}</a>', NULL, NULL),
(13, NULL, NULL, 'customers::emailUpdateConfirmationNotification', 'database', 'Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYour email has been successfully changed on {{config(\'app.name\')}}\n<br/><br/>\nPlease verify it by clicking on this link-<a href=\"{{route(\'customer.selfActivate\', $validationToken->token)}}\">{{route(\'customer.selfActivate\', [\'token\' => $validationToken->token, \'purpose\' =>  $validationToken->purpose])}}</a>', NULL, NULL),
(14, NULL, NULL, 'customers::birthdayNotification', 'mail', 'Happy Birthday', 'Dear {{$user->name}}, Wish you a very happy birthday!', NULL, NULL),
(15, NULL, NULL, 'customers::birthdayNotification', 'database', 'Happy Birthday', 'Dear {{$user->name}}, Wish you a very happy birthday!', NULL, NULL),
(16, NULL, NULL, 'customers::resetPasswordNotification', 'mail', 'Reset your password', 'Dear {{$user->name}}, <br/>\nWe have received a request from you to reset your password.\n<br/><br/>\nPlease click on this link-<a href=\"{{route(\'customer.showResetPasswordFrom\', $validationToken->token)}}\">{{route(\'customer.showResetPasswordFrom\', $validationToken->token)}}</a> to reset your password.', NULL, NULL),
(17, NULL, NULL, 'customers::resetPasswordNotification', 'database', 'Reset your password', 'Dear {{$user->name}}, <br/>\nWe have received a request from you to reset your password.\n<br/><br/>\nPlease click on this link-<a href=\"{{route(\'customer.showResetPasswordFrom\', $validationToken->token)}}\">{{route(\'customer.showResetPasswordFrom\', $validationToken->token)}}</a> to reset your password.', NULL, NULL),
(18, NULL, NULL, 'users::emailConfirmationNotification', 'mail', 'Registered Successfully Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYou have successfully registered on {{config(\'app.name\')}}\n<br/><br/>\nPlease activate your account by clicking on this link-<a href=\"{{route(\'user.selfActivate\', $validationToken->token)}}\">{{route(\'user.selfActivate\', $validationToken->token)}}</a>', NULL, NULL),
(19, NULL, NULL, 'users::emailUpdateConfirmationNotification', 'mail', 'Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYour email has been successfully changed on {{config(\'app.name\')}}\n<br/><br/>\nPlease verify it by clicking on this link-<a href=\"{{route(\'user.selfActivate\', $validationToken->token)}}\">{{route(\'user.selfActivate\', [\'token\' => $validationToken->token, \'purpose\' =>  $validationToken->purpose])}}</a>', NULL, NULL),
(20, NULL, NULL, 'users::emailConfirmationNotification', 'database', 'Registered Successfully Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYou have successfully registered on {{config(\'app.name\')}}\n<br/><br/>\nPlease activate your account by clicking on this link-<a href=\"{{route(\'user.selfActivate\', $validationToken->token)}}\">{{route(\'user.selfActivate\', $validationToken->token)}}</a>', NULL, NULL),
(21, NULL, NULL, 'users::emailUpdateConfirmationNotification', 'database', 'Please Confirm your email', 'Dear {{$user->name}}, <br/>\nYour email has been successfully changed on {{config(\'app.name\')}}\n<br/><br/>\nPlease verify it by clicking on this link-<a href=\"{{route(\'user.selfActivate\', $validationToken->token)}}\">{{route(\'user.selfActivate\', [\'token\' => $validationToken->token, \'purpose\' =>  $validationToken->purpose])}}</a>', NULL, NULL),
(22, NULL, NULL, 'users::birthdayNotification', 'mail', 'Happy Birthday', 'Dear {{$user->name}}, Wish you a very happy birthday!', NULL, NULL),
(23, NULL, NULL, 'users::birthdayNotification', 'database', 'Happy Birthday', 'Dear {{$user->name}}, Wish you a very happy birthday!', NULL, NULL),
(24, NULL, NULL, 'users::resetPasswordNotification', 'mail', 'Reset your password', 'Dear {{$user->name}}, <br/>\nWe have received a request from you to reset your password.\n<br/><br/>\nPlease click on this link-<a href=\"{{route(\'user.showResetPasswordFrom\', $validationToken->token)}}\">{{route(\'user.showResetPasswordFrom\', $validationToken->token)}}</a> to reset your password.', NULL, NULL),
(25, NULL, NULL, 'users::resetPasswordNotification', 'database', 'Reset your password', 'Dear {{$user->name}}, <br/>\nWe have received a request from you to reset your password.\n<br/><br/>\nPlease click on this link-<a href=\"{{route(\'user.showResetPasswordFrom\', $validationToken->token)}}\">{{route(\'user.showResetPasswordFrom\', $validationToken->token)}}</a> to reset your password.', NULL, NULL),
(26, NULL, NULL, 'shipments::shipmentDeliveredNotification', 'mail', 'Shipment of your order is delivered', 'Dear {{$user->name}}, <br/>\n\nShipment Delivered', NULL, NULL),
(27, NULL, NULL, 'shipments::shipmentDeliveredNotification', 'database', 'Shipment of your order is delivered', 'Dear {{$user->name}}, <br/>\n\nShipment Delivered', NULL, NULL),
(28, NULL, NULL, 'contacts::contactFormSubmission', 'mail', 'Some one contacted you', 'Dear {{$admin->name}}\n\nMr/Miss {{$contact->name}} Contacted you regarding {{$contact->purpose}}.\n\nSend Response to: {{$contact->email}}\n\nwith following details\n\n{{$contact->body}}', NULL, NULL),
(29, NULL, NULL, 'contacts::contactFormSubmission', 'database', 'Some one contacted you', 'Dear {{$admin->name}}\n\nMr/Miss {{$contact->name}} Contacted you regarding {{$contact->purpose}}.\n\nSend Response to: {{$contact->email}}\n\nwith following details\n\n{{$contact->body}}', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` double(8,2) NOT NULL DEFAULT '0.00',
  `payment_method_id` int(11) DEFAULT NULL,
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fulfillment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address1` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address2` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_code` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `zip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` int(11) NOT NULL,
  `address_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `orderable_id` int(10) UNSIGNED NOT NULL,
  `orderable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` int(11) NOT NULL,
  `price` double(8,2) NOT NULL,
  `quantity` double(8,2) NOT NULL,
  `tax_amount` double(8,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `metafields_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metafields_description` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enabled` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `created_at`, `updated_at`, `title`, `enabled`) VALUES
(1, NULL, NULL, 'Cash On Delivery (COD)', 1),
(2, NULL, NULL, 'Bank Transfer', 0);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metafields_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metafields_description` longtext COLLATE utf8mb4_unicode_ci,
  `product_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `published_at` datetime DEFAULT NULL,
  `quantity` double(8,2) DEFAULT NULL,
  `price` double(8,2) NOT NULL,
  `compare_at_price` double(8,2) DEFAULT NULL,
  `requires_shipping` tinyint(1) NOT NULL,
  `weight` double(8,2) DEFAULT NULL,
  `weight_unit` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `tax_class_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products_categories_ref`
--

CREATE TABLE `products_categories_ref` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_category_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` int(11) NOT NULL DEFAULT '0',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` smallint(6) NOT NULL DEFAULT '0',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `position` smallint(6) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `file` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_metadata` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_thumbnails` varchar(3000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` smallint(6) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(10) UNSIGNED NOT NULL,
  `sku` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `quantity` double(8,2) DEFAULT NULL,
  `position` smallint(6) NOT NULL DEFAULT '0',
  `price` double(8,2) NOT NULL,
  `compare_at_price` double(8,2) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `requires_shipping` tinyint(1) NOT NULL,
  `tax_class_id` int(11) DEFAULT NULL,
  `weight` double(8,2) DEFAULT NULL,
  `weight_unit` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_image_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `userable_id` int(11) NOT NULL,
  `userable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `last_logged_in` datetime DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `userable_id`, `userable_type`, `email`, `password`, `email_verified_at`, `last_logged_in`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'users', 'admin@admin.com', '$2y$10$Q8SqcUm26BHlvBIB7e3J2OFyaBdmBG9PCHetOYJTw0w31BgeJKNTK', NULL, NULL, NULL, '2018-04-11 10:38:07', '2018-04-11 10:38:07');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_associations`
--

CREATE TABLE `role_associations` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(11) NOT NULL,
  `roleable_id` int(10) UNSIGNED NOT NULL,
  `roleable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resource_id` int(10) UNSIGNED DEFAULT NULL,
  `resource_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `carrier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `send_notification` tinyint(4) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shipment_items`
--

CREATE TABLE `shipment_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `shipment_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `taggables`
--

CREATE TABLE `taggables` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `taggable_id` int(10) UNSIGNED NOT NULL,
  `taggable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `taskable_id` int(10) UNSIGNED DEFAULT NULL,
  `taskable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority` mediumint(9) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task_participants`
--

CREATE TABLE `task_participants` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `task_id` int(11) NOT NULL,
  `participant_id` int(10) UNSIGNED NOT NULL,
  `participant_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_classes`
--

CREATE TABLE `tax_classes` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hsn_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_rules`
--

CREATE TABLE `tax_rules` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rate` double(8,2) NOT NULL,
  `tax_class_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `theme_banners`
--

CREATE TABLE `theme_banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_metadata` text COLLATE utf8mb4_unicode_ci,
  `image_thumbnails` text COLLATE utf8mb4_unicode_ci,
  `image_size` text COLLATE utf8mb4_unicode_ci,
  `published` tinyint(4) NOT NULL,
  `center_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `top_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `theme_banners`
--

INSERT INTO `theme_banners` (`id`, `image`, `image_metadata`, `image_thumbnails`, `image_size`, `published`, `center_text`, `top_text`, `link`, `link_text`, `created_at`, `updated_at`) VALUES
(1, 'http://localhost/czone_projects/e-store/bangles-store/public/storage/uploads/1572715209496135038851519739845facebook-banner.jpg', '{\"extension\":\"jpeg\",\"filesize\":91261}', '{\"SMALL_IMAGE\":\"http:\\/\\/localhost\\/czone_projects\\/e-store\\/bangles-store\\/public\\/storage\\/uploads\\/\\/1572715209496135038851519739845facebook-banner_150_150.jpg\"}', '91261', 1, 'Bangles Bangles', 'Bangles Sale', 'http://google.com', 'sale', '2018-03-13 14:00:13', '2018-03-13 14:00:13'),
(2, 'http://localhost/czone_projects/e-store/bangles-store/public/storage/uploads/44300215209496472638981519740032download.jpeg', '{\"extension\":\"jpeg\",\"filesize\":22035}', '{\"SMALL_IMAGE\":\"http:\\/\\/localhost\\/czone_projects\\/e-store\\/bangles-store\\/public\\/storage\\/uploads\\/\\/44300215209496472638981519740032download_150_150.jpeg\"}', '22035', 1, '50% Off', 'Bangles Bangles', 'http://google.com', 'sale', '2018-03-13 14:00:47', '2018-03-13 14:00:47');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `userable_id` int(10) UNSIGNED NOT NULL,
  `userable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL,
  `raw_data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `txn_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_super_admin` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `mobile` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `is_super_admin`, `created_at`, `updated_at`, `status`, `date_of_birth`, `mobile`) VALUES
(1, 'Admin', 1, '2018-04-11 10:38:07', '2018-04-11 10:38:07', 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `validation_tokens`
--

CREATE TABLE `validation_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `purpose` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `userable_id` int(10) UNSIGNED DEFAULT NULL,
  `userable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `watches`
--

CREATE TABLE `watches` (
  `id` int(10) UNSIGNED NOT NULL,
  `userable_id` int(10) UNSIGNED NOT NULL,
  `userable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `watchable_id` int(10) UNSIGNED NOT NULL,
  `watchable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `widgets`
--

CREATE TABLE `widgets` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `widget` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published` tinyint(4) NOT NULL,
  `position` mediumint(9) NOT NULL DEFAULT '1',
  `theme_position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `widgets`
--

INSERT INTO `widgets` (`id`, `title`, `widget`, `published`, `position`, `theme_position`, `theme`, `options`, `created_at`, `updated_at`) VALUES
(1, 'Featured Products', 'catalog::featured_products', 1, 2, 'content', 'bs3', '{\"limit\":\"10\"}', '2018-03-13 13:48:32', '2018-03-13 14:01:08'),
(2, 'Latest Products', 'catalog::latest_products', 1, 3, 'content', 'bs3', '{\"limit\":\"10\"}', '2018-03-13 13:48:58', '2018-03-13 14:01:08'),
(4, NULL, 'theme::banner_widget', 1, 1, 'content', 'bs3', NULL, '2018-03-13 13:56:14', '2018-03-13 14:01:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_rules`
--
ALTER TABLE `access_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `access_rules_requestor_id_requestor_type_index` (`requestor_id`,`requestor_type`),
  ADD KEY `access_rules_permission_index` (`permission`);

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_userable_id_userable_type_index` (`userable_id`,`userable_type`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attributes_title_unique` (`title`);

--
-- Indexes for table `attribute_values`
--
ALTER TABLE `attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attribute_values_attribute_id_index` (`attribute_id`);

--
-- Indexes for table `attribute_values_ref`
--
ALTER TABLE `attribute_values_ref`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attribute_values_ref_attribute_value_id_index` (`attribute_value_id`),
  ADD KEY `attribute_values_ref_attributable_id_index` (`attributable_id`),
  ADD KEY `attribute_values_ref_attributable_type_index` (`attributable_type`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cartable_id_cartable_type_index` (`cartable_id`,`cartable_type`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `core_attribute_logs`
--
ALTER TABLE `core_attribute_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `core_attribute_logs_loggable_id_loggable_type_index` (`loggable_id`,`loggable_type`),
  ADD KEY `core_attribute_logs_user_id_index` (`user_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `countries_country_code_index` (`country_code`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `customers` ADD FULLTEXT KEY `fulltext_index` (`name`,`status`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoices_order_id_index` (`order_id`),
  ADD KEY `invoices_transaction_id_index` (`transaction_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_queues`
--
ALTER TABLE `newsletter_queues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `newsletter_subscribers_userable_id_userable_type_index` (`userable_id`,`userable_type`);

--
-- Indexes for table `newsletter_templates`
--
ALTER TABLE `newsletter_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_id_notifiable_type_index` (`notifiable_id`,`notifiable_type`);

--
-- Indexes for table `notification_templates`
--
ALTER TABLE `notification_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_customer_id_index` (`customer_id`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_payment_method_id_index` (`payment_method_id`);
ALTER TABLE `orders` ADD FULLTEXT KEY `fulltext_index` (`notes`,`status`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_addresses_order_id_index` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_orderable_id_orderable_type_index` (`orderable_id`,`orderable_type`),
  ADD KEY `order_items_order_id_index` (`order_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_title_unique` (`title`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_title_index` (`title`),
  ADD KEY `products_status_index` (`status`),
  ADD KEY `products_price_index` (`price`),
  ADD KEY `products_product_type_index` (`product_type`),
  ADD KEY `products_vendor_index` (`vendor`),
  ADD KEY `products_tax_class_id_index` (`tax_class_id`);
ALTER TABLE `products` ADD FULLTEXT KEY `fulltext_index` (`title`,`slug`,`sku`,`product_type`,`vendor`,`description`);

--
-- Indexes for table `products_categories_ref`
--
ALTER TABLE `products_categories_ref`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_categories_ref_product_id_index` (`product_id`),
  ADD KEY `products_categories_ref_product_category_id_index` (`product_category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_categories_title_unique` (`title`),
  ADD UNIQUE KEY `product_categories_slug_unique` (`slug`),
  ADD KEY `product_categories_path_index` (`path`),
  ADD KEY `product_categories_level_index` (`level`),
  ADD KEY `product_categories_parent_id_index` (`parent_id`),
  ADD KEY `product_categories_position_index` (`position`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_index` (`product_id`),
  ADD KEY `product_images_position_index` (`position`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`),
  ADD KEY `product_variants_title_index` (`title`),
  ADD KEY `product_variants_position_index` (`position`),
  ADD KEY `product_variants_price_index` (`price`),
  ADD KEY `product_variants_product_id_index` (`product_id`),
  ADD KEY `product_variants_product_image_id_index` (`product_image_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registrations_email_unique` (`email`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_associations`
--
ALTER TABLE `role_associations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_associations_roleable_id_roleable_type_index` (`roleable_id`,`roleable_type`),
  ADD KEY `role_associations_resource_id_resource_type_index` (`resource_id`,`resource_type`),
  ADD KEY `role_associations_role_id_index` (`role_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `taggables`
--
ALTER TABLE `taggables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `taggables_taggable_id_taggable_type_index` (`taggable_id`,`taggable_type`),
  ADD KEY `taggables_tag_id_index` (`tag_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tags_type_index` (`type`),
  ADD KEY `tags_slug_index` (`slug`),
  ADD KEY `tags_title_index` (`title`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_taskable_id_taskable_type_index` (`taskable_id`,`taskable_type`),
  ADD KEY `tasks_title_index` (`title`),
  ADD KEY `tasks_priority_index` (`priority`),
  ADD KEY `tasks_status_index` (`status`);

--
-- Indexes for table `task_participants`
--
ALTER TABLE `task_participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_participants_participant_id_participant_type_index` (`participant_id`,`participant_type`),
  ADD KEY `task_participants_task_id_index` (`task_id`);

--
-- Indexes for table `tax_classes`
--
ALTER TABLE `tax_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tax_rules`
--
ALTER TABLE `tax_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tax_rules_tax_class_id_index` (`tax_class_id`);

--
-- Indexes for table `theme_banners`
--
ALTER TABLE `theme_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_userable_id_userable_type_index` (`userable_id`,`userable_type`),
  ADD KEY `transactions_order_id_index` (`order_id`),
  ADD KEY `transactions_payment_method_id_index` (`payment_method_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_date_of_birth_index` (`date_of_birth`);
ALTER TABLE `users` ADD FULLTEXT KEY `fulltext_index` (`name`,`status`);

--
-- Indexes for table `validation_tokens`
--
ALTER TABLE `validation_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `validation_tokens_userable_id_userable_type_index` (`userable_id`,`userable_type`),
  ADD KEY `validation_tokens_token_index` (`token`),
  ADD KEY `validation_tokens_token_expiry_index` (`token_expiry`);

--
-- Indexes for table `watches`
--
ALTER TABLE `watches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `watches_userable_id_userable_type_index` (`userable_id`,`userable_type`),
  ADD KEY `watches_watchable_id_watchable_type_index` (`watchable_id`,`watchable_type`);

--
-- Indexes for table `widgets`
--
ALTER TABLE `widgets`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_rules`
--
ALTER TABLE `access_rules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `attribute_values`
--
ALTER TABLE `attribute_values`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `attribute_values_ref`
--
ALTER TABLE `attribute_values_ref`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `core_attribute_logs`
--
ALTER TABLE `core_attribute_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=246;
--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100000;
--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;
--
-- AUTO_INCREMENT for table `newsletter_queues`
--
ALTER TABLE `newsletter_queues`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `newsletter_templates`
--
ALTER TABLE `newsletter_templates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `notification_templates`
--
ALTER TABLE `notification_templates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100000;
--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `products_categories_ref`
--
ALTER TABLE `products_categories_ref`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `role_associations`
--
ALTER TABLE `role_associations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `shipment_items`
--
ALTER TABLE `shipment_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `taggables`
--
ALTER TABLE `taggables`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `task_participants`
--
ALTER TABLE `task_participants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tax_classes`
--
ALTER TABLE `tax_classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tax_rules`
--
ALTER TABLE `tax_rules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `theme_banners`
--
ALTER TABLE `theme_banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `validation_tokens`
--
ALTER TABLE `validation_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `watches`
--
ALTER TABLE `watches`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `widgets`
--
ALTER TABLE `widgets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
