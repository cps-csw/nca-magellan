USE magellan;

CREATE TABLE operating_calendar
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	operating_year smallint unsigned NOT NULL,
	operating_code varchar(2) NOT NULL,
	operating_name varchar(32) NOT NULL
) ENGINE = MYISAM;