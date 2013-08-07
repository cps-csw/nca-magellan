USE magellan;

INSERT INTO veteran (user_account_id, user_station_id, docs_reviewed, create_date, create_time, veteran_status_code, duplicate_record, veteran_firstname, veteran_middlename, veteran_lastname, veteran_suffix, veteran_mvi_id, veteran_ssn, veteran_gender_code, veteran_race, veteran_birth_date, veteran_death_date, veteran_marital_status, veteran_service_number, veteran_military_status, veteran_discharge_type_code, veteran_verification_method_code, veteran_capital_crime, veteran_person_interest, veteran_sexual_criminal, veteran_remarks)
VALUES
('1', '888', '', '2013-05-20', '10:07:49', '02', '', 'Ralph', 'J', 'Potomac', '', 'NULL', '999-22-2222', '01', '03',  '1932-02-02', '0000-00-00', '02', '1111-111', '03', '00', '00', '0', '0', '0', 'Auto loaded Veteran #1'),

('2', '890', '1', '2013-05-21', '10:04:18', '03', '', 'Mary', 'Smith', 'Jones', '', 'NULL', '333-44-5555', '02', '05',  '1935-04-15', '2013-05-01', '02', '', '03', '01', '01', '0', '0', '0', 'Auto loaded Veteran #2'),

('3', '872', '', '2013-05-30', '08:42:10', '03', '', 'Arturo', 'Xavier', 'Esperamos', 'III', 'NULL', '444-55-6767', '01', '99', '1928-09-21', '2012-04-17', '03', '', '03', '01', '01', '0', '0', '0', 'Auto loaded Veteran #3'),

('4', '101', '1', '2010-06-10', '14:47:25', '01', '', 'Ellis', 'David', 'Towson', '', 'NULL', '111-22-3333', '01', '04',  '1938-07-05', '2010-06-01', '01', '202-3034-96', '03', '01', '02', '0', '0', '0', 'Auto loaded Veteran #4'),

('5', '911', '1', '2010-06-10', '15:44:25', '01', '', 'Danielle', '', 'Johnson', '', 'NULL', '111-22-3333', '02', '04',  '1981-05-15', '2013-08-01', '01', '100-3030-96', '03', '01', '02', '0', '0', '0', 'Auto loaded Veteran #5');