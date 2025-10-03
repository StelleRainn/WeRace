/*
SQLyog Community v13.2.1 (64 bit)
MySQL - 8.0.37 : Database - werace
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`werace` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `werace`;

/*Table structure for table `account` */

DROP TABLE IF EXISTS `account`;

CREATE TABLE `account` (
  `ID` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `username` varchar(255) DEFAULT 'nobody',
  `sex` enum('男','女','保密') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `pfp` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `account` */

insert  into `account`(`ID`,`name`,`tel`,`age`,`username`,`sex`,`password`,`pfp`) values 
('123456','测试1','123456',21,'测试1','男','$2y$10$MeuYndVRpJyi3mUQQYjNgOdRLit9zxQoYnuTIjciAtDN/uTHJkUGK','../image/1353873.jpeg'),
('452127200403113614','徐友友','13172207113',21,'友友','男','$2y$10$JXY7ZxfhZu16Ni8u8Vg4I.r2GIJeP5hyLasmkYaXsgtE//avmLAWu','../image/1353873.jpeg'),
('512451','谷雨雨','512451',20,'测试用例2','保密','$2y$10$QAWsEnMW7TiYZTB0gCmqGe1EpRnO6Tl3BqFRdTyx5B8Fo/SBZ320a','../image/微信图片_20240421194019.png');

/*Table structure for table `member_team` */

DROP TABLE IF EXISTS `member_team`;

CREATE TABLE `member_team` (
  `member_id` varchar(255) NOT NULL,
  `team_id` varchar(255) DEFAULT NULL,
  `join_time` date DEFAULT NULL,
  PRIMARY KEY (`member_id`),
  KEY `team_id` (`team_id`),
  CONSTRAINT `member_team_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `member_team_ibfk_2` FOREIGN KEY (`team_id`) REFERENCES `team` (`team_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `member_team` */

insert  into `member_team`(`member_id`,`team_id`,`join_time`) values 
('123456',NULL,NULL),
('452127200403113614','77777','2024-07-12'),
('512451','114','2024-06-30');

/*Table structure for table `mycar` */

DROP TABLE IF EXISTS `mycar`;

CREATE TABLE `mycar` (
  `car_id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) DEFAULT NULL,
  `horsepower` int DEFAULT NULL,
  `torque` int DEFAULT NULL,
  `accelerate` varchar(255) DEFAULT NULL,
  `best_record` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`car_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `mycar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `mycar` */

insert  into `mycar`(`car_id`,`type`,`horsepower`,`torque`,`accelerate`,`best_record`,`user_id`,`photo`) values 
(1,'M-B AMG ONE',1000,600,'2.3','3:40 at LA','452127200403113614','../image/u9.jpg'),
(2,'Ford Mustang Dark Horse',100,400,'4.3','3:50 at LA','452127200403113614',NULL),
(3,'M-B MAYBACH',600,450,'5.1',NULL,'452127200403113614',NULL);

/*Table structure for table `race_registration` */

DROP TABLE IF EXISTS `race_registration`;

CREATE TABLE `race_registration` (
  `race_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `sign_time` date DEFAULT NULL,
  PRIMARY KEY (`race_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `race_registration_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `race_registration_ibfk_2` FOREIGN KEY (`race_id`) REFERENCES `races` (`race_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `race_registration` */

insert  into `race_registration`(`race_id`,`user_id`,`sign_time`) values 
('1','452127200403113614','2024-07-01'),
('3','123456','2024-06-30');

/*Table structure for table `races` */

DROP TABLE IF EXISTS `races`;

CREATE TABLE `races` (
  `race_id` varchar(255) NOT NULL,
  `race_name` varchar(255) DEFAULT NULL,
  `race_place` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `distance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `race_time` date DEFAULT NULL,
  `reward` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`race_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `races` */

insert  into `races`(`race_id`,`race_name`,`race_place`,`distance`,`race_time`,`reward`) values 
('1','环岛风情','大学城外环','18','2024-07-01','1000'),
('2','枫丹白露之光','枫丹·枫丹东郊区','7.8','2024-07-01','9563'),
('3','歌莉娅','地平线·东海岸歌莉娅','53','2024-07-02','15000');

/*Table structure for table `social_comment` */

DROP TABLE IF EXISTS `social_comment`;

CREATE TABLE `social_comment` (
  `comment_id` varchar(255) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `post_id` varchar(255) DEFAULT NULL,
  `content` text,
  `comment_time` date DEFAULT NULL,
  PRIMARY KEY (`comment_id`),
  KEY `user_id` (`user_id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `social_comment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `social_comment_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `social_post` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `social_comment` */

insert  into `social_comment`(`comment_id`,`user_id`,`post_id`,`content`,`comment_time`) values 
('66824c07dc807','452127200403113614','66824bf489e69','怎么不发评论？是不喜欢吗？','2024-07-01'),
('66824c0daf99d','452127200403113614','66824bf489e69','666666','2024-07-01'),
('66824c17d4b37','452127200403113614','66824bf489e69','好好号\r\n','2024-07-01'),
('66824c520840f','452127200403113614','66824c40cdc54','看着ok','2024-07-01'),
('668254d0763f7','452127200403113614','668254ac4bde2','77777777','2024-07-01'),
('668254d51d25e','452127200403113614','668254ac4bde2','1111','2024-07-01');

/*Table structure for table `social_likes` */

DROP TABLE IF EXISTS `social_likes`;

CREATE TABLE `social_likes` (
  `likes_id` varchar(255) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `post_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`likes_id`),
  KEY `user_id` (`user_id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `social_likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `social_likes_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `social_post` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `social_likes` */

insert  into `social_likes`(`likes_id`,`user_id`,`post_id`) values 
('668254c3ee6ad','452127200403113614','668254ac4bde2');

/*Table structure for table `social_post` */

DROP TABLE IF EXISTS `social_post`;

CREATE TABLE `social_post` (
  `post_id` varchar(255) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `content` text,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `post_date` date DEFAULT NULL,
  `post_time` time DEFAULT NULL,
  PRIMARY KEY (`post_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `social_post_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `social_post` */

insert  into `social_post`(`post_id`,`user_id`,`content`,`image`,`post_date`,`post_time`) values 
('66822ace8e9ef','512451','发一个帖子\r\n',NULL,'2024-07-01','04:04:30'),
('66822b4d245f9','512451','再试一个帖子',NULL,'2024-07-01','12:06:37'),
('66824bf489e69','452127200403113614','发个帖子',NULL,'2024-07-01','14:25:56'),
('66824c40cdc54','452127200403113614','这是一段超长文本，测试：\r\n2024年4月19日至21日，万众瞩目的F1联想中国大奖赛将在上海国际赛车场拉响引擎。F1中国站自2004年首次举办以来，已经成为全球最受瞩目的赛车盛事之一。该赛事的热度在整个中文互联网上席卷而来，“赛车”再一次走进更多大众的视野里。赛车运动在我国逐渐兴起，已是不争的事实，但参与门槛高，普通民众难以亲身体验。为了让更多人了解和参与到赛车运动中，我们计划开发一款名为“WeRace”的赛车应用。该应用将涵盖个人信息、查看赛车、车队、比赛四大板块，为用户提供一个全面、便捷的赛车服务平台。',NULL,'2024-07-01','14:27:12'),
('668254ac4bde2','452127200403113614','发条评论\r\n',NULL,'2024-07-01','15:03:08');

/*Table structure for table `team` */

DROP TABLE IF EXISTS `team`;

CREATE TABLE `team` (
  `team_id` varchar(255) NOT NULL,
  `team_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `establishment_time` date DEFAULT NULL,
  `creator_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`team_id`),
  KEY `creator_id` (`creator_id`),
  CONSTRAINT `team_ibfk_1` FOREIGN KEY (`creator_id`) REFERENCES `account` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `team` */

insert  into `team`(`team_id`,`team_name`,`establishment_time`,`creator_id`) values 
('114','池沼','2024-06-29','123456'),
('514','下北泽','2024-06-30','512451'),
('77777','名字','2024-07-12','452127200403113614'),
('784','星穹列车','2024-07-01','123456'),
('911','春秋','2024-07-04','512451');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
