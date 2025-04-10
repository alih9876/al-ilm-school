<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2022-06-28 04:49:56 --> Could not find the language line "_expenses_for"
ERROR - 2022-06-28 04:51:53 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'order by  student_fees_deposite.id' at line 13 - Invalid query: SELECT student_fees_deposite.*,students.firstname,students.lastname,students.father_name,student_session.class_id,classes.class,sections.section,student_session.section_id,`feetype`.`type`,`feetype`.`code`,`fee_groups`.`name`,student_session.id as std_session_id FROM `student_fees_deposite` 
        LEFT JOIN student_fees_master on student_fees_master.id=student_fees_deposite.student_fees_master_id
        INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id 
        INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id 
        INNER JOIN fee_groups on fee_groups.id = fee_groups_feetype.fee_groups_id
        INNER JOIN feetype on feetype.id = fee_groups_feetype.feetype_id
        INNER JOIN student_session on student_session.id= student_fees_master.student_session_id
        INNER JOIN classes on classes.id= student_session.class_id
        INNER JOIN sections on sections.id= student_session.section_id
        INNER JOIN students on students.id=student_session.student_id
        -- INNER JOIN sessions on sessions.id= student_session.session_id
        WHERE 
        order by  student_fees_deposite.id
ERROR - 2022-06-28 04:51:53 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\wca\application\models\Feetype_model.php 611
ERROR - 2022-06-28 08:19:48 --> Could not find the language line "fees_type_lit"
