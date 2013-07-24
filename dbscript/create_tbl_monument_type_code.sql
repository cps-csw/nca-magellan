USE magellan;

CREATE TABLE monument_type_code
(
	monument_type_code varchar(2) NOT NULL,
	monument_type_value varchar(32) NOT NULL,
  INDEX
  (
		monument_type_code
  )
) ENGINE = MYISAM;