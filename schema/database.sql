/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.13-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: papa
-- ------------------------------------------------------
-- Server version	10.11.13-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `Additional_Treatment_Goals`
--

DROP TABLE IF EXISTS `Additional_Treatment_Goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Additional_Treatment_Goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL,
  `Additional_Treatment_Goals` mediumtext DEFAULT NULL,
  `completed` datetime DEFAULT NULL,
  `Modified_By` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Admission_Acc`
--

DROP TABLE IF EXISTS `Admission_Acc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Admission_Acc` (
  `Res_ID` int(11) NOT NULL,
  `Tuck_No` int(11) DEFAULT NULL,
  `Debit` decimal(10,2) DEFAULT 0.00,
  `Debit_Desc` varchar(100) DEFAULT NULL,
  `Credit` decimal(16,2) DEFAULT 0.00,
  `Credit_Desc` varchar(100) DEFAULT NULL,
  `Entry_Date` timestamp NULL DEFAULT NULL,
  `Med_No` int(11) DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Admission_Checklist`
--

DROP TABLE IF EXISTS `Admission_Checklist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Admission_Checklist` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Enq_ID` int(11) NOT NULL,
  `A_Date` date DEFAULT NULL,
  `Accompanied_By` varchar(250) DEFAULT NULL,
  `Contact_No` varchar(150) DEFAULT NULL,
  `Intake_Screen` varchar(10) DEFAULT NULL,
  `Admission_Docs` varchar(10) DEFAULT NULL,
  `ID_Copied` varchar(10) DEFAULT NULL,
  `Med_Aid_Copied` varchar(10) DEFAULT NULL,
  `Rights_Explained` varchar(10) DEFAULT NULL,
  `Treatment_Discussed` varchar(10) DEFAULT NULL,
  `Contact_Discussed` varchar(10) DEFAULT NULL,
  `Consent_Form` varchar(10) DEFAULT NULL,
  `MDT_Result` varchar(10) DEFAULT NULL,
  `Bag_Search` varchar(10) DEFAULT NULL,
  `Safekeeping` varchar(10) DEFAULT NULL,
  `Handover` varchar(10) DEFAULT NULL,
  `Doctor_Appointment` varchar(10) DEFAULT NULL,
  `Signature_Name` varchar(150) DEFAULT NULL,
  `Signature_Staff` varchar(150) DEFAULT NULL,
  `Signature_Date` date DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=417 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Application`
--

DROP TABLE IF EXISTS `Application`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Application` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Enq_ID` int(11) DEFAULT NULL,
  `Signature_Res` varchar(250) DEFAULT NULL,
  `Signature_Res_Date` date DEFAULT NULL,
  `Signature_Witness` varchar(250) DEFAULT NULL,
  `Signature_Witness_Date` varchar(250) DEFAULT NULL,
  `Signature_Witness_Place` varchar(250) DEFAULT NULL,
  `Signature_Witness_2` varchar(250) DEFAULT NULL,
  `Signature_Witness_Date_2` date DEFAULT NULL,
  `Signature_Sponsor` varchar(250) DEFAULT NULL,
  `Signature_Sponsor_Date` varchar(250) DEFAULT NULL,
  `Signature_Sponsor_Place` varchar(250) DEFAULT NULL,
  `Created` varchar(250) DEFAULT NULL,
  `Signature_Clr` varchar(250) DEFAULT NULL,
  `Signature_Clr_Date` varchar(250) DEFAULT NULL,
  `Signature_Clr_Place` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Bans`
--

DROP TABLE IF EXISTS `Bans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Bans` (
  `Res_ID` int(11) NOT NULL,
  `Res_Name` varchar(100) DEFAULT NULL,
  `Com_Ban` tinyint(1) DEFAULT 0,
  `Prog_Hold` tinyint(1) DEFAULT 0,
  `Phone_Priv` tinyint(1) DEFAULT 1,
  `L_W_Ban` tinyint(1) DEFAULT 0,
  `TV_Ban` tinyint(1) DEFAULT 0,
  `Sport_Ban` tinyint(1) DEFAULT 0,
  `Smoke_Ban` tinyint(1) DEFAULT 0,
  `Ban_Date` date DEFAULT NULL,
  `Warrior` tinyint(1) DEFAULT 0,
  `SR` tinyint(1) DEFAULT 0,
  `2IC` tinyint(1) DEFAULT 0,
  `Com_Ban_Desc` varchar(100) DEFAULT NULL,
  `Prog_Hold_Desc` varchar(100) DEFAULT NULL,
  `Phone_Priv_Desc` varchar(100) DEFAULT NULL,
  `L_W_Ban_Desc` varchar(100) DEFAULT NULL,
  `TV_Ban_Desc` varchar(100) DEFAULT NULL,
  `Sport_Ban_Desc` varchar(100) DEFAULT NULL,
  `Smoke_Ban_Desc` varchar(100) DEFAULT NULL,
  `Com_Ban_Date` date DEFAULT NULL,
  `Prog_Hold_Date` date DEFAULT NULL,
  `Phone_Priv_Date` date DEFAULT NULL,
  `L_W_Ban_Date` date DEFAULT NULL,
  `TV_Ban_Date` date DEFAULT NULL,
  `Sport_Ban_Date` date DEFAULT NULL,
  `Smoke_Ban_Date` date DEFAULT NULL,
  `Rec_Comp` tinyint(1) DEFAULT 0,
  `Hse_Cptn` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`Res_ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Case_Management_Select`
--

DROP TABLE IF EXISTS `Case_Management_Select`;
/*!50001 DROP VIEW IF EXISTS `Case_Management_Select`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Case_Management_Select` AS SELECT
 1 AS `Res_ID`,
  1 AS `A_Date`,
  1 AS `D_Date`,
  1 AS `Complete_Date`,
  1 AS `FirstName`,
  1 AS `LastName`,
  1 AS `Case_Filed`,
  1 AS `Enq_ID`,
  1 AS `Clr_ID`,
  1 AS `sw_ID`,
  1 AS `sw` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `Case_Management_Select_isnullddate`
--

DROP TABLE IF EXISTS `Case_Management_Select_isnullddate`;
/*!50001 DROP VIEW IF EXISTS `Case_Management_Select_isnullddate`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Case_Management_Select_isnullddate` AS SELECT
 1 AS `Res_ID`,
  1 AS `A_Date`,
  1 AS `D_Date`,
  1 AS `FirstName`,
  1 AS `LastName`,
  1 AS `Case_Filed`,
  1 AS `Enq_ID`,
  1 AS `Clr_ID`,
  1 AS `sw_ID`,
  1 AS `sw` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Child`
--

DROP TABLE IF EXISTS `Child`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Child` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Child_Gender` varchar(8) DEFAULT NULL,
  `Child_Age` varchar(8) DEFAULT NULL,
  `Child_Name` varchar(254) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_UNIQUE` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Clr_History`
--

DROP TABLE IF EXISTS `Clr_History`;
/*!50001 DROP VIEW IF EXISTS `Clr_History`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Clr_History` AS SELECT
 1 AS `Res_ID`,
  1 AS `Date`,
  1 AS `Resident`,
  1 AS `Location`,
  1 AS `Clr` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Clr_Intake_Assess`
--

DROP TABLE IF EXISTS `Clr_Intake_Assess`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Clr_Intake_Assess` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Medical_ID` int(11) NOT NULL,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `Assess_Date` date DEFAULT NULL,
  `Job_History` varchar(254) DEFAULT NULL,
  `Job_Enjoy` varchar(45) DEFAULT NULL,
  `Education` mediumtext DEFAULT NULL,
  `Military_History` mediumtext DEFAULT NULL,
  `Special_Training` mediumtext DEFAULT NULL,
  `Hobbies` mediumtext DEFAULT NULL,
  `Talents` mediumtext DEFAULT NULL,
  `Previous_Treatment` mediumtext DEFAULT NULL,
  `Support_Group` varchar(8) DEFAULT NULL,
  `Twelve_Step` varchar(8) DEFAULT NULL,
  `Stop_Query` varchar(8) DEFAULT NULL,
  `Habit_Criticism` varchar(8) DEFAULT NULL,
  `Guilt` varchar(8) DEFAULT NULL,
  `Morning_Use` varchar(8) DEFAULT NULL,
  `Arrest_History` varchar(8) DEFAULT NULL,
  `Dts` varchar(8) DEFAULT NULL,
  `Blackouts` varchar(8) DEFAULT NULL,
  `Injected_Drugs` varchar(8) DEFAULT NULL,
  `Hospital_Prior` varchar(8) DEFAULT NULL,
  `Psychiatrist_Prior` varchar(8) DEFAULT NULL,
  `Psych_Previous` varchar(8) DEFAULT NULL,
  `Psychiatric_Medication` varchar(8) DEFAULT NULL,
  `Psychiatric_Medication_Abuse` varchar(8) DEFAULT NULL,
  `Birthplace` varchar(254) DEFAULT NULL,
  `Father_Status` varchar(8) DEFAULT NULL,
  `Father_Age` varchar(8) DEFAULT NULL,
  `Father_Cause` mediumtext DEFAULT NULL,
  `Father_Yourage` varchar(45) DEFAULT NULL,
  `Mother_Status` varchar(8) DEFAULT NULL,
  `Mother_Age` varchar(8) DEFAULT NULL,
  `Mother_Cause` mediumtext DEFAULT NULL,
  `Mother_Yourage` varchar(8) DEFAULT NULL,
  `Parents_Together` varchar(8) DEFAULT NULL,
  `Parents_Divorced` varchar(8) DEFAULT NULL,
  `Divorce_Yourage` varchar(8) DEFAULT NULL,
  `Parents_Remarried` varchar(8) DEFAULT NULL,
  `Remarried_Yourage` varchar(8) DEFAULT NULL,
  `Parents_Closest` varchar(8) DEFAULT NULL,
  `Marriages_Count` varchar(8) DEFAULT NULL,
  `Spouse` varchar(254) DEFAULT NULL,
  `Partner` varchar(8) DEFAULT NULL,
  `Partner_Duration` varchar(254) DEFAULT NULL,
  `Partner_Name` varchar(254) DEFAULT NULL,
  `Family_Addiction` varchar(8) DEFAULT NULL,
  `Family_History` mediumtext DEFAULT NULL,
  `Family_Treatment` mediumtext DEFAULT NULL,
  `Violence_Home` varchar(8) DEFAULT NULL,
  `Violence_Relationship` varchar(8) DEFAULT NULL,
  `Abuse_Sexual` varchar(8) DEFAULT NULL,
  `Violence_Crime` varchar(8) DEFAULT NULL,
  `Near_Death` varchar(8) DEFAULT NULL,
  `Accident_Vehicle` varchar(8) DEFAULT NULL,
  `Trauma_Other` mediumtext DEFAULT NULL,
  `Jailed` varchar(8) DEFAULT NULL,
  `Jailed_When` date DEFAULT NULL,
  `Jailed_Why` mediumtext DEFAULT NULL,
  `Outstanding_Legal` mediumtext DEFAULT NULL,
  `Court_Ordered` varchar(8) DEFAULT NULL,
  `Religion_Now` mediumtext DEFAULT NULL,
  `Religion_Childhood` mediumtext DEFAULT NULL,
  `Sign_Date` date DEFAULT NULL,
  `Clr_Name` varchar(254) DEFAULT NULL,
  `Clr_Signature` varchar(254) DEFAULT NULL,
  `Res_Name` varchar(254) DEFAULT NULL,
  `Res_Signature` varchar(254) DEFAULT NULL,
  `SW_Name` varchar(254) DEFAULT NULL,
  `SW_Signature` varchar(254) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_UNIQUE` (`ID`),
  UNIQUE KEY `Medical_ID_UNIQUE` (`Medical_ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Clr_Res_Snapshot`
--

DROP TABLE IF EXISTS `Clr_Res_Snapshot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Clr_Res_Snapshot` (
  `Date` date NOT NULL,
  `Res_ID` int(11) NOT NULL,
  `Clr_ID` int(11) NOT NULL,
  `Status` int(11) DEFAULT NULL,
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Res_Date` (`Date`,`Res_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=15006 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Code_of_Conduct`
--

DROP TABLE IF EXISTS `Code_of_Conduct`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Code_of_Conduct` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Routine` longtext DEFAULT NULL,
  `Behaviour` longtext DEFAULT NULL,
  `Hygiene` longtext DEFAULT NULL,
  `Meals` longtext DEFAULT NULL,
  `Contravention` longtext DEFAULT NULL,
  `Consent` longtext DEFAULT NULL,
  `Acknowledgement` longtext DEFAULT NULL,
  `Indemnity` longtext DEFAULT NULL,
  `Content_1` longtext DEFAULT NULL,
  `Content_2` longtext DEFAULT NULL,
  `Content_3` longtext DEFAULT NULL,
  `Content_4` longtext DEFAULT NULL,
  `Content_5` longtext DEFAULT NULL,
  `Content_6` longtext DEFAULT NULL,
  `Content_7` longtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Consent_Release`
--

DROP TABLE IF EXISTS `Consent_Release`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Consent_Release` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Enq_ID` int(11) DEFAULT NULL,
  `Created` date DEFAULT NULL,
  `Consent_1` varchar(250) DEFAULT NULL,
  `Contact_1` varchar(45) DEFAULT NULL,
  `Email_1` varchar(250) DEFAULT NULL,
  `Consent_2` varchar(250) DEFAULT NULL,
  `Contact_2` varchar(45) DEFAULT NULL,
  `Email_2` varchar(250) DEFAULT NULL,
  `Consent_3` varchar(250) DEFAULT NULL,
  `Contact_3` varchar(45) DEFAULT NULL,
  `Email_3` varchar(250) DEFAULT NULL,
  `Consent_4` varchar(250) DEFAULT NULL,
  `Contact_4` varchar(45) DEFAULT NULL,
  `Email_4` varchar(250) DEFAULT NULL,
  `Notes` mediumtext DEFAULT NULL,
  `Notes_ID` varchar(1) DEFAULT NULL,
  `Sign_Date_Clr` date DEFAULT NULL,
  `Signature_Clr` varchar(250) DEFAULT NULL,
  `Sign_Date_Res` date DEFAULT NULL,
  `Signature_Res` varchar(250) DEFAULT NULL,
  `Consent_1_FB` varchar(45) DEFAULT NULL,
  `Consent_2_FB` varchar(45) DEFAULT NULL,
  `Consent_3_FB` varchar(45) DEFAULT NULL,
  `Consent_4_FB` varchar(45) DEFAULT NULL,
  `Signature_Sponsor_FB` varchar(250) DEFAULT NULL,
  `Date_Sponsor_FB` date DEFAULT NULL,
  `Signature_Resident_FB` varchar(250) DEFAULT NULL,
  `Date_Resident_FB` date DEFAULT NULL,
  `Signature_Staff_FB` varchar(250) DEFAULT NULL,
  `Date_Staff_FB` date DEFAULT NULL,
  `Signature_Resident_CoC` varchar(250) DEFAULT NULL,
  `Signature_Staff_CoC` varchar(45) DEFAULT NULL,
  `Signature_Date_CoC` date DEFAULT NULL,
  `Signature_Resident_Activity` varchar(250) DEFAULT NULL,
  `Date_Resident_Activity` date DEFAULT NULL,
  `Place_Resident_Activity` varchar(250) DEFAULT NULL,
  `Signature_Sponsor_Activity` varchar(250) DEFAULT NULL,
  `Date_Sponsor_Activity` date DEFAULT NULL,
  `Place_Sponsor_Activity` varchar(250) DEFAULT NULL,
  `Signature_Staff_Activity` varchar(250) DEFAULT NULL,
  `Date_Staff_Activity` date DEFAULT NULL,
  `Place_Staff_Activity` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`),
  KEY `Enq_ID` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=427 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Contact_Information`
--

DROP TABLE IF EXISTS `Contact_Information`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Contact_Information` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Enq_ID` int(11) DEFAULT NULL,
  `FirstName` varchar(50) DEFAULT NULL,
  `Cont1_Name` varchar(100) DEFAULT NULL,
  `Cont1_Relation` varchar(100) DEFAULT NULL,
  `Cont1_LLNumber` varchar(100) DEFAULT NULL,
  `Cont1_WNumber` varchar(100) DEFAULT NULL,
  `Cont1_MNumber` varchar(100) DEFAULT NULL,
  `Cont1_EMail` varchar(100) DEFAULT NULL,
  `Address_Res1` mediumtext DEFAULT NULL,
  `Address_Post1` mediumtext DEFAULT NULL,
  `Cont1_Consent` varchar(240) DEFAULT NULL,
  `Cont2_Name` varchar(100) DEFAULT NULL,
  `Cont2_Relation` varchar(100) DEFAULT NULL,
  `Cont2_LLNumber` varchar(100) DEFAULT NULL,
  `Cont2_WNumber` varchar(100) DEFAULT NULL,
  `Cont2_MNumber` varchar(100) DEFAULT NULL,
  `Cont2_EMail` varchar(100) DEFAULT NULL,
  `Address_Res2` mediumtext DEFAULT NULL,
  `Address_Post2` mediumtext DEFAULT NULL,
  `Cont2_Consent` varchar(240) DEFAULT NULL,
  `Cont3_Name` varchar(100) DEFAULT NULL,
  `Cont3_Relation` varchar(100) DEFAULT NULL,
  `Cont3_LLNumber` varchar(100) DEFAULT NULL,
  `Cont3_WNumber` varchar(100) DEFAULT NULL,
  `Cont3_MNumber` varchar(100) DEFAULT NULL,
  `Cont3_EMail` varchar(100) DEFAULT NULL,
  `Address_Res3` mediumtext DEFAULT NULL,
  `Address_Post3` mediumtext DEFAULT NULL,
  `Cont3_Consent` varchar(240) DEFAULT NULL,
  `LastName` varchar(25) DEFAULT NULL,
  `Res_ID` int(11) DEFAULT NULL,
  `Marketing_Platform_ID` int(11) DEFAULT NULL,
  `Marketing_Description_ID` int(11) DEFAULT NULL,
  `Marketing_Sub_ID` int(11) DEFAULT NULL,
  `HH_Email` varchar(100) DEFAULT NULL,
  `Created` datetime DEFAULT current_timestamp(),
  `Cont2_ID_No` varchar(250) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=21391 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Councillors`
--

DROP TABLE IF EXISTS `Councillors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Councillors` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `CFName` varchar(15) DEFAULT NULL,
  `CLName` varchar(15) DEFAULT NULL,
  `Salutation` varchar(45) DEFAULT NULL,
  `Status_Loc` varchar(10) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `Status` varchar(40) DEFAULT NULL,
  `Photo` varchar(100) DEFAULT NULL,
  `Signature` varchar(240) DEFAULT NULL,
  `S_Date` date DEFAULT NULL,
  `L_Date` date DEFAULT NULL,
  `FDKey` varchar(5) DEFAULT NULL,
  `FDAttend` varchar(1) DEFAULT NULL,
  `Clr_Res_color` varchar(150) DEFAULT NULL,
  `Contact` varchar(50) DEFAULT NULL,
  `P_Code` varchar(25) DEFAULT NULL,
  `S_Code` varchar(25) DEFAULT NULL,
  `SW_Reg_No` char(8) DEFAULT NULL,
  `Res_ID` int(11) DEFAULT NULL,
  `MDT` varchar(1) DEFAULT '1',
  `Meal` varchar(1) DEFAULT NULL,
  `Staff_Meal_Override` int(11) NOT NULL DEFAULT 0,
  `Phone_Group` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`),
  UNIQUE KEY `Fullname_UNIQUE` (`CFName`,`CLName`),
  UNIQUE KEY `username_UNIQUE` (`username`),
  KEY `Res_ID` (`Res_ID`),
  KEY `Status` (`Status`)
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`itmedia`@`localhost`*/ /*!50003 TRIGGER `trig_up_HW_Residents` AFTER UPDATE ON `Councillors` FOR EACH ROW begin
		replace into `HW_Residents` ( `HW_ID`, `HW_Name`, `HW_Location`, `HW_Account`, `D_Date`, `Res_ID` ) 
		select concat('Clr',`ID`), concat(`CFName`, ' ', `CLName`), `Status_Loc`, `Status`, `L_Date`, `ID`
		from `papa`.`Councillors` where ( `Status_Loc` = 1
										or `Status_Loc` = 5	);

   END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `Country`
--

DROP TABLE IF EXISTS `Country`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Country` (
  `Country_ID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(5) DEFAULT NULL,
  `Country` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`Country_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=236 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Discharge`
--

DROP TABLE IF EXISTS `Discharge`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Discharge` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Enq_ID` int(11) DEFAULT NULL,
  `Res_ID` int(11) DEFAULT NULL,
  `Duration` varchar(250) DEFAULT NULL,
  `Discharge_Comment` mediumtext DEFAULT NULL,
  `A_Medication` mediumtext DEFAULT NULL,
  `A_Diagnosis` mediumtext DEFAULT NULL,
  `Pertinent_Medical_Ass` mediumtext DEFAULT NULL,
  `Psych_Intervention` mediumtext DEFAULT NULL,
  `Pertinent_Medical_Int` mediumtext DEFAULT NULL,
  `D_Diagnosis` mediumtext DEFAULT NULL,
  `D_Medication` mediumtext DEFAULT NULL,
  `A_History` mediumtext DEFAULT NULL,
  `MA_History` mediumtext DEFAULT NULL,
  `Treatment_Summary` mediumtext DEFAULT NULL,
  `Treatment_Goals` mediumtext DEFAULT NULL,
  `Family_Involvement` mediumtext DEFAULT NULL,
  `Aftercare` mediumtext DEFAULT NULL,
  `Referral` mediumtext DEFAULT NULL,
  `Med_Officer` varchar(125) DEFAULT NULL,
  `Med_Officer_Salutation` varchar(45) DEFAULT NULL,
  `Med_Submit_Date` date DEFAULT NULL,
  `Sign_Date` date DEFAULT NULL,
  `Case_Signature` varchar(125) DEFAULT NULL,
  `SW_Signature` varchar(125) DEFAULT NULL,
  `Info_Sent` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Drug_of_Choice`
--

DROP TABLE IF EXISTS `Drug_of_Choice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Drug_of_Choice` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Drug` varchar(250) NOT NULL,
  `Description` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Drug_UNIQUE` (`Drug`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Enquiry`
--

DROP TABLE IF EXISTS `Enquiry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Enquiry` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `ResName` varchar(50) DEFAULT NULL,
  `Clr_Sig` varchar(250) DEFAULT NULL,
  `EDate` timestamp NULL DEFAULT NULL,
  `Country` varchar(125) NOT NULL DEFAULT '1',
  `DOB` date DEFAULT NULL,
  `Male_Female` varchar(10) NOT NULL DEFAULT 'Male',
  `Referred` varchar(250) DEFAULT NULL,
  `Employed` varchar(1) DEFAULT NULL,
  `Employer` varchar(45) DEFAULT NULL,
  `LegalAction` varchar(1) DEFAULT NULL,
  `DocSent` varchar(1) DEFAULT NULL,
  `ProgDesc` varchar(1) DEFAULT NULL,
  `FeesCom` varchar(1) DEFAULT NULL,
  `Subsidised` varchar(100) DEFAULT NULL,
  `FinProb` bit(1) DEFAULT NULL,
  `SponsReq` bit(1) DEFAULT NULL,
  `Clr` varchar(100) DEFAULT NULL,
  `Spvr` varchar(100) DEFAULT NULL,
  `DetoxDesc` varchar(100) DEFAULT NULL,
  `EmployedDesc` varchar(100) DEFAULT NULL,
  `LegalActionDesc` varchar(100) DEFAULT NULL,
  `WithdrawalA` varchar(1) DEFAULT NULL,
  `WithdrawalB` varchar(1) DEFAULT NULL,
  `Substance` varchar(1) DEFAULT NULL,
  `Psych` varchar(1) DEFAULT NULL,
  `Persistence` varchar(1) DEFAULT NULL,
  `Waste` varchar(1) DEFAULT NULL,
  `Social` varchar(1) DEFAULT NULL,
  `Taking_Meds` varchar(1) DEFAULT NULL,
  `Insanity` varchar(1) DEFAULT NULL,
  `Age` int(11) DEFAULT NULL,
  `Marketing_Platform` int(11) NOT NULL DEFAULT 5,
  `Clr_ID` int(11) NOT NULL DEFAULT 96,
  `Resident_Number` int(11) DEFAULT NULL,
  `Area` varchar(125) DEFAULT NULL,
  `FirstName` varchar(50) DEFAULT NULL,
  `LastName` varchar(50) DEFAULT NULL,
  `Induct_Date` date DEFAULT NULL,
  `hideclr` varchar(50) DEFAULT NULL,
  `Detox` varchar(1) DEFAULT NULL,
  `MedAid` varchar(1) DEFAULT NULL,
  `Eating` varchar(1) DEFAULT NULL,
  `Keep` varchar(1) DEFAULT '1',
  `ID_No` varchar(250) DEFAULT NULL,
  `Import_Date` varchar(255) DEFAULT NULL,
  `Amt_Paid` decimal(16,2) DEFAULT NULL,
  `Date_Paid` date DEFAULT NULL,
  `P_Type` int(11) DEFAULT 18,
  `Enq_Officer` int(11) NOT NULL DEFAULT 96,
  `Platform_Description` int(11) DEFAULT NULL,
  `Platform_Sub` int(11) DEFAULT NULL,
  `Town` varchar(125) DEFAULT NULL,
  `Disposition` varchar(1) NOT NULL DEFAULT '1',
  `Telegram_Date` date DEFAULT NULL,
  `Fee_Quote` varchar(125) DEFAULT NULL,
  `SWNumber` varchar(100) DEFAULT NULL,
  `Children` int(11) DEFAULT 0,
  `Dependents_Desc` mediumtext DEFAULT NULL,
  `Marital` int(11) NOT NULL DEFAULT 5,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Unique_Name` (`FirstName`,`LastName`) COMMENT 'Ensure no Duplicate new Residents',
  UNIQUE KEY `Resident_Number_UNIQUE` (`Resident_Number`),
  KEY `idx_Marketing` (`Marketing_Platform`,`Platform_Description`,`Platform_Sub`),
  KEY `idx_Geography` (`Country`,`Area`,`Town`),
  KEY `Gender` (`Male_Female`),
  KEY `Edate` (`EDate`),
  KEY `idx_Resident_Number` (`Resident_Number`)
) ENGINE=InnoDB AUTO_INCREMENT=455 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`itmedia`@`localhost`*/ /*!50003 TRIGGER `trig_Enquiry_Date` BEFORE INSERT ON `Enquiry` FOR EACH ROW BEGIN 
	SET NEW.EDate = NOW();
    SET NEW.ResName = NEW.Resident_Number;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`itmedia`@`%`*/ /*!50003 TRIGGER `dup_resno_BEFORE_UPDATE` BEFORE UPDATE ON `Enquiry` FOR EACH ROW BEGIN
        set new.ResName=new.Resident_Number;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `Filter_Case_Management`
--

DROP TABLE IF EXISTS `Filter_Case_Management`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Filter_Case_Management` (
  `ROW` int(11) NOT NULL AUTO_INCREMENT,
  `CHARS` varchar(32) DEFAULT NULL,
  `CRON` date DEFAULT NULL,
  `CRON_TO` date DEFAULT NULL,
  `Program_Type` varchar(5) DEFAULT NULL,
  `Extend` int(11) NOT NULL,
  `registerdatefromsql` datetime DEFAULT NULL,
  `registerdatetosql` datetime DEFAULT NULL,
  PRIMARY KEY (`ROW`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Goals_Personal`
--

DROP TABLE IF EXISTS `Goals_Personal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Goals_Personal` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Goals_Personal` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Goals_Therapeutic`
--

DROP TABLE IF EXISTS `Goals_Therapeutic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Goals_Therapeutic` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Goals_Therapeutic` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `HC_Times`
--

DROP TABLE IF EXISTS `HC_Times`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `HC_Times` (
  `HC_Times_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Page` int(11) NOT NULL,
  `One` varchar(10) DEFAULT NULL,
  `Two` varchar(10) DEFAULT NULL,
  `Three` varchar(10) DEFAULT NULL,
  `Four` varchar(10) DEFAULT NULL,
  `Five` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`HC_Times_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `HW_Residents`
--

DROP TABLE IF EXISTS `HW_Residents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `HW_Residents` (
  `HW_ID` varchar(10) NOT NULL,
  `HW_Name` varchar(45) DEFAULT NULL,
  `HW_Location` varchar(45) DEFAULT NULL,
  `HW_Account` varchar(45) DEFAULT NULL,
  `D_Date` date DEFAULT NULL,
  `FD_Key` varchar(5) DEFAULT NULL,
  `FDAttend` varchar(1) NOT NULL DEFAULT 'I',
  `Res_ID` varchar(45) DEFAULT NULL,
  `Manual` varchar(1) DEFAULT NULL,
  PRIMARY KEY (`HW_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ICD10_disease_categories`
--

DROP TABLE IF EXISTS `ICD10_disease_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ICD10_disease_categories` (
  `D_Cat_ID` int(11) NOT NULL AUTO_INCREMENT,
  `model` varchar(250) DEFAULT NULL,
  `id` varchar(250) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `ref` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`D_Cat_ID`),
  KEY `icd_name_idx` (`name`),
  KEY `icd_id_idx` (`id`),
  KEY `icd_ref_idx` (`ref`)
) ENGINE=InnoDB AUTO_INCREMENT=325 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ICD10_disease_groups`
--

DROP TABLE IF EXISTS `ICD10_disease_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ICD10_disease_groups` (
  `D_Grp_ID` int(11) NOT NULL AUTO_INCREMENT,
  `model` varchar(250) DEFAULT NULL,
  `id` varchar(250) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `ref` varchar(250) DEFAULT NULL,
  `grp_name` varchar(250) DEFAULT NULL,
  `grp_ref` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`D_Grp_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7446 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ICD10_diseases`
--

DROP TABLE IF EXISTS `ICD10_diseases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ICD10_diseases` (
  `Disease_ID` int(11) NOT NULL AUTO_INCREMENT,
  `model` varchar(250) DEFAULT NULL,
  `id` varchar(250) DEFAULT NULL,
  `desc` varchar(250) DEFAULT NULL,
  `code` varchar(250) DEFAULT NULL,
  `cat_ref` varchar(250) DEFAULT NULL,
  `active` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`Disease_ID`),
  KEY `icd_code_idx` (`code`),
  KEY `icd_desc_idx` (`desc`),
  KEY `cat_ref_idx` (`cat_ref`)
) ENGINE=InnoDB AUTO_INCREMENT=14334 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `ID_Res_ID`
--

DROP TABLE IF EXISTS `ID_Res_ID`;
/*!50001 DROP VIEW IF EXISTS `ID_Res_ID`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `ID_Res_ID` AS SELECT
 1 AS `Enq_ID`,
  1 AS `Res_ID`,
  1 AS `ID_Res_ID` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Image_BLOBS`
--

DROP TABLE IF EXISTS `Image_BLOBS`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Image_BLOBS` (
  `Image_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Image_BLOB` blob DEFAULT NULL,
  `Image_Name` varchar(150) DEFAULT NULL,
  `Image_Type` varchar(45) NOT NULL,
  `enquiry_form_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Image_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `In_Residents_Lock`
--

DROP TABLE IF EXISTS `In_Residents_Lock`;
/*!50001 DROP VIEW IF EXISTS `In_Residents_Lock`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `In_Residents_Lock` AS SELECT
 1 AS `Res_ID`,
  1 AS `Enq_ID`,
  1 AS `FirstName`,
  1 AS `LastName`,
  1 AS `Clr_ID`,
  1 AS `Status` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `In_Return_Date`
--

DROP TABLE IF EXISTS `In_Return_Date`;
/*!50001 DROP VIEW IF EXISTS `In_Return_Date`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `In_Return_Date` AS SELECT
 1 AS `ID`,
  1 AS `Res_ID`,
  1 AS `Return_Date`,
  1 AS `Media_ID` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Incident`
--

DROP TABLE IF EXISTS `Incident`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Incident` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` varchar(45) DEFAULT NULL,
  `Enq_ID` varchar(45) DEFAULT NULL,
  `Incident_Date` date DEFAULT NULL,
  `Incident` longtext DEFAULT NULL,
  `Staff_ID` varchar(45) DEFAULT NULL,
  `is_Medical` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Loan`
--

DROP TABLE IF EXISTS `Loan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Loan` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Media_ID` int(11) DEFAULT NULL,
  `Resident_ID` int(11) NOT NULL,
  `Identified` date DEFAULT NULL,
  `Identified_By` varchar(50) DEFAULT NULL,
  `Loan_Date` datetime DEFAULT NULL,
  `Allocater` varchar(50) DEFAULT NULL,
  `Return_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Extension` tinyint(4) DEFAULT NULL,
  `Media_ID_BC` int(11) DEFAULT NULL,
  `Marked_By` varchar(50) DEFAULT NULL,
  `Collect_Date` date DEFAULT NULL,
  `Marker_Date` date DEFAULT NULL,
  `Marked_Date` date DEFAULT NULL,
  `Pass_Redo` varchar(100) DEFAULT NULL,
  `Re-Allocate` varchar(100) DEFAULT NULL,
  `Sign_Off` bit(1) DEFAULT NULL,
  `Comment` mediumtext DEFAULT NULL,
  `Report_Month` int(11) NOT NULL DEFAULT 2,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `dup_step` (`Media_ID`,`Resident_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7211 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Loan_Request`
--

DROP TABLE IF EXISTS `Loan_Request`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Loan_Request` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Media_ID` int(11) DEFAULT NULL,
  `Requested` date DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `MDT_Random`
--

DROP TABLE IF EXISTS `MDT_Random`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `MDT_Random` (
  `Clr_ID` int(11) NOT NULL,
  `CFName` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `rpt_month` varchar(100) DEFAULT NULL,
  `rpt_year` varchar(100) DEFAULT NULL,
  `Test_Date` date DEFAULT NULL,
  `Complete` bit(1) DEFAULT NULL,
  PRIMARY KEY (`Clr_ID`),
  UNIQUE KEY `Clr_ID_UNIQUE` (`Clr_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Marketing_Platform`
--

DROP TABLE IF EXISTS `Marketing_Platform`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Marketing_Platform` (
  `Platform_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Platform` varchar(250) DEFAULT NULL,
  `Platform_Description` varchar(250) DEFAULT NULL,
  `Platform_Sub_Description` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`Platform_ID`),
  UNIQUE KEY `Platform_ID_UNIQUE` (`Platform_ID`),
  KEY `idx_platform_marketing` (`Platform`,`Platform_Description`,`Platform_Sub_Description`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Max_Res_ID_for_Clr`
--

DROP TABLE IF EXISTS `Max_Res_ID_for_Clr`;
/*!50001 DROP VIEW IF EXISTS `Max_Res_ID_for_Clr`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Max_Res_ID_for_Clr` AS SELECT
 1 AS `NEWID`,
  1 AS `USEID` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Med_Acc`
--

DROP TABLE IF EXISTS `Med_Acc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Med_Acc` (
  `Med_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Tuck_No` int(11) DEFAULT NULL,
  `Debit` decimal(10,2) DEFAULT 0.00,
  `Debit_Desc` varchar(100) DEFAULT NULL,
  `Credit` decimal(16,2) DEFAULT 0.00,
  `Credit_Desc` varchar(100) DEFAULT NULL,
  `Entry_Date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`Med_ID`),
  UNIQUE KEY `Med_ID_UNIQUE` (`Med_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=1035 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Med_Log_Times`
--

DROP TABLE IF EXISTS `Med_Log_Times`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Med_Log_Times` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `From_Time` time DEFAULT NULL,
  `To_Time` time DEFAULT NULL,
  `From_Date` date DEFAULT NULL,
  `To_Date` date DEFAULT NULL,
  `Limit` time DEFAULT NULL,
  `nuLimit` int(11) DEFAULT NULL,
  `ICD_Disease` varchar(100) DEFAULT NULL,
  `ICD_Group` varchar(100) DEFAULT NULL,
  `ICD_Cat` varchar(100) DEFAULT NULL,
  `CHARS` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Media`
--

DROP TABLE IF EXISTS `Media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Media` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Title` varchar(250) DEFAULT NULL,
  `Edition` int(11) DEFAULT NULL,
  `Pub_Year` smallint(6) DEFAULT NULL,
  `Comment` varchar(250) DEFAULT NULL,
  `Online` varchar(255) DEFAULT NULL,
  `Data_Table` varchar(256) DEFAULT NULL,
  `Category_ID` int(11) DEFAULT NULL,
  `Mediastyle_ID` int(11) DEFAULT NULL,
  `Town_ID` int(11) DEFAULT NULL,
  `Publisher_ID` int(11) DEFAULT NULL,
  `Price` decimal(6,2) DEFAULT NULL,
  `ISBN` decimal(13,0) DEFAULT NULL,
  `Picture` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Mediastyle`
--

DROP TABLE IF EXISTS `Mediastyle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Mediastyle` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Mediastyle` varchar(50) NOT NULL,
  `Loantime` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical`
--

DROP TABLE IF EXISTS `Medical`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Enq_ID` int(11) DEFAULT NULL,
  `ID_No` varchar(50) DEFAULT NULL,
  `Res_Contact_No` varchar(150) DEFAULT NULL,
  `Res_EMail` varchar(250) DEFAULT NULL,
  `Over_18` varchar(10) DEFAULT NULL,
  `Drug_of_Choice_1` varchar(10) DEFAULT NULL,
  `Drug_of_Choice_2` varchar(10) DEFAULT NULL,
  `Other_Addictions` mediumtext DEFAULT NULL,
  `Desc` mediumtext DEFAULT NULL,
  `Previous` mediumtext DEFAULT NULL,
  `Previous_Doctor` varchar(250) DEFAULT NULL,
  `Doctor` varchar(255) DEFAULT NULL,
  `Rx_Date` date DEFAULT NULL,
  `Rx_Repeat` varchar(5) DEFAULT NULL,
  `Previous_Date` date DEFAULT NULL,
  `PsychEval` mediumtext DEFAULT NULL,
  `CurMeds` mediumtext DEFAULT NULL,
  `Allergies` mediumtext DEFAULT NULL,
  `Eating_Desc` mediumtext DEFAULT NULL,
  `Chronic_Conditions` mediumtext DEFAULT NULL,
  `Chronic_Meds` mediumtext DEFAULT NULL,
  `Meds_72_Hrs` mediumtext DEFAULT NULL,
  `Hospital_12_Months` varchar(250) DEFAULT NULL,
  `Notes` mediumtext DEFAULT NULL,
  `Reoccurring` mediumtext DEFAULT NULL,
  `Siezures_24_Months` varchar(250) DEFAULT NULL,
  `Siezures_No` varchar(250) DEFAULT NULL,
  `Siezures_Date` varchar(250) DEFAULT NULL,
  `Disability` mediumtext DEFAULT NULL,
  `MedAid` varchar(250) DEFAULT NULL,
  `MedAidDesc` varchar(250) DEFAULT NULL,
  `Med_Aid_No` varchar(150) DEFAULT NULL,
  `Med_Aid_ID_No` varchar(250) DEFAULT NULL,
  `Med_Aid_Dependent` varchar(250) DEFAULT NULL,
  `Med_Aid_Main` varchar(45) DEFAULT NULL,
  `Addiction_Duration` varchar(250) DEFAULT NULL,
  `Addiction_Age` varchar(250) DEFAULT NULL,
  `Referral` mediumtext DEFAULT NULL,
  `Max_Clean_Time` varchar(45) DEFAULT NULL,
  `Ack_Accurate` varchar(250) DEFAULT NULL,
  `Ack_Code` varchar(250) DEFAULT NULL,
  `Ack_Agree` varchar(250) DEFAULT NULL,
  `Signature_Res` varchar(50) DEFAULT NULL,
  `Signature_Res_Date` date DEFAULT NULL,
  `Signature_Witness` varchar(250) DEFAULT NULL,
  `Signature_Witness_Date` varchar(250) DEFAULT NULL,
  `Signature_Witness_Place` varchar(250) DEFAULT NULL,
  `Signature_Witness_2` varchar(250) DEFAULT NULL,
  `Signature_Witness_Date_2` date DEFAULT NULL,
  `SName` varchar(150) DEFAULT NULL,
  `SLname` varchar(150) DEFAULT NULL,
  `Relation` varchar(150) DEFAULT NULL,
  `Sponsor_Email` varchar(250) DEFAULT NULL,
  `SMNumber` varchar(150) DEFAULT NULL,
  `CallName` varchar(150) DEFAULT NULL,
  `CallSName` varchar(150) DEFAULT NULL,
  `CallRelation` varchar(150) DEFAULT NULL,
  `SEMail` varchar(250) DEFAULT NULL,
  `ContNumber` varchar(150) DEFAULT NULL,
  `SLLNumber` varchar(150) DEFAULT NULL,
  `Ack_Cost` varchar(250) DEFAULT NULL,
  `Ack_Indemnity` varchar(250) DEFAULT NULL,
  `Signature_Sponsor` varchar(150) DEFAULT NULL,
  `Signature_Sponsor_Date` varchar(250) DEFAULT NULL,
  `Signature_Sponsor_Place` varchar(150) DEFAULT NULL,
  `Created` varchar(250) DEFAULT NULL,
  `Signature_Clr` varchar(150) DEFAULT NULL,
  `Signature_Clr_Date` varchar(250) DEFAULT NULL,
  `Signature_Clr_Place` varchar(150) DEFAULT NULL,
  `Signature_Sponsor_Agree` varchar(150) DEFAULT NULL,
  `Signature_Sponsor_Agree_Date` date DEFAULT NULL,
  `Signature_Sponsor_Agree_Place` varchar(150) DEFAULT NULL,
  `Signature_Resident_Agree` varchar(150) DEFAULT NULL,
  `Signature_Resident_Agree_Date` date DEFAULT NULL,
  `Signature_Resident_Agree_Place` varchar(150) DEFAULT NULL,
  `Signature_Clr_Agree` varchar(150) DEFAULT NULL,
  `Signature_Clr_Agree_Date` date DEFAULT NULL,
  `Signature_Clr_Agree_Place` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=444 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Chronic`
--

DROP TABLE IF EXISTS `Medical_Chronic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Chronic` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Medical_ID` int(11) DEFAULT NULL,
  `Iss_Datetime` datetime DEFAULT NULL,
  `Medication` varchar(255) DEFAULT NULL,
  `am1` int(11) DEFAULT NULL,
  `am12` int(11) DEFAULT NULL,
  `pm1` int(11) DEFAULT NULL,
  `pm12` int(11) DEFAULT NULL,
  `am2` int(11) DEFAULT NULL,
  `am22` int(11) DEFAULT NULL,
  `pm2` int(11) DEFAULT NULL,
  `pm22` int(11) DEFAULT NULL,
  `am3` int(11) DEFAULT NULL,
  `am32` int(11) DEFAULT NULL,
  `pm3` int(11) DEFAULT NULL,
  `pm32` int(11) DEFAULT NULL,
  `am4` int(11) DEFAULT NULL,
  `am42` int(11) DEFAULT NULL,
  `pm4` int(11) DEFAULT NULL,
  `pm42` int(11) DEFAULT NULL,
  `am5` int(11) DEFAULT NULL,
  `am52` int(11) DEFAULT NULL,
  `pm5` int(11) DEFAULT NULL,
  `pm52` int(11) DEFAULT NULL,
  `am6` int(11) DEFAULT NULL,
  `am62` int(11) DEFAULT NULL,
  `pm6` int(11) DEFAULT NULL,
  `pm62` int(11) DEFAULT NULL,
  `am7` int(11) DEFAULT NULL,
  `am72` int(11) DEFAULT NULL,
  `pm7` int(11) DEFAULT NULL,
  `pm72` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=90 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Chronic_Signature`
--

DROP TABLE IF EXISTS `Medical_Chronic_Signature`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Chronic_Signature` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Signature_Key` varchar(255) DEFAULT NULL,
  `Signatuream1` varchar(255) DEFAULT NULL,
  `Res_Signatuream1` varchar(255) DEFAULT NULL,
  `Signaturepm1` varchar(255) DEFAULT NULL,
  `Res_Signaturepm1` varchar(255) DEFAULT NULL,
  `Signatuream2` varchar(255) DEFAULT NULL,
  `Res_Signatuream2` varchar(255) DEFAULT NULL,
  `Signaturepm2` varchar(255) DEFAULT NULL,
  `Res_Signaturepm2` varchar(255) DEFAULT NULL,
  `Signatuream3` varchar(255) DEFAULT NULL,
  `Res_Signatuream3` varchar(255) DEFAULT NULL,
  `Signaturepm3` varchar(255) DEFAULT NULL,
  `Res_Signaturepm3` varchar(255) DEFAULT NULL,
  `Signatuream4` varchar(255) DEFAULT NULL,
  `Res_Signatuream4` varchar(255) DEFAULT NULL,
  `Signaturepm4` varchar(255) DEFAULT NULL,
  `Res_Signaturepm4` varchar(255) DEFAULT NULL,
  `Signatuream5` varchar(255) DEFAULT NULL,
  `Res_Signatuream5` varchar(255) DEFAULT NULL,
  `Signaturepm5` varchar(255) DEFAULT NULL,
  `Res_Signaturepm5` varchar(255) DEFAULT NULL,
  `Signatuream6` varchar(255) DEFAULT NULL,
  `Res_Signatuream6` varchar(255) DEFAULT NULL,
  `Signaturepm6` varchar(255) DEFAULT NULL,
  `Res_Signaturepm6` varchar(255) DEFAULT NULL,
  `Signatuream7` varchar(255) DEFAULT NULL,
  `Res_Signatuream7` varchar(255) DEFAULT NULL,
  `Signaturepm7` varchar(255) DEFAULT NULL,
  `Res_Signaturepm7` varchar(255) DEFAULT NULL,
  `Signatuream12` varchar(255) DEFAULT NULL,
  `Res_Signatuream12` varchar(255) DEFAULT NULL,
  `Signaturepm12` varchar(255) DEFAULT NULL,
  `Res_Signaturepm12` varchar(255) DEFAULT NULL,
  `Signatuream22` varchar(255) DEFAULT NULL,
  `Res_Signatuream22` varchar(255) DEFAULT NULL,
  `Signaturepm22` varchar(255) DEFAULT NULL,
  `Res_Signaturepm22` varchar(255) DEFAULT NULL,
  `Signatuream32` varchar(255) DEFAULT NULL,
  `Res_Signatuream32` varchar(255) DEFAULT NULL,
  `Signaturepm32` varchar(255) DEFAULT NULL,
  `Res_Signaturepm32` varchar(255) DEFAULT NULL,
  `Signatuream42` varchar(255) DEFAULT NULL,
  `Res_Signatuream42` varchar(255) DEFAULT NULL,
  `Signaturepm42` varchar(255) DEFAULT NULL,
  `Res_Signaturepm42` varchar(255) DEFAULT NULL,
  `Signatuream52` varchar(255) DEFAULT NULL,
  `Res_Signatuream52` varchar(255) DEFAULT NULL,
  `Signaturepm52` varchar(255) DEFAULT NULL,
  `Res_Signaturepm52` varchar(255) DEFAULT NULL,
  `Signatuream62` varchar(255) DEFAULT NULL,
  `Res_Signatuream62` varchar(255) DEFAULT NULL,
  `Signaturepm62` varchar(255) DEFAULT NULL,
  `Res_Signaturepm62` varchar(255) DEFAULT NULL,
  `Signatuream72` varchar(255) DEFAULT NULL,
  `Res_Signatuream72` varchar(255) DEFAULT NULL,
  `Signaturepm72` varchar(255) DEFAULT NULL,
  `Res_Signaturepm72` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Signature_Key_UNIQUE` (`Signature_Key`),
  KEY `index2` (`Signature_Key`)
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Consumables`
--

DROP TABLE IF EXISTS `Medical_Consumables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Consumables` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Item` varchar(254) NOT NULL,
  `Cost` decimal(10,2) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Daily_Nurse`
--

DROP TABLE IF EXISTS `Medical_Daily_Nurse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Daily_Nurse` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Date` datetime DEFAULT NULL,
  `Details` longtext DEFAULT NULL,
  `Log_By` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=339 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Intake_Assess`
--

DROP TABLE IF EXISTS `Medical_Intake_Assess`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Intake_Assess` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Medical_ID` int(11) NOT NULL,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `Assess_Date` date DEFAULT NULL,
  `Drug_of_Choice_2` mediumtext DEFAULT NULL,
  `Current_Medical_Cond` mediumtext DEFAULT NULL,
  `History_Eyes` varchar(1) DEFAULT NULL,
  `History_Eyes_Desc` mediumtext DEFAULT NULL,
  `History_Ears` varchar(1) DEFAULT NULL,
  `History_Ears_Desc` mediumtext DEFAULT NULL,
  `History_Nose` varchar(1) DEFAULT NULL,
  `History_Nose_Desc` mediumtext DEFAULT NULL,
  `History_Heart` varchar(1) DEFAULT NULL,
  `History_Heart_Desc` mediumtext DEFAULT NULL,
  `History_Blood` varchar(1) DEFAULT NULL,
  `History_Blood_Desc` mediumtext DEFAULT NULL,
  `History_Resp` varchar(1) DEFAULT NULL,
  `History_Resp_Desc` mediumtext DEFAULT NULL,
  `History_Digestive` varchar(1) DEFAULT NULL,
  `History_Digestive_Desc` mediumtext DEFAULT NULL,
  `History_Kidney` varchar(1) DEFAULT NULL,
  `History_Kidney_Desc` mediumtext DEFAULT NULL,
  `History_Neuro` varchar(1) DEFAULT NULL,
  `History_Neuro_Desc` mediumtext DEFAULT NULL,
  `History_Endo` varchar(1) DEFAULT NULL,
  `History_Endo_Desc` mediumtext DEFAULT NULL,
  `History_Skin` varchar(1) DEFAULT NULL,
  `History_Skin_Desc` mediumtext DEFAULT NULL,
  `History_Muscle` varchar(1) DEFAULT NULL,
  `History_Muscle_Desc` mediumtext DEFAULT NULL,
  `History_Mental` varchar(1) DEFAULT NULL,
  `History_Mental_Desc` mediumtext DEFAULT NULL,
  `History_Phobia` varchar(1) DEFAULT NULL,
  `History_Phobia_Desc` mediumtext DEFAULT NULL,
  `History_Tropical` varchar(1) DEFAULT NULL,
  `History_Tropical_Desc` mediumtext DEFAULT NULL,
  `History_Growths` varchar(1) DEFAULT NULL,
  `History_Growths_Desc` mediumtext DEFAULT NULL,
  `History_Sleep` varchar(1) DEFAULT NULL,
  `History_Sleep_Desc` mediumtext DEFAULT NULL,
  `History_Allergy` varchar(1) DEFAULT NULL,
  `History_Allergy_Desc` mediumtext DEFAULT NULL,
  `History_Medication` varchar(1) DEFAULT NULL,
  `History_Medication_Desc` mediumtext DEFAULT NULL,
  `History_Pregnant` varchar(1) DEFAULT NULL,
  `History_Pregnant_Desc` mediumtext DEFAULT NULL,
  `History_Exercise` varchar(1) DEFAULT NULL,
  `History_Exercise_Desc` mediumtext DEFAULT NULL,
  `History_Surgery` varchar(1) DEFAULT NULL,
  `History_Surgery_Desc` mediumtext DEFAULT NULL,
  `Substance_Alcohol` mediumtext DEFAULT NULL,
  `Substance_Cigarettes` mediumtext DEFAULT NULL,
  `Substance_72_Hours` mediumtext DEFAULT NULL,
  `Substance_Lifetime` mediumtext DEFAULT NULL,
  `Substance_Duration` mediumtext DEFAULT NULL,
  `Substance_Previous` mediumtext DEFAULT NULL,
  `Substance_Sleeping` mediumtext DEFAULT NULL,
  `Psych_Diagnosed` mediumtext DEFAULT NULL,
  `Psych_Treated` mediumtext DEFAULT NULL,
  `Psych_Prescribed` mediumtext DEFAULT NULL,
  `Psych_Suffered` mediumtext DEFAULT NULL,
  `Infect_HIV_Tested` mediumtext DEFAULT NULL,
  `Infect_High_Risk` mediumtext DEFAULT NULL,
  `Infect_HIV_Require_Test` varchar(1) DEFAULT NULL,
  `Infect_TB_Previous` mediumtext DEFAULT NULL,
  `Infect_TB_Exposed` mediumtext DEFAULT NULL,
  `Infect_Hep_Previous` mediumtext DEFAULT NULL,
  `Infect_Hep_Require_Test` varchar(1) DEFAULT NULL,
  `Infect_STD_Previous` mediumtext DEFAULT NULL,
  `Infect_STD_Require_Test` varchar(1) DEFAULT NULL,
  `Mood_Feel` mediumtext DEFAULT NULL,
  `Mood_Anxiety` mediumtext DEFAULT NULL,
  `Mood_Suicidal` mediumtext DEFAULT NULL,
  `Mood_Suicidal_Attempt` mediumtext DEFAULT NULL,
  `Mood_Cutting` mediumtext DEFAULT NULL,
  `Family_Heart` varchar(1) DEFAULT NULL,
  `Family_Heart_Desc` mediumtext DEFAULT NULL,
  `Family_Seizure` varchar(1) DEFAULT NULL,
  `Family_Seizure_Desc` mediumtext DEFAULT NULL,
  `Family_Eye` varchar(1) DEFAULT NULL,
  `Family_Eye_Desc` mediumtext DEFAULT NULL,
  `Family_Diabetes` varchar(1) DEFAULT NULL,
  `Family_Diabetes_Desc` mediumtext DEFAULT NULL,
  `Family_Cancer` varchar(1) DEFAULT NULL,
  `Family_Cancer_Desc` mediumtext DEFAULT NULL,
  `Family_Asthma` varchar(1) DEFAULT NULL,
  `Family_Asthma_Desc` mediumtext DEFAULT NULL,
  `Family_Hereditary` varchar(1) DEFAULT NULL,
  `Family_Hereditary_Desc` mediumtext DEFAULT NULL,
  `Family_Psychiatric` varchar(1) DEFAULT NULL,
  `Family_Psychiatric_Desc` mediumtext DEFAULT NULL,
  `Family_Addiction` varchar(1) DEFAULT NULL,
  `Family_Addiction_Desc` mediumtext DEFAULT NULL,
  `Physical_Height` varchar(125) DEFAULT NULL,
  `Physical_Weight` varchar(125) DEFAULT NULL,
  `Physical_BMI` varchar(125) DEFAULT NULL,
  `Physical_BP` varchar(125) DEFAULT NULL,
  `Physical_P_bpm` varchar(125) DEFAULT NULL,
  `Physical_Resp` varchar(125) DEFAULT NULL,
  `Physical_HGT` varchar(125) DEFAULT NULL,
  `Physical_Temp` varchar(125) DEFAULT NULL,
  `Physical_Appearance` varchar(2) DEFAULT NULL,
  `Physical_Eye_External` varchar(2) DEFAULT NULL,
  `Physical_Ear_Mastoid` varchar(2) DEFAULT NULL,
  `Physical_Mouth` varchar(2) DEFAULT NULL,
  `Physical_UR_Tract` varchar(2) DEFAULT NULL,
  `Physical_LR_Tract` varchar(2) DEFAULT NULL,
  `Physical_Heart_Sound` varchar(2) DEFAULT NULL,
  `Physical_Chest` varchar(2) DEFAULT NULL,
  `Physical_Vascular` varchar(2) DEFAULT NULL,
  `Physical_Abdomen` varchar(2) DEFAULT NULL,
  `Physical_Limbs` varchar(2) DEFAULT NULL,
  `Physical_Back` varchar(2) DEFAULT NULL,
  `Physical_Skin` varchar(2) DEFAULT NULL,
  `Physical_Neuro` varchar(2) DEFAULT NULL,
  `Physical_Thyroid` varchar(2) DEFAULT NULL,
  `Urine_Leuco` varchar(125) DEFAULT NULL,
  `Urine_Nitrate` varchar(125) DEFAULT NULL,
  `Urine_Uro` varchar(125) DEFAULT NULL,
  `Urine_Prot` varchar(125) DEFAULT NULL,
  `Urine_Gluc` varchar(125) DEFAULT NULL,
  `Urine_Bili` varchar(125) DEFAULT NULL,
  `Urine_Ket` varchar(125) DEFAULT NULL,
  `Urine_Blood` varchar(125) DEFAULT NULL,
  `Urine_Menst` varchar(2) DEFAULT NULL,
  `Notes` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Medical_ID_UNIQUE` (`Medical_ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=135 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Intervention`
--

DROP TABLE IF EXISTS `Medical_Intervention`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Intervention` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Medical_ID` int(11) DEFAULT NULL,
  `Int_Date` date DEFAULT NULL,
  `Practitioner` varchar(255) DEFAULT NULL,
  `Reason` mediumtext DEFAULT NULL,
  `Script` varchar(3) DEFAULT NULL,
  `Obtained` varchar(3) DEFAULT NULL,
  `Follow_Up` varchar(3) DEFAULT NULL,
  `Follow_Up_Date` date DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=315 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_Monthly_Assess`
--

DROP TABLE IF EXISTS `Medical_Monthly_Assess`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Monthly_Assess` (
  `KeyField` varchar(125) NOT NULL,
  `shortdate` varchar(45) DEFAULT NULL,
  `Res_ID` int(11) DEFAULT NULL,
  `Assessment_Date` date DEFAULT NULL,
  `Firstname` varchar(255) DEFAULT NULL,
  `LastName` varchar(255) DEFAULT NULL,
  `Medical_Concerns` mediumtext DEFAULT NULL,
  `Signature` varchar(255) DEFAULT NULL,
  `salutation` varchar(45) DEFAULT NULL,
  `cfname` varchar(255) DEFAULT NULL,
  `clname` varchar(255) DEFAULT NULL,
  `Psych_Diagnosed` mediumtext DEFAULT NULL,
  `diffweight` varchar(45) DEFAULT NULL,
  `Soc_Worker_Signature` varchar(255) DEFAULT NULL,
  `Management_Signature` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`KeyField`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medical_PRN`
--

DROP TABLE IF EXISTS `Medical_PRN`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_PRN` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Medical_ID` int(11) DEFAULT NULL,
  `Iss_Datetime` datetime DEFAULT NULL,
  `Reason` mediumtext DEFAULT NULL,
  `Panado` int(11) DEFAULT 0,
  `Brufen` int(11) DEFAULT 0,
  `Hyospasmol` int(11) DEFAULT 0,
  `Loperamide` int(11) DEFAULT 0,
  `Valoid` int(11) DEFAULT 0,
  `Allergex` int(11) DEFAULT 0,
  `Benylin_Syrup` int(11) DEFAULT 0,
  `Rehidrat` int(11) DEFAULT 0,
  `Mayogel` int(11) DEFAULT 0,
  `ACC_200` int(11) DEFAULT 0,
  `Sinustat` int(11) DEFAULT 0,
  `Senokot` int(11) DEFAULT 0,
  `Wormstop` int(11) DEFAULT 0,
  `Other` int(11) DEFAULT NULL,
  `SIgnature` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3363 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Medical_PRN_view`
--

DROP TABLE IF EXISTS `Medical_PRN_view`;
/*!50001 DROP VIEW IF EXISTS `Medical_PRN_view`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Medical_PRN_view` AS SELECT
 1 AS `ID`,
  1 AS `Res_ID`,
  1 AS `Reason`,
  1 AS `Signature`,
  1 AS `Panado_Qty`,
  1 AS `Panado_Name`,
  1 AS `Brufen_Qty`,
  1 AS `Brufen_Name`,
  1 AS `Hyospasmol_Qty`,
  1 AS `Hyospasmol_Name`,
  1 AS `Loperamide_Qty`,
  1 AS `Loperamide_Name`,
  1 AS `Valoid_Qty`,
  1 AS `Valoid_Name`,
  1 AS `Allergex_Qty`,
  1 AS `Allergex_Name`,
  1 AS `Benylin_Syrup_Qty`,
  1 AS `Benylin_Syrup_Name`,
  1 AS `Rehidrat_Qty`,
  1 AS `Rehidrat_Name`,
  1 AS `Mayogel_Qty`,
  1 AS `Mayogel_Name`,
  1 AS `ACC_200_Qty`,
  1 AS `ACC_200_Name`,
  1 AS `Sinustat_Qty`,
  1 AS `Sinustat_Name`,
  1 AS `Senokot_Qty`,
  1 AS `Senokot_Name`,
  1 AS `Wormstop_Qty`,
  1 AS `Wormstop_Name` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Medical_Weekly_Assess`
--

DROP TABLE IF EXISTS `Medical_Weekly_Assess`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medical_Weekly_Assess` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `A_Height` varchar(125) DEFAULT NULL,
  `A_Weight` varchar(125) DEFAULT NULL,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Assess_Date` date DEFAULT NULL,
  `Physical_BP` varchar(125) DEFAULT NULL,
  `Physical_P_bpm` varchar(125) DEFAULT NULL,
  `Physical_Height` varchar(125) DEFAULT NULL,
  `Physical_Weight` varchar(125) DEFAULT NULL,
  `Meds_Check` varchar(5) DEFAULT NULL,
  `Signature` varchar(250) DEFAULT NULL,
  `Medical_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Medical_ID_UNIQUE` (`Medical_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=1144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Medication_Intake`
--

DROP TABLE IF EXISTS `Medication_Intake`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Medication_Intake` (
  `Res_ID` int(11) unsigned NOT NULL,
  `In_Date` date DEFAULT NULL,
  `Med_Name` varchar(255) DEFAULT NULL,
  `Med_Desc` mediumtext DEFAULT NULL,
  `Med_Qty` varchar(255) DEFAULT NULL,
  `Staff_Name` varchar(125) DEFAULT NULL,
  `Signature` varchar(250) DEFAULT NULL,
  `Res_Signature` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Meeting`
--

DROP TABLE IF EXISTS `Meeting`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Meeting` (
  `ID` int(11) DEFAULT NULL,
  `Meeting_id` int(11) DEFAULT NULL,
  `field_key` varchar(100) DEFAULT NULL,
  `field_value` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Night_Log`
--

DROP TABLE IF EXISTS `Night_Log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Night_Log` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `Log_By` varchar(100) DEFAULT NULL,
  `Log_Entry` longtext DEFAULT NULL,
  `Log_Time` time DEFAULT NULL,
  `Log_Date` datetime DEFAULT NULL,
  `Res_Name` varchar(100) DEFAULT NULL,
  `Std_Log` varchar(100) DEFAULT NULL,
  `Mobile_Staff` varchar(100) DEFAULT NULL,
  `Res_ID` int(10) DEFAULT NULL,
  `Note` int(10) DEFAULT NULL,
  `On_Duty_1` varchar(100) DEFAULT NULL,
  `On_Duty_2` varchar(100) DEFAULT NULL,
  `Log_Type` varchar(100) DEFAULT NULL,
  `number` int(11) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `resident_Res_ID` int(11) DEFAULT NULL,
  `standard_ID` int(11) DEFAULT NULL,
  `datecol` date GENERATED ALWAYS AS (cast(`Log_Date` as date)) STORED,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Note` (`Note`),
  UNIQUE KEY `datecol` (`datecol`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Night_Log_Times`
--

DROP TABLE IF EXISTS `Night_Log_Times`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Night_Log_Times` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `From_Time` time DEFAULT NULL,
  `To_Time` time DEFAULT NULL,
  `From_Date` date DEFAULT NULL,
  `To_Date` date DEFAULT NULL,
  `Log_Type` int(10) DEFAULT NULL,
  `logby_ID` int(11) DEFAULT NULL,
  `type_ID` int(11) DEFAULT NULL,
  `times_ID` int(11) NOT NULL,
  `detailtimes_ID` int(11) NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `idx_times` (`times_ID`),
  KEY `idx_from` (`From_Date`),
  KEY `idx_to` (`To_Date`),
  KEY `FK_jjbablfbjfhqpnn1temqn3gcf` (`logby_ID`),
  KEY `FK_3nbmtg9bidshyo0yka62avgsq` (`type_ID`),
  CONSTRAINT `FK_3nbmtg9bidshyo0yka62avgsq` FOREIGN KEY (`type_ID`) REFERENCES `YNU` (`ID`),
  CONSTRAINT `FK_jjbablfbjfhqpnn1temqn3gcf` FOREIGN KEY (`logby_ID`) REFERENCES `Councillors` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `OX_Both_Fill`
--

DROP TABLE IF EXISTS `OX_Both_Fill`;
/*!50001 DROP VIEW IF EXISTS `OX_Both_Fill`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `OX_Both_Fill` AS SELECT
 1 AS `Log_Name`,
  1 AS `Std_Log`,
  1 AS `Res_ID` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `OX_Night_Fill_Both`
--

DROP TABLE IF EXISTS `OX_Night_Fill_Both`;
/*!50001 DROP VIEW IF EXISTS `OX_Night_Fill_Both`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `OX_Night_Fill_Both` AS SELECT
 1 AS `Operator`,
  1 AS `Login_Name`,
  1 AS `Log_Name`,
  1 AS `Log_Date`,
  1 AS `Show_Day`,
  1 AS `Log_By`,
  1 AS `Counsellor`,
  1 AS `Expand` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `OX_Night_Pie`
--

DROP TABLE IF EXISTS `OX_Night_Pie`;
/*!50001 DROP VIEW IF EXISTS `OX_Night_Pie`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `OX_Night_Pie` AS SELECT
 1 AS `Log_Name`,
  1 AS `type` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `OX_Night_View`
--

DROP TABLE IF EXISTS `OX_Night_View`;
/*!50001 DROP VIEW IF EXISTS `OX_Night_View`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `OX_Night_View` AS SELECT
 1 AS `Res_ID`,
  1 AS `Login_Name`,
  1 AS `Log_By`,
  1 AS `Log_Date`,
  1 AS `Std_Log`,
  1 AS `Log_Entry`,
  1 AS `Log_Type`,
  1 AS `Log_Name`,
  1 AS `Res_Name`,
  1 AS `Counsellor` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Photo`
--

DROP TABLE IF EXISTS `Photo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Photo` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Photo_blob` mediumblob DEFAULT NULL,
  `Photo` varchar(250) DEFAULT NULL,
  `ID_Doc` varchar(250) DEFAULT NULL,
  `Med_Aid` varchar(250) DEFAULT NULL,
  `FirstName` varchar(50) DEFAULT NULL,
  `LastName` varchar(50) DEFAULT NULL,
  `Res_ID` varchar(10) DEFAULT NULL,
  `image_path` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`),
  KEY `idx_ResID` (`Res_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=351 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Process_Notes_SW`
--

DROP TABLE IF EXISTS `Process_Notes_SW`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Process_Notes_SW` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `SW_ID` int(11) DEFAULT NULL,
  `Clr_ID` int(11) DEFAULT NULL,
  `Note_Date` date DEFAULT NULL,
  `Note_Time` time DEFAULT NULL,
  `Individual_Session` mediumtext DEFAULT NULL,
  `Group_Interaction` mediumtext DEFAULT NULL,
  `Additional_Tasking` mediumtext DEFAULT NULL,
  `Family_Contact` mediumtext DEFAULT NULL,
  `Attach_File` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Process_Notes_weekly`
--

DROP TABLE IF EXISTS `Process_Notes_weekly`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Process_Notes_weekly` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `SW_ID` int(11) DEFAULT NULL,
  `Clr_ID` int(11) DEFAULT NULL,
  `Note_Date` date DEFAULT NULL,
  `Note_Time` time DEFAULT NULL,
  `Individual_Session` mediumtext DEFAULT NULL,
  `Group_Interaction` mediumtext DEFAULT NULL,
  `Additional_Tasking` mediumtext DEFAULT NULL,
  `Family_Contact` mediumtext DEFAULT NULL,
  `Publish` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=897 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Region`
--

DROP TABLE IF EXISTS `Region`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Region` (
  `Region_ID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `Country_ID` int(10) unsigned DEFAULT NULL,
  `Region` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`Region_ID`),
  KEY `region_ibfk_1` (`Country_ID`),
  CONSTRAINT `region_ibfk_1` FOREIGN KEY (`Country_ID`) REFERENCES `Country` (`Country_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4056 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Resident_Consumables`
--

DROP TABLE IF EXISTS `Resident_Consumables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Resident_Consumables` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `consumable_Item` int(11) NOT NULL,
  `Quantity` decimal(5,2) NOT NULL DEFAULT 1.00,
  `Clr` int(11) NOT NULL,
  `Jnl_Month` int(11) NOT NULL,
  `Jnl_Year` int(11) NOT NULL,
  `Mod_Date` datetime NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Resident_Count`
--

DROP TABLE IF EXISTS `Resident_Count`;
/*!50001 DROP VIEW IF EXISTS `Resident_Count`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Resident_Count` AS SELECT
 1 AS `Operator`,
  1 AS `HW_Beds_Total`,
  1 AS `HC_Beds_Total`,
  1 AS `Beds_Available`,
  1 AS `Primary_Beds_Total`,
  1 AS `MB_Beds_Total`,
  1 AS `Last_Update`,
  1 AS `Beds_HW`,
  1 AS `Beds_Fem`,
  1 AS `HC_Beds_Available`,
  1 AS `Primary_Beds_Available`,
  1 AS `SB_Beds_Available`,
  1 AS `HW_Beds_Available`,
  1 AS `All_Beds_Available`,
  1 AS `MH_Fem`,
  1 AS `HWH_Fem`,
  1 AS `Vol_Fem`,
  1 AS `Beds_Male`,
  1 AS `MH_Male`,
  1 AS `HWH_Male`,
  1 AS `Vol_Male`,
  1 AS `MH_Tot`,
  1 AS `HWH_Tot`,
  1 AS `Vol_Tot`,
  1 AS `Male_Tot`,
  1 AS `Female_Tot`,
  1 AS `Res_Tot` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Residents`
--

DROP TABLE IF EXISTS `Residents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Residents` (
  `Res_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Resident Name` varchar(50) DEFAULT NULL,
  `Local_Foriegn` varchar(50) DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL,
  `M_Status` varchar(50) DEFAULT NULL,
  `Children` varchar(50) DEFAULT NULL,
  `A_Date` timestamp NULL DEFAULT NULL,
  `D_Date` timestamp NULL DEFAULT NULL,
  `Drug_of_Choice` varchar(150) DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Lock` varchar(3) DEFAULT '0',
  `FirstName` varchar(50) DEFAULT NULL,
  `LastName` varchar(50) DEFAULT NULL,
  `Clr_ID` int(11) DEFAULT NULL,
  `FDKey` varchar(5) DEFAULT '0',
  `FDAttend` varchar(1) NOT NULL DEFAULT 'I',
  `Program_Type` varchar(10) NOT NULL DEFAULT '20',
  `Enq_ID` int(11) DEFAULT NULL,
  `Gym_Attend` bit(1) DEFAULT NULL,
  `Menu_Group` int(11) DEFAULT NULL,
  `Readmit_Date` datetime DEFAULT NULL,
  `SW_ID` int(11) DEFAULT NULL,
  `Case_Filed` date DEFAULT NULL,
  `Admission_Comment` mediumtext DEFAULT NULL,
  `Discharge_Comment` mediumtext DEFAULT NULL,
  `Discharge_Notice` date DEFAULT NULL,
  `Modifier` varchar(45) DEFAULT NULL,
  `Created` varchar(45) DEFAULT NULL,
  `photo_ID` int(11) NOT NULL DEFAULT 0,
  `Info_Sent` int(11) DEFAULT NULL,
  PRIMARY KEY (`Res_ID`),
  UNIQUE KEY `Res_Old_UNIQUE` (`Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`),
  UNIQUE KEY `Unique_Name` (`FirstName`,`LastName`),
  KEY `idx_Program_Type` (`Program_Type`),
  KEY `idx_Marketing` (`Program_Type`,`Enq_ID`),
  KEY `idx_Resid_ox` (`Res_ID`),
  KEY `ox_Res_ID` (`Res_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=5074 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`itmedia`@`%`*/ /*!50003 TRIGGER `Insert_Snapshot` AFTER INSERT ON `Residents` FOR EACH ROW begin
    
    replace into `Contact_Information` 
				(`Res_ID`)

select `a`.`Res_ID`
	from `papa`.`Residents` `a` 
	where `a`.`Enq_ID` = (select `ID` from `Enquiry` where `ID` = `a`.`Enq_ID`);

    replace into `Safekeeping` 
				(`Res_ID`)

select `a`.`Res_ID`
	from `papa`.`Residents` `a` 
	where `a`.`Enq_ID` = (select `ID` from `Enquiry` where `ID` = `a`.`Enq_ID`);

		replace into `Clr_Res_Snapshot` ( `Date`, `Res_ID`, `Clr_ID`, `Status` ) 
		select CURRENT_DATE, `Res_ID`, `Clr_ID`, `Status`
		from `papa`.`Residents` where `D_Date` is null;

			replace into 
			`HW_Residents` ( `HW_ID`, `HW_Name`, `HW_Location`, `HW_Account`, `D_Date`, `Res_ID` ) 
		select 
			concat('Res',`Res_ID`), concat(`FirstName`, ' ', `LastName`), '1', `Clr_ID`, `D_Date`, `Res_ID`
		from `papa`.`Residents` where `Status` = 4;

		replace into 
			`Loan` ( `Resident_ID`, `Media_ID` ) 
		select 
			`Res_ID`, '1'
		from 
			`papa`.`Residents` 
		where 
			`D_Date` is null
		and
			(`Status` = 3
			or
			`Status` = 4
			or
			`Status` = 28
			or
			`Status` = 29
			or
			`Status` = 34)
		and
			`Residents`.`Res_ID`
			not in
		(select
			`Resident_ID` from `Loan`);
    END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `Residents_Treatment_Goals`
--

DROP TABLE IF EXISTS `Residents_Treatment_Goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Residents_Treatment_Goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL,
  `Residents_Treatment_Goals` mediumtext DEFAULT NULL,
  `completed` datetime DEFAULT NULL,
  `Modified_By` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Rooms`
--

DROP TABLE IF EXISTS `Rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Rooms` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Zone` varchar(10) DEFAULT NULL,
  `Block` varchar(25) DEFAULT NULL,
  `Room` varchar(25) DEFAULT NULL,
  `Bed` varchar(10) DEFAULT NULL,
  `Res_ID` int(11) DEFAULT NULL,
  `Allocate_Date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `Rooms_Key` varchar(25) DEFAULT NULL,
  `Pivot` varchar(10) NOT NULL DEFAULT '1',
  `Roomname` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ResID` (`Res_ID`),
  UNIQUE KEY `Rooms_Key_UNIQUE` (`Rooms_Key`)
) ENGINE=InnoDB AUTO_INCREMENT=344 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `SW_P_Notes_Image`
--

DROP TABLE IF EXISTS `SW_P_Notes_Image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `SW_P_Notes_Image` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Social_Worker` int(11) DEFAULT NULL,
  `Filename` varchar(512) DEFAULT NULL,
  `Date_Added` date DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `S_Worker_Intake_Assess`
--

DROP TABLE IF EXISTS `S_Worker_Intake_Assess`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `S_Worker_Intake_Assess` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Medical_ID` int(11) NOT NULL,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `Assess_Date` date DEFAULT NULL,
  `Criminal_Record` mediumtext DEFAULT NULL,
  `Education` mediumtext DEFAULT NULL,
  `Age_Experiment` mediumtext DEFAULT NULL,
  `Why_Start` mediumtext DEFAULT NULL,
  `Family_Addiction` mediumtext DEFAULT NULL,
  `Stop_Query` mediumtext DEFAULT NULL,
  `Hospital_Query` mediumtext DEFAULT NULL,
  `Psych_Previous` mediumtext DEFAULT NULL,
  `Family_History` mediumtext DEFAULT NULL,
  `School_Work_History` mediumtext DEFAULT NULL,
  `Previous_Treatment` mediumtext DEFAULT NULL,
  `Criminal_History` mediumtext DEFAULT NULL,
  `Trauma_History` mediumtext DEFAULT NULL,
  `Home_Life_to_papa` mediumtext DEFAULT NULL,
  `Depression` mediumtext DEFAULT NULL,
  `Sleep_Patterns` mediumtext DEFAULT NULL,
  `Sleep_Meds` mediumtext DEFAULT NULL,
  `Strengths` mediumtext DEFAULT NULL,
  `Goals_Achieve` mediumtext DEFAULT NULL,
  `Immediate_Concerns` mediumtext DEFAULT NULL,
  `Risk_Assessment` mediumtext DEFAULT NULL,
  `General_Comments` mediumtext DEFAULT NULL,
  `Treatment_Recommendation_Goals` mediumtext DEFAULT NULL,
  `Eligible` mediumtext DEFAULT NULL,
  `Assessments_Complete` mediumtext DEFAULT NULL,
  `Sign_Date` date DEFAULT NULL,
  `SW_Signature` varchar(250) DEFAULT NULL,
  `SW_Name` varchar(250) DEFAULT NULL,
  `Mgmt_Signature` varchar(250) DEFAULT NULL,
  `Mgmt_Name` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Medical_ID_UNIQUE` (`Medical_ID`),
  UNIQUE KEY `Res_ID_UNIQUE` (`Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Safekeeping`
--

DROP TABLE IF EXISTS `Safekeeping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Safekeeping` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` varchar(45) DEFAULT NULL,
  `Enq_ID` varchar(45) DEFAULT NULL,
  `Date_In` date DEFAULT NULL,
  `Item` mediumtext DEFAULT NULL,
  `Signature_Resident_Safekeeping_In` varchar(250) DEFAULT NULL,
  `Signature_Staff_Safekeeping` varchar(250) DEFAULT NULL,
  `Date_Out` date DEFAULT NULL,
  `Signature_Resident_Safekeeping_Out` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4774 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Send_Email_Data`
--

DROP TABLE IF EXISTS `Send_Email_Data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Send_Email_Data` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `Subject` longtext DEFAULT NULL,
  `Message` longtext DEFAULT NULL,
  `Attachment` varchar(100) DEFAULT NULL,
  `cc1` varchar(100) DEFAULT NULL,
  `cc2` varchar(100) DEFAULT NULL,
  `bcc1` varchar(100) DEFAULT NULL,
  `bcc2` varchar(100) DEFAULT NULL,
  `Subject_Clr` varchar(100) DEFAULT NULL,
  `cc1_Clr` varchar(100) DEFAULT NULL,
  `cc2_Clr` varchar(100) DEFAULT NULL,
  `Message_a_Clr` longtext DEFAULT NULL,
  `Message_b_Clr` longtext DEFAULT NULL,
  `Message_c_Clr` longtext DEFAULT NULL,
  `Message_d_Clr` text DEFAULT NULL,
  `cc1_NS` mediumtext DEFAULT NULL,
  `cc2_NS` varchar(100) DEFAULT NULL,
  `Message_a_NS` text DEFAULT NULL,
  `Subject_NS` varchar(100) DEFAULT NULL,
  `Message_b_NS` text DEFAULT NULL,
  `Message_c_NS` text DEFAULT NULL,
  `Subject_NT` varchar(100) DEFAULT NULL,
  `Subject_ODT` varchar(100) DEFAULT NULL,
  `Subject_CT` varchar(100) DEFAULT NULL,
  `Task_NT` longtext DEFAULT NULL,
  `Cons_NT` varchar(100) DEFAULT NULL,
  `Iss_NT` varchar(100) DEFAULT NULL,
  `By_NT` varchar(100) DEFAULT NULL,
  `Mod_NT` varchar(100) DEFAULT NULL,
  `Period_NT` varchar(100) DEFAULT NULL,
  `Task_ODT` varchar(100) DEFAULT NULL,
  `Cons_ODT` varchar(100) DEFAULT NULL,
  `Iss_ODT` varchar(100) DEFAULT NULL,
  `By_ODT` varchar(100) DEFAULT NULL,
  `Period_ODT` varchar(100) DEFAULT NULL,
  `OD_ODT` varchar(100) DEFAULT NULL,
  `Mess_ODT` varchar(100) DEFAULT NULL,
  `Task_CT` varchar(100) DEFAULT NULL,
  `Cons_CT` varchar(100) DEFAULT NULL,
  `Att_CT` varchar(100) DEFAULT NULL,
  `Mess_CT` varchar(100) DEFAULT NULL,
  `SO_CT` varchar(100) DEFAULT NULL,
  `Mess_NT` varchar(100) DEFAULT NULL,
  `cc1_NT` varchar(100) DEFAULT NULL,
  `cc2_NT` varchar(100) DEFAULT NULL,
  `cc1_ODT` varchar(100) DEFAULT NULL,
  `cc2_ODT` varchar(100) DEFAULT NULL,
  `cc1_CT` varchar(100) DEFAULT NULL,
  `cc2_CT` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Sibling`
--

DROP TABLE IF EXISTS `Sibling`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Sibling` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Sibling_Gender` varchar(8) DEFAULT NULL,
  `Sibling_Age` varchar(8) DEFAULT NULL,
  `Sibling_Name` varchar(254) DEFAULT NULL,
  `Sibling_Deceased` varchar(8) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_UNIQUE` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Sixty_Stories`
--

DROP TABLE IF EXISTS `Sixty_Stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Sixty_Stories` (
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Start_Date` date DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Media_ID` varchar(256) DEFAULT '110',
  `Page` varchar(256) DEFAULT '60_stories',
  `Principles` mediumtext DEFAULT NULL,
  `Powerless` mediumtext DEFAULT NULL,
  `Unmanageable` mediumtext DEFAULT NULL,
  `Danger_1_When` mediumtext DEFAULT NULL,
  `Danger_1_Where` mediumtext DEFAULT NULL,
  `Danger_1_What` mediumtext DEFAULT NULL,
  `Danger_1_Howmuch` mediumtext DEFAULT NULL,
  `Danger_1_Withwho` mediumtext DEFAULT NULL,
  `Danger_1_Realise` mediumtext DEFAULT NULL,
  `Danger_2_When` mediumtext DEFAULT NULL,
  `Danger_2_Where` mediumtext DEFAULT NULL,
  `Danger_2_What` mediumtext DEFAULT NULL,
  `Danger_2_Howmuch` mediumtext DEFAULT NULL,
  `Danger_2_Withwho` mediumtext DEFAULT NULL,
  `Danger_2_Realise` mediumtext DEFAULT NULL,
  `Danger_3_When` mediumtext DEFAULT NULL,
  `Danger_3_Where` mediumtext DEFAULT NULL,
  `Danger_3_What` mediumtext DEFAULT NULL,
  `Danger_3_Howmuch` mediumtext DEFAULT NULL,
  `Danger_3_Withwho` mediumtext DEFAULT NULL,
  `Danger_3_Realise` mediumtext DEFAULT NULL,
  `Danger_4_When` mediumtext DEFAULT NULL,
  `Danger_4_Where` mediumtext DEFAULT NULL,
  `Danger_4_What` mediumtext DEFAULT NULL,
  `Danger_4_Howmuch` mediumtext DEFAULT NULL,
  `Danger_4_Withwho` mediumtext DEFAULT NULL,
  `Danger_4_Realise` mediumtext DEFAULT NULL,
  `Danger_5_When` mediumtext DEFAULT NULL,
  `Danger_5_Where` mediumtext DEFAULT NULL,
  `Danger_5_What` mediumtext DEFAULT NULL,
  `Danger_5_Howmuch` mediumtext DEFAULT NULL,
  `Danger_5_Withwho` mediumtext DEFAULT NULL,
  `Danger_5_Realise` mediumtext DEFAULT NULL,
  `Preoccupation_1_When` mediumtext DEFAULT NULL,
  `Preoccupation_1_Where` mediumtext DEFAULT NULL,
  `Preoccupation_1_What` mediumtext DEFAULT NULL,
  `Preoccupation_1_Howmuch` mediumtext DEFAULT NULL,
  `Preoccupation_1_Withwho` mediumtext DEFAULT NULL,
  `Preoccupation_1_Realise` mediumtext DEFAULT NULL,
  `Preoccupation_2_When` mediumtext DEFAULT NULL,
  `Preoccupation_2_Where` mediumtext DEFAULT NULL,
  `Preoccupation_2_What` mediumtext DEFAULT NULL,
  `Preoccupation_2_Howmuch` mediumtext DEFAULT NULL,
  `Preoccupation_2_Withwho` mediumtext DEFAULT NULL,
  `Preoccupation_2_Realise` mediumtext DEFAULT NULL,
  `Preoccupation_3_When` mediumtext DEFAULT NULL,
  `Preoccupation_3_Where` mediumtext DEFAULT NULL,
  `Preoccupation_3_What` mediumtext DEFAULT NULL,
  `Preoccupation_3_Howmuch` mediumtext DEFAULT NULL,
  `Preoccupation_3_Withwho` mediumtext DEFAULT NULL,
  `Preoccupation_3_Realise` mediumtext DEFAULT NULL,
  `Preoccupation_4_When` mediumtext DEFAULT NULL,
  `Preoccupation_4_Where` mediumtext DEFAULT NULL,
  `Preoccupation_4_What` mediumtext DEFAULT NULL,
  `Preoccupation_4_Howmuch` mediumtext DEFAULT NULL,
  `Preoccupation_4_Withwho` mediumtext DEFAULT NULL,
  `Preoccupation_4_Realise` mediumtext DEFAULT NULL,
  `Preoccupation_5_When` mediumtext DEFAULT NULL,
  `Preoccupation_5_Where` mediumtext DEFAULT NULL,
  `Preoccupation_5_What` mediumtext DEFAULT NULL,
  `Preoccupation_5_Howmuch` mediumtext DEFAULT NULL,
  `Preoccupation_5_Withwho` mediumtext DEFAULT NULL,
  `Preoccupation_5_Realise` mediumtext DEFAULT NULL,
  `Relapses_1_When` mediumtext DEFAULT NULL,
  `Relapses_1_Where` mediumtext DEFAULT NULL,
  `Relapses_1_What` mediumtext DEFAULT NULL,
  `Relapses_1_Howmuch` mediumtext DEFAULT NULL,
  `Relapses_1_Withwho` mediumtext DEFAULT NULL,
  `Relapses_1_Realise` mediumtext DEFAULT NULL,
  `Relapses_2_When` mediumtext DEFAULT NULL,
  `Relapses_2_Where` mediumtext DEFAULT NULL,
  `Relapses_2_What` mediumtext DEFAULT NULL,
  `Relapses_2_Howmuch` mediumtext DEFAULT NULL,
  `Relapses_2_Withwho` mediumtext DEFAULT NULL,
  `Relapses_2_Realise` mediumtext DEFAULT NULL,
  `Relapses_3_When` mediumtext DEFAULT NULL,
  `Relapses_3_Where` mediumtext DEFAULT NULL,
  `Relapses_3_What` mediumtext DEFAULT NULL,
  `Relapses_3_Howmuch` mediumtext DEFAULT NULL,
  `Relapses_3_Withwho` mediumtext DEFAULT NULL,
  `Relapses_3_Realise` mediumtext DEFAULT NULL,
  `Relapses_4_When` mediumtext DEFAULT NULL,
  `Relapses_4_Where` mediumtext DEFAULT NULL,
  `Relapses_4_What` mediumtext DEFAULT NULL,
  `Relapses_4_Howmuch` mediumtext DEFAULT NULL,
  `Relapses_4_Withwho` mediumtext DEFAULT NULL,
  `Relapses_4_Realise` mediumtext DEFAULT NULL,
  `Relapses_5_When` mediumtext DEFAULT NULL,
  `Relapses_5_Where` mediumtext DEFAULT NULL,
  `Relapses_5_What` mediumtext DEFAULT NULL,
  `Relapses_5_Howmuch` mediumtext DEFAULT NULL,
  `Relapses_5_Withwho` mediumtext DEFAULT NULL,
  `Relapses_5_Realise` mediumtext DEFAULT NULL,
  `Control_Attempt_1_When` mediumtext DEFAULT NULL,
  `Control_Attempt_1_Where` mediumtext DEFAULT NULL,
  `Control_Attempt_1_What` mediumtext DEFAULT NULL,
  `Control_Attempt_1_Howmuch` mediumtext DEFAULT NULL,
  `Control_Attempt_1_Withwho` mediumtext DEFAULT NULL,
  `Control_Attempt_1_Realise` mediumtext DEFAULT NULL,
  `Control_Attempt_2_When` mediumtext DEFAULT NULL,
  `Control_Attempt_2_Where` mediumtext DEFAULT NULL,
  `Control_Attempt_2_What` mediumtext DEFAULT NULL,
  `Control_Attempt_2_Howmuch` mediumtext DEFAULT NULL,
  `Control_Attempt_2_Withwho` mediumtext DEFAULT NULL,
  `Control_Attempt_2_Realise` mediumtext DEFAULT NULL,
  `Control_Attempt_3_When` mediumtext DEFAULT NULL,
  `Control_Attempt_3_Where` mediumtext DEFAULT NULL,
  `Control_Attempt_3_What` mediumtext DEFAULT NULL,
  `Control_Attempt_3_Howmuch` mediumtext DEFAULT NULL,
  `Control_Attempt_3_Withwho` mediumtext DEFAULT NULL,
  `Control_Attempt_3_Realise` mediumtext DEFAULT NULL,
  `Control_Attempt_4_When` mediumtext DEFAULT NULL,
  `Control_Attempt_4_Where` mediumtext DEFAULT NULL,
  `Control_Attempt_4_What` mediumtext DEFAULT NULL,
  `Control_Attempt_4_Howmuch` mediumtext DEFAULT NULL,
  `Control_Attempt_4_Withwho` mediumtext DEFAULT NULL,
  `Control_Attempt_4_Realise` mediumtext DEFAULT NULL,
  `Control_Attempt_5_When` mediumtext DEFAULT NULL,
  `Control_Attempt_5_Where` mediumtext DEFAULT NULL,
  `Control_Attempt_5_What` mediumtext DEFAULT NULL,
  `Control_Attempt_5_Howmuch` mediumtext DEFAULT NULL,
  `Control_Attempt_5_Withwho` mediumtext DEFAULT NULL,
  `Control_Attempt_5_Realise` mediumtext DEFAULT NULL,
  `Control_Loss_1_When` mediumtext DEFAULT NULL,
  `Control_Loss_1_Where` mediumtext DEFAULT NULL,
  `Control_Loss_1_What` mediumtext DEFAULT NULL,
  `Control_Loss_1_Howmuch` mediumtext DEFAULT NULL,
  `Control_Loss_1_Withwho` mediumtext DEFAULT NULL,
  `Control_Loss_1_Realise` mediumtext DEFAULT NULL,
  `Control_Loss_2_When` mediumtext DEFAULT NULL,
  `Control_Loss_2_Where` mediumtext DEFAULT NULL,
  `Control_Loss_2_What` mediumtext DEFAULT NULL,
  `Control_Loss_2_Howmuch` mediumtext DEFAULT NULL,
  `Control_Loss_2_Withwho` mediumtext DEFAULT NULL,
  `Control_Loss_2_Realise` mediumtext DEFAULT NULL,
  `Control_Loss_3_When` mediumtext DEFAULT NULL,
  `Control_Loss_3_Where` mediumtext DEFAULT NULL,
  `Control_Loss_3_What` mediumtext DEFAULT NULL,
  `Control_Loss_3_Howmuch` mediumtext DEFAULT NULL,
  `Control_Loss_3_Withwho` mediumtext DEFAULT NULL,
  `Control_Loss_3_Realise` mediumtext DEFAULT NULL,
  `Control_Loss_4_When` mediumtext DEFAULT NULL,
  `Control_Loss_4_Where` mediumtext DEFAULT NULL,
  `Control_Loss_4_What` mediumtext DEFAULT NULL,
  `Control_Loss_4_Howmuch` mediumtext DEFAULT NULL,
  `Control_Loss_4_Withwho` mediumtext DEFAULT NULL,
  `Control_Loss_4_Realise` mediumtext DEFAULT NULL,
  `Control_Loss_5_When` mediumtext DEFAULT NULL,
  `Control_Loss_5_Where` mediumtext DEFAULT NULL,
  `Control_Loss_5_What` mediumtext DEFAULT NULL,
  `Control_Loss_5_Howmuch` mediumtext DEFAULT NULL,
  `Control_Loss_5_Withwho` mediumtext DEFAULT NULL,
  `Control_Loss_5_Realise` mediumtext DEFAULT NULL,
  `Destructive_1_When` mediumtext DEFAULT NULL,
  `Destructive_1_Where` mediumtext DEFAULT NULL,
  `Destructive_1_What` mediumtext DEFAULT NULL,
  `Destructive_1_Howmuch` mediumtext DEFAULT NULL,
  `Destructive_1_Withwho` mediumtext DEFAULT NULL,
  `Destructive_1_Realise` mediumtext DEFAULT NULL,
  `Destructive_2_When` mediumtext DEFAULT NULL,
  `Destructive_2_Where` mediumtext DEFAULT NULL,
  `Destructive_2_What` mediumtext DEFAULT NULL,
  `Destructive_2_Howmuch` mediumtext DEFAULT NULL,
  `Destructive_2_Withwho` mediumtext DEFAULT NULL,
  `Destructive_2_Realise` mediumtext DEFAULT NULL,
  `Destructive_3_When` mediumtext DEFAULT NULL,
  `Destructive_3_Where` mediumtext DEFAULT NULL,
  `Destructive_3_What` mediumtext DEFAULT NULL,
  `Destructive_3_Howmuch` mediumtext DEFAULT NULL,
  `Destructive_3_Withwho` mediumtext DEFAULT NULL,
  `Destructive_3_Realise` mediumtext DEFAULT NULL,
  `Destructive_4_When` mediumtext DEFAULT NULL,
  `Destructive_4_Where` mediumtext DEFAULT NULL,
  `Destructive_4_What` mediumtext DEFAULT NULL,
  `Destructive_4_Howmuch` mediumtext DEFAULT NULL,
  `Destructive_4_Withwho` mediumtext DEFAULT NULL,
  `Destructive_4_Realise` mediumtext DEFAULT NULL,
  `Destructive_5_When` mediumtext DEFAULT NULL,
  `Destructive_5_Where` mediumtext DEFAULT NULL,
  `Destructive_5_What` mediumtext DEFAULT NULL,
  `Destructive_5_Howmuch` mediumtext DEFAULT NULL,
  `Destructive_5_Withwho` mediumtext DEFAULT NULL,
  `Destructive_5_Realise` mediumtext DEFAULT NULL,
  `Financial_1_When` mediumtext DEFAULT NULL,
  `Financial_1_Where` mediumtext DEFAULT NULL,
  `Financial_1_What` mediumtext DEFAULT NULL,
  `Financial_1_Howmuch` mediumtext DEFAULT NULL,
  `Financial_1_Withwho` mediumtext DEFAULT NULL,
  `Financial_1_Realise` mediumtext DEFAULT NULL,
  `Financial_2_When` mediumtext DEFAULT NULL,
  `Financial_2_Where` mediumtext DEFAULT NULL,
  `Financial_2_What` mediumtext DEFAULT NULL,
  `Financial_2_Howmuch` mediumtext DEFAULT NULL,
  `Financial_2_Withwho` mediumtext DEFAULT NULL,
  `Financial_2_Realise` mediumtext DEFAULT NULL,
  `Financial_3_When` mediumtext DEFAULT NULL,
  `Financial_3_Where` mediumtext DEFAULT NULL,
  `Financial_3_What` mediumtext DEFAULT NULL,
  `Financial_3_Howmuch` mediumtext DEFAULT NULL,
  `Financial_3_Withwho` mediumtext DEFAULT NULL,
  `Financial_3_Realise` mediumtext DEFAULT NULL,
  `Financial_4_When` mediumtext DEFAULT NULL,
  `Financial_4_Where` mediumtext DEFAULT NULL,
  `Financial_4_What` mediumtext DEFAULT NULL,
  `Financial_4_Howmuch` mediumtext DEFAULT NULL,
  `Financial_4_Withwho` mediumtext DEFAULT NULL,
  `Financial_4_Realise` mediumtext DEFAULT NULL,
  `Financial_5_When` mediumtext DEFAULT NULL,
  `Financial_5_Where` mediumtext DEFAULT NULL,
  `Financial_5_What` mediumtext DEFAULT NULL,
  `Financial_5_Howmuch` mediumtext DEFAULT NULL,
  `Financial_5_Withwho` mediumtext DEFAULT NULL,
  `Financial_5_Realise` mediumtext DEFAULT NULL,
  `Social_1_When` mediumtext DEFAULT NULL,
  `Social_1_Where` mediumtext DEFAULT NULL,
  `Social_1_What` mediumtext DEFAULT NULL,
  `Social_1_Howmuch` mediumtext DEFAULT NULL,
  `Social_1_Withwho` mediumtext DEFAULT NULL,
  `Social_1_Realise` mediumtext DEFAULT NULL,
  `Social_2_When` mediumtext DEFAULT NULL,
  `Social_2_Where` mediumtext DEFAULT NULL,
  `Social_2_What` mediumtext DEFAULT NULL,
  `Social_2_Howmuch` mediumtext DEFAULT NULL,
  `Social_2_Withwho` mediumtext DEFAULT NULL,
  `Social_2_Realise` mediumtext DEFAULT NULL,
  `Social_3_When` mediumtext DEFAULT NULL,
  `Social_3_Where` mediumtext DEFAULT NULL,
  `Social_3_What` mediumtext DEFAULT NULL,
  `Social_3_Howmuch` mediumtext DEFAULT NULL,
  `Social_3_Withwho` mediumtext DEFAULT NULL,
  `Social_3_Realise` mediumtext DEFAULT NULL,
  `Social_4_When` mediumtext DEFAULT NULL,
  `Social_4_Where` mediumtext DEFAULT NULL,
  `Social_4_What` mediumtext DEFAULT NULL,
  `Social_4_Howmuch` mediumtext DEFAULT NULL,
  `Social_4_Withwho` mediumtext DEFAULT NULL,
  `Social_4_Realise` mediumtext DEFAULT NULL,
  `Social_5_When` mediumtext DEFAULT NULL,
  `Social_5_Where` mediumtext DEFAULT NULL,
  `Social_5_What` mediumtext DEFAULT NULL,
  `Social_5_Howmuch` mediumtext DEFAULT NULL,
  `Social_5_Withwho` mediumtext DEFAULT NULL,
  `Social_5_Realise` mediumtext DEFAULT NULL,
  `Family_1_When` mediumtext DEFAULT NULL,
  `Family_1_Where` mediumtext DEFAULT NULL,
  `Family_1_What` mediumtext DEFAULT NULL,
  `Family_1_Howmuch` mediumtext DEFAULT NULL,
  `Family_1_Withwho` mediumtext DEFAULT NULL,
  `Family_1_Realise` mediumtext DEFAULT NULL,
  `Family_2_When` mediumtext DEFAULT NULL,
  `Family_2_Where` mediumtext DEFAULT NULL,
  `Family_2_What` mediumtext DEFAULT NULL,
  `Family_2_Howmuch` mediumtext DEFAULT NULL,
  `Family_2_Withwho` mediumtext DEFAULT NULL,
  `Family_2_Realise` mediumtext DEFAULT NULL,
  `Family_3_When` mediumtext DEFAULT NULL,
  `Family_3_Where` mediumtext DEFAULT NULL,
  `Family_3_What` mediumtext DEFAULT NULL,
  `Family_3_Howmuch` mediumtext DEFAULT NULL,
  `Family_3_Withwho` mediumtext DEFAULT NULL,
  `Family_3_Realise` mediumtext DEFAULT NULL,
  `Family_4_When` mediumtext DEFAULT NULL,
  `Family_4_Where` mediumtext DEFAULT NULL,
  `Family_4_What` mediumtext DEFAULT NULL,
  `Family_4_Howmuch` mediumtext DEFAULT NULL,
  `Family_4_Withwho` mediumtext DEFAULT NULL,
  `Family_4_Realise` mediumtext DEFAULT NULL,
  `Family_5_When` mediumtext DEFAULT NULL,
  `Family_5_Where` mediumtext DEFAULT NULL,
  `Family_5_What` mediumtext DEFAULT NULL,
  `Family_5_Howmuch` mediumtext DEFAULT NULL,
  `Family_5_Withwho` mediumtext DEFAULT NULL,
  `Family_5_Realise` mediumtext DEFAULT NULL,
  `Health_1_When` mediumtext DEFAULT NULL,
  `Health_1_Where` mediumtext DEFAULT NULL,
  `Health_1_What` mediumtext DEFAULT NULL,
  `Health_1_Howmuch` mediumtext DEFAULT NULL,
  `Health_1_Withwho` mediumtext DEFAULT NULL,
  `Health_1_Realise` mediumtext DEFAULT NULL,
  `Health_2_When` mediumtext DEFAULT NULL,
  `Health_2_Where` mediumtext DEFAULT NULL,
  `Health_2_What` mediumtext DEFAULT NULL,
  `Health_2_Howmuch` mediumtext DEFAULT NULL,
  `Health_2_Withwho` mediumtext DEFAULT NULL,
  `Health_2_Realise` mediumtext DEFAULT NULL,
  `Health_3_When` mediumtext DEFAULT NULL,
  `Health_3_Where` mediumtext DEFAULT NULL,
  `Health_3_What` mediumtext DEFAULT NULL,
  `Health_3_Howmuch` mediumtext DEFAULT NULL,
  `Health_3_Withwho` mediumtext DEFAULT NULL,
  `Health_3_Realise` mediumtext DEFAULT NULL,
  `Health_4_When` mediumtext DEFAULT NULL,
  `Health_4_Where` mediumtext DEFAULT NULL,
  `Health_4_What` mediumtext DEFAULT NULL,
  `Health_4_Howmuch` mediumtext DEFAULT NULL,
  `Health_4_Withwho` mediumtext DEFAULT NULL,
  `Health_4_Realise` mediumtext DEFAULT NULL,
  `Health_5_When` mediumtext DEFAULT NULL,
  `Health_5_Where` mediumtext DEFAULT NULL,
  `Health_5_What` mediumtext DEFAULT NULL,
  `Health_5_Howmuch` mediumtext DEFAULT NULL,
  `Health_5_Withwho` mediumtext DEFAULT NULL,
  `Health_5_Realise` mediumtext DEFAULT NULL,
  `Work_1_When` mediumtext DEFAULT NULL,
  `Work_1_Where` mediumtext DEFAULT NULL,
  `Work_1_What` mediumtext DEFAULT NULL,
  `Work_1_Howmuch` mediumtext DEFAULT NULL,
  `Work_1_Withwho` mediumtext DEFAULT NULL,
  `Work_1_Realise` mediumtext DEFAULT NULL,
  `Work_2_When` mediumtext DEFAULT NULL,
  `Work_2_Where` mediumtext DEFAULT NULL,
  `Work_2_What` mediumtext DEFAULT NULL,
  `Work_2_Howmuch` mediumtext DEFAULT NULL,
  `Work_2_Withwho` mediumtext DEFAULT NULL,
  `Work_2_Realise` mediumtext DEFAULT NULL,
  `Work_3_When` mediumtext DEFAULT NULL,
  `Work_3_Where` mediumtext DEFAULT NULL,
  `Work_3_What` mediumtext DEFAULT NULL,
  `Work_3_Howmuch` mediumtext DEFAULT NULL,
  `Work_3_Withwho` mediumtext DEFAULT NULL,
  `Work_3_Realise` mediumtext DEFAULT NULL,
  `Work_4_When` mediumtext DEFAULT NULL,
  `Work_4_Where` mediumtext DEFAULT NULL,
  `Work_4_What` mediumtext DEFAULT NULL,
  `Work_4_Howmuch` mediumtext DEFAULT NULL,
  `Work_4_Withwho` mediumtext DEFAULT NULL,
  `Work_4_Realise` mediumtext DEFAULT NULL,
  `Work_5_When` mediumtext DEFAULT NULL,
  `Work_5_Where` mediumtext DEFAULT NULL,
  `Work_5_What` mediumtext DEFAULT NULL,
  `Work_5_Howmuch` mediumtext DEFAULT NULL,
  `Work_5_Withwho` mediumtext DEFAULT NULL,
  `Work_5_Realise` mediumtext DEFAULT NULL,
  `Spiritual_1_When` mediumtext DEFAULT NULL,
  `Spiritual_1_Where` mediumtext DEFAULT NULL,
  `Spiritual_1_What` mediumtext DEFAULT NULL,
  `Spiritual_1_Howmuch` mediumtext DEFAULT NULL,
  `Spiritual_1_Withwho` mediumtext DEFAULT NULL,
  `Spiritual_1_Realise` mediumtext DEFAULT NULL,
  `Spiritual_2_When` mediumtext DEFAULT NULL,
  `Spiritual_2_Where` mediumtext DEFAULT NULL,
  `Spiritual_2_What` mediumtext DEFAULT NULL,
  `Spiritual_2_Howmuch` mediumtext DEFAULT NULL,
  `Spiritual_2_Withwho` mediumtext DEFAULT NULL,
  `Spiritual_2_Realise` mediumtext DEFAULT NULL,
  `Spiritual_3_When` mediumtext DEFAULT NULL,
  `Spiritual_3_Where` mediumtext DEFAULT NULL,
  `Spiritual_3_What` mediumtext DEFAULT NULL,
  `Spiritual_3_Howmuch` mediumtext DEFAULT NULL,
  `Spiritual_3_Withwho` mediumtext DEFAULT NULL,
  `Spiritual_3_Realise` mediumtext DEFAULT NULL,
  `Spiritual_4_When` mediumtext DEFAULT NULL,
  `Spiritual_4_Where` mediumtext DEFAULT NULL,
  `Spiritual_4_What` mediumtext DEFAULT NULL,
  `Spiritual_4_Howmuch` mediumtext DEFAULT NULL,
  `Spiritual_4_Withwho` mediumtext DEFAULT NULL,
  `Spiritual_4_Realise` mediumtext DEFAULT NULL,
  `Spiritual_5_When` mediumtext DEFAULT NULL,
  `Spiritual_5_Where` mediumtext DEFAULT NULL,
  `Spiritual_5_What` mediumtext DEFAULT NULL,
  `Spiritual_5_Howmuch` mediumtext DEFAULT NULL,
  `Spiritual_5_Withwho` mediumtext DEFAULT NULL,
  `Spiritual_5_Realise` mediumtext DEFAULT NULL,
  `Fears` mediumtext DEFAULT NULL,
  `Old_ways` mediumtext DEFAULT NULL,
  `Avoid` mediumtext DEFAULT NULL,
  `Change` mediumtext DEFAULT NULL,
  `Different` mediumtext DEFAULT NULL,
  `Marker_Comments` mediumtext DEFAULT NULL,
  `Marker` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Sponsor_calls_adhoc`
--

DROP TABLE IF EXISTS `Sponsor_calls_adhoc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Sponsor_calls_adhoc` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Clr_ID` int(11) DEFAULT NULL,
  `Note_Date` date DEFAULT NULL,
  `Note_Time` time DEFAULT NULL,
  `Call_Content` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=114 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Squarespace`
--

DROP TABLE IF EXISTS `Squarespace`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Squarespace` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Date` varchar(512) DEFAULT NULL,
  `RAW` mediumtext DEFAULT NULL,
  `HTML` mediumtext DEFAULT NULL,
  `Message` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_UNIQUE` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`itmedia`@`192.168.0.27`*/ /*!50003 TRIGGER `papa`.`Squarespace_AFTER_INSERT` AFTER INSERT ON `Squarespace` FOR EACH ROW
BEGIN
INSERT INTO `Enquiry` 
(`FirstName`, 
`LastName`, 
`Male_Female`, 
`Age`,
`Marketing_Platform`,
`Enq_Officer`,
`Clr_Sig`)
SELECT 
    substring_index(substring_index(`Message`, 'Subject:', -1), 'Message:', 1) as `FirstName`,
	substring_index(substring_index(`Message`, 'Name:', -1), 'Phone:', 1) as `LastName`,
    'NoCheck' as `Male_Female`,
    '99' as `Age`,
    '6' as `Marketing_Platform`,
    '107' as `Enq_Officer`,
    'Squarespace.png' as `Clr_Sig`
FROM `Squarespace`
ORDER BY `ID` desc
LIMIT 1;

INSERT INTO `papa`.`Application` 
(`Enq_ID`, `Created`)
select
	max(ID) as `Enq_ID`,
    DATE(now()) as `Created`
from
	Enquiry;
    
    INSERT INTO `Contact_Information` 
(`Created`, 
`Enq_ID`,
`Cont1_Name`,
`Cont1_MNumber`,
`Cont1_EMail`)
select
    `Created`,
	`Enq_ID`,
    `Cont1_Name`,
	`Cont1_MNumber`,
	`Cont1_EMail`
from
	`Squarespace_contactlist`;
    
INSERT INTO `Medical`
(`Enq_ID`,
`Notes`, `Created`)
select
	`Enq_ID`,
    `Notes`,
    `Created`
from
	`Squarespace_contactlist`;

INSERT INTO `Admission_Checklist`
(`Enq_ID`, `A_Date`, `Accompanied_By`, `Contact_No`) 
select
    `Enq_ID`,
    `Created`,
	`Cont1_Name`,
	`Cont1_MNumber`
from
	`Squarespace_contactlist`;
    
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Temporary table structure for view `Squarespace_contactlist`
--

DROP TABLE IF EXISTS `Squarespace_contactlist`;
/*!50001 DROP VIEW IF EXISTS `Squarespace_contactlist`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Squarespace_contactlist` AS SELECT
 1 AS `header`,
  1 AS `Created`,
  1 AS `Cont1_Name`,
  1 AS `Cont1_MNumber`,
  1 AS `Notes`,
  1 AS `Cont1_EMail`,
  1 AS `Enq_ID` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Status`
--

DROP TABLE IF EXISTS `Status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Status` (
  `Status` varchar(100) DEFAULT NULL,
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Status_Loc`
--

DROP TABLE IF EXISTS `Status_Loc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Status_Loc` (
  `Status_Loc` varchar(100) DEFAULT NULL,
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `House_Check` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=102 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Std_Log`
--

DROP TABLE IF EXISTS `Std_Log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Std_Log` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `Std_log` varchar(100) DEFAULT NULL,
  `Std_desc` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Step1_lifestory`
--

DROP TABLE IF EXISTS `Step1_lifestory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Step1_lifestory` (
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Start_Date` date DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Media_ID` varchar(256) DEFAULT '1',
  `Page` varchar(256) DEFAULT 'Life_Story',
  `egg` mediumtext DEFAULT NULL,
  `Admit` varchar(256) DEFAULT NULL,
  `Struggle` varchar(256) DEFAULT NULL,
  `Help` varchar(256) DEFAULT NULL,
  `Serve` varchar(256) DEFAULT NULL,
  `Cry` varchar(256) DEFAULT NULL,
  `Counsel` varchar(256) DEFAULT NULL,
  `Blame` varchar(256) DEFAULT NULL,
  `Mask` varchar(256) DEFAULT NULL,
  `Judge` varchar(256) DEFAULT NULL,
  `Doctor` varchar(256) DEFAULT NULL,
  `Namecourage1` varchar(256) DEFAULT NULL,
  `Nameis` varchar(256) DEFAULT NULL,
  `Reaction` mediumtext DEFAULT NULL,
  `Understanding` mediumtext DEFAULT NULL,
  `Addiction` mediumtext DEFAULT NULL,
  `Unmanageability` mediumtext DEFAULT NULL,
  `We` mediumtext DEFAULT NULL,
  `Spendday` mediumtext DEFAULT NULL,
  `Spendweek` mediumtext DEFAULT NULL,
  `Spendmonth` mediumtext DEFAULT NULL,
  `Spendyear` mediumtext DEFAULT NULL,
  `Multiply` mediumtext DEFAULT NULL,
  `Study` mediumtext DEFAULT NULL,
  `Cars` mediumtext DEFAULT NULL,
  `Stolen` mediumtext DEFAULT NULL,
  `Bank` mediumtext DEFAULT NULL,
  `Treatment` mediumtext DEFAULT NULL,
  `Lent` mediumtext DEFAULT NULL,
  `Total` mediumtext DEFAULT NULL,
  `Accepted` varchar(3) DEFAULT '0',
  `Feelings` mediumtext DEFAULT NULL,
  `Realised` mediumtext DEFAULT NULL,
  `Traits` mediumtext DEFAULT NULL,
  `Control` varchar(3) DEFAULT '0',
  `Anger` varchar(3) DEFAULT '0',
  `Isolate` varchar(3) DEFAULT '0',
  `Insecure` varchar(3) DEFAULT '0',
  `Fear` varchar(3) DEFAULT '0',
  `Anxiety` varchar(3) DEFAULT '0',
  `Self` varchar(3) DEFAULT '0',
  `Perfect` varchar(3) DEFAULT '0',
  `Manipulate` varchar(3) DEFAULT '0',
  `Denial` varchar(3) DEFAULT '0',
  `Choice` varchar(3) DEFAULT '0',
  `Depression` varchar(3) DEFAULT '0',
  `Arrogance` varchar(3) DEFAULT '0',
  `Gambling` varchar(3) DEFAULT '0',
  `Porn` varchar(3) DEFAULT '0',
  `Exercise` varchar(3) DEFAULT '0',
  `Eat` varchar(3) DEFAULT '0',
  `Weight` varchar(3) DEFAULT '0',
  `Instant` varchar(3) DEFAULT '0',
  `Want` varchar(3) DEFAULT '0',
  `Accept` varchar(3) DEFAULT '0',
  `Sabotage` varchar(3) DEFAULT '0',
  `Toxic` varchar(3) DEFAULT '0',
  `Namecourage` varchar(256) DEFAULT NULL,
  `Story` longtext DEFAULT NULL,
  `Marker_Comments` mediumtext DEFAULT NULL,
  `Marker` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Step3_1`
--

DROP TABLE IF EXISTS `Step3_1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Step3_1` (
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Start_Date` date DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Media_ID` varchar(256) DEFAULT '5',
  `Page` varchar(256) DEFAULT 'Step3_1',
  `Ready_Surrender` varchar(256) DEFAULT NULL,
  `Reluctance` mediumtext DEFAULT NULL,
  `Fears` mediumtext DEFAULT NULL,
  `Consequences` mediumtext DEFAULT NULL,
  `Cost` mediumtext DEFAULT NULL,
  `Discussion` mediumtext DEFAULT NULL,
  `Control` mediumtext DEFAULT NULL,
  `Damage` mediumtext DEFAULT NULL,
  `Distance` mediumtext DEFAULT NULL,
  `Protected` mediumtext DEFAULT NULL,
  `Conscience` mediumtext DEFAULT NULL,
  `Guilt` mediumtext DEFAULT NULL,
  `Feelings` mediumtext DEFAULT NULL,
  `Battle` mediumtext DEFAULT NULL,
  `Ideas` mediumtext DEFAULT NULL,
  `Agree` mediumtext DEFAULT NULL,
  `Will` mediumtext DEFAULT NULL,
  `Ownway` mediumtext DEFAULT NULL,
  `Defensive` mediumtext DEFAULT NULL,
  `Important` mediumtext DEFAULT NULL,
  `Admit` mediumtext DEFAULT NULL,
  `Stubborn` mediumtext DEFAULT NULL,
  `Defeating` mediumtext DEFAULT NULL,
  `Disagree` mediumtext DEFAULT NULL,
  `Followed` mediumtext DEFAULT NULL,
  `Associate` mediumtext DEFAULT NULL,
  `Describeyou` mediumtext DEFAULT NULL,
  `Listen` mediumtext DEFAULT NULL,
  `Yourway` mediumtext DEFAULT NULL,
  `Controlhow` mediumtext DEFAULT NULL,
  `Speak` mediumtext DEFAULT NULL,
  `Point` mediumtext DEFAULT NULL,
  `Feedback` mediumtext DEFAULT NULL,
  `Direction` mediumtext DEFAULT NULL,
  `Trust` mediumtext DEFAULT NULL,
  `Past` mediumtext DEFAULT NULL,
  `Process` mediumtext DEFAULT NULL,
  `Impatience` mediumtext DEFAULT NULL,
  `Patience` mediumtext DEFAULT NULL,
  `Assess` mediumtext DEFAULT NULL,
  `Feel` mediumtext DEFAULT NULL,
  `Avoid` mediumtext DEFAULT NULL,
  `Immature` mediumtext DEFAULT NULL,
  `Behaviour` mediumtext DEFAULT NULL,
  `Help` varchar(256) DEFAULT NULL,
  `Counsellor` mediumtext DEFAULT NULL,
  `Give` varchar(256) DEFAULT NULL,
  `Receive` mediumtext DEFAULT NULL,
  `Confront` mediumtext DEFAULT NULL,
  `Power` mediumtext DEFAULT NULL,
  `Tellme` mediumtext DEFAULT NULL,
  `Resent` mediumtext DEFAULT NULL,
  `Justify` mediumtext DEFAULT NULL,
  `Path` mediumtext DEFAULT NULL,
  `Journey` varchar(256) DEFAULT NULL,
  `Walk` varchar(256) DEFAULT NULL,
  `Letgo` varchar(256) DEFAULT NULL,
  `Surrender` varchar(256) DEFAULT NULL,
  `Decision` varchar(256) DEFAULT NULL,
  `Marker_Comments` mediumtext DEFAULT NULL,
  `Marker` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Step3_2`
--

DROP TABLE IF EXISTS `Step3_2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Step3_2` (
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Start_Date` date DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Media_ID` varchar(256) DEFAULT '6',
  `Page` varchar(256) DEFAULT 'Step3_2',
  `Plan` mediumtext DEFAULT NULL,
  `Develop` mediumtext DEFAULT NULL,
  `See` mediumtext DEFAULT NULL,
  `Open` mediumtext DEFAULT NULL,
  `Mountain` mediumtext DEFAULT NULL,
  `Deeper` mediumtext DEFAULT NULL,
  `Commitments` mediumtext DEFAULT NULL,
  `Promises` mediumtext DEFAULT NULL,
  `Marker_Comments` mediumtext DEFAULT NULL,
  `Marker` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Step6_7`
--

DROP TABLE IF EXISTS `Step6_7`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Step6_7` (
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Start_Date` date DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Media_ID` varchar(256) DEFAULT '91',
  `Page` varchar(256) DEFAULT 'Step6_7',
  `Initial` mediumtext DEFAULT NULL,
  `Principles` mediumtext DEFAULT NULL,
  `Revelations` mediumtext DEFAULT NULL,
  `Overview` mediumtext DEFAULT NULL,
  `Aware` mediumtext DEFAULT NULL,
  `Guidance` mediumtext DEFAULT NULL,
  `Patterns` mediumtext DEFAULT NULL,
  `Deeper` mediumtext DEFAULT NULL,
  `Faith` mediumtext DEFAULT NULL,
  `BeAttitude_1` varchar(256) DEFAULT NULL,
  `BeAttitude_2` varchar(256) DEFAULT NULL,
  `BeAttitude_3` varchar(256) DEFAULT NULL,
  `BeAttitude_Mean` mediumtext DEFAULT NULL,
  `Apply` mediumtext DEFAULT NULL,
  `Compassion` mediumtext DEFAULT NULL,
  `SC_compassion` mediumtext DEFAULT NULL,
  `SC_help` mediumtext DEFAULT NULL,
  `SC_recovery` mediumtext DEFAULT NULL,
  `Concept` mediumtext DEFAULT NULL,
  `Parts` mediumtext DEFAULT NULL,
  `Struggle` mediumtext DEFAULT NULL,
  `Division` mediumtext DEFAULT NULL,
  `Respond` mediumtext DEFAULT NULL,
  `Portray` mediumtext DEFAULT NULL,
  `Portray_why` mediumtext DEFAULT NULL,
  `Hide` mediumtext DEFAULT NULL,
  `Service` mediumtext DEFAULT NULL,
  `Believe` mediumtext DEFAULT NULL,
  `Confident` mediumtext DEFAULT NULL,
  `Proportion` mediumtext DEFAULT NULL,
  `Prayer` mediumtext DEFAULT NULL,
  `Marker_Comments` mediumtext DEFAULT NULL,
  `Marker` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Stepwork_Group_Date`
--

DROP TABLE IF EXISTS `Stepwork_Group_Date`;
/*!50001 DROP VIEW IF EXISTS `Stepwork_Group_Date`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Stepwork_Group_Date` AS SELECT
 1 AS `Resident_ID`,
  1 AS `Loan_Date` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Stepwork_Modules`
--

DROP TABLE IF EXISTS `Stepwork_Modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Stepwork_Modules` (
  `module_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Module` varchar(45) NOT NULL DEFAULT 'In House',
  PRIMARY KEY (`module_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `Stepwork_Overdue`
--

DROP TABLE IF EXISTS `Stepwork_Overdue`;
/*!50001 DROP VIEW IF EXISTS `Stepwork_Overdue`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `Stepwork_Overdue` AS SELECT
 1 AS `Resident_ID`,
  1 AS `ID`,
  1 AS `Overdue` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Strengths`
--

DROP TABLE IF EXISTS `Strengths`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Strengths` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Strength` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Substance_Used`
--

DROP TABLE IF EXISTS `Substance_Used`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Substance_Used` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL,
  `Substance` varchar(5) DEFAULT NULL,
  `Substance_Other` mediumtext DEFAULT NULL,
  `started` int(11) DEFAULT NULL,
  `Last_Year` varchar(5) DEFAULT NULL,
  `How_Often` mediumtext DEFAULT NULL,
  `Modified_By` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=109 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Support`
--

DROP TABLE IF EXISTS `Support`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Support` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Support` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Third_Party`
--

DROP TABLE IF EXISTS `Third_Party`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Third_Party` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(250) DEFAULT NULL,
  `Contact` varchar(250) DEFAULT NULL,
  `Mobile` varchar(125) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `Address` mediumtext DEFAULT NULL,
  `Notes` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Town`
--

DROP TABLE IF EXISTS `Town`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Town` (
  `ID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `Country_ID` int(10) unsigned DEFAULT NULL,
  `Region_ID` int(10) unsigned DEFAULT NULL,
  `Town` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`ID`),
  KEY `town_ibfk_1` (`Region_ID`),
  CONSTRAINT `town_ibfk_1` FOREIGN KEY (`Region_ID`) REFERENCES `Region` (`Region_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3150680 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Treatment_Goals`
--

DROP TABLE IF EXISTS `Treatment_Goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Treatment_Goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL,
  `Treatment_Goals` mediumtext DEFAULT NULL,
  `completed` datetime DEFAULT NULL,
  `Modified_By` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Tuck_Acc`
--

DROP TABLE IF EXISTS `Tuck_Acc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Tuck_Acc` (
  `Tuck_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) NOT NULL,
  `Med_No` int(11) DEFAULT NULL,
  `Debit` decimal(16,2) DEFAULT 0.00,
  `Debit_Desc` varchar(100) DEFAULT NULL,
  `Credit` decimal(16,2) DEFAULT 0.00,
  `Credit_Desc` varchar(100) DEFAULT NULL,
  `Entry_Date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`Tuck_ID`),
  UNIQUE KEY `Tuck_ID_UNIQUE` (`Tuck_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=613 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Twenty_Secrets`
--

DROP TABLE IF EXISTS `Twenty_Secrets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Twenty_Secrets` (
  `Res_ID` int(11) NOT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Start_Date` date DEFAULT NULL,
  `Complete_Date` date DEFAULT NULL,
  `Redo_Date` date DEFAULT NULL,
  `Media_ID` varchar(256) DEFAULT '7',
  `Page` varchar(256) DEFAULT '20_secrets',
  `Secret_1` mediumtext DEFAULT NULL,
  `Secret_2` mediumtext DEFAULT NULL,
  `Secret_3` mediumtext DEFAULT NULL,
  `Secret_4` mediumtext DEFAULT NULL,
  `Secret_5` mediumtext DEFAULT NULL,
  `Secret_6` mediumtext DEFAULT NULL,
  `Secret_7` mediumtext DEFAULT NULL,
  `Secret_8` mediumtext DEFAULT NULL,
  `Secret_9` mediumtext DEFAULT NULL,
  `Secret_10` mediumtext DEFAULT NULL,
  `Secret_11` mediumtext DEFAULT NULL,
  `Secret_12` mediumtext DEFAULT NULL,
  `Secret_13` mediumtext DEFAULT NULL,
  `Secret_14` mediumtext DEFAULT NULL,
  `Secret_15` mediumtext DEFAULT NULL,
  `Secret_16` mediumtext DEFAULT NULL,
  `Secret_17` mediumtext DEFAULT NULL,
  `Secret_18` mediumtext DEFAULT NULL,
  `Secret_19` mediumtext DEFAULT NULL,
  `Secret_20` mediumtext DEFAULT NULL,
  `More_Secrets` mediumtext DEFAULT NULL,
  `Marker_Comments` mediumtext DEFAULT NULL,
  `Marker` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`Res_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Visits`
--

DROP TABLE IF EXISTS `Visits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Visits` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` varchar(45) DEFAULT NULL,
  `Enq_ID` varchar(45) DEFAULT NULL,
  `Date_Out` date DEFAULT NULL,
  `Time_Out` time DEFAULT NULL,
  `Date_In` date DEFAULT NULL,
  `Time_In` time DEFAULT NULL,
  `Visitor_Name` mediumtext DEFAULT NULL,
  `Visitor_Contact` varchar(250) DEFAULT NULL,
  `Visitor_Signature` varchar(250) DEFAULT NULL,
  `Resident_Signature` varchar(250) DEFAULT NULL,
  `Content_1` mediumtext DEFAULT NULL,
  `Content_2` mediumtext DEFAULT NULL,
  `Content_3` mediumtext DEFAULT NULL,
  `Content_4` mediumtext DEFAULT NULL,
  `Content_5` mediumtext DEFAULT NULL,
  `Content_6` mediumtext DEFAULT NULL,
  `Content_7` mediumtext DEFAULT NULL,
  `Date_Signed` date DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `Weaknesses`
--

DROP TABLE IF EXISTS `Weaknesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Weaknesses` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Weakness` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `YNU`
--

DROP TABLE IF EXISTS `YNU`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `YNU` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `YNU` varchar(100) DEFAULT NULL,
  `Admin_Status` varchar(45) DEFAULT NULL,
  `Fees` varchar(45) DEFAULT NULL,
  `sigtype` varchar(45) DEFAULT 'Resident',
  `Doc_Type` varchar(45) DEFAULT NULL,
  `Doc_Ext` varchar(45) DEFAULT NULL,
  `Doc_Name` varchar(250) DEFAULT NULL,
  `Gender` varchar(50) DEFAULT NULL,
  `Pass_Redo` varchar(100) DEFAULT NULL,
  `Bit` varchar(1) DEFAULT NULL,
  `Mod_Type` varchar(50) DEFAULT NULL,
  `Activity` varchar(100) DEFAULT NULL,
  `Log_Type` varchar(100) DEFAULT NULL,
  `Salutation` varchar(100) DEFAULT NULL,
  `Int_or_Process` varchar(100) DEFAULT NULL,
  `In_Out` varchar(10) DEFAULT NULL,
  `P_HW_Staff` varchar(100) DEFAULT NULL,
  `Extend` int(11) DEFAULT NULL,
  `Case_Week` varchar(45) DEFAULT NULL,
  `Disposition` varchar(100) DEFAULT NULL,
  `Marital` varchar(25) DEFAULT NULL,
  `Assess` int(11) DEFAULT NULL,
  `Meal` varchar(45) DEFAULT NULL,
  `Parents` varchar(45) DEFAULT NULL,
  `Status` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Disposition_UNIQUE` (`Disposition`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `roll_no` int(11) DEFAULT NULL,
  `resident` varchar(150) DEFAULT NULL,
  `attendance_status` varchar(45) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `date_modified` date DEFAULT NULL,
  `is_staff` varchar(3) DEFAULT NULL,
  `is_animal` varchar(3) DEFAULT NULL,
  `is_nightlog` varchar(3) DEFAULT NULL,
  `night_log_time` datetime DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `creator` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `singl_date` (`roll_no`,`date_created`,`is_staff`)
) ENGINE=InnoDB AUTO_INCREMENT=348 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `client`
--

DROP TABLE IF EXISTS `client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `client` (
  `client_id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(56) NOT NULL,
  `long_name` varchar(256) DEFAULT NULL,
  `reg_no` varchar(56) DEFAULT NULL,
  `footer_line_3` varchar(256) DEFAULT NULL,
  `tel_mobile` varchar(256) DEFAULT NULL,
  `tel_land` varchar(256) DEFAULT NULL,
  `email` varchar(256) DEFAULT NULL,
  `web` varchar(256) DEFAULT NULL,
  `post_code` varchar(56) DEFAULT NULL,
  `logo` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `craving_View`
--

DROP TABLE IF EXISTS `craving_View`;
/*!50001 DROP VIEW IF EXISTS `craving_View`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `craving_View` AS SELECT
 1 AS `Res_ID`,
  1 AS `FirstName`,
  1 AS `Message_a`,
  1 AS `Clr`,
  1 AS `Days`,
  1 AS `Cycle` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `employee_basics`
--

DROP TABLE IF EXISTS `employee_basics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_basics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `post` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `for_Discharge_concat`
--

DROP TABLE IF EXISTS `for_Discharge_concat`;
/*!50001 DROP VIEW IF EXISTS `for_Discharge_concat`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `for_Discharge_concat` AS SELECT
 1 AS `Res_ID`,
  1 AS `Enq_ID`,
  1 AS `Message_open`,
  1 AS `Header`,
  1 AS `Patient_Name`,
  1 AS `ID_Res_ID`,
  1 AS `A_Date`,
  1 AS `D_Date`,
  1 AS `Duration`,
  1 AS `Discharge_Comment`,
  1 AS `Clr`,
  1 AS `Referral` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `for_JSON_concat`
--

DROP TABLE IF EXISTS `for_JSON_concat`;
/*!50001 DROP VIEW IF EXISTS `for_JSON_concat`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `for_JSON_concat` AS SELECT
 1 AS `Res_ID`,
  1 AS `Enq_ID`,
  1 AS `Sender`,
  1 AS `Message_open`,
  1 AS `Header`,
  1 AS `Message`,
  1 AS `Receiver`,
  1 AS `CR`,
  1 AS `Patient_Name`,
  1 AS `ID_Res_ID`,
  1 AS `Gender`,
  1 AS `A_Date`,
  1 AS `Age`,
  1 AS `ID_No`,
  1 AS `Marital`,
  1 AS `Program`,
  1 AS `Clr`,
  1 AS `DofC`,
  1 AS `Contact_Name`,
  1 AS `Contact_Relation`,
  1 AS `Contact_Mobile`,
  1 AS `Contact_Email`,
  1 AS `Sponsor`,
  1 AS `Sponsor_Relation`,
  1 AS `Sponsor_Mobile`,
  1 AS `Sponsor_Email`,
  1 AS `Eating`,
  1 AS `Behaviour`,
  1 AS `Psyche`,
  1 AS `Previous`,
  1 AS `Previous_Doctor`,
  1 AS `Current_Meds`,
  1 AS `Chronic_Conditions`,
  1 AS `Chronic_Meds`,
  1 AS `Meds_72_Hrs`,
  1 AS `Reoccurring`,
  1 AS `Disability`,
  1 AS `Med_Aid`,
  1 AS `Med_Aid_No` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `json_concat_view`
--

DROP TABLE IF EXISTS `json_concat_view`;
/*!50001 DROP VIEW IF EXISTS `json_concat_view`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `json_concat_view` AS SELECT
 1 AS `Message` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `json_discharge_view`
--

DROP TABLE IF EXISTS `json_discharge_view`;
/*!50001 DROP VIEW IF EXISTS `json_discharge_view`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `json_discharge_view` AS SELECT
 1 AS `Message` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `letters`
--

DROP TABLE IF EXISTS `letters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `letters` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` varchar(125) NOT NULL,
  `name` varchar(500) DEFAULT NULL,
  `path` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `make_Disposition_json`
--

DROP TABLE IF EXISTS `make_Disposition_json`;
/*!50001 DROP VIEW IF EXISTS `make_Disposition_json`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `make_Disposition_json` AS SELECT
 1 AS `ID`,
  1 AS `EOfficer`,
  1 AS `FirstName`,
  1 AS `LastName`,
  1 AS `CallName`,
  1 AS `CallNumber`,
  1 AS `CallEmail`,
  1 AS `Edate`,
  1 AS `length` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `make_Stepwork_overdue_telegram`
--

DROP TABLE IF EXISTS `make_Stepwork_overdue_telegram`;
/*!50001 DROP VIEW IF EXISTS `make_Stepwork_overdue_telegram`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `make_Stepwork_overdue_telegram` AS SELECT
 1 AS `ID`,
  1 AS `Resident_ID`,
  1 AS `ResName`,
  1 AS `Loan_Date`,
  1 AS `Allocator`,
  1 AS `Redo_Date`,
  1 AS `Media_ID`,
  1 AS `Title`,
  1 AS `Loantime`,
  1 AS `Overdue`,
  1 AS `Due`,
  1 AS `loanredo`,
  1 AS `daytext`,
  1 AS `loandaytext` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `max_PNote_contact`
--

DROP TABLE IF EXISTS `max_PNote_contact`;
/*!50001 DROP VIEW IF EXISTS `max_PNote_contact`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `max_PNote_contact` AS SELECT
 1 AS `Res_ID`,
  1 AS `Family_Contact`,
  1 AS `Note_Date` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `monthly_progress_clr`
--

DROP TABLE IF EXISTS `monthly_progress_clr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `monthly_progress_clr` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `SW_ID` int(11) DEFAULT NULL,
  `Clr_ID` int(11) DEFAULT NULL,
  `Note_Date` date DEFAULT NULL,
  `Strengths` mediumtext DEFAULT NULL,
  `General_Progress` mediumtext DEFAULT NULL,
  `Achievements` mediumtext DEFAULT NULL,
  `Step_Work` mediumtext DEFAULT NULL,
  `Complications` mediumtext DEFAULT NULL,
  `Disciplinary` mediumtext DEFAULT NULL,
  `New_therapy_Goals` mediumtext DEFAULT NULL,
  `New_month_Goals` mediumtext DEFAULT NULL,
  `Family_Involvement` mediumtext DEFAULT NULL,
  `Medical_Treatment` mediumtext DEFAULT NULL,
  `Publish` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=346 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `old_Country`
--

DROP TABLE IF EXISTS `old_Country`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `old_Country` (
  `Country_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Country` varchar(250) NOT NULL,
  PRIMARY KEY (`Country_ID`),
  UNIQUE KEY `Country_UNIQUE` (`Country`),
  KEY `idx_Lookup` (`Country`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `old_Region`
--

DROP TABLE IF EXISTS `old_Region`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `old_Region` (
  `Region_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Region` varchar(250) NOT NULL,
  `Country_ID` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`Region_ID`),
  UNIQUE KEY `idx_Region` (`Region_ID`),
  KEY `idx_Region_lookup` (`Region`,`Country_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `old_Town`
--

DROP TABLE IF EXISTS `old_Town`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `old_Town` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Town` varchar(50) NOT NULL,
  `Region_ID` int(11) DEFAULT NULL,
  `Country_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `idx_Lookup` (`Region_ID`,`Town`,`Country_ID`),
  KEY `idx_update` (`Town`),
  CONSTRAINT `old_Town_ibfk_1` FOREIGN KEY (`Region_ID`) REFERENCES `old_Region` (`Region_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=205 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `pivot_Medical_PRN`
--

DROP TABLE IF EXISTS `pivot_Medical_PRN`;
/*!50001 DROP VIEW IF EXISTS `pivot_Medical_PRN`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `pivot_Medical_PRN` AS SELECT
 1 AS `Iss_Datetime`,
  1 AS `mnth`,
  1 AS `Res_ID`,
  1 AS `Name`,
  1 AS `Dose`,
  1 AS `Reason`,
  1 AS `SIgnature` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `pma__bookmark`
--

DROP TABLE IF EXISTS `pma__bookmark`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__bookmark` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Bookmarks';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__central_columns`
--

DROP TABLE IF EXISTS `pma__central_columns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL,
  PRIMARY KEY (`db_name`,`col_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Central list of columns';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__column_info`
--

DROP TABLE IF EXISTS `pma__column_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__column_info` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Column information for phpMyAdmin';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__designer_settings`
--

DROP TABLE IF EXISTS `pma__designer_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Settings related to Designer';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__export_templates`
--

DROP TABLE IF EXISTS `pma__export_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__export_templates` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Saved export templates';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__favorite`
--

DROP TABLE IF EXISTS `pma__favorite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Favorite tables';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__history`
--

DROP TABLE IF EXISTS `pma__history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `username` (`username`,`db`,`table`,`timevalue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='SQL history for phpMyAdmin';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__navigationhiding`
--

DROP TABLE IF EXISTS `pma__navigationhiding`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Hidden items of navigation tree';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__pdf_pages`
--

DROP TABLE IF EXISTS `pma__pdf_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_descr` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`page_nr`),
  KEY `db_name` (`db_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='PDF relation pages for phpMyAdmin';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__recent`
--

DROP TABLE IF EXISTS `pma__recent`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Recently accessed tables';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__relation`
--

DROP TABLE IF EXISTS `pma__relation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  KEY `foreign_field` (`foreign_db`,`foreign_table`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Relation table';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__savedsearches`
--

DROP TABLE IF EXISTS `pma__savedsearches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__savedsearches` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Saved searches';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__table_coords`
--

DROP TABLE IF EXISTS `pma__table_coords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float unsigned NOT NULL DEFAULT 0,
  `y` float unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Table coordinates for phpMyAdmin PDF output';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__table_info`
--

DROP TABLE IF EXISTS `pma__table_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`db_name`,`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Table information for phpMyAdmin';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__table_uiprefs`
--

DROP TABLE IF EXISTS `pma__table_uiprefs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`username`,`db_name`,`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Tables'' UI preferences';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__tracking`
--

DROP TABLE IF EXISTS `pma__tracking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) unsigned NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(10) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`db_name`,`table_name`,`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Database changes tracking for phpMyAdmin';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__userconfig`
--

DROP TABLE IF EXISTS `pma__userconfig`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='User preferences storage for phpMyAdmin';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__usergroups`
--

DROP TABLE IF EXISTS `pma__usergroups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N',
  PRIMARY KEY (`usergroup`,`tab`,`allowed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='User groups with configured menu items';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pma__users`
--

DROP TABLE IF EXISTS `pma__users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL,
  PRIMARY KEY (`username`,`usergroup`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin COMMENT='Users and their assignments to user groups';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `remaining_Stepwork`
--

DROP TABLE IF EXISTS `remaining_Stepwork`;
/*!50001 DROP VIEW IF EXISTS `remaining_Stepwork`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `remaining_Stepwork` AS SELECT
 1 AS `Res_ID`,
  1 AS `Media_ID`,
  1 AS `Title`,
  1 AS `Loantime` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `send_Enquiry`
--

DROP TABLE IF EXISTS `send_Enquiry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `send_Enquiry` (
  `ID` int(11) NOT NULL,
  `ID_Res_ID` varchar(45) DEFAULT NULL,
  `Line1` longtext DEFAULT NULL,
  `Cont1_Name` varchar(250) DEFAULT NULL,
  `Cont1_EMail` mediumtext DEFAULT NULL,
  `Subject` mediumtext DEFAULT NULL,
  `Line2` longtext DEFAULT NULL,
  `Line3` longtext DEFAULT NULL,
  `Line4` longtext DEFAULT NULL,
  `Line5` longtext DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_Res_ID_UNIQUE` (`ID_Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `send_Enquiry_backup`
--

DROP TABLE IF EXISTS `send_Enquiry_backup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `send_Enquiry_backup` (
  `ID` int(11) NOT NULL,
  `ID_Res_ID` varchar(45) DEFAULT NULL,
  `Line1` longtext DEFAULT NULL,
  `Cont1_Name` varchar(250) DEFAULT NULL,
  `Cont1_EMail` mediumtext DEFAULT NULL,
  `Subject` mediumtext DEFAULT NULL,
  `Line2` longtext DEFAULT NULL,
  `Line3` longtext DEFAULT NULL,
  `Line4` longtext DEFAULT NULL,
  `Line5` longtext DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_Res_ID_UNIQUE` (`ID_Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `send_Enquiry_use`
--

DROP TABLE IF EXISTS `send_Enquiry_use`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `send_Enquiry_use` (
  `ID` int(11) NOT NULL,
  `ID_Res_ID` varchar(45) DEFAULT NULL,
  `Line1` longtext DEFAULT NULL,
  `paragraph` mediumtext DEFAULT NULL,
  `Salutation` varchar(150) DEFAULT NULL,
  `Cont1_Name` varchar(250) DEFAULT NULL,
  `Cont1_EMail` mediumtext DEFAULT NULL,
  `Subject` mediumtext DEFAULT NULL,
  `Message` longtext DEFAULT NULL,
  `Line2` longtext DEFAULT NULL,
  `Line3` longtext DEFAULT NULL,
  `Line4` longtext DEFAULT NULL,
  `footer` mediumtext DEFAULT NULL,
  `Line5` longtext DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `Pointer` mediumtext DEFAULT NULL,
  `Tail` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ID_Res_ID_UNIQUE` (`ID_Res_ID`),
  UNIQUE KEY `Enq_ID_UNIQUE` (`Enq_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `send_JSON_data`
--

DROP TABLE IF EXISTS `send_JSON_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `send_JSON_data` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` varchar(45) DEFAULT NULL,
  `Enq_ID` varchar(45) DEFAULT NULL,
  `Sender` varchar(250) DEFAULT NULL,
  `Receiver_open` mediumtext DEFAULT NULL,
  `Receiver` varchar(250) DEFAULT NULL,
  `Receiver_close` mediumtext DEFAULT NULL,
  `Header` mediumtext DEFAULT NULL,
  `UUID_open` mediumtext DEFAULT NULL,
  `UUID` mediumtext DEFAULT NULL,
  `UUID_close` mediumtext DEFAULT NULL,
  `Message_open` mediumtext DEFAULT NULL,
  `Message` longtext DEFAULT NULL,
  `Message_close` mediumtext DEFAULT NULL,
  `Tail` mediumtext DEFAULT NULL,
  `Field_end` varchar(45) DEFAULT NULL,
  `bold_italic` varchar(45) DEFAULT NULL,
  `bold` varchar(45) DEFAULT NULL,
  `italic` varchar(45) DEFAULT NULL,
  `comma` varchar(45) DEFAULT NULL,
  `period` varchar(45) DEFAULT NULL,
  `colon` varchar(45) DEFAULT NULL,
  `apostrophe` varchar(45) DEFAULT NULL,
  `inverted_commas` varchar(45) DEFAULT NULL,
  `CR` varchar(45) DEFAULT NULL,
  `space` varchar(45) DEFAULT NULL,
  `logo` varchar(45) DEFAULT NULL,
  `hyphen` varchar(45) DEFAULT NULL,
  `ampersand` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `send_Reset_pw`
--

DROP TABLE IF EXISTS `send_Reset_pw`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `send_Reset_pw` (
  `ID` int(11) NOT NULL,
  `Subject` mediumtext DEFAULT NULL,
  `Line1` longtext DEFAULT NULL,
  `Cont1_Name` varchar(250) DEFAULT NULL,
  `Cont1_EMail` mediumtext DEFAULT NULL,
  `Line2` longtext DEFAULT NULL,
  `password` mediumtext DEFAULT NULL,
  `Line3` longtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `signatures`
--

DROP TABLE IF EXISTS `signatures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `signatures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `signator` varchar(255) NOT NULL,
  `Enq_ID` varchar(10) NOT NULL DEFAULT '99',
  `signature` text DEFAULT NULL,
  `sig_hash` longtext DEFAULT NULL,
  `ip` varchar(46) DEFAULT NULL,
  `created` int(11) DEFAULT NULL,
  `is_res_sig` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `signator_UNIQUE` (`signator`),
  UNIQUE KEY `res_sig` (`Enq_ID`,`is_res_sig`)
) ENGINE=InnoDB AUTO_INCREMENT=190 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `social_monthly_assessment`
--

DROP TABLE IF EXISTS `social_monthly_assessment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_monthly_assessment` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Res_ID` int(11) DEFAULT NULL,
  `Enq_ID` int(11) DEFAULT NULL,
  `SW_ID` int(11) DEFAULT NULL,
  `Clr_ID` int(11) DEFAULT NULL,
  `Note_Date` date DEFAULT NULL,
  `Note_Time` time DEFAULT NULL,
  `Progress_resident` mediumtext DEFAULT NULL,
  `Progress_sw` mediumtext DEFAULT NULL,
  `Recommendations` mediumtext DEFAULT NULL,
  `Other` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `t`
--

DROP TABLE IF EXISTS `t`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `t` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `datetimecol` datetime DEFAULT NULL,
  `log` mediumtext DEFAULT NULL,
  `datecol` date GENERATED ALWAYS AS (cast(`datetimecol` as date)) STORED,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `datecol` (`datecol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `file_path` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fname` varchar(255) DEFAULT NULL,
  `lname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(300) DEFAULT NULL,
  `contactno` varchar(255) DEFAULT NULL,
  `posting_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `v_checklist`
--

DROP TABLE IF EXISTS `v_checklist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `v_checklist` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `vehicle` int(11) NOT NULL,
  `Res_ID` int(11) NOT NULL,
  `c_date` datetime NOT NULL,
  `mileage` int(11) NOT NULL,
  `suspension` varchar(45) DEFAULT NULL,
  `tyres` varchar(45) DEFAULT NULL,
  `tread` varchar(45) DEFAULT NULL,
  `tax` varchar(45) DEFAULT NULL,
  `damage` varchar(45) DEFAULT NULL,
  `cracks` varchar(45) DEFAULT NULL,
  `oil` varchar(45) DEFAULT NULL,
  `washer` varchar(45) DEFAULT NULL,
  `spare` varchar(45) DEFAULT NULL,
  `triangle` varchar(45) DEFAULT NULL,
  `firstaid` varchar(45) DEFAULT NULL,
  `bags` varchar(45) DEFAULT NULL,
  `ropes` varchar(45) DEFAULT NULL,
  `clean` varchar(45) DEFAULT NULL,
  `odours` varchar(45) DEFAULT NULL,
  `fuel` varchar(45) DEFAULT NULL,
  `lights` varchar(45) DEFAULT NULL,
  `card` varchar(45) DEFAULT NULL,
  `phone` varchar(45) DEFAULT NULL,
  `notes` mediumtext DEFAULT NULL,
  `uploaded` varchar(250) DEFAULT NULL,
  `image` longblob DEFAULT NULL,
  `chart` longtext DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `veh_id` int(11) NOT NULL AUTO_INCREMENT,
  `reg_no` varchar(25) DEFAULT NULL,
  `vin_no` varchar(125) DEFAULT NULL,
  `year` varchar(4) DEFAULT NULL,
  `make` varchar(45) DEFAULT NULL,
  `model` varchar(45) DEFAULT NULL,
  `portrait` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`veh_id`),
  UNIQUE KEY `reg_no_UNIQUE` (`reg_no`),
  UNIQUE KEY `vin_no_UNIQUE` (`vin_no`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping routines for database 'papa'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `Craving_Make_JSON` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `Craving_Make_JSON`()
BEGIN
DECLARE tablename VARCHAR(50) DEFAULT 'for_craving_concat';

DECLARE fileprefix VARCHAR(50) DEFAULT 'crave_lb';

DECLARE dir VARCHAR(255) DEFAULT '/var/www/html/telegram/';

DECLARE ext VARCHAR(10) DEFAULT '.msg';

DECLARE total INT DEFAULT 0;

DECLARE counter INT DEFAULT 1;

DECLARE rowstart INT DEFAULT 0;

DECLARE rowlimit INT DEFAULT 1;

DECLARE filename VARCHAR(100) DEFAULT NULL;

DECLARE sqlstatement TEXT DEFAULT NULL;

SET total = (
	SELECT COUNT(Res_ID)
	FROM for_craving_concat
);

SET rowlimit = total;

		exportloop: LOOP

		IF rowstart < total THEN

						SET filename = CONCAT(dir, fileprefix, ext);

						SET @sqlquery = CONCAT('SELECT Message FROM ', tablename ,' LIMIT ',
				rowstart, ',', rowlimit,' INTO OUTFILE \'', filename,'\'', 'FIELDS TERMINATED BY ''', '''');

						PREPARE sqlstatement FROM @sqlquery;

						EXECUTE sqlstatement;

		    SET rowstart = rowstart + rowlimit;

				SET counter = counter + 1;

		ITERATE exportloop;
    END IF;

    LEAVE exportloop;
  END LOOP exportloop;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `Discharge_Make_JSON` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `Discharge_Make_JSON`()
BEGIN
DECLARE tablename VARCHAR(50) DEFAULT 'json_discharge_view';

DECLARE fileprefix VARCHAR(50) DEFAULT 'd_lb';

DECLARE dir VARCHAR(255) DEFAULT '/var/www/html/telegram/';

DECLARE ext VARCHAR(10) DEFAULT '.msg';

DECLARE total INT DEFAULT 0;

DECLARE counter INT DEFAULT 1;

DECLARE rowstart INT DEFAULT 0;

DECLARE rowlimit INT DEFAULT 1;

DECLARE filename VARCHAR(100) DEFAULT NULL;

DECLARE sqlstatement TEXT DEFAULT NULL;

SET total = (
	SELECT COUNT(ID)
	FROM send_JSON_data
    WHERE ID = 2
);
		exportloop: LOOP

		IF rowstart < total THEN

						SET filename = CONCAT(dir, fileprefix, ext);

						SET @sqlquery = CONCAT('SELECT Message FROM ', tablename ,' LIMIT ',
				rowstart, ',', rowlimit,' INTO OUTFILE \'', filename,'\'', 'FIELDS TERMINATED BY ''', '''');

						PREPARE sqlstatement FROM @sqlquery;

						EXECUTE sqlstatement;

		    SET rowstart = rowstart + rowlimit;

				SET counter = counter + 1;

		ITERATE exportloop;
    END IF;

    LEAVE exportloop;
  END LOOP exportloop;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `Discharge_Make_telegram` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `Discharge_Make_telegram`()
BEGIN

SELECT
	sys_exec('rm /var/lib/mysql/d_lb.msg');

SELECT
	sys_exec('rm /var/lib/mysql/d.msg');


CALL `Discharge_Make_JSON`();

 SELECT
 	sys_exec('chmod +x /var/lib/mysql/d_lb.msg');

 SELECT
 	sys_exec('sed "s/.$//" t_lb.msg > d.msg');

  SELECT 
  	sys_exec('chmod 777 /var/lib/mysql/d.msg');
    
  SELECT 
  	sys_exec('/bin/bash /var/lib/mysql/discharge.sh');

update `Discharge` set `Discharge`.`Info_Sent` = 1 where isnull(`Discharge`.`Info_Sent`);
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `Jasperstarter_Evachalfway` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `Jasperstarter_Evachalfway`()
BEGIN
 SELECT
	sys_exec('/bin/bash /opt/jasperstarter/Evachalfway.sh');
 SELECT
 	sys_exec('chmod +777 /var/www/html/jasperstarter/Halfway.pdf');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `Jasperstarter_Evacresidents` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `Jasperstarter_Evacresidents`()
BEGIN
 SELECT
	sys_exec('/bin/bash /opt/jasperstarter/Evacresidents.sh');
 SELECT
 	sys_exec('chmod +777 /var/www/html/jasperstarter/Residents.pdf');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `Jasperstarter_Evacstaff` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `Jasperstarter_Evacstaff`()
BEGIN
 SELECT
	sys_exec('/bin/bash /opt/jasperstarter/Evacstaff.sh');
 SELECT
 	sys_exec('chmod +777 /var/www/html/jasperstarter/Staff.pdf');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `load_data_SP` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `load_data_SP`(in_filepath varchar(100),in_db_table varchar(100))
BEGIN
declare exec_str varchar(500);
declare ret_val int;
set exec_str=concat('cp loadtest.txt textload.tst');
set ret_val=sys_exec(exec_str);
if ret_val=0 then
select “Success” as Result;
else
select 'Please check file permissions and paths' as Result;
end if;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `make_Admission_html` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `make_Admission_html`()
BEGIN


DECLARE tablename VARCHAR(50) DEFAULT 'send_Enquiry_use';


DECLARE dir VARCHAR(255) DEFAULT '/var/www/html/enquiry/admission_emails/';


DECLARE ext VARCHAR(10) DEFAULT '.html';


DECLARE fileprefix VARCHAR(10) DEFAULT 'Admission';


DECLARE total INT DEFAULT 0;


DECLARE counter INT DEFAULT 1;


DECLARE rowstart INT DEFAULT 0;


DECLARE rowlimit INT DEFAULT 1;


DECLARE filename VARCHAR(100) DEFAULT NULL;


DECLARE sqlstatement TEXT DEFAULT NULL;



SELECT
	sys_exec('rm /var/www/html/enquiry/admission_emails/Admission*.html');

SET total = (
        SELECT COUNT(ID_Res_ID)
        FROM send_Enquiry_use
);

        
        exportloop: LOOP

                IF rowstart < total THEN

                        
                        SET filename = CONCAT(dir, fileprefix,
                                '-', counter, ext);

                        
                        SET @sqlquery = CONCAT('SELECT Line1, Salutation, Cont1_Name, paragraph, Message, paragraph, Pointer, Line2, Enq_ID, Line3, Enq_ID, Line4, paragraph, Tail, footer, Enq_ID, Line5 FROM ', tablename ,' LIMIT ',
                                rowstart, ',', rowlimit,' INTO OUTFILE \'', filename,'\'', 'FIELDS TERMINATED BY ''', '''');

                        
                        PREPARE sqlstatement FROM @sqlquery;

                        
                        EXECUTE sqlstatement;

                
    SET rowstart = rowstart + rowlimit;

                
                SET counter = counter + 1;

                ITERATE exportloop;
    END IF;

    LEAVE exportloop;
  END LOOP exportloop;
  
    SELECT 
  	sys_exec('chmod -R 777 /var/www/html/enquiry/admission_emails/');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `make_Register_reset_pw` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `make_Register_reset_pw`()
BEGIN


DECLARE tablename VARCHAR(50) DEFAULT 'send_Reset_pw';


DECLARE dir VARCHAR(255) DEFAULT '/var/www/html/enquiry/admission_emails/';


DECLARE ext VARCHAR(10) DEFAULT '.html';


DECLARE fileprefix VARCHAR(10) DEFAULT 'Reset_pw';


DECLARE total INT DEFAULT 0;


DECLARE counter INT DEFAULT 1;


DECLARE rowstart INT DEFAULT 0;


DECLARE rowlimit INT DEFAULT 1;


DECLARE filename VARCHAR(100) DEFAULT NULL;


DECLARE sqlstatement TEXT DEFAULT NULL;



SELECT
	sys_exec('rm /var/www/html/enquiry/admission_emails/*.html');

SET total = (
        SELECT COUNT(ID)
        FROM send_Reset_pw
);

        
        exportloop: LOOP

                IF rowstart < total THEN

                        
                        SET filename = CONCAT(dir, fileprefix,
                                '-', counter, ext);

                        
                        SET @sqlquery = CONCAT('SELECT Line1, Cont1_Name, Line2, password, Line3 FROM ', tablename ,' LIMIT ',
                                rowstart, ',', rowlimit,' INTO OUTFILE \'', filename,'\'', 'FIELDS TERMINATED BY ''', '''');

                        
                        PREPARE sqlstatement FROM @sqlquery;

                        
                        EXECUTE sqlstatement;

                
    SET rowstart = rowstart + rowlimit;

                
                SET counter = counter + 1;

                ITERATE exportloop;
    END IF;

    LEAVE exportloop;
  END LOOP exportloop;
  
    SELECT 
  	sys_exec('chmod -R 777 /var/www/html/enquiry/admission_emails/');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `make_webAdmission_html` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `make_webAdmission_html`()
BEGIN


DECLARE tablename VARCHAR(50) DEFAULT 'send_Enquiry';


DECLARE dir VARCHAR(255) DEFAULT '/var/www/html/enquiry/admission_emails/';


DECLARE ext VARCHAR(10) DEFAULT '.html';


DECLARE fileprefix VARCHAR(20) DEFAULT 'webAdmission';


DECLARE total INT DEFAULT 0;


DECLARE counter INT DEFAULT 1;


DECLARE rowstart INT DEFAULT 0;


DECLARE rowlimit INT DEFAULT 1;


DECLARE filename VARCHAR(100) DEFAULT NULL;


DECLARE sqlstatement TEXT DEFAULT NULL;



SELECT
	sys_exec('rm /var/www/html/enquiry/admission_emails/web*.html');

SET total = (
        SELECT COUNT(ID_Res_ID)
        FROM send_Enquiry
);

        
        exportloop: LOOP

                IF rowstart < total THEN

                        
                        SET filename = CONCAT(dir, fileprefix,
                                '-', counter, ext);

                        
                        SET @sqlquery = CONCAT('SELECT Line1, Cont1_Name, Line2, Enq_ID, Line3, Enq_ID, Line4, Enq_ID, Line5 FROM ', tablename ,' LIMIT ',
                                rowstart, ',', rowlimit,' INTO OUTFILE \'', filename,'\'', 'FIELDS TERMINATED BY ''', '''');

                        
                        PREPARE sqlstatement FROM @sqlquery;

                        
                        EXECUTE sqlstatement;

                
    SET rowstart = rowstart + rowlimit;

                
                SET counter = counter + 1;

                ITERATE exportloop;
    END IF;

    LEAVE exportloop;
  END LOOP exportloop;
  
    SELECT 
  	sys_exec('chmod -R 777 /var/www/html/enquiry/admission_emails/');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `New_Admission_Make_JSON` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `New_Admission_Make_JSON`()
BEGIN
DECLARE tablename VARCHAR(50) DEFAULT 'json_concat_view';

DECLARE fileprefix VARCHAR(50) DEFAULT 't_lb';

DECLARE dir VARCHAR(255) DEFAULT '/var/www/html/telegram/';

DECLARE ext VARCHAR(10) DEFAULT '.msg';

DECLARE total INT DEFAULT 0;

DECLARE counter INT DEFAULT 1;

DECLARE rowstart INT DEFAULT 0;

DECLARE rowlimit INT DEFAULT 1;

DECLARE filename VARCHAR(100) DEFAULT NULL;

DECLARE sqlstatement TEXT DEFAULT NULL;

SET total = (
	SELECT COUNT(ID)
	FROM send_JSON_data
    WHERE ID = 1
);
		exportloop: LOOP

		IF rowstart < total THEN

						SET filename = CONCAT(dir, fileprefix, ext);

						SET @sqlquery = CONCAT('SELECT Message FROM ', tablename ,' LIMIT ',
				rowstart, ',', rowlimit,' INTO OUTFILE \'', filename,'\'', 'FIELDS TERMINATED BY ''', '''');

						PREPARE sqlstatement FROM @sqlquery;

						EXECUTE sqlstatement;

		    SET rowstart = rowstart + rowlimit;

				SET counter = counter + 1;

		ITERATE exportloop;
    END IF;

    LEAVE exportloop;
  END LOOP exportloop;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `New_Admission_Make_telegram` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `New_Admission_Make_telegram`()
BEGIN

SELECT
	sys_exec('rm /var/lib/mysql/files/t_lb.msg');


	


CALL `New_Admission_Make_JSON`();

 SELECT
 	sys_exec('chmod 777 /var/lib/mysql/files/t_lb.msg');
    
 END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `New_Admission_Make_telegram_part2` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `New_Admission_Make_telegram_part2`()
BEGIN
 SELECT
 	sys_exec('sed "s/.$//" /var/lib/mysql/files/t_lb.msg > /var/lib/mysql/files/t.msg');

  SELECT 
  	sys_exec('chmod 777 /var/lib/mysql/files/t.msg');
   
  update `Residents` set `Residents`.`Info_Sent` = 1 where isnull(`Residents`.`Info_Sent`);
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `new_procedure` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `new_procedure`()
BEGIN
SELECT
        sys_exec('rm /var/www/html/enquiry/admission_emails/Admission.sh');

select 
'#!/bin/bash',
concat('sendemail -v -f "papasuite@gmail.com" -t "', `Cont1_EMail`,'" -cc "papasuite@gmail.com"
 -u "', `Subject`,' "
 -o "message-content-type=html"
 -o "message-file=/var/www/html/enquiry/admission_emails/Admission-', (@row_number:=@row_number + 1), '.html"  
 -a "/var/www/html/enquiry/admission_emails/Admission-', (@row_number:=@row_number), '.html" 
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "send@Papamail";')

into outfile '/var/www/html/enquiry/admission_emails/Admission.sh'
FIELDS TERMINATED BY '
' 

from 
`send_Enquiry`, (SELECT @row_number:=0) AS t;

 SELECT
        sys_exec('chmod +x /var/www/html/enquiry/admission_emails/Admission.sh');

  SELECT 
        sys_exec('/bin/bash /samba/DOOR/sendemail/Admission.sh');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `pivot_meeting` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `pivot_meeting`()
BEGIN
SET @sql = NULL;
SELECT
  GROUP_CONCAT(DISTINCT
    CONCAT(
      'max(case when field_key = ''',
      field_key,
      ''' then field_value end) ',
      field_key
    )
  ) INTO @sql 
FROM
  Meeting;
SET @sql = CONCAT('SELECT Meeting_id, ', @sql, ' 
                  FROM Meeting 
                   GROUP BY Meeting_id');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `pivot_Rooms` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`localhost` PROCEDURE `pivot_Rooms`()
BEGIN
SET @sql = NULL;
SET @@group_concat_max_len = 20000;
SELECT 
    GROUP_CONCAT(DISTINCT CONCAT('MAX(IF(Rooms_Key = \'',
                Rooms_Key,
                '\', 
                      (select concat(FirstName,\'',
                ' ',
                '\', left(LastName,1)) from Residents where Residents.Res_ID = Rooms.Res_ID), NULL)) AS ',
                Rooms_Key))
INTO @sql FROM
    Rooms;
SET @sql = CONCAT('SELECT Zone, ', @sql, ' FROM Rooms GROUP BY Pivot');
PREPARE stmt1 FROM @sql; 
EXECUTE stmt1; 
DEALLOCATE PREPARE stmt1; 

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `scan` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `scan`()
BEGIN
SELECT
	sys_exec('scanimage -p --format jpeg -oDavid_Swart_29_Apr_2021_9:36:42.jpeg');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `send_Admission` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `send_Admission`()
BEGIN
SELECT
        sys_exec('rm /var/www/html/enquiry/admission_emails/Admission.sh');

select 
'#!/bin/bash',
concat('sendEmail -v -f "papasuite@gmail.com" -t "', `Cont1_EMail`,'" -cc "counsellors@papa.co.za"
 -u "', `Subject`,' "
 -a "/var/www/html/papa/Welcome.pdf"
 -o "message-content-type=html"
 -o "message-file=/var/www/html/enquiry/admission_emails/Admission-', (@row_number:=@row_number + 1), '.html"  
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "send@Papamail";')

into outfile '/var/www/html/enquiry/admission_emails/Admission.sh'
FIELDS TERMINATED BY '
' 

from 
`send_Enquiry_use`, (SELECT @row_number:=0) AS t;

 SELECT
        sys_exec('chmod +x /var/www/html/enquiry/admission_emails/Admission.sh');

  SELECT 
        sys_exec('/bin/bash /var/www/html/enquiry/admission_emails/Admission.sh');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `send_Reset_pw` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `send_Reset_pw`()
BEGIN
SELECT
        sys_exec('rm /var/www/html/enquiry/admission_emails/send_Reset_pw.sh');

select 
'#!/bin/bash',
concat('sendEmail -v -f "papasuite@gmail.com" -t "', `Cont1_EMail`,'"
 -u "', `Subject`,' "
 -o "message-content-type=html"
 -o "message-file=/var/www/html/enquiry/admission_emails/Reset_pw-', (@row_number:=@row_number + 1), '.html"  
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "send@Papamail";')

into outfile '/var/www/html/enquiry/admission_emails/send_Reset_pw.sh'
FIELDS TERMINATED BY '
' 

from 
`send_Reset_pw`, (SELECT @row_number:=0) AS t;

 SELECT
        sys_exec('chmod +x /var/www/html/enquiry/admission_emails/send_Reset_pw.sh');

  SELECT 
        sys_exec('/bin/bash /var/www/html/enquiry/admission_emails/send_Reset_pw.sh');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `send_webAdmission` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`192.168.0.47` PROCEDURE `send_webAdmission`()
BEGIN
SELECT
        sys_exec('rm /var/www/html/enquiry/admission_emails/webAdmission.sh');

select 
'#!/bin/bash',
concat('sendEmail -v -f "papasuite@gmail.com" -t "', `Cont1_EMail`,'" -cc "papasuite@gmail.com"
 -u "', `Subject`,' "
 -o "message-content-type=html"
 -o "message-file=/var/www/html/enquiry/admission_emails/webAdmission-', (@row_number:=@row_number + 1), '.html"  
-s "smtp.gmail.com:587" -xu "papasuite@gmail.com" -o "tls=yes" -xp "send@Papamail";')

into outfile '/var/www/html/enquiry/admission_emails/webAdmission.sh'
FIELDS TERMINATED BY '
' 

from 
`send_Enquiry`, (SELECT @row_number:=0) AS t;

 SELECT
        sys_exec('chmod +x /var/www/html/enquiry/admission_emails/webAdmission.sh');

  SELECT 
        sys_exec('/bin/bash /var/www/html/enquiry/admission_emails/webAdmission.sh');

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `telegram` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`itmedia`@`%` PROCEDURE `telegram`()
BEGIN
DECLARE cmd CHAR(255);
DECLARE result CHAR(255);

SET cmd = CONCAT('telegram-cli -W server.pub -e "send_text Simon_Landau /var/lib/mysql/d.msg"  > mysqltrigger.txt');
SET result = sys_exec(cmd);
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Final view structure for view `Case_Management_Select`
--

/*!50001 DROP VIEW IF EXISTS `Case_Management_Select`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `Case_Management_Select` AS select `a`.`Res_ID` AS `Res_ID`,`a`.`A_Date` AS `A_Date`,`a`.`D_Date` AS `D_Date`,`a`.`Complete_Date` AS `Complete_Date`,`a`.`FirstName` AS `FirstName`,`a`.`LastName` AS `LastName`,`a`.`Case_Filed` AS `Case_Filed`,`a`.`Enq_ID` AS `Enq_ID`,`a`.`Clr_ID` AS `Clr_ID`,case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Return_Date` is null) is null then case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`) is null then '1' else (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)) end else (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)) end AS `sw_ID`,case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Return_Date` is null) is null then case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`) is null then 'No Stepwork Issued' else concat('Last Issue - ',(select `Media`.`Title` from `Media` where `Media`.`ID` = (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)))) end else concat('Current - ',(select `Media`.`Title` from `Media` where `Media`.`ID` = (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)))) end AS `sw` from `Residents` `a` where ((select `Filter_Case_Management`.`Program_Type` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) is null or (select `Filter_Case_Management`.`Program_Type` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = `a`.`Program_Type`) and 0 <> case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 1 then dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '3' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '4' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '28' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '29' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '34' and `a`.`Complete_Date` is null else case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 2 then dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '3' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '4' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '28' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '29' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '34' and `a`.`Complete_Date` is null else case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 3 then dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '3' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '4' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '28' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '29' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '34' and `a`.`Complete_Date` is null else case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 4 then dayofmonth(`a`.`A_Date`) > '24' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '3' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '4' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '28' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '29' and `a`.`Complete_Date` is null or dayofmonth(`a`.`A_Date`) > '24' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '34' and `a`.`Complete_Date` is null else `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or `a`.`Status` = '3' and `a`.`Complete_Date` is null or `a`.`Status` = '4' and `a`.`Complete_Date` is null or `a`.`Status` = '28' and `a`.`Complete_Date` is null or `a`.`Status` = '29' and `a`.`Complete_Date` is null or `a`.`D_Date` is null and `a`.`Status` = '34' or `a`.`Status` = '34' and `a`.`Complete_Date` is null end end end end order by dayofmonth(`a`.`A_Date`) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Case_Management_Select_isnullddate`
--

/*!50001 DROP VIEW IF EXISTS `Case_Management_Select_isnullddate`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `Case_Management_Select_isnullddate` AS select `a`.`Res_ID` AS `Res_ID`,`a`.`A_Date` AS `A_Date`,`a`.`D_Date` AS `D_Date`,`a`.`FirstName` AS `FirstName`,`a`.`LastName` AS `LastName`,`a`.`Case_Filed` AS `Case_Filed`,`a`.`Enq_ID` AS `Enq_ID`,`a`.`Clr_ID` AS `Clr_ID`,case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Return_Date` is null) is null then case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`) is null then '1' else (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)) end else (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)) end AS `sw_ID`,case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Return_Date` is null) is null then case when (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`) is null then 'No Stepwork Issued' else concat('Last Issue - ',(select `Media`.`Title` from `Media` where `Media`.`ID` = (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)))) end else concat('Current - ',(select `Media`.`Title` from `Media` where `Media`.`ID` = (select `Loan`.`Media_ID` from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID` and `Loan`.`Loan_Date` = (select max(`Loan`.`Loan_Date`) from `Loan` where `Loan`.`Resident_ID` = `a`.`Res_ID`)))) end AS `sw` from `Residents` `a` where ((select `Filter_Case_Management`.`Program_Type` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) is null or (select `Filter_Case_Management`.`Program_Type` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = `a`.`Program_Type`) and 0 <> case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 1 then dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '3' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '4' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '28' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '29' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) between '1' and '10' and `a`.`Status` = '34' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 else case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 2 then dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '3' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '4' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '28' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '29' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) between '11' and '17' and `a`.`Status` = '34' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 else case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 3 then dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '3' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '4' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '28' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '29' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) between '18' and '24' and `a`.`Status` = '34' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 else case when (select `Filter_Case_Management`.`Extend` from `Filter_Case_Management` where `Filter_Case_Management`.`ROW` = 1) = 4 then dayofmonth(`a`.`A_Date`) > '24' and `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '3' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '4' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '28' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '29' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or dayofmonth(`a`.`A_Date`) > '24' and `a`.`D_Date` is null and `a`.`Status` = '34' or dayofmonth(`a`.`A_Date`) > '24' and `a`.`Status` = '34' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 else `a`.`D_Date` is null and (`a`.`Status` = '3' or `a`.`Status` = '4' or `a`.`Status` = '28' or `a`.`Status` = '29' or `a`.`Status` = '34') or `a`.`Status` = '3' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or `a`.`Status` = '4' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or `a`.`Status` = '28' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or `a`.`Status` = '29' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 or `a`.`D_Date` is null and `a`.`Status` = '34' or `a`.`Status` = '34' and to_days(curdate()) - to_days(`a`.`D_Date`) < 11 end end end end order by dayofmonth(`a`.`A_Date`) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Clr_History`
--

/*!50001 DROP VIEW IF EXISTS `Clr_History`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb3_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `Clr_History` AS select `Clr_Res_Snapshot`.`Res_ID` AS `Res_ID`,`Clr_Res_Snapshot`.`Date` AS `Date`,(select `Residents`.`FirstName` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) AS `Resident`,(select `Status`.`Status` from `Status` where `Status`.`ID` = (select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`)) AS `Location`,(select `Councillors`.`CFName` from `Councillors` where `Councillors`.`ID` = (select `Residents`.`Clr_ID` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`)) AS `Clr` from `Clr_Res_Snapshot` where (select `Residents`.`D_Date` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) is null and ((select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) = 3 or (select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) = 4 or (select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) = 28 or (select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) = 29 or (select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Clr_Res_Snapshot`.`Res_ID`) = 34) order by `Clr_Res_Snapshot`.`Date` desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `ID_Res_ID`
--

/*!50001 DROP VIEW IF EXISTS `ID_Res_ID`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `ID_Res_ID` AS select `Enquiry`.`ID` AS `Enq_ID`,`Enquiry`.`Resident_Number` AS `Res_ID`,case when `Enquiry`.`Resident_Number` is null then concat('Enq/',convert(substr(cast(`Enquiry`.`EDate` as date),3,2) using utf8mb4),'/',case when `Enquiry`.`ID` < 10 then concat('00',`Enquiry`.`ID`) else case when `Enquiry`.`ID` between 10 and 99 then concat('0',`Enquiry`.`ID`) else `Enquiry`.`ID` end end) else case when (select `Residents`.`D_Date` from `Residents` where `Residents`.`Res_ID` = `Enquiry`.`Resident_Number`) is null then case when (select `Residents`.`Status` from `Residents` where `Residents`.`Res_ID` = `Enquiry`.`Resident_Number`) = 4 then concat('HR/',convert(substr(cast((select `Residents`.`A_Date` from `Residents` where `Residents`.`Enq_ID` = `Enquiry`.`ID`) as date),3,2) using utf8mb4),'/',case when `Enquiry`.`Resident_Number` < 10 then concat('00',`Enquiry`.`Resident_Number`) else case when `Enquiry`.`Resident_Number` between 10 and 99 then concat('0',`Enquiry`.`Resident_Number`) else `Enquiry`.`Resident_Number` end end) else concat('CR/',convert(substr(cast((select `Residents`.`A_Date` from `Residents` where `Residents`.`Enq_ID` = `Enquiry`.`ID`) as date),3,2) using utf8mb4),'/',case when `Enquiry`.`Resident_Number` < 10 then concat('00',`Enquiry`.`Resident_Number`) else case when `Enquiry`.`Resident_Number` between 10 and 99 then concat('0',`Enquiry`.`Resident_Number`) else `Enquiry`.`Resident_Number` end end) end else concat('ER/',convert(substr(cast((select `Residents`.`A_Date` from `Residents` where `Residents`.`Enq_ID` = `Enquiry`.`ID`) as date),3,2) using utf8mb4),'/',case when `Enquiry`.`Resident_Number` < 10 then concat('00',`Enquiry`.`Resident_Number`) else case when `Enquiry`.`Resident_Number` between 10 and 99 then concat('0',`Enquiry`.`Resident_Number`) else `Enquiry`.`Resident_Number` end end) end end AS `ID_Res_ID` from `Enquiry` where (select `Residents`.`Status` from `Residents` where `Residents`.`Enq_ID` = `Enquiry`.`ID`) is null or (select `Residents`.`Status` from `Residents` where `Residents`.`Enq_ID` = `Enquiry`.`ID`) <> 37 */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `In_Residents_Lock`
--

/*!50001 DROP VIEW IF EXISTS `In_Residents_Lock`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `In_Residents_Lock` AS select `Residents`.`Res_ID` AS `Res_ID`,`Residents`.`Enq_ID` AS `Enq_ID`,`Residents`.`FirstName` AS `FirstName`,`Residents`.`LastName` AS `LastName`,`Residents`.`Clr_ID` AS `Clr_ID`,`Residents`.`Status` AS `Status` from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Lock` = 1 and (`Residents`.`Status` = 3 or `Residents`.`Status` = 4 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `In_Return_Date`
--

/*!50001 DROP VIEW IF EXISTS `In_Return_Date`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `In_Return_Date` AS select `Loan`.`ID` AS `ID`,`Loan`.`Resident_ID` AS `Res_ID`,`Loan`.`Return_Date` AS `Return_Date`,`Loan`.`Media_ID` AS `Media_ID` from `Loan` where `Loan`.`Resident_ID` in (select `In_Residents_Lock`.`Res_ID` from `In_Residents_Lock`) and `Loan`.`Return_Date` is not null */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Max_Res_ID_for_Clr`
--

/*!50001 DROP VIEW IF EXISTS `Max_Res_ID_for_Clr`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb3_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `Max_Res_ID_for_Clr` AS select (select max(`Residents`.`Res_ID`) from `Residents` where `Residents`.`Res_ID` in (select `Residents`.`Res_ID` from `Residents`) and `Residents`.`Res_ID` between 5000 and 5999) AS `NEWID`,(select max(`Residents`.`Res_ID`) + 1 from `Residents` where `Residents`.`Res_ID` in (select `Residents`.`Res_ID` from `Residents`) and `Residents`.`Res_ID` between 5000 and 5999) AS `USEID` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Medical_PRN_view`
--

/*!50001 DROP VIEW IF EXISTS `Medical_PRN_view`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `Medical_PRN_view` AS select `Medical_PRN`.`ID` AS `ID`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `Signature`,if(`Medical_PRN`.`Panado` is null or `Medical_PRN`.`Panado` = '',NULL,`Medical_PRN`.`Panado`) AS `Panado_Qty`,if(`Medical_PRN`.`Panado` is null or `Medical_PRN`.`Panado` = '',NULL,'Panado') AS `Panado_Name`,if(`Medical_PRN`.`Brufen` is null or `Medical_PRN`.`Brufen` = '',NULL,`Medical_PRN`.`Brufen`) AS `Brufen_Qty`,if(`Medical_PRN`.`Brufen` is null or `Medical_PRN`.`Brufen` = '',NULL,'Brufen') AS `Brufen_Name`,if(`Medical_PRN`.`Hyospasmol` is null or `Medical_PRN`.`Hyospasmol` = '',NULL,`Medical_PRN`.`Hyospasmol`) AS `Hyospasmol_Qty`,if(`Medical_PRN`.`Hyospasmol` is null or `Medical_PRN`.`Hyospasmol` = '',NULL,'Hyospasmol') AS `Hyospasmol_Name`,if(`Medical_PRN`.`Loperamide` is null or `Medical_PRN`.`Loperamide` = '',NULL,`Medical_PRN`.`Loperamide`) AS `Loperamide_Qty`,if(`Medical_PRN`.`Loperamide` is null or `Medical_PRN`.`Loperamide` = '',NULL,'Loperamide') AS `Loperamide_Name`,if(`Medical_PRN`.`Valoid` is null or `Medical_PRN`.`Valoid` = '',NULL,`Medical_PRN`.`Valoid`) AS `Valoid_Qty`,if(`Medical_PRN`.`Valoid` is null or `Medical_PRN`.`Valoid` = '',NULL,'Valoid') AS `Valoid_Name`,if(`Medical_PRN`.`Allergex` is null or `Medical_PRN`.`Allergex` = '',NULL,`Medical_PRN`.`Allergex`) AS `Allergex_Qty`,if(`Medical_PRN`.`Allergex` is null or `Medical_PRN`.`Allergex` = '',NULL,'Allergex') AS `Allergex_Name`,if(`Medical_PRN`.`Benylin_Syrup` is null or `Medical_PRN`.`Benylin_Syrup` = '',NULL,`Medical_PRN`.`Benylin_Syrup`) AS `Benylin_Syrup_Qty`,if(`Medical_PRN`.`Benylin_Syrup` is null or `Medical_PRN`.`Benylin_Syrup` = '',NULL,'Benylin_Syrup') AS `Benylin_Syrup_Name`,if(`Medical_PRN`.`Rehidrat` is null or `Medical_PRN`.`Rehidrat` = '',NULL,`Medical_PRN`.`Rehidrat`) AS `Rehidrat_Qty`,if(`Medical_PRN`.`Rehidrat` is null or `Medical_PRN`.`Rehidrat` = '',NULL,'Rehidrat') AS `Rehidrat_Name`,if(`Medical_PRN`.`Mayogel` is null or `Medical_PRN`.`Mayogel` = '',NULL,`Medical_PRN`.`Mayogel`) AS `Mayogel_Qty`,if(`Medical_PRN`.`Mayogel` is null or `Medical_PRN`.`Mayogel` = '',NULL,'Mayogel') AS `Mayogel_Name`,if(`Medical_PRN`.`ACC_200` is null or `Medical_PRN`.`ACC_200` = '',NULL,`Medical_PRN`.`ACC_200`) AS `ACC_200_Qty`,if(`Medical_PRN`.`ACC_200` is null or `Medical_PRN`.`ACC_200` = '',NULL,'ACC_200') AS `ACC_200_Name`,if(`Medical_PRN`.`Sinustat` is null or `Medical_PRN`.`Sinustat` = '',NULL,`Medical_PRN`.`Sinustat`) AS `Sinustat_Qty`,if(`Medical_PRN`.`Sinustat` is null or `Medical_PRN`.`Sinustat` = '',NULL,'Sinustat') AS `Sinustat_Name`,if(`Medical_PRN`.`Senokot` is null or `Medical_PRN`.`Senokot` = '',NULL,`Medical_PRN`.`Senokot`) AS `Senokot_Qty`,if(`Medical_PRN`.`Senokot` is null or `Medical_PRN`.`Senokot` = '',NULL,'Senokot') AS `Senokot_Name`,if(`Medical_PRN`.`Wormstop` is null or `Medical_PRN`.`Wormstop` = '',NULL,`Medical_PRN`.`Wormstop`) AS `Wormstop_Qty`,if(`Medical_PRN`.`Wormstop` is null or `Medical_PRN`.`Wormstop` = '',NULL,'Wormstop') AS `Wormstop_Name` from `Medical_PRN` where month(`Medical_PRN`.`Iss_Datetime`) = month(curdate()) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `OX_Both_Fill`
--

/*!50001 DROP VIEW IF EXISTS `OX_Both_Fill`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `OX_Both_Fill` AS select `OX_Night_View`.`Log_Name` AS `Log_Name`,`OX_Night_View`.`Std_Log` AS `Std_Log`,`OX_Night_View`.`Res_ID` AS `Res_ID` from `OX_Night_View` where `OX_Night_View`.`Log_Type` = (select `Night_Log_Times`.`type_ID` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) and (`OX_Night_View`.`Log_Date` > concat((select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`From_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) and `OX_Night_View`.`Log_Date` < concat((select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`To_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or (`OX_Night_View`.`Log_Date` > concat((select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`From_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or (select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null) and `OX_Night_View`.`Log_Date` < concat((select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`To_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or `OX_Night_View`.`Log_Date` > concat((select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`From_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) and (`OX_Night_View`.`Log_Date` < concat((select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`To_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or (select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null) or (select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null and (select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `OX_Night_Fill_Both`
--

/*!50001 DROP VIEW IF EXISTS `OX_Night_Fill_Both`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `OX_Night_Fill_Both` AS select user() AS `Operator`,`OX_Night_View`.`Login_Name` AS `Login_Name`,`OX_Night_View`.`Log_Name` AS `Log_Name`,left(`OX_Night_View`.`Log_Date`,10) AS `Log_Date`,concat('  ',convert(dayname(`OX_Night_View`.`Log_Date`) using utf8mb4)) AS `Show_Day`,`OX_Night_View`.`Log_By` AS `Log_By`,`OX_Night_View`.`Counsellor` AS `Counsellor`,concat(convert(convert(substr(`OX_Night_View`.`Log_Date`,12,5) using latin1) using utf8mb3),', ',convert(case when `OX_Night_View`.`Res_Name` is null then '' else `OX_Night_View`.`Res_Name` end using utf8mb3),', ',convert(case when `OX_Night_View`.`Std_Log` is null then '' else `OX_Night_View`.`Std_Log` end using utf8mb3),case when `OX_Night_View`.`Log_Entry` is null then '' else `OX_Night_View`.`Log_Entry` end) AS `Expand` from `OX_Night_View` where `OX_Night_View`.`Log_Type` = (select `Night_Log_Times`.`type_ID` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) and (`OX_Night_View`.`Log_Date` > concat((select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`From_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) and `OX_Night_View`.`Log_Date` < concat((select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`To_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or (`OX_Night_View`.`Log_Date` > concat((select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`From_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or (select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null) and `OX_Night_View`.`Log_Date` < concat((select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`To_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or `OX_Night_View`.`Log_Date` > concat((select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`From_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) and (`OX_Night_View`.`Log_Date` < concat((select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1),' ',(select `Night_Log_Times`.`To_Time` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) or (select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null) or (select `Night_Log_Times`.`From_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null and (select `Night_Log_Times`.`To_Date` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null) order by left(`OX_Night_View`.`Log_Date`,10) desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `OX_Night_Pie`
--

/*!50001 DROP VIEW IF EXISTS `OX_Night_Pie`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `OX_Night_Pie` AS select `OX_Both_Fill`.`Log_Name` AS `Log_Name`,case when `OX_Both_Fill`.`Std_Log` is null or `OX_Both_Fill`.`Std_Log`  not like convert(concat('%','security','%') using latin1) and `OX_Both_Fill`.`Std_Log`  not like convert(concat('%','medical','%') using latin1) and `OX_Both_Fill`.`Std_Log`  not like convert(concat('%','sensitive','%') using latin1) then case when `OX_Both_Fill`.`Res_ID` is not null and `OX_Both_Fill`.`Res_ID` <> 115 and `OX_Both_Fill`.`Res_ID` <> 116 then 'Resident Log' else 'Observation' end else case when `OX_Both_Fill`.`Std_Log` like convert(concat('%','security','%') using latin1) then 'Security Log' else 'Medical Log' end end AS `type` from `OX_Both_Fill` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `OX_Night_View`
--

/*!50001 DROP VIEW IF EXISTS `OX_Night_View`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `OX_Night_View` AS select `a`.`resident_Res_ID` AS `Res_ID`,(select concat(`Residents`.`FirstName`,' ',`Residents`.`LastName`) from `Residents` where `Residents`.`FirstName` like convert(concat(left(current_user(),locate('@',current_user()) - 1),'%') using latin1) and `Residents`.`Status` <> 3 and `Residents`.`Status` <> 4 and `Residents`.`Status` <> 28 and `Residents`.`Status` <> 29 and `Residents`.`Status` <> 34) AS `Login_Name`,(select concat(`Councillors`.`CFName`,' ',`Councillors`.`CLName`) from `Councillors` where `a`.`Log_By` = `Councillors`.`ID`) AS `Log_By`,`a`.`Log_Date` AS `Log_Date`,(select `Std_Log`.`Std_desc` from `Std_Log` where `a`.`standard_ID` = `Std_Log`.`ID`) AS `Std_Log`,`a`.`Log_Entry` AS `Log_Entry`,(select `Night_Log_Times`.`type_ID` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) AS `Log_Type`,case when (select `Night_Log_Times`.`type_ID` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1) is null then 'Unknown Log Type' else (select `YNU`.`Log_Type` from `YNU` where `YNU`.`ID` = (select `Night_Log_Times`.`type_ID` from `Night_Log_Times` where `Night_Log_Times`.`ID` = 1)) end AS `Log_Name`,(select concat(`Residents`.`FirstName`,' ',`Residents`.`LastName`) from `Residents` where `a`.`resident_Res_ID` = `Residents`.`Res_ID`) AS `Res_Name`,(select concat(`Councillors`.`CFName`,' ',`Councillors`.`CLName`) from `Councillors` where `Councillors`.`ID` = (select `Residents`.`Clr_ID` from `Residents` where `Residents`.`Res_ID` = `a`.`resident_Res_ID`)) AS `Counsellor` from `Night_Log` `a` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Resident_Count`
--

/*!50001 DROP VIEW IF EXISTS `Resident_Count`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb3_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `Resident_Count` AS select distinct user() AS `Operator`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 6 and `Rooms`.`Rooms_Key` is not null) AS `HW_Beds_Total`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 2 and `Rooms`.`Rooms_Key` is not null) AS `HC_Beds_Total`,(select count(0) from `Rooms` where `Rooms`.`Rooms_Key` is not null) AS `Beds_Available`,(select count(0) from `Rooms` where `Rooms`.`Zone` between 1 and 5 and `Rooms`.`Rooms_Key` is not null) AS `Primary_Beds_Total`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 3 and `Rooms`.`Rooms_Key` is not null) AS `MB_Beds_Total`,(select max(`Rooms`.`Allocate_Date`) from `Rooms`) AS `Last_Update`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 6 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `Beds_HW`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 2 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `Beds_Fem`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 2 and `Rooms`.`Rooms_Key` is not null) - (select count(0) from `Rooms` where `Rooms`.`Zone` = 2 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `HC_Beds_Available`,(select count(0) from `Rooms` where `Rooms`.`Zone` between 1 and 5 and `Rooms`.`Rooms_Key` is not null) - (select count(0) from `Rooms` where `Rooms`.`Zone` between 1 and 5 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `Primary_Beds_Available`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 3 and `Rooms`.`Rooms_Key` is not null) - (select count(0) from `Rooms` where `Rooms`.`Zone` = 3 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `SB_Beds_Available`,(select count(0) from `Rooms` where `Rooms`.`Zone` = 6 and `Rooms`.`Rooms_Key` is not null) - (select count(0) from `Rooms` where `Rooms`.`Zone` = 6 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `HW_Beds_Available`,(select count(0) from `Rooms` where `Rooms`.`Zone` <> 3 and `Rooms`.`Zone` <> 6 and `Rooms`.`Rooms_Key` is not null) - (select count(0) from `Rooms` where `Rooms`.`Zone` <> 3 and `Rooms`.`Zone` <> 6 and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `All_Beds_Available`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and (`Residents`.`Status` = 3 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female') AS `MH_Fem`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Status` = 4 and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female') AS `HWH_Fem`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Status` = 16 and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female') AS `Vol_Fem`,(select count(0) from `Rooms` where (`Rooms`.`Zone` = 1 or `Rooms`.`Zone` between 4 and 5) and `Rooms`.`Rooms_Key` is not null and `Rooms`.`Res_ID` is not null) AS `Beds_Male`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and (`Residents`.`Status` = 3 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male') AS `MH_Male`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Status` = 4 and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male') AS `HWH_Male`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Status` = 16 and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male') AS `Vol_Male`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and (`Residents`.`Status` = 3 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) and ((select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female' or (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male')) AS `MH_Tot`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Status` = 4 and ((select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female' or (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male')) AS `HWH_Tot`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Status` = 16 and ((select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female' or (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male')) AS `Vol_Tot`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and (`Residents`.`Status` = 3 or `Residents`.`Status` = 4 or `Residents`.`Status` = 16 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male') AS `Male_Tot`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and (`Residents`.`Status` = 3 or `Residents`.`Status` = 4 or `Residents`.`Status` = 16 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) and (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female') AS `Female_Tot`,(select count(0) from `Residents` where `Residents`.`D_Date` is null and (`Residents`.`Status` = 3 or `Residents`.`Status` = 4 or `Residents`.`Status` = 16 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) and ((select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Female' or (select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`Resident_Number` = `Residents`.`Res_ID`) = 'Male')) AS `Res_Tot` from `Residents` where `Residents`.`D_Date` is null */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Squarespace_contactlist`
--

/*!50001 DROP VIEW IF EXISTS `Squarespace_contactlist`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `Squarespace_contactlist` AS select 'New Squarespace Email Enquiry' AS `header`,cast(current_timestamp() as date) AS `Created`,substring_index(substring_index(`Squarespace`.`Message`,'Name:',-1),'Phone:',1) AS `Cont1_Name`,substring_index(substring_index(`Squarespace`.`Message`,'Phone:',-1),'Subject:',1) AS `Cont1_MNumber`,substring_index(substring_index(`Squarespace`.`Message`,'Message:',-1),'Does this submission',1) AS `Notes`,'no-reply@squarespace.info' AS `Cont1_EMail`,(select max(`Enquiry`.`ID`) from `Enquiry`) AS `Enq_ID` from `Squarespace` order by `Squarespace`.`ID` desc limit 1 */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Stepwork_Group_Date`
--

/*!50001 DROP VIEW IF EXISTS `Stepwork_Group_Date`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `Stepwork_Group_Date` AS select `Loan`.`Resident_ID` AS `Resident_ID`,max(`Loan`.`ID`) AS `Loan_Date` from `Loan` group by `Loan`.`Resident_ID` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `Stepwork_Overdue`
--

/*!50001 DROP VIEW IF EXISTS `Stepwork_Overdue`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `Stepwork_Overdue` AS select `Loan`.`Resident_ID` AS `Resident_ID`,`Loan`.`ID` AS `ID`,case when `Loan`.`Redo_Date` is null then to_days(curdate()) - to_days(`Loan`.`Loan_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) else to_days(curdate()) - to_days(`Loan`.`Redo_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) end AS `Overdue` from `Loan` where `Loan`.`Return_Date` is null and `Loan`.`Resident_ID` in (select `In_Residents_Lock`.`Res_ID` from `In_Residents_Lock`) and case when `Loan`.`Redo_Date` is null then to_days(curdate()) - to_days(`Loan`.`Loan_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) else to_days(curdate()) - to_days(`Loan`.`Redo_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) end > 0 */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `craving_View`
--

/*!50001 DROP VIEW IF EXISTS `craving_View`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `craving_View` AS select `Residents`.`Res_ID` AS `Res_ID`,`Residents`.`FirstName` AS `FirstName`,concat('Please be advised that ',`Residents`.`FirstName`,' ',`Residents`.`LastName`,', File No: ',(select `ID_Res_ID`.`ID_Res_ID` from `ID_Res_ID` where `ID_Res_ID`.`Res_ID` = `Residents`.`Res_ID`),' Admitted: ',date_format(`Residents`.`A_Date`,'%D-%b-%Y'),', is entering a potential ') AS `Message_a`,(select `Councillors`.`CFName` from `Councillors` where `Councillors`.`ID` = `Residents`.`Clr_ID`) AS `Clr`,to_days(curdate()) - to_days(cast(`Residents`.`A_Date` as date)) AS `Days`,case when to_days(curdate()) - to_days(cast(`Residents`.`A_Date` as date)) = 28 then 'One Month' else case when to_days(curdate()) - to_days(cast(`Residents`.`A_Date` as date)) = 88 then 'Three Month' else case when to_days(curdate()) - to_days(cast(`Residents`.`A_Date` as date)) = 178 then 'Six Month' else case when to_days(curdate()) - to_days(cast(`Residents`.`A_Date` as date)) = 268 then 'Nine Month' else case when to_days(curdate()) - to_days(cast(`Residents`.`A_Date` as date)) = 358 then 'One Year' end end end end end AS `Cycle` from `Residents` where `Residents`.`D_Date` is null and `Residents`.`Lock` = 1 and (`Residents`.`Status` = 3 or `Residents`.`Status` = 4 or `Residents`.`Status` = 28 or `Residents`.`Status` = 29 or `Residents`.`Status` = 34) order by `Residents`.`A_Date` desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `for_Discharge_concat`
--

/*!50001 DROP VIEW IF EXISTS `for_Discharge_concat`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `for_Discharge_concat` AS select `Discharge`.`Res_ID` AS `Res_ID`,`Discharge`.`Enq_ID` AS `Enq_ID`,(select `send_JSON_data`.`Message_open` from `send_JSON_data` where `send_JSON_data`.`ID` = 2) AS `Message_open`,(select `send_JSON_data`.`Header` from `send_JSON_data` where `send_JSON_data`.`ID` = 2) AS `Header`,concat('Patient Name: ',(select `Residents`.`FirstName` from `Residents` where `Residents`.`Res_ID` = `Discharge`.`Res_ID`),' ',(select `Residents`.`LastName` from `Residents` where `Residents`.`Res_ID` = `Discharge`.`Res_ID`)) AS `Patient_Name`,concat('File Number: ',(select `ID_Res_ID`.`ID_Res_ID` from `ID_Res_ID` where `ID_Res_ID`.`Enq_ID` = `Discharge`.`Enq_ID`)) AS `ID_Res_ID`,concat('Admission: ',convert(date_format((select `Residents`.`A_Date` from `Residents` where `Residents`.`Res_ID` = `Discharge`.`Res_ID`),'%d/%m/%y') using utf8mb4)) AS `A_Date`,concat('Discharge: ',convert(date_format((select `Residents`.`D_Date` from `Residents` where `Residents`.`Res_ID` = `Discharge`.`Res_ID`),'%d/%m/%y') using utf8mb4)) AS `D_Date`,concat('Duration: ',`Discharge`.`Duration`) AS `Duration`,concat('Reason: ',`Discharge`.`Discharge_Comment`) AS `Discharge_Comment`,concat('Counsellor: ',(select `Councillors`.`CFName` from `Councillors` where `Councillors`.`ID` = (select `Residents`.`Clr_ID` from `Residents` where `Residents`.`Res_ID` = `Discharge`.`Res_ID`))) AS `Clr`,concat('Referral: ',(select `Third_Party`.`Name` from `Third_Party` where `Third_Party`.`ID` = `Discharge`.`Referral`)) AS `Referral` from `Discharge` where `Discharge`.`Info_Sent` is null */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `for_JSON_concat`
--

/*!50001 DROP VIEW IF EXISTS `for_JSON_concat`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `for_JSON_concat` AS select `Residents`.`Res_ID` AS `Res_ID`,`Residents`.`Enq_ID` AS `Enq_ID`,(select `send_JSON_data`.`Sender` from `send_JSON_data` where `send_JSON_data`.`ID` = 1) AS `Sender`,(select `send_JSON_data`.`Message_open` from `send_JSON_data` where `send_JSON_data`.`ID` = 1) AS `Message_open`,(select `send_JSON_data`.`Header` from `send_JSON_data` where `send_JSON_data`.`ID` = 1) AS `Header`,(select `send_JSON_data`.`Message` from `send_JSON_data` where `send_JSON_data`.`ID` = 1) AS `Message`,(select `send_JSON_data`.`Receiver` from `send_JSON_data` where `send_JSON_data`.`ID` = 1) AS `Receiver`,(select `send_JSON_data`.`CR` from `send_JSON_data` where `send_JSON_data`.`ID` = 1) AS `CR`,concat('Patient Name: ',`Residents`.`FirstName`,' ',`Residents`.`LastName`) AS `Patient_Name`,concat('File Number: ',(select `ID_Res_ID`.`ID_Res_ID` from `ID_Res_ID` where `ID_Res_ID`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `ID_Res_ID`,concat('Gender: ',(select `Enquiry`.`Male_Female` from `Enquiry` where `Enquiry`.`ID` = `Residents`.`Enq_ID`)) AS `Gender`,concat('Admission: ',convert(date_format(`Residents`.`A_Date`,'%d/%m/%y') using utf8mb4)) AS `A_Date`,concat('Age: ',(select `Enquiry`.`Age` from `Enquiry` where `Enquiry`.`ID` = `Residents`.`Enq_ID`)) AS `Age`,concat('ID No. ',(select `Medical`.`ID_No` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `ID_No`,concat('Marital: ',(select `YNU`.`Marital` from `YNU` where `YNU`.`ID` = (select `Enquiry`.`Marital` from `Enquiry` where `Enquiry`.`ID` = `Residents`.`Enq_ID`))) AS `Marital`,concat('Program: ',(select `Mediastyle`.`Mediastyle` from `Mediastyle` where `Mediastyle`.`ID` = (select `Enquiry`.`P_Type` from `Enquiry` where `Enquiry`.`ID` = `Residents`.`Enq_ID`))) AS `Program`,concat('Counsellor: ',(select `Councillors`.`CFName` from `Councillors` where `Councillors`.`ID` = `Residents`.`Clr_ID`)) AS `Clr`,concat('Drugs of Choice: ',(select `Drug_of_Choice`.`Drug` from `Drug_of_Choice` where `Drug_of_Choice`.`ID` = (select `Medical`.`Drug_of_Choice_1` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)),' - ',(select `Drug_of_Choice`.`Drug` from `Drug_of_Choice` where `Drug_of_Choice`.`ID` = (select `Medical`.`Drug_of_Choice_2` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`))) AS `DofC`,concat('Contact name: ',(select `Contact_Information`.`Cont1_Name` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Contact_Name`,concat('Relation: ',(select `Contact_Information`.`Cont1_Relation` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Contact_Relation`,concat('Mobile: ',(select `Contact_Information`.`Cont1_MNumber` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Contact_Mobile`,concat('Email: ',(select `Contact_Information`.`Cont1_EMail` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Contact_Email`,concat('Sponsor: ',(select `Contact_Information`.`Cont2_Name` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Sponsor`,concat('Relation: ',(select `Contact_Information`.`Cont2_Relation` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Sponsor_Relation`,concat('Mobile: ',(select `Contact_Information`.`Cont2_MNumber` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Sponsor_Mobile`,concat('Email: ',(select `Contact_Information`.`Cont2_EMail` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Sponsor_Email`,concat('Eating: ',(select `Medical`.`Eating_Desc` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Eating`,concat('Behaviours: ',(select `Medical`.`Desc` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Behaviour`,concat('Psych. Evaluation: ',(select `Medical`.`PsychEval` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Psyche`,concat('History: ',(select `Medical`.`Previous` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Previous`,concat('Previous Doctor: ',(select `Medical`.`Previous_Doctor` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Previous_Doctor`,concat('Current Medication: ',(select `Medical`.`CurMeds` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Current_Meds`,concat('Chronic Conditions: ',(select `Medical`.`Chronic_Conditions` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Chronic_Conditions`,concat('Chronic Medication: ',(select `Medical`.`Chronic_Meds` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Chronic_Meds`,concat('Recent Medication: ',(select `Medical`.`Meds_72_Hrs` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Meds_72_Hrs`,concat('Reoccurring Symptoms: ',(select `Medical`.`Reoccurring` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Reoccurring`,concat('Disability: ',(select `Medical`.`Disability` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Disability`,concat('Medical Aid: ',(select `Medical`.`MedAidDesc` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Med_Aid`,concat('Number: ',(select `Medical`.`Med_Aid_No` from `Medical` where `Medical`.`Enq_ID` = `Residents`.`Enq_ID`)) AS `Med_Aid_No` from `Residents` where `Residents`.`Info_Sent` is null */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `json_concat_view`
--

/*!50001 DROP VIEW IF EXISTS `json_concat_view`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `json_concat_view` AS select concat_ws('\n                                                ',`for_JSON_concat`.`Message_open`,`for_JSON_concat`.`Header`,convert(`for_JSON_concat`.`Patient_Name` using utf8mb4),`for_JSON_concat`.`ID_Res_ID`,convert(`for_JSON_concat`.`Gender` using utf8mb4),`for_JSON_concat`.`A_Date`,`for_JSON_concat`.`Age`,convert(`for_JSON_concat`.`ID_No` using utf8mb4),convert(`for_JSON_concat`.`Marital` using utf8mb4),convert(`for_JSON_concat`.`Program` using utf8mb4),convert(`for_JSON_concat`.`Clr` using utf8mb4),`for_JSON_concat`.`DofC`,convert(`for_JSON_concat`.`Contact_Name` using utf8mb4),convert(`for_JSON_concat`.`Contact_Relation` using utf8mb4),convert(`for_JSON_concat`.`Contact_Mobile` using utf8mb4),convert(`for_JSON_concat`.`Contact_Email` using utf8mb4),convert(`for_JSON_concat`.`Sponsor` using utf8mb4),convert(`for_JSON_concat`.`Sponsor_Relation` using utf8mb4),convert(`for_JSON_concat`.`Sponsor_Mobile` using utf8mb4),convert(`for_JSON_concat`.`Sponsor_Email` using utf8mb4),`for_JSON_concat`.`Eating`,`for_JSON_concat`.`Behaviour`,`for_JSON_concat`.`Previous`,`for_JSON_concat`.`Previous_Doctor`,`for_JSON_concat`.`Current_Meds`,`for_JSON_concat`.`Chronic_Conditions`,`for_JSON_concat`.`Chronic_Meds`,`for_JSON_concat`.`Meds_72_Hrs`,`for_JSON_concat`.`Reoccurring`,`for_JSON_concat`.`Disability`,`for_JSON_concat`.`Med_Aid`,`for_JSON_concat`.`Med_Aid_No`,' ') AS `Message` from `for_JSON_concat` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `json_discharge_view`
--

/*!50001 DROP VIEW IF EXISTS `json_discharge_view`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `json_discharge_view` AS select concat_ws('\n                                                ',`for_Discharge_concat`.`Message_open`,`for_Discharge_concat`.`Header`,convert(`for_Discharge_concat`.`Patient_Name` using utf8mb4),`for_Discharge_concat`.`ID_Res_ID`,`for_Discharge_concat`.`A_Date`,`for_Discharge_concat`.`D_Date`,convert(`for_Discharge_concat`.`Duration` using utf8mb4),convert(`for_Discharge_concat`.`Discharge_Comment` using utf8mb4),convert(`for_Discharge_concat`.`Clr` using utf8mb4),convert(`for_Discharge_concat`.`Referral` using utf8mb4),' ') AS `Message` from `for_Discharge_concat` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `make_Disposition_json`
--

/*!50001 DROP VIEW IF EXISTS `make_Disposition_json`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `make_Disposition_json` AS select `Enquiry`.`ID` AS `ID`,ifnull((select `Councillors`.`CFName` from `Councillors` where `Councillors`.`ID` = `Enquiry`.`ID`),'Unknown') AS `EOfficer`,`Enquiry`.`FirstName` AS `FirstName`,`Enquiry`.`LastName` AS `LastName`,(select `Contact_Information`.`Cont1_Name` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) AS `CallName`,(select `Contact_Information`.`Cont1_MNumber` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) AS `CallNumber`,(select `Contact_Information`.`Cont1_EMail` from `Contact_Information` where `Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) AS `CallEmail`,cast(`Enquiry`.`EDate` as date) AS `Edate`,to_days(cast(curdate() as date)) - to_days(cast(`Enquiry`.`EDate` as date)) AS `length` from `Enquiry` where `Enquiry`.`Disposition` = 2 and `Enquiry`.`Resident_Number` is null and to_days(cast(curdate() as date)) - to_days(cast(`Enquiry`.`EDate` as date)) >= 7 and (`Enquiry`.`Telegram_Date` is null or to_days(cast(curdate() as date)) - to_days(cast(`Enquiry`.`Telegram_Date` as date)) >= 7) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `make_Stepwork_overdue_telegram`
--

/*!50001 DROP VIEW IF EXISTS `make_Stepwork_overdue_telegram`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `make_Stepwork_overdue_telegram` AS select `Loan`.`ID` AS `ID`,`Loan`.`Resident_ID` AS `Resident_ID`,(select concat(`Residents`.`FirstName`,' ',left(`Residents`.`LastName`,1),'.') from `Residents` where `Residents`.`Res_ID` = `Loan`.`Resident_ID`) AS `ResName`,`Loan`.`Loan_Date` AS `Loan_Date`,ifnull((select `Councillors`.`CFName` from `Councillors` where `Councillors`.`ID` = `Loan`.`Allocater`),'Unassigned') AS `Allocator`,`Loan`.`Redo_Date` AS `Redo_Date`,`Loan`.`Media_ID` AS `Media_ID`,(select `Media`.`Title` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`) AS `Title`,(select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) AS `Loantime`,case when `Loan`.`Redo_Date` is null then to_days(curdate()) - to_days(`Loan`.`Loan_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) else to_days(curdate()) - to_days(`Loan`.`Redo_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) end AS `Overdue`,`Loan`.`Loan_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day AS `Due`,case when `Loan`.`Redo_Date` is null then concat(' on ',`Loan`.`Loan_Date`) else concat(' on ',`Loan`.`Loan_Date`,', Redo on ',`Loan`.`Redo_Date`) end AS `loanredo`,case when (select `Stepwork_Overdue`.`Overdue` from `Stepwork_Overdue` where `Loan`.`ID` = `Stepwork_Overdue`.`ID`) > 1 then 'Days' else 'Day' end AS `daytext`,case when (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) > 1 then 'Days' else 'Day' end AS `loandaytext` from `Loan` where `Loan`.`Return_Date` is null and `Loan`.`Resident_ID` in (select `In_Residents_Lock`.`Res_ID` from `In_Residents_Lock`) and case when `Loan`.`Redo_Date` is null then to_days(curdate()) - to_days(`Loan`.`Loan_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) else to_days(curdate()) - to_days(`Loan`.`Redo_Date` + interval (select `Mediastyle`.`Loantime` from `Mediastyle` where `Mediastyle`.`ID` = (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`)) day) end > 0 order by (select concat(`Residents`.`FirstName`,' ',left(`Residents`.`LastName`,1),'.') from `Residents` where `Residents`.`Res_ID` = `Loan`.`Resident_ID`),`Loan`.`Loan_Date` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `max_PNote_contact`
--

/*!50001 DROP VIEW IF EXISTS `max_PNote_contact`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `max_PNote_contact` AS select `p1`.`Res_ID` AS `Res_ID`,`p1`.`Family_Contact` AS `Family_Contact`,`p1`.`Note_Date` AS `Note_Date` from (`Process_Notes_weekly` `p1` left join `Process_Notes_weekly` `p2` on(`p1`.`Res_ID` = `p2`.`Res_ID` and `p1`.`ID` < `p2`.`ID`)) where (`p1`.`Family_Contact` is not null or `p1`.`Family_Contact` <> '') and `p2`.`ID` is null */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `pivot_Medical_PRN`
--

/*!50001 DROP VIEW IF EXISTS `pivot_Medical_PRN`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `pivot_Medical_PRN` AS select `src`.`Iss_Datetime` AS `Iss_Datetime`,month(`src`.`Iss_Datetime`) AS `mnth`,`src`.`Res_ID` AS `Res_ID`,`src`.`Name` AS `Name`,`src`.`Dose` AS `Dose`,`src`.`Reason` AS `Reason`,`src`.`SIgnature` AS `SIgnature` from (select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Panado` AS `Dose`,'Panado' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Brufen` AS `Dose`,'Brufen' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Hyospasmol` AS `Dose`,'Hyospasmol' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Loperamide` AS `Dose`,'Loperamide' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Valoid` AS `Dose`,'Valoid' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Allergex` AS `Dose`,'Allergex' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Benylin_Syrup` AS `Dose`,'Benylin_Syrup' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Rehidrat` AS `Dose`,'Rehidrat' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Mayogel` AS `Dose`,'Mayogel' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`ACC_200` AS `Dose`,'ACC_200' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Sinustat` AS `Dose`,'Sinustat' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Senokot` AS `Dose`,'Senokot' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN` union all select `Medical_PRN`.`Iss_Datetime` AS `Iss_Datetime`,`Medical_PRN`.`Res_ID` AS `Res_ID`,`Medical_PRN`.`Wormstop` AS `Dose`,'Wormstop' AS `Name`,`Medical_PRN`.`Reason` AS `Reason`,`Medical_PRN`.`SIgnature` AS `SIgnature` from `Medical_PRN`) `src` where `src`.`Dose` is not null order by `src`.`Res_ID` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `remaining_Stepwork`
--

/*!50001 DROP VIEW IF EXISTS `remaining_Stepwork`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`itmedia`@`192.168.0.47` SQL SECURITY DEFINER */
/*!50001 VIEW `remaining_Stepwork` AS select `Loan`.`Resident_ID` AS `Res_ID`,`Loan`.`Media_ID` AS `Media_ID`,(select `Media`.`Title` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`) AS `Title`,(select `Mediastyle`.`Loantime` from `Mediastyle` where (select `Media`.`Mediastyle_ID` from `Media` where `Media`.`ID` = `Loan`.`Media_ID`) = `Mediastyle`.`ID`) AS `Loantime` from `Loan` where `Loan`.`Identified` is not null and `Loan`.`Return_Date` is null */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-23 17:31:11
