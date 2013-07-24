USE magellan;

CREATE TABLE gravesite
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	create_user_id int NOT NULL,
  create_user_station varchar(8) NOT NULL,
  create_date date NOT NULL,
  create_time time NOT NULL,
 	duplicate_record_flag varchar(12) NOT NULL,

	gravesite_name varchar(32) NOT NULL,
	gravesite_type varchar(32) NOT NULL,
	gravesite_status varchar(2) NOT NULL,
	gravesite_remarks text NULL,

  cem_station_number varchar(20) NOT NULL,
  cem_grounds_name varchar(16) NOT NULL,
  cem_section_name varchar(16) NOT NULL, 
  cem_row_name varchar(16) NOT NULL,
  
  INDEX
  (
 	cem_station_number
  )
) ENGINE = MYISAM;