CREATE TABLE IF NOT EXISTS `huge`.`user_groups` (
 `group_id` tinyint(1) NOT NULL,
 `group_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
 PRIMARY KEY (`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='names for user_account_type';

-- 3 - 6 are free for new groups later
INSERT INTO `huge`.`user_groups` (`group_id`, `group_name`) VALUES
(1, 'Gast'),
(2, 'normaler User'),
(7, 'Admin');
