USE magellan;

CREATE TABLE period_of_service
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	veteran_id int NOT NULL,
	branch_of_service_code varchar(2) NOT NULL,
	highest_rank varchar(2) NOT NULL,
	eod_date date NOT NULL,
	rad_date date NOT NULL,
	under_two_reason_code varchar(2) NULL,
	INDEX
  (
 		veteran_id
	)
);