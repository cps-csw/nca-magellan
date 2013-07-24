USE magellan;

CREATE TABLE event
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	station_id int NOT NULL				COMMENT 'Cemetery or other NCA Location of Event',
	resource_id int NOT NULL			COMMENT '(FK) ID for resource being scheduled',
	case_id int NOT NULL					COMMENT '(FK) Interment Case ID',

	edit_user_id int NOT NULL			COMMENT '(FK) ID of User who created event',
  edit_date date NOT NULL,
  edit_time time NOT NULL,

	event_type_code tinyint unsigned NOT NULL,
	event_year int unsigned NOT NULL,
	event_month int unsigned NOT NULL,
	event_day int unsigned NOT NULL,
	event_time time NOT NULL,
	event_duration_minutes tinyint unsigned NOT NULL,	

	event_remarks text NULL,
  INDEX
  (
	station_id,
	resource_id,
 	case_id,
  event_year
  )
) ENGINE = MYISAM;