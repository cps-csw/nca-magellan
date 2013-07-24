USE magellan;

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