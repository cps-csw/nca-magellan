CREATE TABLE `document` (
  `filename` varchar(255) NOT NULL,
  `caseid` int(11),      -- Rows should define either caseid or
  `veteranid` int(11),   -- veteran idea but not both.
  `title` varchar(255) NOT NULL DEFAULT 'New Document',
  `date_added` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8;

INSERT INTO document (caseid, filename, title, date_added) VALUES (1, "NCA_Facts.pdf", "NCA Facts", "2013-05-10 14:00:00");
INSERT INTO document (caseid, filename, title, date_added) VALUES (1, "VA40-0247.pdf", "PMC Request Form", "2013-05-10 14:00:00");
INSERT INTO document (caseid, filename, title, date_added) VALUES (1, "ncalogo-225-225.jpg", "NCA Logo", "2013-05-14 15:30:00");
