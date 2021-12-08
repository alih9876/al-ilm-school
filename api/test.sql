SELECT * FROM `biometric_logs` WHERE cast(log_time as date) = '2021-11-10' and student_id is null and staff_id is null;

SELECT * FROM `biometric_logs` WHERE cast(log_time as date) = '2021-11-10' and log_type=1 and student_id is not null order by student_id,log_time;


UPDATE  `biometric_logs` SET posted =0 WHERE cast(log_time as date) = '2021-11-13'; 

DELETE from student_attendences WHERE date = '2021-11-13';


SELECT * from student_attendences WHERE date = '2021-11-10'



SELECT * FROM `students` 
LEFT JOIN `custom_field_values` as `table_custom_1` ON `students`.`id` = `table_custom_1`.`belong_table_id` AND `table_custom_1`.`custom_field_id` = 8 LEFT JOIN `custom_field_values` as `table_custom_2` ON `students`.`id` = `table_custom_2`.`belong_table_id` AND `table_custom_2`.`custom_field_id` = 9 LEFT JOIN `custom_field_values` as `table_custom_3` ON `students`.`id` = `table_custom_3`.`belong_table_id` AND `table_custom_3`.`custom_field_id` = 10 LEFT JOIN `custom_field_values` as `table_custom_4` ON `students`.`id` = `table_custom_4`.`belong_table_id` AND `table_custom_4`.`custom_field_id` = 11 JOIN `student_session` ON `student_session`.`student_id` = `students`.`id` JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` JOIN `student_shifts` ON `student_shifts`.`student_id` = `students`.`id` JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `hostel_rooms` ON `hostel_rooms`.`id` = `students`.`hostel_room_id` LEFT JOIN `hostel` ON `hostel`.`id` = `hostel_rooms`.`hostel_id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` LEFT JOIN `room_types` ON `room_types`.`id` = `hostel_rooms`.`room_type_id` LEFT JOIN `vehicle_routes` ON `vehicle_routes`.`id` = `students`.`vehroute_id` LEFT JOIN `transport_route` ON `vehicle_routes`.`route_id` = `transport_route`.`id` LEFT JOIN `vehicles` ON `vehicles`.`id` = `vehicle_routes`.`vehicle_id` LEFT JOIN `school_houses` ON `school_houses`.`id` = `students`.`school_house_id` WHERE `student_session`.`session_id` = '16' AND `students`.`is_active` = 'yes' AND `students`.`id` = '1584'
