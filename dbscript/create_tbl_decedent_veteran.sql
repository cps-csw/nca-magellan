USE magellan;

CREATE TABLE decedent_veteran
(
	interment_case_id int NOT NULL,
  veteran_id int NOT NULL,
  user_account_id int NOT NULL,
  create_date date NOT NULL,
  create_time time NOT NULL,
  verification_remark varchar(80),
  CONSTRAINT pk_case_veteran PRIMARY KEY (interment_case_id,veteran_id),
  INDEX
  (
		interment_case_id,
  	veteran_id
  )
);