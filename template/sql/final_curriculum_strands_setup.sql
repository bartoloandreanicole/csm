-- Final setup for curriculum with strands_courses
-- This script handles existing columns and constraints properly

-- Create strands_courses table if it doesn't exist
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

-- Check if foreign key constraint exists, if not add it
-- (Your curriculum table already has strand_course_id column)
SET @fk_exists = (
    SELECT COUNT(*) 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'curriculum' 
    AND CONSTRAINT_NAME = 'fk_curriculum_strand_course'
);

-- Only add foreign key if it doesn't exist
SET @sql = IF(@fk_exists = 0, 
    'ALTER TABLE curriculum ADD CONSTRAINT fk_curriculum_strand_course FOREIGN KEY (strand_course_id) REFERENCES strands_courses(id) ON DELETE SET NULL',
    'SELECT "Foreign key already exists" as status'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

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
('TVL-HE', 'Technical-Vocational-Livelihood - Home Economics', 'strand', 'Senior High School', 'TVL-HE strand for Grade 11-12', 2.0, 80);

-- Create indexes for better performance (ignore if they exist)
CREATE INDEX IF NOT EXISTS idx_curriculum_strand_course ON curriculum(strand_course_id);
CREATE INDEX IF NOT EXISTS idx_strands_courses_type ON strands_courses(type);
CREATE INDEX IF NOT EXISTS idx_strands_courses_status ON strands_courses(status);

-- Update the curriculum view to include strand/course information
DROP VIEW IF EXISTS v_curriculum_details;

CREATE VIEW v_curriculum_details AS
SELECT 
    c.id as curriculum_id,
    c.program_id,
    c.subject_id,
    c.strand_course_id,
    c.academic_year,
    c.semester,
    c.year_level,
    c.is_required,
    c.status as curriculum_status,
    c.created_at as curriculum_created_at,
    p.program_name,
    s.subject_code,
    s.subject_name,
    s.description as subject_description,
    sc.code as strand_course_code,
    sc.name as strand_course_name,
    sc.type as strand_course_type,
    sc.department as strand_course_department
FROM curriculum c
LEFT JOIN programs p ON c.program_id = p.id
LEFT JOIN subjects s ON c.subject_id = s.id
LEFT JOIN strands_courses sc ON c.strand_course_id = sc.id
WHERE c.status = 'active' 
AND (p.status = 'active' OR p.status IS NULL)
AND s.status = 'active'
AND (sc.status = 'active' OR sc.status IS NULL);

-- Show completion message
SELECT 'Curriculum and strands_courses setup completed successfully!' as status;
