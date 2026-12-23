CREATE TABLE IF NOT EXISTS `huge`.`messages` (
 `message_id` int(11) NOT NULL AUTO_INCREMENT,
 `sender_id` int(11) NOT NULL,
 `receiver_id` int(11) NOT NULL,
 `message_text` text COLLATE utf8_unicode_ci NOT NULL,
 `message_read` tinyint(1) NOT NULL DEFAULT '0',
 PRIMARY KEY (`message_id`),
 FOREIGN KEY (`sender_id`) REFERENCES `huge`.`users` (`user_id`) ON DELETE CASCADE,
 FOREIGN KEY (`receiver_id`) REFERENCES `huge`.`users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
