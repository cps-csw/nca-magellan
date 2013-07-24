USE magellan;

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