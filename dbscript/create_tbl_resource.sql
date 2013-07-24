USE magellan;

CREATE TABLE resource
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
	cemetery_id int NOT NULL,
  resource_name varchar(32) NOT NULL,
  resource_type_code varchar(2) NOT NULL,
  resource_status_code varchar(2) NOT NULL,
  resource_remarks text NULL,
  INDEX
  (
 	cemetery_id,
  resource_name,
  resource_type_code,
  resource_status_code
  )
) ENGINE = MYISAM;