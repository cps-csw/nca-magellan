USE magellan;

CREATE TABLE decedent_gravesite
(
	case_id int NOT NULL PRIMARY KEY,
	gravesite_id int NOT NULL,
	container_type varchar(2) NOT NULL,
	grave_depth varchar(02) NOT NULL,
	burial_position varchar(2) NOT NULL,
	oversize_text varchar(80) NOT NULL,
	contract_activity tinyint(1) NOT NULL,
	INDEX
  (
 		case_id
	)
);