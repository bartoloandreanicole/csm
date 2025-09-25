-- Create strands_courses table to handle both strands and courses
-- This table will be used by Module 3 Curriculum Builder and Module 5 Subject Offering History

CREATE TABLE IF NOT EXISTS strands_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    type ENUM('strand', 'course', 'program') NOT NULL DEFAULT 'course',
    department VARCHAR(100),
    description TEXT,
    duration_years DECIMAL(2,1) DEFAULT 4.0,
    total_units INT DEFAULT 120,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample strands and courses
INSERT IGNORE INTO strands_courses (code, name, type, department, description, duration_years, total_units) VALUES
-- College Courses
('BSIT', 'Bachelor of Science in Information Technology', 'course', 'College of Computer Studies', 'Four-year degree program in Information Technology', 4.0, 120),
('BSCS', 'Bachelor of Science in Computer Science', 'course', 'College of Computer Studies', 'Four-year degree program in Computer Science', 4.0, 120),
('BSA', 'Bachelor of Science in Accountancy', 'course', 'College of Business Administration', 'Four-year degree program in Accountancy', 4.0, 120),
('BSBA', 'Bachelor of Science in Business Administration', 'course', 'College of Business Administration', 'Four-year degree program in Business Administration', 4.0, 120),
('BSED', 'Bachelor of Science in Education', 'course', 'College of Education', 'Four-year degree program in Education', 4.0, 120),
('BSN', 'Bachelor of Science in Nursing', 'course', 'College of Nursing', 'Four-year degree program in Nursing', 4.0, 120),

-- Senior High School Strands
('STEM', 'Science, Technology, Engineering and Mathematics', 'strand', 'Senior High School', 'STEM strand for Grade 11-12', 2.0, 80),
('ABM', 'Accountancy, Business and Management', 'strand', 'Senior High School', 'ABM strand for Grade 11-12', 2.0, 80),
('HUMSS', 'Humanities and Social Sciences', 'strand', 'Senior High School', 'HUMSS strand for Grade 11-12', 2.0, 80),
('GAS', 'General Academic Strand', 'strand', 'Senior High School', 'GAS strand for Grade 11-12', 2.0, 80),
('TVL-ICT', 'Technical-Vocational-Livelihood - ICT', 'strand', 'Senior High School', 'TVL-ICT strand for Grade 11-12', 2.0, 80),
('TVL-HE', 'Technical-Vocational-Livelihood - Home Economics', 'strand', 'Senior High School', 'TVL-HE strand for Grade 11-12', 2.0, 80),

-- Technical Programs
('TESDA-IT', 'Computer Systems Servicing NC II', 'program', 'Technical Education', 'Technical certification program in Computer Systems', 0.5, 20),
('TESDA-AUTO', 'Automotive Servicing NC II', 'program', 'Technical Education', 'Technical certification program in Automotive', 0.5, 20);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_strands_courses_type ON strands_courses(type);
CREATE INDEX IF NOT EXISTS idx_strands_courses_status ON strands_courses(status);
CREATE INDEX IF NOT EXISTS idx_strands_courses_code ON strands_courses(code);

-- Create a view for easy access to active strands and courses
CREATE OR REPLACE VIEW v_active_strands_courses AS
SELECT 
    id,
    code,
    name,
    type,
    department,
    description,
    duration_years,
    total_units,
    CASE 
        WHEN type = 'strand' THEN CONCAT(code, ' - ', name, ' (Strand)')
        WHEN type = 'course' THEN CONCAT(code, ' - ', name, ' (Course)')
        ELSE CONCAT(code, ' - ', name, ' (Program)')
    END as display_name
FROM strands_courses 
WHERE status = 'active' 
ORDER BY type, name;
