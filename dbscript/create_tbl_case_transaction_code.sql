USE magellan;

CREATE TABLE case_transaction_code
(
	transaction_code varchar(2) NOT NULL,
	transaction_value varchar(32) NOT NULL,
  INDEX
  (
		transaction_code
  )
) ENGINE = MYISAM;