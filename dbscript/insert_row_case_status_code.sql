USE magellan;

INSERT INTO case_status_code (case_status_code, case_status_value)
VALUES
('01', 'New'),
('02', 'Established'),
('03', 'Approved'),
('04', 'Preauthorization Review Done'),
('05', 'Pending Authorization'),
('06', 'Authorized'),
('07', 'Eligible'),
('08', 'Not Eligible'),
('09', 'Relationship Not Eligible'),
('10', 'Military Service Not Eligible'),
('11', 'Disapproved'),
('12', 'Postponed'),
('13', 'Suspended'),
('14', 'Reactivated'),
('15', 'Canceled'),
('16', 'Complete')
;