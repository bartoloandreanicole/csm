-- Populate strands_courses table with proper data
-- This will fix the "undefined - undefined" issue

-- Clear existing invalid data
DELETE FROM strands_courses WHERE code = 'engineering' OR code IS NULL OR name IS NULL;

-- Insert proper College Courses
INSERT IGNORE INTO strands_courses (code, name, type, department, description, duration_years, total_units, status) VALUES
-- College Courses
('BSIT', 'Bachelor of Science in Information Technology', 'course', 'College of Computer Studies', 'Four-year degree program in Information Technology', 4.0, 120, 'active'),
('BSCS', 'Bachelor of Science in Computer Science', 'course', 'College of Computer Studies', 'Four-year degree program in Computer Science', 4.0, 120, 'active'),
('BSA', 'Bachelor of Science in Accountancy', 'course', 'College of Business Administration', 'Four-year degree program in Accountancy', 4.0, 120, 'active'),
('BSBA', 'Bachelor of Science in Business Administration', 'course', 'College of Business Administration', 'Four-year degree program in Business Administration', 4.0, 120, 'active'),
('BSED', 'Bachelor of Science in Education', 'course', 'College of Education', 'Four-year degree program in Education', 4.0, 120, 'active'),
('BSN', 'Bachelor of Science in Nursing', 'course', 'College of Nursing', 'Four-year degree program in Nursing', 4.0, 120, 'active'),
('BSCE', 'Bachelor of Science in Civil Engineering', 'course', 'College of Engineering', 'Four-year degree program in Civil Engineering', 4.0, 120, 'active'),
('BSEE', 'Bachelor of Science in Electrical Engineering', 'course', 'College of Engineering', 'Four-year degree program in Electrical Engineering', 4.0, 120, 'active'),

-- Senior High School Strands
('STEM', 'Science, Technology, Engineering and Mathematics', 'strand', 'Senior High School', 'STEM strand for Grade 11-12', 2.0, 80, 'active'),
('ABM', 'Accountancy, Business and Management', 'strand', 'Senior High School', 'ABM strand for Grade 11-12', 2.0, 80, 'active'),
('HUMSS', 'Humanities and Social Sciences', 'strand', 'Senior High School', 'HUMSS strand for Grade 11-12', 2.0, 80, 'active'),
('GAS', 'General Academic Strand', 'strand', 'Senior High School', 'GAS strand for Grade 11-12', 2.0, 80, 'active'),
('TVL-ICT', 'Technical-Vocational-Livelihood - ICT', 'strand', 'Senior High School', 'TVL-ICT strand for Grade 11-12', 2.0, 80, 'active'),
('TVL-HE', 'Technical-Vocational-Livelihood - Home Economics', 'strand', 'Senior High School', 'TVL-HE strand for Grade 11-12', 2.0, 80, 'active'),
('TVL-IA', 'Technical-Vocational-Livelihood - Industrial Arts', 'strand', 'Senior High School', 'TVL-IA strand for Grade 11-12', 2.0, 80, 'active'),

-- Technical Programs
('TESDA-CSS', 'Computer Systems Servicing NC II', 'program', 'Technical Education', 'Technical certification program in Computer Systems', 0.5, 20, 'active'),
('TESDA-AUTO', 'Automotive Servicing NC II', 'program', 'Technical Education', 'Technical certification program in Automotive', 0.5, 20, 'active'),
('TESDA-ELEC', 'Electrical Installation and Maintenance NC II', 'program', 'Technical Education', 'Technical certification program in Electrical', 0.5, 20, 'active');

-- Show results
SELECT 'Strands and courses populated successfully!' as status;
SELECT COUNT(*) as total_records FROM strands_courses WHERE status = 'active';
