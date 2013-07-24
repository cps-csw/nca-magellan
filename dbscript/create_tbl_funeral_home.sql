USE magellan;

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