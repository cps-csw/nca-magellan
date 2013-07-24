USE magellan;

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