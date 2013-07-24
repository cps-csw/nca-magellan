USE magellan;

CREATE TABLE cemetery_rule
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  cemetery_id int NOT NULL,
	operating_calendar_id int NOT NULL,
	burial_space_code varchar(2) NOT NULL,
	UNIQUE (cemetery_id)
) ENGINE = MYISAM;