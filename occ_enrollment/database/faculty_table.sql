USE occ_enrollment;

DROP TABLE IF EXISTS faculty;

CREATE TABLE faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    professor_name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO faculty (professor_name, department, specialization) VALUES
('Dr. John Smith', 'Computer Science', 'Web Development'),
('Prof. Maria Garcia', 'Education', 'Mathematics Education'),
('Dr. Robert Wilson', 'Technology', 'Industrial Technology'),
('Prof. Sarah Johnson', 'Education', 'Science Education'),
('Dr. Robert Wilson', 'Technology', 'Industrial Technology'),
('Prof. Sarah Johnson', 'Education', 'Science Education');
