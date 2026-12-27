CREATE TABLE learning_courses (
  CourseID INT AUTO_INCREMENT PRIMARY KEY,
  CourseTitle VARCHAR(150) NOT NULL,
  CourseDescription VARCHAR(500) NOT NULL,
  CourseLevel VARCHAR(20) NOT NULL,
  CourseImage VARCHAR(255) NULL
);

INSERT INTO learning_courses (CourseTitle, CourseDescription, CourseLevel) VALUES
('Computer Science', 'Learn programming, databases and web development.', 'Beginner'),
('Cyber Security', 'Learn how to protect networks and data from attacks.', 'Intermediate'),
('Business', 'Learn management, marketing and finance.', 'Beginner');
