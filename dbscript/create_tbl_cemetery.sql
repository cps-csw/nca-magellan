USE magellan;

CREATE TABLE cemetery
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	create_user_id int NOT NULL,
  create_user_station varchar(8) NOT NULL,
  create_date date NOT NULL,
  create_time time NOT NULL,
 	duplicate_record_flag varchar(12) NOT NULL,

  cemetery_status_code varchar(2) NOT NULL,
  operating_calendar_id int NOT NULL,
  daily_start_time time NOT NULL, 
  daily_close_time time NOT NULL,
  
  cemetery_name varchar(40) NOT NULL,
  cemetery_station_number varchar(20) NOT NULL,
  cemetery_type_code varchar(2) NOT NULL,
  cemetery_msn_id int NOT NULL,
  cemetery_director_id int NULL,
  cemetery_phone varchar(24) NULL,
  cemetery_fax varchar(24) NULL,
  cemetery_email varchar(32) NULL,
  cemetery_no_email tinyint(1) NOT NULL,
  cemetery_mail_address_line1 varchar(32) NULL,
  cemetery_mail_address_line2 varchar(32) NULL,
  cemetery_mail_address_city varchar(32) NULL,
  cemetery_mail_address_state varchar(2) NULL,
  cemetery_mail_address_zipcode varchar(10) NULL,
  cemetery_mail_address_country varchar(32) NULL,
  cemetery_mail_address_option varchar(20) NULL,
  cemetery_ship_address_line1 varchar(32) NULL,
  cemetery_ship_address_line2 varchar(32) NULL,
  cemetery_ship_address_city varchar(32) NULL,
  cemetery_ship_address_state varchar(2) NULL,
  cemetery_ship_address_zipcode varchar(10) NULL,
  cemetery_ship_address_country varchar(32) NULL,
  cemetery_ship_address_option varchar(20) NULL,
	cemetery_vendor_dest_id varchar(32) NULL,	
	cemetery_madss_indicator tinyint(1) NOT NULL,
	cemetery_map_indicator tinyint(1) NOT NULL,
	cemetery_kiosk_extract tinyint(1) NOT NULL,
  cemetery_remarks text NULL,
  UNIQUE (cemetery_station_number),
  INDEX
  (
 	cemetery_status_code,
  cemetery_name,
	cemetery_station_number,
  cemetery_type_code,
  cemetery_msn_id
  )
) ENGINE = MYISAM;