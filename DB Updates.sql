--["2;2020:12:11:23:15:41;2","2;2020:12:11:23:15:50;2"]
--New Table, Biometric Attendance. biometric_logs, subject_chapters
--Add new column to students - biometric_id
/*ALTER TABLE `students` ADD `biometric_id` INT(3) NULL AFTER `parent_id`;
ALTER TABLE `questions` ADD `chapter` VARCHAR(50) NULL AFTER `question`;
ALTER TABLE `onlineexam` ADD `passing_subjects` INT(2) NULL AFTER `passing_percentage`;
*/


/*ALTER TABLE `biometric_logs` CHANGE `student_id` `student_id` INT(4) NULL;
ALTER TABLE `biometric_logs` ADD `staff_id` INT(11) NULL AFTER `student_id`;
ALTER TABLE `classes` ADD `send_sms` TINYINT NULL AFTER `is_active`;

DROP TABLE IF EXISTS `biometric_master`;
CREATE TABLE IF NOT EXISTS `biometric_master` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `utype` tinyint(4) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
ALTER TABLE `staff` ADD `biometric_id` INT NULL AFTER `id`;


INSERT INTO `notification_setting` (`type`, `is_mail`, `is_sms`, `is_notification`, `display_notification`, `template`, `variables`, `created_at`) VALUES
('present_attendence', '0', '1', 1, 1, 'Attendance Marked :{{firstname}} {{lastname}}  is present  on date {{date}} at {{time}}\r\n  WCA COLLEGE WAH CANTT .0514541429.', '{{firstname}} {{lastname}} {{mobileno}} {{email}} {{father_name}} {{father_phone}} {{father_occupation}} {{mother_name}} {{mother_phone}} {{guardian_name}} {{guardian_phone}} {{guardian_occupation}} {{guardian_email}} {{date}} {{current_session_name}}             {{time_from}} {{time_to}} {{subject_name}} {{subject_code}} {{subject_type}} ', '2020-11-23 06:06:05');
COMMIT;

ALTER TABLE `biometric_logs` ADD `utype` TINYINT NULL AFTER `student_id`;*/


/*ALTER TABLE `sch_settings` ADD `sch_start` TIME NULL AFTER `app_logo`, ADD `sch_end` TIME NULL AFTER `sch_start`, ADD `checkin_start` INT NULL AFTER `sch_end`, ADD `mark_late` INT NULL AFTER `checkin_start`, ADD `mark_absent` INT NULL AFTER `mark_late`, ADD `checkout_start` TIME NULL AFTER `mark_absent`;
ALTER TABLE `student_attendences` ADD `check_type` TINYINT NULL AFTER `attendence_type_id`;

CREATE TABLE IF NOT EXISTS `shifts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `shift_start` time NOT NULL,
  `shift_end` time NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
CREATE TABLE IF NOT EXISTS `student_shifts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `staff_shifts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `staff_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `create_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
);
ALTER TABLE `shifts` ADD `mark_late` INT NOT NULL AFTER `shift_end`, ADD `mark_absent` INT NOT NULL AFTER `mark_late`, ADD `checkout_start` TIME NOT NULL AFTER `mark_absent`;
ALTER TABLE `student_attendences` CHANGE `check_type` `check_time` DATETIME NULL DEFAULT NULL;
ALTER TABLE `staff_attendance` ADD `check_time` DATETIME NULL AFTER `updated_at`;
ALTER TABLE `staff` ADD `shift_id` INT NULL AFTER `verification_code`;

ALTER TABLE `sch_settings` ADD `notif_numbers` VARCHAR(100) NULL AFTER `sch_end`;
INSERT INTO `notification_setting` (`id`, `type`, `is_mail`, `is_sms`, `is_notification`, `display_notification`, `template`, `variables`, `created_at`) VALUES (NULL, 'staff_attendence', '0', '1', '0', '0', 'Attendance Marked :{{firstname}} {{lastname}} is present on date {{date}} at {{time}}\r\n WCA COLLEGE WAH CANTT .0514541429.', '{{firstname}} {{lastname}} {{date}}', current_timestamp());*/

--UPDATE `notification_setting` SET `variables` = '{{firstname}} {{lastname}} {{mobileno}} {{email}} {{father_name}} {{father_phone}} {{father_occupation}} {{mother_name}} {{mother_phone}} {{guardian_name}} {{guardian_phone}} {{guardian_occupation}} {{guardian_email}} {{date}} {{time}}{{current_session_name}} {{time_from}} {{time_to}} {{subject_name}} {{subject_code}} {{subject_type}} ' WHERE `notification_setting`.`id` = 8;
--ALTER TABLE `exam_group_class_batch_exams` ADD `passing_subjects` INT(2) NULL AFTER `is_publish`;


ALTER TABLE `staff` ADD `payroll_id` VARCHAR(11) NULL AFTER `shift`;
ALTER TABLE `staff_payroll` CHANGE `pay_scale` `pay_scale` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL, CHANGE `grade` `grade` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL;
CREATE TABLE IF NOT EXISTS `payroll_allowance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `payroll_id` int(11) NOT NULL,
  `allowance` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `payroll_deduct` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `payroll_id` int(11) NOT NULL,
  `deduct` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL,
  PRIMARY KEY (`id`)
);
ALTER TABLE `staff_payroll` ADD `title` VARCHAR(100) NOT NULL AFTER `id`;