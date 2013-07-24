USE magellan;

CREATE TABLE monument
(
	id int NOT NULL AUTO_INCREMENT PRIMARY KEY,

	authorization_user_id int NOT NULL,
  authorization_date date NOT NULL,
 	duplicate_flag tinyint(1) NOT NULL,

  monument_status_code varchar(2) NOT NULL,
  monument_type_code varchar(2) NOT NULL,

  replacement_for_id int NULL,
  replacement_for_reason_code varchar(2) NULL,
	replacement_for_remarks text NULL,
  replaced_by_id int NULL,
  replacement_by_reason_code varchar(2) NULL,
	replacement_by_remarks text NULL,

  order_date date NULL,
  order_release_date date NULL,
  order_vendor_id int NULL,
  
  receive_date date NULL,
  set_date date NULL,

  monument_remarks text NULL,

	INDEX
  (
 		authorization_user_id,
	  authorization_date,
	  monument_status_code,
	  monument_type_code,
	  order_date,
	  order_vendor_id
  )
) ENGINE = MYISAM;