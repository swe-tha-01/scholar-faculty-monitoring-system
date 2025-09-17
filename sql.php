CREATE TABLE student_basic (
    rollno VARCHAR(20),
    name VARCHAR(100),
    regno VARCHAR(50),
    email VARCHAR(100),
    dob DATE,
    bg varchar(20),
    address VARCHAR(255),
    student_mobile VARCHAR(15),
    aadhaar_no VARCHAR(20),
    mt varchar(20),
    mot varchar(20),
    hsp varchar(20),
    father_name VARCHAR(100),
    father_occupation VARCHAR(100),
    father_mobile VARCHAR(15),
    mother_name VARCHAR(100),
    mother_occupation VARCHAR(100),
    mother_mobile VARCHAR(15),
    gname varchar(30),
    gmob varchar(20),
    gocc varchar(30),
    PRIMARY KEY (rollno)
);

CREATE TABLE semester1 (
    rollno VARCHAR(20),
    subcode VARCHAR(20),
    subject VARCHAR(30),
    marks int(3),
    FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE
);
ALTER TABLE semester1
MODIFY COLUMN marks INT CHECK (marks >= 0 AND marks <= 100);

CREATE TABLE semester2 (
    rollno VARCHAR(20),
    subcode VARCHAR(20),
    subject VARCHAR(30),
    marks int(3),
    FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE
);
ALTER TABLE semester2
MODIFY COLUMN marks INT CHECK (marks >= 0 AND marks <= 100);

CREATE TABLE semester3 (
    rollno VARCHAR(20),
    subcode VARCHAR(20),
    subject VARCHAR(30),
    marks int(3),
    FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE
);
ALTER TABLE semester3
MODIFY COLUMN marks INT CHECK (marks >= 0 AND marks <= 100);

CREATE TABLE semester4 (
    rollno VARCHAR(20),
    subcode VARCHAR(20),
    subject VARCHAR(30),
    marks int(3),
    FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE
);
ALTER TABLE semester4
MODIFY COLUMN marks INT CHECK (marks >= 0 AND marks <= 100);

CREATE TABLE semester5(
    rollno VARCHAR(20),
    subcode VARCHAR(20),
    subject VARCHAR(30),
    marks int(3),
    FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE
);
ALTER TABLE semester5
MODIFY COLUMN marks INT CHECK (marks >= 0 AND marks <= 100);

CREATE TABLE semester6 (
    rollno VARCHAR(20),
    subcode VARCHAR(20),
    subject VARCHAR(30),
    marks int(3),
    FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE
);
ALTER TABLE semester6
MODIFY COLUMN marks INT CHECK (marks >= 0 AND marks <= 100);

CREATE TABLE attendance (
    rollno VARCHAR(20),
    semester int(2),
    working_days int(4),
    days_present double,
    days_absent double,
        FOREIGN KEY (rollno) REFERENCES student_basic(rollno) ON DELETE CASCADE

);

create database faculty_management;
CREATE TABLE faculties (
    image blob,
    faculty_id varchar(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    designation VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone_no VARCHAR(20) NOT NULL,
    date_of_joined DATE NOT NULL,
    academic_qualifications TEXT NOT NULL,
    courses_taught TEXT NOT NULL,
    research_interests TEXT NOT NULL,
    publications TEXT NOT NULL,
    
);

create database test_db;
create table users(
    id int(11),
    user_name varchar(100),
    password varchar(100), 
);





