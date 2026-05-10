-- HMS Professional Database Backup
-- Generated: 2026-05-10 14:53:53

SET FOREIGN_KEY_CHECKS = 0;



CREATE TABLE `appointment` (
  `Appointment_ID` int(11) NOT NULL,
  `Date` date DEFAULT NULL,
  `Time` time DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL CHECK (`Status` in ('Scheduled','Completed','Cancelled')),
  `Patient_ID` int(11) DEFAULT NULL,
  `Room_ID` int(11) DEFAULT NULL,
  `Doctor_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Appointment_ID`),
  KEY `Patient_ID` (`Patient_ID`),
  KEY `Room_ID` (`Room_ID`),
  KEY `Doctor_ID` (`Doctor_ID`),
  CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`Patient_ID`) REFERENCES `patient` (`Patient_ID`),
  CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`Room_ID`) REFERENCES `room` (`Room_ID`),
  CONSTRAINT `appointment_ibfk_3` FOREIGN KEY (`Doctor_ID`) REFERENCES `staff` (`Doctor_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO appointment VALUES('1','2026-05-12','10:00:00','Cancelled','1','102','2');
INSERT INTO appointment VALUES('2','2026-05-12','11:30:00','Scheduled','2','105','3');
INSERT INTO appointment VALUES('3','2026-05-10','09:00:00','Completed','3','101','4');
INSERT INTO appointment VALUES('1002','2026-05-11','14:30:00','Scheduled','1002','102','3');



CREATE TABLE `appointments_medication` (
  `Medication_ID` int(11) NOT NULL,
  `Appointment_ID` int(11) NOT NULL,
  PRIMARY KEY (`Medication_ID`,`Appointment_ID`),
  KEY `Appointment_ID` (`Appointment_ID`),
  CONSTRAINT `appointments_medication_ibfk_1` FOREIGN KEY (`Medication_ID`) REFERENCES `medication` (`Medication_ID`),
  CONSTRAINT `appointments_medication_ibfk_2` FOREIGN KEY (`Appointment_ID`) REFERENCES `appointment` (`Appointment_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `billing` (
  `Bill_ID` int(11) NOT NULL,
  `Amount` decimal(10,2) DEFAULT NULL,
  `Payment_Date` date DEFAULT NULL,
  `Payment_Method` varchar(50) DEFAULT NULL,
  `Patient_ID` int(11) DEFAULT NULL,
  `Payment_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Bill_ID`),
  KEY `Patient_ID` (`Patient_ID`),
  KEY `Payment_ID` (`Payment_ID`),
  CONSTRAINT `billing_ibfk_1` FOREIGN KEY (`Patient_ID`) REFERENCES `patient` (`Patient_ID`),
  CONSTRAINT `billing_ibfk_2` FOREIGN KEY (`Payment_ID`) REFERENCES `payment` (`Payment_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO billing VALUES('1','1500.00','2026-05-10','Credit Card','3','501');
INSERT INTO billing VALUES('2','850.50','2026-05-09','Cash','1','502');
INSERT INTO billing VALUES('1002','1200.00','2026-05-10','Bank Transfer','1002','1212');



CREATE TABLE `department` (
  `Department_ID` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Location` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Department_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO department VALUES('1','Dental (اسنان)','Building A, Floor 1');
INSERT INTO department VALUES('2','Ortho (عظام)','Building A, Floor 2');
INSERT INTO department VALUES('3','Internal (بطنة)','Building B, Floor 1');
INSERT INTO department VALUES('4','Nursing','Central Wing');
INSERT INTO department VALUES('5','Reception','Main Lobby');



CREATE TABLE `doctor_phones` (
  `Doctor_ID` int(11) NOT NULL,
  `PhoneNumber` varchar(15) NOT NULL,
  PRIMARY KEY (`Doctor_ID`,`PhoneNumber`),
  CONSTRAINT `doctor_phones_ibfk_1` FOREIGN KEY (`Doctor_ID`) REFERENCES `staff` (`Doctor_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `medical_record` (
  `Record_ID` int(11) NOT NULL,
  `Date` date DEFAULT NULL,
  `Diagnosis` varchar(100) DEFAULT NULL,
  `Notes` varchar(100) DEFAULT NULL,
  `Treatment` varchar(100) DEFAULT NULL,
  `Patient_ID` int(11) DEFAULT NULL,
  `Doctor_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Record_ID`),
  KEY `Patient_ID` (`Patient_ID`),
  KEY `Doctor_ID` (`Doctor_ID`),
  CONSTRAINT `medical_record_ibfk_1` FOREIGN KEY (`Patient_ID`) REFERENCES `patient` (`Patient_ID`),
  CONSTRAINT `medical_record_ibfk_2` FOREIGN KEY (`Doctor_ID`) REFERENCES `staff` (`Doctor_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO medical_record VALUES('1','2026-05-10','Acute Gastritis','Patient complained of stomach pain','Antacids and rest','3','4');
INSERT INTO medical_record VALUES('1002','2026-05-10','ENTA MSH KOWYES','private shii','Et3ab ya 3am','1002','2');



CREATE TABLE `medication` (
  `Medication_ID` int(11) NOT NULL,
  `Name` varchar(50) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`Medication_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO medication VALUES('1','Amoxicillin','45.00');
INSERT INTO medication VALUES('2','Panadol Extra','25.00');
INSERT INTO medication VALUES('3','Voltaren Gel','60.00');



CREATE TABLE `nurse` (
  `Nurse_ID` int(11) NOT NULL,
  `Fname` varchar(50) DEFAULT NULL,
  `Lname` varchar(50) DEFAULT NULL,
  `Phone` varchar(15) DEFAULT NULL,
  `Department_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Nurse_ID`),
  KEY `Department_ID` (`Department_ID`),
  CONSTRAINT `nurse_ibfk_1` FOREIGN KEY (`Department_ID`) REFERENCES `department` (`Department_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO nurse VALUES('1','Sarah','Ali','01012345678','4');
INSERT INTO nurse VALUES('2','Mona','Hassan','01223456789','4');
INSERT INTO nurse VALUES('3','Laila','Zaki','01556789012','4');



CREATE TABLE `nurse_assignment` (
  `Nurse_ID` int(11) NOT NULL,
  `Room_ID` int(11) NOT NULL,
  PRIMARY KEY (`Nurse_ID`,`Room_ID`),
  KEY `Room_ID` (`Room_ID`),
  CONSTRAINT `nurse_assignment_ibfk_1` FOREIGN KEY (`Nurse_ID`) REFERENCES `nurse` (`Nurse_ID`),
  CONSTRAINT `nurse_assignment_ibfk_2` FOREIGN KEY (`Room_ID`) REFERENCES `room` (`Room_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `patient` (
  `Patient_ID` int(11) NOT NULL,
  `Registration_Date` date DEFAULT NULL,
  `Fname` varchar(20) DEFAULT NULL,
  `Lname` varchar(20) DEFAULT NULL,
  `Gender` varchar(1) DEFAULT NULL CHECK (`Gender` in ('M','F')),
  `Date_of_Birth` date DEFAULT NULL,
  `City` varchar(20) DEFAULT NULL,
  `Street` varchar(20) DEFAULT NULL,
  `Building` varchar(20) DEFAULT NULL,
  `Room_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Patient_ID`),
  KEY `Room_ID` (`Room_ID`),
  CONSTRAINT `patient_ibfk_1` FOREIGN KEY (`Room_ID`) REFERENCES `room` (`Room_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO patient VALUES('1','2026-05-01','Omar','Kamal','M','1990-05-15','Cairo','El-Tahrir','Bldg 12','102');
INSERT INTO patient VALUES('2','2026-05-05','Hania','Sami','F','1985-11-22','Giza','Pyramids St','Bldg 5A','105');
INSERT INTO patient VALUES('3','2026-05-09','Zaid','Karim','M','2005-02-10','Alexandria','Corniche','Bldg 9',NULL);
INSERT INTO patient VALUES('4','2026-05-10','Nour','Eldin','F','1998-07-30','Cairo','Nasr City','Bldg 44',NULL);
INSERT INTO patient VALUES('1002','2026-05-10','Patient','Test1','M','2001-08-01','city test','st test','buil test','103');



CREATE TABLE `patient_phones` (
  `Patient_ID` int(11) NOT NULL,
  `PhoneNumber` varchar(15) NOT NULL,
  PRIMARY KEY (`Patient_ID`,`PhoneNumber`),
  CONSTRAINT `patient_phones_ibfk_1` FOREIGN KEY (`Patient_ID`) REFERENCES `patient` (`Patient_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `payment` (
  `Payment_ID` int(11) NOT NULL,
  `Amount` decimal(10,2) DEFAULT NULL,
  `Method` varchar(50) DEFAULT NULL,
  `Date` date DEFAULT NULL,
  PRIMARY KEY (`Payment_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO payment VALUES('501','1500.00','Credit Card','2026-05-10');
INSERT INTO payment VALUES('502','850.50','Cash','2026-05-09');
INSERT INTO payment VALUES('1212','1200.00','Bank Transfer','2026-05-10');



CREATE TABLE `perscription` (
  `Perscription_ID` int(11) NOT NULL,
  `Medications` varchar(100) DEFAULT NULL,
  `Dosage` varchar(100) DEFAULT NULL,
  `Instructions` varchar(100) DEFAULT NULL,
  `Appointment_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Perscription_ID`),
  KEY `Appointment_ID` (`Appointment_ID`),
  CONSTRAINT `perscription_ibfk_1` FOREIGN KEY (`Appointment_ID`) REFERENCES `appointment` (`Appointment_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO perscription VALUES('1','Amoxicillin, Panadol','500mg x3 daily','After meals','3');



CREATE TABLE `room` (
  `Room_ID` int(11) NOT NULL,
  `Phone` varchar(15) DEFAULT NULL,
  `Status` varchar(20) DEFAULT NULL CHECK (`Status` in ('Available','Occupied','Under Maintenance')),
  `Room_Type` varchar(50) DEFAULT NULL,
  `Doctor_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Room_ID`),
  KEY `Doctor_ID` (`Doctor_ID`),
  CONSTRAINT `room_ibfk_1` FOREIGN KEY (`Doctor_ID`) REFERENCES `staff` (`Doctor_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO room VALUES('101','EXT-101','Available','Single - VIP','2');
INSERT INTO room VALUES('102','EXT-102','Occupied','Double - Standard','3');
INSERT INTO room VALUES('103','EXT-103','Available','Single - VIP','4');
INSERT INTO room VALUES('104','EXT-104','Under Maintenance','Double - Standard',NULL);
INSERT INTO room VALUES('105','EXT-105','Occupied','Single - VIP','2');



CREATE TABLE `staff` (
  `Doctor_ID` int(11) NOT NULL,
  `Fname` varchar(50) DEFAULT NULL,
  `Lname` varchar(50) DEFAULT NULL,
  `Role` varchar(20) NOT NULL DEFAULT 'Doctor',
  `Specialization` varchar(50) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Salary` decimal(10,2) DEFAULT NULL,
  `Department_ID` int(11) DEFAULT NULL,
  `Password` varchar(255) NOT NULL DEFAULT 'password123',
  PRIMARY KEY (`Doctor_ID`),
  UNIQUE KEY `Email` (`Email`),
  KEY `Department_ID` (`Department_ID`),
  CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`Department_ID`) REFERENCES `department` (`Department_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO staff VALUES('1','Ahmed','Ramadan','Admin','IT Management','ahmed.ramadan.24030005@iu.edu.eg','45000.00','5','password123');
INSERT INTO staff VALUES('2','Youssef','Noby','Doctor','Orthopedic Surgeon','youssef.ahmed.24030126@iu.edu.eg','35000.00','2','password123');
INSERT INTO staff VALUES('3','Eyad','Mohamed','Doctor','Dentist','eyad.mohamed.24030150@iu.edu.eg','32000.00','1','password123');
INSERT INTO staff VALUES('4','Moatasem','Mostafa','Doctor','Internal Medicine','moatasem.mostafa.24030055@iu.edu.eg','30000.00','3','password123');
INSERT INTO staff VALUES('5','Marwan','Bahaa','Receptionist',NULL,'marwan.mohammed.24030006@iu.edu.eg','12000.00','5','password123');
INSERT INTO staff VALUES('6','Youssef','Wael','Receptionist',NULL,'youssef.atef.24030217@iu.edu.eg','12000.00','5','password123');


SET FOREIGN_KEY_CHECKS = 1;