USE magellan;

CREATE TABLE decedent_monument
(
	case_id int NOT NULL PRIMARY KEY,
	monument_id int NOT NULL,
	INDEX
  (
 		monument_id
	)
);