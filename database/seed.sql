
INSERT INTO schools(name,location,contact_email) VALUES
('Huye Secondary School','Huye','huye@example.com'),
('Horizon School','Kigali','horizon@example.com');

INSERT INTO events(school_id,title,event_date,venue) VALUES
(1,'Annual Sports Day','2027-03-15','School Playground'),
(1,'Inter-Class Athletics','2027-04-10','Huye Stadium'),
(2,'School Athletics Competition','2027-05-20','School Sports Ground');

INSERT INTO registrations(event_id,student_name,class_name,race_category,status) VALUES
(1,'Jean Pierre','S5 MPC','100 Metres','pending'),
(1,'Alice Marie','S4 MCE','200 Metres','approved'),
(2,'Eric Daniel','S6 MPC','400 Metres','pending');
