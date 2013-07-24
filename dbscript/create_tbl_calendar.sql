USE magellan;

CREATE TABLE calendar
(
	calendar_year smallint unsigned NOT NULL,
	leap_flag tinyint(1) unsigned NOT NULL,
	start_day tinyint(1) unsigned NOT NULL,
	PRIMARY KEY (calendar_year)
) ENGINE = MYISAM;