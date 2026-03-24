START TRANSACTION;
INSERT INTO member
(MemberID, ReferenceMemberID, MatrixID, MatrixRenewalDate, Password, Name,
Organization, Address, PrimaryEmail, RecoveryEmail, TextsDownloaded, Username)
VALUES
(NULL, NULL,'MX001','2025-01-01','pass1','Alice Smith','Uni A','Addr 1','alice@uni.edu','alice.rec@uni.edu',5,'alice');

INSERT INTO member VALUES (NULL, 1,'MX002','2025-02-01','pass2','Bob Jones','Uni B','Addr 2','bob@uni.edu','bob.rec@uni.edu',3,'bobby');
INSERT INTO member VALUES (NULL, 1,'MX003','2025-01-15','pass3','Charlie Kim','Org C','Addr 3','charlie@org.com','charlie.rec@org.com',8,'charlie');
INSERT INTO member VALUES (NULL, 1,'MX004','2025-03-05','pass4','Diana Stone','Uni D','Addr 4','diana@uni.edu','diana.rec@uni.edu',1,'diana');

INSERT INTO member VALUES (NULL, 2,'MX005','2025-04-10','pass5','Evan Hall','Org E','Addr 5','evan@org.com','evan.rec@org.com',12,'evan');
INSERT INTO member VALUES (NULL, 3,'MX006','2025-03-11','pass6','Fiona Grey','Uni F','Addr 6','fiona@uni.edu','fiona.rec@uni.edu',0,'fiona');
INSERT INTO member VALUES (NULL, 4,'MX007','2025-02-22','pass7','George Young','Corp G','Addr 7','george@corp.com','george.rec@corp.com',4,'george');
INSERT INTO member VALUES (NULL, 5,'MX008','2025-01-07','pass8','Helen West','Uni H','Addr 8','helen@uni.edu','helen.rec@uni.edu',7,'helen');

INSERT INTO member VALUES (NULL, 1,'MX009','2025-05-02','pass9','Ian Lowe','Org I','Addr 9','ian@org.com','ian.rec@org.com',9,'ian');
INSERT INTO member VALUES (NULL, 2,'MX010','2025-03-27','pass10','Julia Park','Uni J','Addr 10','julia@uni.edu','julia.rec@uni.edu',2,'julia');

INSERT INTO member VALUES (NULL, 3,'MX011','2025-02-12','pass11','Kevin Ray','Org K','Addr 11','kevin@org.com','kevin.rec@org.com',6,'kevin');
INSERT INTO member VALUES (NULL, 4,'MX012','2025-01-19','pass12','Laura Shaw','Uni L','Addr 12','laura@uni.edu','laura.rec@uni.edu',15,'laura');
INSERT INTO member VALUES (NULL, 5,'MX013','2025-04-01','pass13','Martin Cruz','Corp M','Addr 13','martin@corp.com','martin.rec@corp.com',1,'martin');
INSERT INTO member VALUES (NULL, 6,'MX014','2025-03-03','pass14','Nina Frost','Org N','Addr 14','nina@org.com','nina.rec@org.com',11,'nina');
INSERT INTO member VALUES (NULL, 7,'MX015','2025-02-14','pass15','Oscar Hill','Uni O','Addr 15','oscar@uni.edu','oscar.rec@uni.edu',0,'oscar');

INSERT INTO member VALUES (NULL, 8,'MX016','2025-05-17','pass16','Paula Zane','Org P','Addr 16','paula@org.com','paula.rec@org.com',3,'paula');
INSERT INTO member VALUES (NULL, 1,'MX017','2025-04-30','pass17','Quinn Dale','Corp Q','Addr 17','quinn@corp.com','quinn.rec@corp.com',18,'quinn');
INSERT INTO member VALUES (NULL, 2,'MX018','2025-02-26','pass18','Rita Moon','Uni R','Addr 18','rita@uni.edu','rita.rec@uni.edu',14,'rita');
INSERT INTO member VALUES (NULL, 3,'MX019','2025-01-08','pass19','Sam Tyson','Org S','Addr 19','sam@org.com','sam.rec@org.com',5,'sam');
INSERT INTO member VALUES (NULL, 4,'MX020','2025-05-05','pass20','Tina Star','Uni T','Addr 20','tina@uni.edu','tina.rec@uni.edu',9,'tina');

INSERT INTO member VALUES (NULL, 5,'MX021','2025-04-11','pass21','Uma Kent','Org U','Addr 21','uma@org.com','uma.rec@org.com',10,'uma');
INSERT INTO member VALUES (NULL, 6,'MX022','2025-02-01','pass22','Victor Lee','Corp V','Addr 22','victor@corp.com','victor.rec@corp.com',2,'victor');
INSERT INTO member VALUES (NULL, 7,'MX023','2025-03-09','pass23','Wanda Scott','Uni W','Addr 23','wanda@uni.edu','wanda.rec@uni.edu',1,'wanda');
INSERT INTO member VALUES (NULL, 8,'MX024','2025-01-29','pass24','Xavier Nash','Org X','Addr 24','xavier@org.com','xavier.rec@org.com',13,'xavier');
INSERT INTO member VALUES (NULL, 9,'MX025','2025-02-18','pass25','Yara Bloom','Corp Y','Addr 25','yara@corp.com','yara.rec@corp.com',4,'yara');

INSERT INTO member VALUES (NULL, 10,'MX026','2025-04-22','pass26','Zack Murray','Uni Z','Addr 26','zack@uni.edu','zack.rec@uni.edu',7,'zack');
INSERT INTO member VALUES (NULL, 11,'MX027','2025-03-11','pass27','Aaron Heath','Org A2','Addr 27','aaron@org.com','aaron.rec@org.com',3,'aaron');
INSERT INTO member VALUES (NULL, 12,'MX028','2025-01-03','pass28','Bella Storm','Corp B2','Addr 28','bella@corp.com','bella.rec@corp.com',8,'bella');
INSERT INTO member VALUES (NULL, 13,'MX029','2025-02-24','pass29','Cody Lane','Uni C2','Addr 29','cody@uni.edu','cody.rec@uni.edu',12,'cody');
INSERT INTO member VALUES (NULL, 14,'MX030','2025-04-08','pass30','Dana Hope','Org D2','Addr 30','dana@org.com','dana.rec@corp.com',6,'dana');
-- ----------------------------------------------------------
-- 2. CHARITY
-- ----------------------------------------------------------


INSERT INTO charity (CharityName)
VALUES ('Red Cross'), ('UNICEF'), ('World Health Fund');

-- --------------------------------------------------------
-- 3. AUTHOR (uses MemberID 1–30)
-- --------------------------------------------------------

INSERT INTO author (ORCID, MemberID, Name)
VALUES
(1,1,'Alice Smith'),
(2,2,'Bob Jones'),
(3,3,'Charlie Kim'),
(4,4,'Diana Stone'),
(5,5,'Evan Hall'),
(6,6,'Fiona Grey'),
(7,7,'George Young'),
(8,8,'Helen West'),
(9,9,'Ian Lowe'),
(10,10,'Julia Park'),
(11,11,'Kevin Ray'),
(12,12,'Laura Shaw'),
(13,13,'Martin Cruz'),
(14,14,'Nina Frost'),
(15,15,'Oscar Hill'),
(16,16,'Paula Zane'),
(17,17,'Quinn Dale'),
(18,18,'Rita Moon'),
(19,19,'Sam Tyson'),
(20,20,'Tina Star'),
(21,21,'Uma Kent'),
(22,22,'Victor Lee'),
(23,23,'Wanda Scott'),
(24,24,'Xavier Nash'),
(25,25,'Yara Bloom'),
(26,26,'Zack Murray'),
(27,27,'Aaron Heath'),
(28,28,'Bella Storm'),
(29,29,'Cody Lane'),
(30,30,'Dana Hope');

-- --------------------------------------------------------
-- 4. TEXT (40 rows)
-- --------------------------------------------------------

INSERT INTO text (ORCID, Title, Description, NbDownloads, ReviewStatus)
VALUES
(1,'Coastal Erosion Survey','Field study of shoreline changes.',12,1),
(2,'River Sediment Analysis','Laboratory report on riverbed samples.',8,1),
(3,'Urban Heat Island Study','Temperature patterns in city districts.',5,0),
(4,'Bridge Load Assessment','Structural behaviour under heavy traffic.',4,1),
(5,'Nutritional Habits of Students','Survey of diet in university students.',14,0),
(6,'Forest Biodiversity Report','Species count in a protected area.',6,1),
(7,'Ancient Trade Route Mapping','Historical routes across a continent.',3,1),
(8,'Medieval Manuscript Catalog','Description of preserved manuscripts.',2,0),
(9,'Public Transport Usage Study','Commuter behaviour and ticket data.',7,1),
(10,'Groundwater Quality Review','Chemical analysis of well samples.',9,1),
(11,'Cooperative Farming Practices','Case studies from rural regions.',5,1),
(12,'Civic Engagement Survey','Questionnaire on local participation.',1,0),
(13,'Economic Recovery Trends','Indicators after a regional crisis.',8,1),
(14,'Harbour Traffic Record','Statistics on ship movements.',10,1),
(15,'Soil Fertility Comparison','Field tests on agricultural plots.',4,0),
(16,'Coastal Fishing Practices','Interviews with local fishers.',5,1),
(17,'Volcanic Ash Distribution','Mapping fallout after an eruption.',3,1),
(18,'Wetland Conservation Plan','Management proposals and zoning.',2,0),
(19,'Tourism Impact Report','Effects of tourism on small towns.',6,1),
(20,'School Attendance Patterns','Absence records and reasons.',4,1),
(21,'Mountain Trail Survey','Condition and usage of hiking paths.',8,1),
(22,'Hospital Waiting Time Study','Observation of admission delays.',6,0),
(23,'Local Market Price Index','Monitoring staple food prices.',5,1),
(24,'Air Quality Monitoring Log','Daily readings from city sensors.',11,1),
(25,'Rural Migration Notes','Interviews with relocating families.',1,0),
(26,'Lakeshore Water Sampling','Nutrient levels in lake sites.',9,1),
(27,'Historic Building Survey','Condition reports for old houses.',3,0),
(28,'Road Safety Inspection','Crash records and signage checks.',7,1),
(29,'Library Usage Statistics','Borrowing frequency by section.',4,1),
(30,'Seismic Risk Overview','Summary of regional earthquake data.',2,0),
(30,'Harbour Dredging Report','Sediment removal and disposal notes.',6,1),
(22,'Crop Yield Records','Seasonal yields by plot.',5,0),
(18,'Floodplain Mapping','Zones with repeated flooding.',3,1),
(9,'Census Enumeration Notes','Field notes from population count.',4,1),
(4,'Industrial Waste Audit','Inspection of discharge logs.',8,1),
(7,'Cultural Festival Review','Descriptions of local traditions.',2,0),
(13,'Railway Timetable Study','Punctuality and delays by line.',6,1),
(15,'Hospital Ward Capacity Log','Bed usage across departments.',7,1),
(19,'Community Garden Register','Plots, participants, and harvests.',4,1),
(25,'Regional Weather Chronicle','Daily summaries from local stations.',1,0);

-- --------------------------------------------------------
-- 5. COMMITTEE
-- --------------------------------------------------------

INSERT INTO committee (CommitteeTitle, CommitteeDescription)
VALUES
('Ethics Committee','Handles ethics cases'),
('Review Committee','Evaluates submitted texts'),
('Science Board','Oversees scientific work'),
('Technology Board','Assesses technical material'),
('Publication Board','Manages final approval');

-- --------------------------------------------------------
-- 6. COMMITTEE MEMBER
-- --------------------------------------------------------

INSERT INTO committeemember (MemberID, CommitteeID)
VALUES
(1,1),(2,1),(3,1),(4,2),(5,2),
(6,3),(7,3),(8,3),(9,4),(10,4),
(11,5),(12,5),(13,1),(14,2),(15,3),
(16,4),(17,5),(18,1),(19,2),(20,3);

-- --------------------------------------------------------
-- 7. PLAGIARISM
-- --------------------------------------------------------

INSERT INTO plagiarism (TextID, CommitteeID, PlagiarismStatus)
VALUES
(1,1,'Under Review'),
(5,1,'Under Review'),
(8,1,'Cleared'),
(11,1,'Under Review'),
(14,1,'Cleared'),
(20,3,'Under Review'),
(21,3,'Cleared'),
(24,5,'Under Review'),
(28,4,'Cleared'),
(30,2,'Under Review');

-- --------------------------------------------------------
-- 8. APPEAL
-- --------------------------------------------------------

INSERT INTO appeal (PlagiarismID, CommitteeID, AppealStatus)
VALUES
(1,1,0),(2,1,1),(4,1,0),(6,3,1),(9,4,0);

-- --------------------------------------------------------
-- 9. DISCUSSION
-- --------------------------------------------------------

INSERT INTO discussion (TextID, CommitteeID, Description)
VALUES
(1,1,'Discussion on report quality'),
(2,2,'Review of structure and style'),
(3,3,'Consideration of methods used'),
(4,4,'Technical comments on measurements'),
(5,1,'Ethical issues in data collection'),
(6,2,'Feedback on literature section'),
(7,3,'Historical sources evaluation'),
(8,4,'Preservation technique debate'),
(9,5,'Readability for general audience'),
(10,1,'Clarification of sampling plan'),
(11,2,'Reviewer notes on clarity'),
(12,3,'Discussion of survey design'),
(13,4,'Economic indicators review'),
(14,5,'Harbour data interpretation'),
(15,1,'Fieldwork safety concerns'),
(16,2,'Interview approach discussion'),
(17,3,'Mapping accuracy questions'),
(18,4,'Conservation proposal feedback'),
(19,5,'Tourism impact interpretation'),
(20,1,'Attendance data reliability');

-- --------------------------------------------------------
-- 10. VOTE (60 rows)
-- --------------------------------------------------------

INSERT INTO vote (DiscussionID, MemberID, VoteDecision)
VALUES
(1,1,1),(1,2,0),(1,3,1),
(2,4,1),(2,5,1),(2,6,0),
(3,7,1),(3,8,1),(3,9,1),
(4,10,0),(4,11,1),(4,12,1),
(5,13,1),(5,14,0),(5,15,1),
(6,16,1),(6,17,1),(6,18,0),
(7,19,1),(7,20,0),(7,21,1),
(8,22,1),(8,23,1),(8,24,0),
(9,25,0),(9,26,1),(9,27,1),
(10,28,1),(10,29,0),(10,30,1),
(11,1,1),(11,3,0),(11,5,1),
(12,7,1),(12,8,1),(12,10,0),
(13,12,1),(13,14,1),(13,16,0),
(14,18,1),(14,19,0),(14,20,1),
(15,21,1),(15,22,1),(15,23,0),
(16,24,1),(16,25,0),(16,26,1),
(17,27,1),(17,28,1),(17,29,0),
(18,30,1),(18,1,0),(18,2,1),
(19,3,1),(19,4,0),(19,5,1);

-- --------------------------------------------------------
-- 11. REVIEW
-- --------------------------------------------------------

INSERT INTO review (TextID, MemberID)
VALUES
(1,4),(2,5),(3,6),(4,7),(5,8),
(6,9),(7,10),(8,11),(9,12),(10,13),
(11,14),(12,15),(13,16),(14,17),(15,18),
(16,19),(17,20),(18,21),(19,22),(20,23);

-- --------------------------------------------------------
-- 12. COMMENTS
-- --------------------------------------------------------

INSERT INTO comments (TextID, MemberID, DateTimePosted, Content)
VALUES
(1,2,NOW(),'Clear figures and tables.'),
(2,3,NOW(),'Some sections feel rushed.'),
(3,4,NOW(),'Interesting local comparison.'),
(4,5,NOW(),'Nice use of diagrams.'),
(5,6,NOW(),'Method section needs detail.'),
(6,7,NOW(),'Very readable report.'),
(7,8,NOW(),'Good historical context.'),
(8,9,NOW(),'Preservation issues well noted.'),
(9,10,NOW(),'Helpful charts for readers.'),
(10,11,NOW(),'Sampling plan is convincing.'),
(11,12,NOW(),'Would like more examples.'),
(12,13,NOW(),'Survey questions are clear.'),
(13,14,NOW(),'Strong interpretation of trends.'),
(14,15,NOW(),'Port statistics well presented.'),
(15,16,NOW(),'Soil tests could be expanded.'),
(16,17,NOW(),'Interviews are nicely summarized.'),
(17,18,NOW(),'Maps are very helpful.'),
(18,19,NOW(),'Good overview of conservation.'),
(19,20,NOW(),'Tourism section is balanced.'),
(20,21,NOW(),'School data clearly arranged.'),
(21,22,NOW(),'Trail descriptions are useful.'),
(22,23,NOW(),'Waiting time charts are clear.'),
(23,24,NOW(),'Market prices well tracked.'),
(24,25,NOW(),'Air readings easy to follow.'),
(25,26,NOW(),'Migration stories are engaging.'),
(26,27,NOW(),'Water sampling methods explained.'),
(27,28,NOW(),'Historic photos add value.'),
(28,29,NOW(),'Safety notes are practical.'),
(29,30,NOW(),'Library usage nicely broken down.'),
(30,1,NOW(),'Good summary of seismic data.');

-- --------------------------------------------------------
-- 13. DONATION
-- --------------------------------------------------------

INSERT INTO donation
(MemberID, TextID, DonationDate, TotalAmount, CharityPercentage, CharityID, CFPPercentage, AuthorPercentage)
VALUES
(1,1,NOW(),25.00,10,1,45,45),
(2,2,NOW(),50.00,15,2,35,50),
(3,3,NOW(),40.00,20,3,30,50),
(4,4,NOW(),10.00,5,1,45,50),
(5,5,NOW(),60.00,10,2,40,50),
(6,6,NOW(),12.00,5,3,45,50),
(7,7,NOW(),14.00,10,1,40,50),
(8,8,NOW(),33.00,20,2,30,50),
(9,9,NOW(),28.00,5,3,45,50),
(10,10,NOW(),18.00,10,1,40,50),
(11,11,NOW(),22.00,15,2,35,50),
(12,12,NOW(),17.00,20,3,30,50),
(13,13,NOW(),45.00,10,1,40,50),
(14,14,NOW(),55.00,5,2,45,50),
(15,15,NOW(),20.00,10,3,40,50),
(16,16,NOW(),34.00,15,1,35,50),
(17,17,NOW(),12.00,20,2,30,50),
(18,18,NOW(),19.00,10,3,40,50),
(19,19,NOW(),21.00,5,1,45,50),
(20,20,NOW(),23.00,10,2,40,50),
(21,21,NOW(),49.00,20,3,30,50),
(22,22,NOW(),27.00,15,1,35,50),
(23,23,NOW(),13.00,5,2,45,50),
(24,24,NOW(),66.00,10,3,40,50),
(25,25,NOW(),44.00,20,1,30,50);

-- --------------------------------------------------------
-- 14. DOWNLOADS (100 rows)
-- --------------------------------------------------------

INSERT INTO downloads (MemberID, TextID, DateDownloaded)
VALUES
(1,1,NOW()),(2,2,NOW()),(3,3,NOW()),(4,4,NOW()),(5,5,NOW()),
(6,6,NOW()),(7,7,NOW()),(8,8,NOW()),(9,9,NOW()),(10,10,NOW()),
(11,11,NOW()),(12,12,NOW()),(13,13,NOW()),(14,14,NOW()),(15,15,NOW()),
(16,16,NOW()),(17,17,NOW()),(18,18,NOW()),(19,19,NOW()),(20,20,NOW()),
(21,21,NOW()),(22,22,NOW()),(23,23,NOW()),(24,24,NOW()),(25,25,NOW()),
(26,26,NOW()),(27,27,NOW()),(28,28,NOW()),(29,29,NOW()),(30,30,NOW()),
(1,5,NOW()),(2,7,NOW()),(3,9,NOW()),(4,11,NOW()),(5,14,NOW()),
(6,16,NOW()),(7,18,NOW()),(8,20,NOW()),(9,22,NOW()),(10,24,NOW()),
(11,26,NOW()),(12,28,NOW()),(13,30,NOW()),(14,32,NOW()),(15,34,NOW()),
(16,36,NOW()),(17,38,NOW()),(18,40,NOW()),(19,33,NOW()),(20,31,NOW()),
(21,29,NOW()),(22,27,NOW()),(23,25,NOW()),(24,23,NOW()),(25,21,NOW()),
(26,19,NOW()),(27,17,NOW()),(28,15,NOW()),(29,13,NOW()),(30,11,NOW()),
(1,8,NOW()),(2,12,NOW()),(3,16,NOW()),(4,20,NOW()),(5,24,NOW()),
(6,28,NOW()),(7,32,NOW()),(8,36,NOW()),(9,40,NOW()),(10,39,NOW()),
(11,37,NOW()),(12,35,NOW()),(13,33,NOW()),(14,31,NOW()),(15,29,NOW()),
(16,27,NOW()),(17,25,NOW()),(18,23,NOW()),(19,21,NOW()),(20,19,NOW()),
(21,17,NOW()),(22,15,NOW()),(23,13,NOW()),(24,11,NOW()),(25,9,NOW()),
(26,7,NOW()),(27,5,NOW()),(28,3,NOW()),(29,2,NOW()),(30,1,NOW());

-- --------------------------------------------------------
-- 15. MODERATORS
-- --------------------------------------------------------

INSERT INTO moderators (MemberID)
VALUES (1),(4),(7),(10),(13);

-- --------------------------------------------------------
-- 16. STATISTICS
-- --------------------------------------------------------

INSERT INTO statistics
(Growth, Access, AccessByCountries, AccessByAuthors, MostDownloadedAuthors, MostDownloadedTitles)
VALUES
('Growth Data','Access Data','Country Stats','Author Stats','Top Authors','Coastal Erosion Survey');

COMMIT;
