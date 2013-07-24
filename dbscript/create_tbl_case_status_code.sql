USE magellan;

CREATE TABLE case_status_code
(
	case_status_code varchar(2) NOT NULL,
	case_status_value varchar(32) NOT NULL,
  INDEX
  (
		case_status_code
  )
) ENGINE = MYISAM;