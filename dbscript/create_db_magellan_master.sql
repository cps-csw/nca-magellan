DROP DATABASE IF EXISTS magellan;
CREATE DATABASE magellan;
USE magellan;

CREATE TABLE calendar
(
	calendar_year smallint unsigned NOT NULL,
	leap_flag tinyint(1) unsigned NOT NULL,
	start_day tinyint(1) unsigned NOT NULL,
	PRIMARY KEY (calendar_year)
) ENGINE = MYISAM;

CREATE TABLE case_status_code
(
	case_status_code varchar(2) NOT NULL,
	case_status_value varchar(32) NOT NULL,
  INDEX
  (
		case_status_code
  )
) ENGINE = MYISAM;

CREATE TABLE case_transaction
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	interment_case_id int NOT NULL,
	user_account_id int NOT NULL,
	trans_type_code varchar(2) NOT NULL,
  trans_date date NOT NULL,
  trans_time time NOT NULL,
	case_status_code varchar(2) NOT NULL,
  INDEX
  (
		interment_case_id,
  	user_account_id
  )
) ENGINE = MYISAM;

CREATE TABLE case_transaction_code
(
	transaction_code varchar(2) NOT NULL,
	transaction_value varchar(32) NOT NULL,
  INDEX
  (
		transaction_code
  )
) ENGINE = MYISAM;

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
  cemetery_no_email tinyint(1) ,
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

CREATE TABLE cemetery_rule
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  cemetery_id int NOT NULL,
	operating_calendar_id int NOT NULL,
	burial_space_code varchar(2) NOT NULL,
	UNIQUE (cemetery_id)
) ENGINE = MYISAM;

CREATE TABLE decedent_gravesite
(
	case_id int NOT NULL PRIMARY KEY,
	gravesite_id int NOT NULL,
	container_type varchar(2) NOT NULL,
	grave_depth varchar(02) NOT NULL,
	burial_position varchar(2) NOT NULL,
	oversize_text varchar(80) NOT NULL,
	contract_activity tinyint(1) NOT NULL,
	INDEX
  (
 		case_id
	)
);

CREATE TABLE decedent_monument
(
	case_id int NOT NULL PRIMARY KEY,
	monument_id int NOT NULL,
	INDEX
  (
 		monument_id
	)
);

CREATE TABLE decedent_veteran
(
	interment_case_id int NOT NULL,
  veteran_id int NOT NULL,
  user_account_id int NOT NULL,
  create_date date NOT NULL,
  create_time time NOT NULL,
  verification_remark varchar(80),
  CONSTRAINT pk_case_veteran PRIMARY KEY (interment_case_id,veteran_id),
  INDEX
  (
		interment_case_id,
  	veteran_id
  )
);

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

CREATE TABLE funeral_home
(
   id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
   user_account_id int NOT NULL,
   user_station_id varchar(8) NOT NULL,
   docs_reviewed tinyint(1) NOT NULL,
   contact_date date NOT NULL,
   contact_time time NOT NULL,
   case_status_code varchar(2) NOT NULL,
   decedent_firstname varchar(32) NOT NULL,
   decedent_middlename varchar(32) NULL,
   decedent_lastname varchar(32) NOT NULL,
   decedent_suffix varchar(32) NULL,
   decedent_ssn varchar(32) NULL,
   decedent_gender_code varchar(2) NOT NULL,
   decedent_birth_date date NULL,
   decedent_death_date date NOT NULL,
   decedent_rel_to_vet_code varchar(2) NOT NULL,
   INDEX
   (
   	user_account_id,
   	case_status_code,
   	decedent_lastname
   )
) ENGINE = MYISAM;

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

CREATE TABLE interment_case
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	user_account_id int NOT NULL,
  user_station_id varchar(8) NOT NULL,
  
  contact_date date NOT NULL,
  contact_time time NOT NULL,
  case_status_code varchar(2) NOT NULL,
  
  decedent_firstname varchar(32) NOT NULL,
  decedent_middlename varchar(32) NULL,
  decedent_lastname varchar(32) NOT NULL,
  decedent_suffix varchar(32) NULL,
  decedent_ssn varchar(32) NULL,
  decedent_gender_code varchar(2) NOT NULL,
  decedent_birth_date date NULL,
  decedent_death_date date NOT NULL,
  decedent_rel_to_vet_code varchar(2) NOT NULL,
  decedent_active_duty tinyint(1) NULL,
  
  decedent_capital_crime varchar(3) NOT NULL,
  decedent_person_interest varchar(3) NOT NULL,
  decedent_sexual_criminal varchar(3) NOT NULL,
  docs_reviewed tinyint(1) NOT NULL,
  
  
  funeral_home_id int NULL,
  funeral_home_firstname varchar(32) NULL,
  funeral_home_lastname varchar(32) NULL,
  funeral_home_phone varchar(24) NULL,
  funeral_home_fax varchar(24) NULL,
  funeral_home_email varchar(32) NULL,
  funeral_home_no_email tinyint(1) NOT NULL,
  funeral_home_address_line1 varchar(32) NULL,
  funeral_home_address_line2 varchar(32) NULL,
  funeral_home_address_city varchar(32) NULL,
  funeral_home_address_state varchar(2) NULL,
  funeral_home_address_zipcode varchar(10) NULL,
  funeral_home_address_country varchar(32) NULL,
  funeral_home_address_option varchar(20) NULL,
   
  nok_firstname varchar(32) NOT NULL,
  nok_middlename varchar(32) NULL,
  nok_lastname varchar(32) NOT NULL,
  nok_suffix varchar(32) NULL,
  nok_rel_to_dec_code varchar(2) NOT NULL,
  nok_ssn varchar(32) NULL,
  nok_phone varchar(24) NULL,
  nok_fax varchar(24) NULL,
  nok_email varchar(32) NULL,
  nok_no_email tinyint(1) NOT NULL,
  nok_address_line1 varchar(32) NULL,
  nok_address_line2 varchar(32) NULL,
  nok_address_city varchar(32) NULL,
  nok_address_state varchar(2) NULL,
  nok_address_zipcode varchar(10) NULL,
  nok_address_country varchar(32) NULL,
  nok_address_option varchar(20) NULL,
  
	cemetery_of_choice varchar(8) NOT NULL,
  burial_type varchar(2) NULL,
  remains_type varchar(2) NULL,
  casket_urn_size varchar(2) NULL,
  casket_urn_size_other varchar(32),
	liner_type varchar(2) NULL,

	military_honors varchar(2) NULL,
	religious_emblem varchar(2) NULL,
	home_record_in_service_area varchar(1) NULL,
	home_record_country varchar(32) NULL,
	home_record_option varchar (20) NULL,
	home_record_city varchar(32) NULL,
	home_record_state varchar(2) NULL,
	home_record_zipcode varchar(10) NULL,

  case_remarks text NULL,
  INDEX
  (
 	user_account_id,
  case_status_code,
  decedent_lastname,
  decedent_ssn
  )
) ENGINE = MYISAM;

CREATE TABLE monument
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,

	authorization_user_id int NOT NULL,
  authorization_date date NOT NULL,
 	duplicate_flag tinyint(1) NOT NULL,

  monument_status_code varchar(2) NOT NULL,
  monument_type_code varchar(2) NOT NULL,

  replacement_for_id int NULL,
  replacement_for_reason_code varchar(2) NULL,
	replacement_for_remarks text NULL,
  replaced_by_id int NULL,
  replacement_by_reason_code varchar(2) NULL,
	replacement_by_remarks text NULL,

  order_date date NULL,
  order_release_date date NULL,
  order_vendor_id int NULL,
  
  receive_date date NULL,
  set_date date NULL,

  monument_remarks text NULL,

	INDEX
  (
 		authorization_user_id,
	  authorization_date,
	  monument_status_code,
	  monument_type_code,
	  order_date,
	  order_vendor_id
  )
) ENGINE = MYISAM;

CREATE TABLE monument_type_code
(
	monument_type_code varchar(2) NOT NULL,
	monument_type_value varchar(32) NOT NULL,
  INDEX
  (
		monument_type_code
  )
) ENGINE = MYISAM;

CREATE TABLE operating_calendar
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	operating_year smallint unsigned NOT NULL,
	operating_code varchar(2) NOT NULL,
	operating_name varchar(32) NOT NULL
) ENGINE = MYISAM;

CREATE TABLE operating_day
(
	operating_calendar_id int NOT NULL,
	operating_day date NOT NULL
) ENGINE = MYISAM;

CREATE TABLE period_of_service
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	veteran_id int NOT NULL,
	branch_of_service_code varchar(2) NOT NULL,
	highest_rank varchar(2) NOT NULL,
	eod_date date NOT NULL,
	rad_date date NOT NULL,
	under_two_reason_code varchar(2) NULL,
	INDEX
  (
 		veteran_id
	)
);

CREATE TABLE resource
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	cemetery_id int NOT NULL,
  resource_name varchar(32) NOT NULL,
  resource_type_code varchar(2) NOT NULL,
  resource_status_code varchar(2) NOT NULL,
  resource_remarks text NULL,
  INDEX
  (
 	cemetery_id,
  resource_name,
  resource_type_code,
  resource_status_code
  )
) ENGINE = MYISAM;

CREATE TABLE user_account
(
   id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
   username varchar(20),
   password varchar(32),
   create_date date
);

CREATE TABLE user_profile
(
   id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
   user_account_id int NOT NULL,
   firstname varchar(32) NOT NULL,
   lastname varchar(32) NOT NULL,
   station_id varchar(8) NOT NULL,
   work_phone varchar(24) NULL,
   mobile_phone varchar(24) NULL,
   email_address varchar(32) NULL,
   user_role varchar(32) NOT NULL,
   primary_computer varchar(20) NULL,
   favorite_color varchar(20) NULL,
   INDEX
   (
   	user_account_id,
   	lastname
   )
);

CREATE TABLE veteran
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	user_account_id int NOT NULL,
  user_station_id varchar(8) NOT NULL,
  docs_reviewed varchar(12) NOT NULL,

  create_date date NOT NULL,
  create_time time NOT NULL,
  veteran_status_code varchar(2) NOT NULL,
 	duplicate_record varchar(12) NOT NULL,
  
  veteran_firstname varchar(32) NOT NULL,
  veteran_middlename varchar(32) NULL,
  veteran_lastname varchar(32) NOT NULL,
  veteran_suffix varchar(32) NULL,
	veteran_mvi_id varchar(32) NULL,
  veteran_ssn varchar(32) NULL,
  veteran_gender_code varchar(2) NOT NULL,
  veteran_race varchar(2) NULL,
  veteran_birth_date date NULL,
  veteran_death_date date NOT NULL,
	veteran_marital_status varchar(2) NULL,

  veteran_service_number varchar(32) NULL,
	veteran_military_status varchar(2) NULL,
	veteran_discharge_type_code varchar(2) NULL,
	veteran_verification_method_code varchar(2) NULL,
	veteran_capital_crime tinyint(1) NOT NULL,
	veteran_person_interest tinyint(1) NOT NULL,
	veteran_sexual_criminal tinyint(1) NOT NULL,

  veteran_remarks text NULL,
  INDEX
  (
 	user_account_id,
  veteran_lastname,
  veteran_ssn
  )
) ENGINE = MYISAM;

CREATE TABLE zipcode
(
	ZIPCode char(5),
	ZIPType char(1),
	CityName varchar(64),
	CityType char(1),
	CountyName varchar(64),
	CountyFIPS char(5),
	StateName varchar(64),
	StateAbbr char(2),
	StateFIPS char(2),
	MSACode char(4),
	AreaCode varchar(16),
	TimeZone varchar(16),
	UTC decimal(3,1),
	DST char(1),
	Latitude decimal(9,6),
	Longitude decimal(9,6)
);


USE magellan;


INSERT INTO calendar (calendar_year,leap_flag,start_day) 
VALUES 
('2008','1','2'),
('2009','0','4'),
('2010','0','5'),
('2011','0','6'),
('2012','1','0'),
('2013','0','2'),
('2014','0','3'),
('2015','0','4'),
('2016','1','5'),
('2017','0','0'),
('2018','0','1'),
('2019','0','2'),
('2020','1','3'),
('2021','0','5'),
('2022','0','6'),
('2023','0','0');

INSERT INTO case_status_code (case_status_code, case_status_value)
VALUES
('01', 'New'),
('02', 'Established'),
('03', 'Approved'),
('04', 'Preauthorization Review Done'),
('05', 'Pending Authorization'),
('06', 'Authorized'),
('07', 'Eligible'),
('08', 'Not Eligible'),
('09', 'Relationship Not Eligible'),
('10', 'Military Service Not Eligible'),
('11', 'Disapproved'),
('12', 'Postponed'),
('13', 'Suspended'),
('14', 'Reactivated'),
('15', 'Canceled'),
('16', 'Complete');

INSERT INTO case_transaction (interment_case_id, user_account_id, trans_type_code, trans_date, trans_time, case_status_code)
VALUES 
('1','1','01','2013-05-19','17:44:01','01'),
('1','1','02','2013-05-19','17:44:01','02');

INSERT INTO case_transaction_code (transaction_code, transaction_value)
VALUES
('01', 'New Case'),
('02', 'Edit Case'),
('03', 'Assign Veteran'),
('04', 'Un-Assign Veteran'),
('05', 'Schedule Activity'),
('06', 'Un-Schedule Activity'),
('07', 'Assign Gravesite'),
('08', 'Un-Assign Gravesite');

INSERT INTO cemetery (create_user_id, create_user_station, create_date, create_time, duplicate_record_flag, cemetery_status_code, operating_calendar_id, daily_start_time, daily_close_time, cemetery_name, cemetery_station_number, cemetery_type_code, cemetery_msn_id, cemetery_director_id, cemetery_phone, cemetery_fax, cemetery_mail_address_line1, cemetery_mail_address_line2, cemetery_mail_address_city, cemetery_mail_address_state, cemetery_mail_address_zipcode, cemetery_vendor_dest_id, cemetery_madss_indicator, cemetery_map_indicator, cemetery_kiosk_extract, cemetery_remarks)
VALUES
('1', '872', '2013-05-27', '06:42:00', '', '01', '1', '08:00:00', '16:30:00', 'Alexandria National Cemetery', '826', '01', '1', '1', '(703) 221- 2183', '(703) 221- 2185', '1450 Wilkes Street', '', 'Alexandria', 'VA', '22314', 'DEST-123', '1', '0', '0', 'New Record - Alexandria National Cemetery'),
('1', '872', '2013-06-18', '14:36:00', '', '01', '1', '08:00:00', '16:30:00', 'Biloxi National Cemetery', '832', '01', '1', '1', '(228) 388-6668', '(228) 523-5784', '400 Veterans Avenue', 'P.O. Box 4968', 'Biloxi', 'MS', '39535', 'DEST-4968', '1', '0', '0', 'New Record - Biloxi National Cemetery'),
('1', '872', '2013-06-18', '14:42:00', '', '01', '1', '08:00:00', '16:30:00', 'Calverton National Cemetery', '805', '01', '1', '1', '(631) 727-5410', '(631) 369-4397', '210 Princeton Boulevard', '', 'Calverton', 'NY', '11933', 'DEST-210', '1', '0', '0', 'New Record - Calverton National Cemetery'),
('1', '872', '2013-05-27', '07:00:00', '', '01', '1', '08:00:00', '16:30:00', 'Culpeper National Cemetery', '839', '01', '1', '1', '(540) 825-0027', '(540) 825-6684', '305 U.S. Avenue', '', 'Culpeper', 'VA', '22701', 'DEST-123', '1', '0', '0', 'New Record - Culpeper National Cemetery'),
('1', '872', '2013-05-27', '07:49:00', '', '01', '1', '08:00:00', '16:30:00', 'Florida National Cemetery', '911', '01', '1', '1', '(540) 825-0027', '(540) 825-6684', '6502 SW 102nd Avenue', '', 'Bushnell', 'FL', '33513', 'DEST-123', '1', '0', '0', 'New Record - Florida National Cemetery'),
('1', '872', '2013-05-27', '06:53:00', '', '01', '1', '08:00:00', '16:30:00', 'Fort Logan National Cemetery', '888', '01', '1', '1', '(303) 761-0117', '(303) 781-9378', '4400 W. Kenyon Avenue', '', 'Denver', 'CO', '80236', 'DEST-123', '1', '0', '0', 'New Record - Fort Logan National Cemetery'),
('1', '872', '2013-05-27', '06:56:00', '', '01', '1', '08:00:00', '16:30:00', 'Fort McPherson National Cemetery', '890', '01', '1', '1', '(308) 582-4433', ' (308) 582-4616', '12004 S Spur 56A', '', 'Maxwell', 'NE', '69151', 'DEST-123', '1', '0', '0', 'New Record - Fort McPherson National Cemetery'),
('1', '872', '2013-05-26', '16:18:00', '', '01', '1', '08:00:00', '16:30:00', 'Fort Snelling National Cemetery', '894', '01', '1', '1', '314-845-8320', '314-845-8355', '110 Main Street', '', 'Minneapolis', 'MN', '12345', 'DEST-789', '1', '0', '0', 'New Record - Fort Snelling National Cemetery'),
('1', '872', '2013-06-18', '14:47:00', '', '01', '1', '08:00:00', '16:30:00', 'Great Lakes National Cemetery', '923', '01', '1', '1', '248-328-0386', '248-328-0612', '4200 Belford Road', '', 'Holly', 'MI', '48442', 'DEST-4200', '1', '0', '0', 'New Record - Great Lakes National Cemetery'),
('1', '872', '2013-05-26', '14:27:00', '', '01', '1', '08:00:00', '16:30:00', 'Jacksonville National Cemetery', '928', '01', '1', '1', '314-845-8320', '314-845-8355', '110 Main Street', '', 'Jacksonville', 'FL', '12345', 'DEST-904', '1', '0', '0', 'New Record - Jacksonville National Cemetery'),
('1', '872', '2013-05-26', '05:57:00', '', '01', '1', '08:00:00', '16:30:00', 'Jefferson Barracks National Cemetery', '852', '01', '1', '1', '314-845-8320', '314-845-8355', '2900 Sheridan Road', '', 'St. Louis', 'MO', '63125', 'DEST-456', '1', '0', '0', 'New Record - Jefferson Barracks National Cemetery'),
('1', '872', '2013-06-18', '14:55:00', '', '01', '1', '08:00:00', '16:30:00', 'Little Rock National Cemetery', '858', '01', '1', '1', '501-324-6401', '501-324-7182', '2523 Confederate Boulevard', '', 'Little Rock', 'AR', '72206', 'DEST-2523', '1', '0', '0', 'New Record - Little Rock National Cemetery'),
('1', '872', '2013-06-18', '15:00:00', '', '01', '1', '08:00:00', '16:30:00', 'Marietta National Cemetery', '859', '01', '1', '1', '866-236-8159', '770-479-9311', '500 Washington Avenue', '', 'Marietta', 'GA', '30060', 'DEST-500', '1', '0', '0', 'New Record - Marietta National Cemetery'),
('1', '911', '2013-06-25', '09:05:00', '', '01', '1', '08:00:00', '16:30:00', 'National Cemetery Scheduling Office', '101', '01', '1', '1', '866-236-8159', '770-479-9311', '500 Washington Avenue', '', 'Marietta', 'GA', '30060', 'DEST-500', '1', '0', '0', 'New Record - National Cemetery Scheduling Office'),
('1', '872', '2013-05-25', '20:21:00', '', '01', '1', '08:00:00', '16:30:00', 'Quantico National Cemetery', '872', '01', '1', '1', '703-221-2183', '703-221-2185', '18424 Joplin Road (Route 619)', '', 'Triangle', 'VA', '22172', 'DEST-123', '1', '0', '0', 'New Record - Quantico National Cemetery'),
('1', '872', '2013-06-18', '15:03:00', '', '01', '1', '08:00:00', '16:30:00', 'Riverside National Cemetery', '901', '01', '1', '1', '951-653-8417', '951-653-5233', '22495 Van Buren Boulevard', '', 'Riverside', 'CA', '92518', 'DEST-22495', '1', '0', '0', 'New Record - Riverside National Cemetery'),
('1', '872', '2013-06-18', '15:05:00', '', '01', '1', '08:00:00', '16:30:00', 'Woodlawn National Cemetery', '824', '01', '1', '1', '607-732-5411', '607-732-1769', '1825 Davis Street', '', 'Elmira', 'NY', '14901', 'DEST-1825', '1', '0', '0', 'New Record - Woodlawn National Cemetery');


INSERT INTO decedent_gravesite (case_id, gravesite_id, container_type, grave_depth, burial_position, oversize_text, contract_activity)
VALUES
('1', '2', '02', '04', '02', 'Oversize Text, which are instructions to Cemetery Rep, go here.', '1');

INSERT INTO event (station_id, resource_id, case_id, edit_user_id, edit_date, edit_time, event_type_code, event_year, event_month, event_day, event_time, event_duration_minutes, event_remarks)
VALUES 
('852', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '10', '09:00:00', '60', 'interment'),
('852', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '14', '10:00:00', '60', 'interment'),
('852', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '05', '20', '14:00:00', '30', 'memorial service'),
('872', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '10', '09:00:00', '60', 'interment'),
('872', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '14', '10:00:00', '60', 'interment'),
('872', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '05', '20', '14:00:00', '30', 'memorial service'),
('852', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '10', '11:30:00', '60', 'interment'),
('872', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '12', '10:00:00', '60', 'interment'),
('852', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '05', '23', '14:00:00', '30', 'memorial service'),
('852', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '14', '13:00:00', '60', 'interment'),
('872', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '14', '10:00:00', '60', 'interment'),
('872', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '05', '08', '14:00:00', '30', 'memorial service'),
('852', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '08', '09:00:00', '60', 'interment'),
('852', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '08', '10:00:00', '60', 'interment'),
('852', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '23', '10:00:00', '60', 'interment'),
('872', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '05', '20', '14:00:00', '30', 'memorial service'),
('852', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '05', '31', '10:00:00', '60', 'shelter svc'),
('852', '1', '2', '6', '2013-05-10', '13:30:01', '01', '2013', '04', '01', '10:00:00', '60', 'interment'),
('852', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '04', '10', '14:00:00', '30', 'memorial service'),
('852', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '06', '15', '09:00:00', '60', 'interment'),
('872', '1', '1', '6', '2013-05-10', '13:30:01', '01', '2013', '06', '23', '09:00:00', '60', 'disinterment'),
('852', '1', '1', '6', '2013-05-15', '13:30:01', '01', '2013', '06', '25', '14:00:00', '30', 'memorial service');

INSERT INTO gravesite (create_user_id, create_user_station, create_date, create_time, duplicate_record_flag, gravesite_name, gravesite_type, gravesite_status, gravesite_remarks, cem_station_number, cem_grounds_name, cem_section_name, cem_row_name)
VALUES
('2', '872', '2013-06-08', '10:31:00', '', '1289', 'Full Site', '04', 'Gravesite Remarks', '826', 'Main', 'A', '0'),
('3', '872', '2013-06-08', '10:31:00', '', '71',   'Full Site', '04', 'Gravesite Remarks', '826', 'Main', 'A', '0'),
('2', '872', '2013-06-08', '10:31:00', '', '3434', 'Full Site', '04', 'Gravesite Remarks', '826', 'Main', 'B', '0'),
('2', '872', '2013-06-08', '10:31:00', '', '2521', 'Full Site', '04', 'Gravesite Remarks', '826', 'Main', 'B', '0'),
('1', '872', '2013-06-04', '08:30:00', '', '1',  'Full Site',   '01', 'Gravesite Remarks', '839', 'Main', 'A', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '2',  'Full Site',   '03', 'Gravesite Remarks', '839', 'Main', 'A', '1'),
('1', '872', '2013-06-04', '08:30:00', '', '3A', 'Full Site',   '04', 'Gravesite Remarks', '839', 'Main', 'A', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '3B', 'Full Site',   '02', 'Gravesite Remarks', '839', 'Main', 'A', '2'),
('1', '872', '2013-06-04', '08:30:00', '', '3C', 'Full Site',   '04', 'Gravesite Remarks', '839', 'Main', 'A', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '3D', 'Full Site',   '01', 'Gravesite Remarks', '839', 'Main', 'A', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '1',  'Columbarium', '02', 'Gravesite Remarks', '839', 'Main', 'B', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '2',  'Columbarium', '04', 'Gravesite Remarks', '839', 'Main', 'B', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '1',  'Columbarium', '01', 'Gravesite Remarks', '839', 'Main', 'B', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '2',  'Columbarium', '01', 'Gravesite Remarks', '839', 'Main', 'B', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '1',  'Half Site',   '05', 'Gravesite Remarks', '839', 'Main', 'C', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '2',  'Half Site',   '05', 'Gravesite Remarks', '839', 'Main', 'C', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '1',  'Full Site',   '05', 'Gravesite Remarks', '839', 'Main', 'C', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '2',  'Full Site',   '05', 'Gravesite Remarks', '839', 'Main', 'C', '2'),
('1', '872', '2013-06-04', '08:31:00', '', '1 LT', 'Full Site', '03', 'Gravesite Remarks', '839', 'Main', 'D', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '1 CT', 'Full Site', '04', 'Gravesite Remarks', '839', 'Main', 'D', '1'),
('1', '872', '2013-06-04', '08:31:00', '', '1 RT', 'Full Site', '01', 'Gravesite Remarks', '839', 'Main', 'D', '1'),
('2', '872', '2013-06-08', '10:31:00', '', '561',  'Full Site',    '04', 'Gravesite Remarks', '852', 'Main', '1A', '0'),
('3', '872', '2013-06-08', '10:31:00', '', '11',   'Full Site',    '04', 'Gravesite Remarks', '852', 'Main', '1B', '0'),
('2', '872', '2013-06-08', '10:31:00', '', '389',  'Full Site',    '01', 'Gravesite Remarks', '852', 'Main', '1R', '0'),
('2', '872', '2013-06-08', '10:31:00', '', '5884', 'Full Site',    '01', 'Gravesite Remarks', '852', 'Main', '1S', '0'),
('3', '872', '2013-06-08', '10:31:00', '', '561',  'Full Site',    '01', 'Gravesite Remarks', '852', 'Main', '1-I', '0'),
('3', '911', '2013-06-08', '10:31:00', '', '2120', 'Full Site',    '02', 'Gravesite Remarks', '852', 'Main', 'MM', '0'),
('3', '911', '2013-06-08', '10:31:00', '', '8127', 'Half Site',    '03', 'Gravesite Remarks', '852', 'Main', '8', '0'),
('3', '911', '2013-06-08', '10:31:00', '', '8127', 'Half Site',    '03', 'Gravesite Remarks', '852', 'Main', '82', '0'),
('3', '911', '2013-06-08', '10:31:00', '', '160',  'Half Site',    '01', 'Gravesite Remarks', '852', 'Main', 'Q', '0'),
('3', '911', '2013-06-08', '10:31:00', '', '260',  'Half Site',    '04', 'Gravesite Remarks', '852', 'Main', 'W', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'C001', 'Columbarium',  '03', 'Gravesite Remarks', '852', 'Main', 'C1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'C002', 'Columbarium',  '03', 'Gravesite Remarks', '852', 'Main', 'C1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'C003', 'Columbarium',  '01', 'Gravesite Remarks', '852', 'Main', 'C1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'C004', 'Columbarium',  '04', 'Gravesite Remarks', '852', 'Main', 'C1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'G001', 'Garden Niche', '03', 'Gravesite Remarks', '852', 'River Annex', 'G1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'G002', 'Garden Niche', '03', 'Gravesite Remarks', '852', 'River Annex', 'G1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'G003', 'Garden Niche', '01', 'Gravesite Remarks', '852', 'River Annex', 'G1', '0'),
('2', '839', '2013-06-08', '10:31:00', '', 'G004', 'Garden Niche', '04', 'Gravesite Remarks', '852', 'River Annex', 'G1', '0'),
('2', '872', '2013-06-08', '10:31:00', '', '001', 'Full Site',     '01', 'Gravesite Remarks', '852', 'River Annex', 'AA', '1'),
('3', '872', '2013-06-08', '10:31:00', '', '002', 'Full Site',     '01', 'Gravesite Remarks', '852', 'River Annex', 'AA', '1'),
('2', '872', '2013-06-08', '10:31:00', '', '003', 'Full Site',     '01', 'Gravesite Remarks', '852', 'River Annex', 'AA', '2'),
('2', '872', '2013-06-08', '10:31:00', '', '004', 'Full Site',     '01', 'Gravesite Remarks', '852', 'River Annex', 'AA', '2'),
('3', '872', '2013-06-08', '10:31:00', '', '005', 'Half Site',     '04', 'Gravesite Remarks', '852', 'River Annex', 'BB', '1'),
('3', '911', '2013-06-08', '10:31:00', '', '006', 'Half Site',     '03', 'Gravesite Remarks', '852', 'River Annex', 'BB', '1'),
('3', '911', '2013-06-08', '10:31:00', '', '007', 'Half Site',     '01', 'Gravesite Remarks', '852', 'River Annex', 'BB', '2'),
('3', '911', '2013-06-08', '10:31:00', '', '008', 'Half Site',     '01', 'Gravesite Remarks', '852', 'River Annex', 'BB', '2'),
('3', '911', '2013-06-08', '10:31:00', '', '009', 'TBD',           '05', 'Gravesite Remarks', '852', 'River Annex', 'CC', '1'),
('3', '911', '2013-06-08', '10:31:00', '', '010', 'TBD',           '05', 'Gravesite Remarks', '852', 'River Annex', 'CC', '1'),
('6', '911', '2013-06-08', '10:31:00', '', '561', 'Full Site', '04', 'Gravesite Remarks', '872', 'Main', '27', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '570', 'Half Site', '01', 'Gravesite Remarks', '872', 'Main', '27', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '571', 'Half Site', '01', 'Gravesite Remarks', '872', 'Main', '27', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '720', 'Full Site', '04', 'Gravesite Remarks', '872', 'Main', '28', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '721', 'Half Site', '01', 'Gravesite Remarks', '872', 'Main', '28', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '722', 'Half Site', '01', 'Gravesite Remarks', '872', 'Main', '28', '0'),
('2', '872', '2013-06-08', '10:31:00', '', '101', 'Full Site',   '01', 'Gravesite Remarks', '888', 'Fort Side', 'Blue', '1'),
('3', '872', '2013-06-08', '10:31:00', '', '102', 'Full Site',   '01', 'Gravesite Remarks', '888', 'Fort Side', 'Blue', '1'),
('2', '872', '2013-06-08', '10:31:00', '', '103', 'Half Site',   '01', 'Gravesite Remarks', '888', 'Fort Side', 'Blue', '1'),
('2', '872', '2013-06-08', '10:31:00', '', '201', 'Columbarium', '01', 'Gravesite Remarks', '888', 'Fort Side', 'Gray', '1'),
('3', '872', '2013-06-08', '10:31:00', '', '202', 'Columbarium', '04', 'Gravesite Remarks', '888', 'Fort Side', 'Gray', '2'),
('3', '911', '2013-06-08', '10:31:00', '', '203', 'Columbarium', '03', 'Gravesite Remarks', '888', 'Fort Side', 'Gray', '3'),
('6', '911', '2013-06-08', '10:31:00', '', '81',  'Full Site',    '04', 'Gravesite Remarks', '894', 'Main', '27', '1'),
('6', '911', '2013-06-08', '10:31:00', '', '82',  'Full Site',    '03', 'Gravesite Remarks', '894', 'Main', '27', '1'),
('6', '911', '2013-06-08', '10:31:00', '', '83',  'Full Site',    '01', 'Gravesite Remarks', '894', 'Main', '27', '1'),
('6', '911', '2013-06-08', '10:31:00', '', '84',  'Full Site',    '04', 'Gravesite Remarks', '894', 'Main', '27', '2'),
('6', '911', '2013-06-08', '10:31:00', '', '85',  'Full Site',    '03', 'Gravesite Remarks', '894', 'Main', '27', '2'),
('6', '911', '2013-06-08', '10:31:00', '', '21',  'Half Site',    '04', 'Gravesite Remarks', '894', 'Main', '28', '1'),
('6', '911', '2013-06-08', '10:31:00', '', '22',  'Half Site',    '01', 'Gravesite Remarks', '894', 'Main', '28', '1'),
('6', '911', '2013-06-08', '10:31:00', '', '31',  'Columbarium',  '01', 'Gravesite Remarks', '894', 'Main', '28', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '32',  'Columbarium',  '01', 'Gravesite Remarks', '894', 'Main', '28', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G01', 'Garden Niche', '04', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G02', 'Garden Niche', '03', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G03', 'Garden Niche', '01', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G04', 'Garden Niche', '04', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G05', 'Garden Niche', '01', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G06', 'Garden Niche', '01', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G07', 'Garden Niche', '01', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', 'G08', 'Garden Niche', '01', 'Gravesite Remarks', '894', 'Main', 'Garden', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '0',   'TBD',          '05', 'Gravesite Remarks', '894', 'Main', '29', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '0',   'TBD',          '05', 'Gravesite Remarks', '894', 'Main', '29', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '0',   'TBD',          '05', 'Gravesite Remarks', '894', 'Main', '29', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '0',   'TBD',          '05', 'Gravesite Remarks', '894', 'Main', '29', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '23', 'Columbarium', '04', 'Gravesite Remarks', '911', 'Main', '407', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '33', 'Columbarium', '01', 'Gravesite Remarks', '911', 'Main', '407', '0'),
('6', '911', '2013-06-08', '10:31:00', '', '23', 'Full Site',   '03', 'Gravesite Remarks', '911', 'Main', '3A', '9A'),
('6', '911', '2013-06-08', '10:31:00', '', '14', 'Full Site',   '01', 'Gravesite Remarks', '911', 'Main', '3A', '9B'),
('6', '911', '2013-06-08', '10:31:00', '', '22', 'Full Site',   '01', 'Gravesite Remarks', '911', 'Main', '3A', '9A'),
('6', '911', '2013-06-08', '10:31:00', '', '4',  'Full Site',   '01', 'Gravesite Remarks', '911', 'Main', '3A', '9B');

INSERT INTO interment_case (user_account_id, user_station_id, contact_date, contact_time, case_status_code, decedent_firstname, decedent_middlename, decedent_lastname, decedent_suffix, decedent_ssn, decedent_gender_code, decedent_birth_date, decedent_death_date, decedent_rel_to_vet_code, decedent_active_duty, decedent_capital_crime, decedent_person_interest, decedent_sexual_criminal, docs_reviewed, funeral_home_id, funeral_home_firstname, funeral_home_lastname, funeral_home_phone, funeral_home_fax, funeral_home_email, funeral_home_no_email, funeral_home_address_line1, funeral_home_address_line2, funeral_home_address_city, funeral_home_address_state, funeral_home_address_zipcode, funeral_home_address_country, funeral_home_address_option, nok_firstname, nok_middlename, nok_lastname, nok_suffix, nok_rel_to_dec_code, nok_ssn, nok_phone, nok_fax, nok_email, nok_no_email, nok_address_line1, nok_address_line2, nok_address_city, nok_address_state, nok_address_zipcode, nok_address_country, nok_address_option, cemetery_of_choice, burial_type, remains_type, casket_urn_size, casket_urn_size_other, liner_type, military_honors, religious_emblem, home_record_in_service_area, home_record_country, home_record_option, home_record_city, home_record_state, home_record_zipcode, case_remarks)
VALUES
('1', '872', '2013-05-09', '09:20:30', '02', 'Mary', 'W', 'Jones', '', '333-22-1111', '02', '1970-01-01', '2013-05-15', '05', '0', 'UNK', 'UNK', 'UNK', '1', '5', '', '', '',  '', 'funeral.home@aol.com', '0', '', '', '', '', '', '', 'us', 'Gladys', 'Macy', 'Knight', 'suffix', '04', '', '', '', '', '0', '', '', '', 'VA', '', '', 'us', '911', '00', '00', '0', 'urn size other', '01', '', '', '', '', 'us', '', 'VA', '', 'Auto loaded Interment Case #1'),
('1', '872', '2013-05-21', '10:30:30', '02', 'Peter', 'J', 'Martin', 'Jr', '444-44-4444', '01', '1935-04-21', '2013-05-20', '01', '0', 'UNK', 'UNK', 'UNK', '0', '7', 'Sharon', 'Patterson', '555-555-5555', '', 'funeral.home@aol.com', '0', '', '', '', '', '', '', 'us', 'Joseph', '', 'Martin', 'III', '03', '', '', '', '', '0', '', '', '', 'CO', '', '', 'us', '911', '01', '01', '04', 'large casket', '02', '03', '04', 'Y', '', 'us', '', 'AR', '22123', 'Auto loaded Interment Case #2'),
('2', '888', '2013-05-20', '15:44:42', '02', 'Henry', 'L', 'Clark', 'Sr', '555-55-1234', '01', '1938-06-29', '2013-05-19', '01', '0', 'UNK', 'UNK', 'UNK', '0', '', '', '',  '', '', '', '0', '', '', '', '', '', '', '', 'Heidi', 'L', 'Clark', '', '02', '', '', '', '', '0', '', '', '', '', '', '', '', '000', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Auto loaded Interment Case #3'),
('2', '888', '2013-05-20', '10:38:58', '02', 'Martha', 'Franklin', 'Washington', '', '123-11-0345', '02', '1932-01-01', '2013-05-15', '02', '', 'UNK', 'UNK', 'UNK', '0', '1', 'Stuart', 'Coney', '555-555-5555', '444-44-4444', 'funeral.home@yahoo.com', '0', 'FH Address Line 1', 'FH Address Line 2', 'City', 'MO', '33456', 'Country', '', 'James', 'P', 'Washington', 'Jr', '13', '', '', '', '', '0', 'NOK Addr Line 1', 'NOK Addr Line 2', 'City', 'FL', '33333', 'USA', '', '000', '', '01', '01', '', '03', '04', '01', '', '', '', 'City', 'FL', '33333', 'Auto loaded Interment Case #4'),
('3', '911', '2013-06-10', '10:38:58', '02', 'Mercy', 'Paul', 'Watson', 'III', '456-88-6263', '01', '1928-09-10', '2012-12-31', '01', '', 'UNK', 'UNK', 'UNK', '1', '5', 'FH Contact FN', 'FH Contact LN', '555-555-5555', '444-44-4444', 'funeral.home@gmail.com', '0', 'FH Address Line 1', 'FH Address Line 2', 'City', 'MN', '22222', 'Country', '', 'LeAnn', 'K', 'Baumgarten', '', '10', '', '', '', '', '0', 'NOK Addr Line 1', 'NOK Addr Line 2', 'City', 'MN', '22222', 'USA', '', '000', '', '01', '01', '', '03', '04', '01', '', '', '', 'City', 'MN', '22222', 'Auto loaded Interment Case #5'),
('3', '911', '2013-06-20', '14:27:30', '02', 'Kanye', 'Benjamin', 'Franklin', '', '878-84-9035', '01', '1987-04-15', '2013-06-15', '01', '', 'UNK', 'UNK', 'UNK', '0', '5', 'Funeral Home Fname', 'Funeral Home Lname', '555-555-5555', '444-44-4444', 'funeral.home@gmail.com', '0', 'FH Address Line 1', 'FH Address Line 2', 'City', 'FL', '33445', 'Country', '', 'Kimberly', 'K', 'West', '', '10', '', '', '', '', '0', 'NOK Addr Line 1', 'NOK Addr Line 2', 'City', 'FL', '33445', 'USA', '', '000', '', '01', '01', '', '03', '04', '01', '', '', '', 'City', 'FL', '33445', 'Auto loaded Interment Case #6');

INSERT INTO monument_type_code (monument_type_code, monument_type_value)
VALUES
('01', 'Headstone'),
('02', 'Marker'),
('03', 'Memorial Headstone'),
('04', 'Memorial Marker'),
('05', 'Medallion');

INSERT INTO operating_calendar (operating_year, operating_code, operating_name)
VALUES ('2013', '01', 'Monday - Friday');

INSERT INTO operating_day (operating_calendar_id, operating_day)
VALUES
('1', '2013-01-02'),
('1', '2013-01-03'),
('1', '2013-01-04'),
('1', '2013-01-07'),
('1', '2013-01-08'),
('1', '2013-01-09'),
('1', '2013-01-10'),
('1', '2013-01-11'),
('1', '2013-01-14'),
('1', '2013-01-15'),
('1', '2013-01-16'),
('1', '2013-01-17'),
('1', '2013-01-18'),
('1', '2013-01-21'),
('1', '2013-01-22'),
('1', '2013-01-23'),
('1', '2013-01-24'),
('1', '2013-01-25'),
('1', '2013-01-28'),
('1', '2013-01-29'),
('1', '2013-01-30'),
('1', '2013-01-31'),
('1', '2013-02-01'),
('1', '2013-02-04'),
('1', '2013-02-05'),
('1', '2013-02-06'),
('1', '2013-02-07'),
('1', '2013-02-08'),
('1', '2013-02-11'),
('1', '2013-02-12'),
('1', '2013-02-13'),
('1', '2013-02-14'),
('1', '2013-02-15'),
('1', '2013-02-18'),
('1', '2013-02-19'),
('1', '2013-02-20'),
('1', '2013-02-21'),
('1', '2013-02-22'),
('1', '2013-02-25'),
('1', '2013-02-26'),
('1', '2013-02-27'),
('1', '2013-02-28'),
('1', '2013-03-01'),
('1', '2013-03-04'),
('1', '2013-03-05'),
('1', '2013-03-06'),
('1', '2013-03-07'),
('1', '2013-03-08'),
('1', '2013-03-11'),
('1', '2013-03-12'),
('1', '2013-03-13'),
('1', '2013-03-14'),
('1', '2013-03-15'),
('1', '2013-03-18'),
('1', '2013-03-19'),
('1', '2013-03-20'),
('1', '2013-03-21'),
('1', '2013-03-22'),
('1', '2013-03-25'),
('1', '2013-03-26'),
('1', '2013-03-27'),
('1', '2013-03-28'),
('1', '2013-03-29'),
('1', '2013-04-01'),
('1', '2013-04-02'),
('1', '2013-04-03'),
('1', '2013-04-04'),
('1', '2013-04-05'),
('1', '2013-04-08'),
('1', '2013-04-09'),
('1', '2013-04-10'),
('1', '2013-04-11'),
('1', '2013-04-12'),
('1', '2013-04-15'),
('1', '2013-04-16'),
('1', '2013-04-17'),
('1', '2013-04-18'),
('1', '2013-04-19'),
('1', '2013-04-22'),
('1', '2013-04-23'),
('1', '2013-04-24'),
('1', '2013-04-25'),
('1', '2013-04-26'),
('1', '2013-04-29'),
('1', '2013-04-30'),
('1', '2013-05-01'),
('1', '2013-05-02'),
('1', '2013-05-03'),
('1', '2013-05-06'),
('1', '2013-05-07'),
('1', '2013-05-08'),
('1', '2013-05-09'),
('1', '2013-05-10'),
('1', '2013-05-13'),
('1', '2013-05-14'),
('1', '2013-05-15'),
('1', '2013-05-16'),
('1', '2013-05-17'),
('1', '2013-05-20'),
('1', '2013-05-21'),
('1', '2013-05-22'),
('1', '2013-05-23'),
('1', '2013-05-24'),
('1', '2013-05-27'),
('1', '2013-05-28'),
('1', '2013-05-29'),
('1', '2013-05-30'),
('1', '2013-05-31'),
('1', '2013-06-03'),
('1', '2013-06-04'),
('1', '2013-06-05'),
('1', '2013-06-06'),
('1', '2013-06-07'),
('1', '2013-06-10'),
('1', '2013-06-11'),
('1', '2013-06-12'),
('1', '2013-06-13'),
('1', '2013-06-17'),
('1', '2013-06-18'),
('1', '2013-06-19'),
('1', '2013-06-20'),
('1', '2013-06-21'),
('1', '2013-06-24'),
('1', '2013-06-25'),
('1', '2013-06-26'),
('1', '2013-06-27'),
('1', '2013-06-28'),
('1', '2013-07-01'),
('1', '2013-07-02'),
('1', '2013-07-03'),
('1', '2013-07-05'),
('1', '2013-07-08'),
('1', '2013-07-09'),
('1', '2013-07-10'),
('1', '2013-07-11'),
('1', '2013-07-12'),
('1', '2013-07-15'),
('1', '2013-07-16'),
('1', '2013-07-17'),
('1', '2013-07-18'),
('1', '2013-07-19'),
('1', '2013-07-22'),
('1', '2013-07-23'),
('1', '2013-07-24'),
('1', '2013-07-25'),
('1', '2013-07-26'),
('1', '2013-07-29'),
('1', '2013-07-30'),
('1', '2013-07-31'),
('1', '2013-08-01'),
('1', '2013-08-02'),
('1', '2013-08-05'),
('1', '2013-08-06'),
('1', '2013-08-07'),
('1', '2013-08-08'),
('1', '2013-08-09'),
('1', '2013-08-12'),
('1', '2013-08-13'),
('1', '2013-08-14'),
('1', '2013-08-15'),
('1', '2013-08-16'),
('1', '2013-08-19'),
('1', '2013-08-20'),
('1', '2013-08-21'),
('1', '2013-08-22'),
('1', '2013-08-23'),
('1', '2013-08-26'),
('1', '2013-08-27'),
('1', '2013-08-28'),
('1', '2013-08-29'),
('1', '2013-08-30'),
('1', '2013-09-02'),
('1', '2013-09-03'),
('1', '2013-09-04'),
('1', '2013-09-05'),
('1', '2013-09-06'),
('1', '2013-09-09'),
('1', '2013-09-10'),
('1', '2013-09-11'),
('1', '2013-09-12'),
('1', '2013-09-13'),
('1', '2013-09-16'),
('1', '2013-09-17'),
('1', '2013-09-18'),
('1', '2013-09-19'),
('1', '2013-09-20'),
('1', '2013-09-23'),
('1', '2013-09-24'),
('1', '2013-09-25'),
('1', '2013-09-26'),
('1', '2013-09-27'),
('1', '2013-09-30'),
('1', '2013-10-01'),
('1', '2013-10-02'),
('1', '2013-10-03'),
('1', '2013-10-04'),
('1', '2013-10-07'),
('1', '2013-10-08'),
('1', '2013-10-09'),
('1', '2013-10-10'),
('1', '2013-10-11'),
('1', '2013-10-14'),
('1', '2013-10-15'),
('1', '2013-10-16'),
('1', '2013-10-17'),
('1', '2013-10-18'),
('1', '2013-10-21'),
('1', '2013-10-22'),
('1', '2013-10-23'),
('1', '2013-10-24'),
('1', '2013-10-25'),
('1', '2013-10-28'),
('1', '2013-10-29'),
('1', '2013-10-30'),
('1', '2013-10-31'),
('1', '2013-11-01'),
('1', '2013-11-04'),
('1', '2013-11-05'),
('1', '2013-11-06'),
('1', '2013-11-07'),
('1', '2013-11-08'),
('1', '2013-11-11'),
('1', '2013-11-12'),
('1', '2013-11-13'),
('1', '2013-11-14'),
('1', '2013-11-15'),
('1', '2013-11-18'),
('1', '2013-11-19'),
('1', '2013-11-20'),
('1', '2013-11-21'),
('1', '2013-11-22'),
('1', '2013-11-25'),
('1', '2013-11-26'),
('1', '2013-11-27'),
('1', '2013-11-29'),
('1', '2013-12-02'),
('1', '2013-12-03'),
('1', '2013-12-04'),
('1', '2013-12-05'),
('1', '2013-12-06'),
('1', '2013-12-09'),
('1', '2013-12-10'),
('1', '2013-12-11'),
('1', '2013-12-12'),
('1', '2013-12-13'),
('1', '2013-12-16'),
('1', '2013-12-17'),
('1', '2013-12-18'),
('1', '2013-12-19'),
('1', '2013-12-20'),
('1', '2013-12-23'),
('1', '2013-12-24'),
('1', '2013-12-26'),
('1', '2013-12-27'),
('1', '2013-12-30'),
('1', '2013-12-31');


INSERT INTO period_of_service (veteran_id, branch_of_service_code, highest_rank, eod_date, rad_date, under_two_reason_code)
VALUES
('1', '01', '01', '1991-07-01', '2012-05-31', ''),
('2', '01', '01', '1985-01-01', '1990-02-01', ''),
('2', '02', '02', '1990-06-01', '2010-08-15', ''),
('3', '03', '03', '1941-01-01', '1953-02-15', ''),
('4', '04', '04', '2001-10-15', '2012-05-31', '');


INSERT INTO resource (cemetery_id, resource_name, resource_type_code, resource_status_code, resource_remarks)
VALUES 
('852', 'Shelter One', '01', '01', 'Shelter One @ Jeff Barracks NC'),
('852', 'Shelter Two', '01', '01', 'Shelter Two @ Jeff Barracks NC'),
('852', 'Shelter Three', '01', '01', 'Shelter Three @ Jeff Barracks NC'),
('852', 'Shelter Four', '01', '01', 'Shelter Four @ Jeff Barracks NC'),
('872', 'Shelter A', '01', '01', 'Shelter A @ Quantico NC'),
('872', 'Shelter B', '01', '01', 'Shelter B @ Quantico NC'),
('872', 'Shelter C', '01', '01', 'Shelter C @ Quantico NC'),
('826', 'Lodge', '01', '01', 'Lodge @ Alexandria, VA NC'),
('826', 'Rostrum Area', '01', '01', 'Rostrum Area @ Alexandria, VA NC'),
('832', 'Shelter One', '01', '01', 'Shelter One @ Biloxi NC'),
('832', 'Shelter Two', '01', '01', 'Shelter Two @ Biloxi NC'),
('832', 'Shelter Three', '01', '01', 'Shelter Three @ Biloxi NC'),
('839', 'Committal Area', '01', '01', 'Committal Area @ Culpeper NC'),
('839', 'Committal Shelter', '01', '01', 'Committal Shelter @ Culpeper NC'),
('911', 'Shelter A', '01', '01', 'Committal Shelter A @ Florida NC'),
('911', 'Shelter B', '01', '01', 'Committal Shelter B @ Florida NC'),
('911', 'Shelter C', '01', '01', 'Committal Shelter C @ Florida NC'),
('911', 'Shelter D', '01', '01', 'Committal Shelter D @ Florida NC'),
('911', 'Shelter E', '01', '01', 'Committal Shelter E @ Florida NC'),
('911', 'Shelter F', '01', '01', 'Committal Shelter F @ Florida NC'),
('911', 'Shelter G', '01', '01', 'Committal Shelter G @ Florida NC'),
('911', 'Shelter H', '01', '01', 'Committal Shelter H @ Florida NC'),
('888', 'Shelter A', '01', '01', 'Committal Shelter A @ Ft Logan NC'),
('888', 'Shelter B', '01', '01', 'Committal Shelter B @ Ft Logan NC'),
('888', 'Shelter C', '01', '01', 'Committal Shelter C @ Ft Logan NC'),
('890', 'Committal Shelter', '01', '01', 'Committal Shelter  @ Ft McPherson NC'),
('894', 'Shelter 1', '01', '01', 'Shelter 1 @ Ft Snelling NC'),
('894', 'Shelter 2', '01', '01', 'Shelter 2 @ Ft Snelling NC'),
('894', 'Shelter 3', '01', '01', 'Shelter 3 @ Ft Snelling NC'),
('894', 'Shelter 4', '01', '01', 'Shelter 4 @ Ft Snelling NC'),
('894', 'Shelter 5', '01', '01', 'Shelter 5 @ Ft Snelling NC'),
('894', 'Shelter 6', '01', '01', 'Shelter 6 @ Ft Snelling NC');


INSERT INTO user_account (username,password,create_date)
VALUES
('chuck.sylvester','myPassword','2013-05-01'),
('heather.chatwin','10speed!','2013-05-03'),
('test.user','testPW','2013-05-22'),
('sched.agent','schedPW','2013-06-20');


INSERT INTO user_profile (user_account_id, firstname, lastname, station_id, work_phone, mobile_phone, email_address, user_role, primary_computer, favorite_color)
VALUES
('1','Chuck','Sylvester','872','','','','System Administrator','MacBook Pro','White'),
('2','Heather','Chatwin','888','','','','System Administrator','MacBook Pro','White'),
('3','Test','User','911','','','','System Administrator','MacBook Pro','White'),
('4','Scheduling','Agent','101','','','','NCSO Scheduling Agent','MacBook Pro','White');


INSERT INTO veteran (user_account_id, user_station_id, docs_reviewed, create_date, create_time, veteran_status_code, duplicate_record, veteran_firstname, veteran_middlename, veteran_lastname, veteran_suffix, veteran_mvi_id, veteran_ssn, veteran_gender_code, veteran_race, veteran_birth_date, veteran_death_date, veteran_marital_status, veteran_service_number, veteran_military_status, veteran_discharge_type_code, veteran_verification_method_code, veteran_capital_crime, veteran_person_interest, veteran_sexual_criminal, veteran_remarks)
VALUES
('1', '888', '', '2013-05-20', '10:07:49', '01', '', 'Ralph', 'J', 'Potomac', '', 'NULL', '999-22-2222', '01', '03',  '1932-02-02', '0000-00-00', '02', '1111-111', '03', '00', '00', '0', '0', '0', 'Auto loaded Veteran #1'),
('2', '890', '1', '2013-05-21', '10:04:18', '01', '', 'Mary', 'Smith', 'Jones', '', 'NULL', '333-44-5555', '02', '05',  '1935-04-15', '2013-05-01', '02', '', '03', '01', '01', '0', '0', '0', 'Auto loaded Veteran #2'),
('3', '872', '', '2013-05-30', '08:42:10', '01', '', 'Arturo', 'Xavier', 'Esperamos', 'III', 'NULL', '444-55-6767', '01', '99', '1928-09-21', '2012-04-17', '03', '', '03', '01', '01', '0', '0', '0', 'Auto loaded Veteran #3'),
('1', '894', '1', '2013-06-10', '14:47:25', '01', '', 'Sally', 'J', 'McCool', '', 'NULL', '111-22-3333', '02', '04',  '1983-07-05', '0000-00-00', '01', '202-3034-96', '01', '', '02', '0', '0', '0', 'Auto loaded Veteran #4');

