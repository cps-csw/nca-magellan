USE magellan;

CREATE TABLE operating_day
(
	operating_calendar_id int NOT NULL,
	operating_day date NOT NULL
) ENGINE = MYISAM;