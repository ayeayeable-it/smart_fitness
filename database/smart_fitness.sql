CREATE DATABASE IF NOT EXISTS smart_fitness CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_fitness;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    age INT NULL,
    gender ENUM('male', 'female', 'other') NULL,
    height_cm DECIMAL(5,2) NULL,
    weight_kg DECIMAL(5,2) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. BMI Records Table
CREATE TABLE IF NOT EXISTS bmi_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    height_cm DECIMAL(5,2) NOT NULL,
    weight_kg DECIMAL(5,2) NOT NULL,
    bmi_value DECIMAL(4,2) NOT NULL,
    category ENUM('Underweight', 'Normal', 'Overweight', 'Obese') NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Fitness Goals Table
CREATE TABLE IF NOT EXISTS fitness_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    goal_type ENUM('weight_loss', 'muscle_gain', 'endurance', 'flexibility', 'general_fitness') NOT NULL,
    target_weight_kg DECIMAL(5,2) NULL,
    activity_level ENUM('sedentary', 'light', 'moderate', 'active') DEFAULT 'moderate',
    status ENUM('active', 'achieved', 'paused') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Exercise Library
CREATE TABLE IF NOT EXISTS exercises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('cardio', 'strength', 'flexibility', 'hiit', 'core') NOT NULL,
    difficulty ENUM('beginner', 'intermediate', 'advanced') NOT NULL,
    target_goal ENUM('weight_loss', 'muscle_gain', 'endurance', 'flexibility', 'general_fitness') NOT NULL,
    calories_per_min DECIMAL(5,2) DEFAULT 5.00,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Workout Plans Table
CREATE TABLE IF NOT EXISTS workout_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan_name VARCHAR(100) NOT NULL,
    is_ai_generated TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Workout Plan Items
CREATE TABLE IF NOT EXISTS workout_plan_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_id INT NOT NULL,
    exercise_id INT NOT NULL,
    day_of_week ENUM('Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun') NOT NULL,
    sets INT DEFAULT 3,
    reps INT DEFAULT 12,
    duration_min INT DEFAULT 15,
    FOREIGN KEY (plan_id) REFERENCES workout_plans(id) ON DELETE CASCADE,
    FOREIGN KEY (exercise_id) REFERENCES exercises(id) ON DELETE CASCADE
);

-- 7. Trainers Table
CREATE TABLE IF NOT EXISTS trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    email VARCHAR(100) NULL,
    phone VARCHAR(30) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. Gym Classes Table
CREATE TABLE IF NOT EXISTS gym_classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    trainer_id INT NOT NULL,
    schedule_datetime DATETIME NOT NULL,
    capacity INT NOT NULL DEFAULT 20,
    description TEXT,
    status ENUM('scheduled', 'cancelled', 'completed') DEFAULT 'scheduled',
    FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE CASCADE
);

-- 9. Class Bookings Table
CREATE TABLE IF NOT EXISTS class_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    class_id INT NOT NULL,
    booking_status ENUM('booked', 'cancelled') DEFAULT 'booked',
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_class (user_id, class_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES gym_classes(id) ON DELETE CASCADE
);

-- 10. Progress Tracking Table
CREATE TABLE IF NOT EXISTS progress_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    log_date DATE NOT NULL,
    weight_kg DECIMAL(5,2) NULL,
    workout_minutes INT DEFAULT 0,
    calories_burned DECIMAL(6,2) DEFAULT 0.00,
    notes VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Seed Default Admin (admin@smartfitness.com / password)
INSERT INTO users (full_name, email, password_hash, role) VALUES
('System Admin', 'admin@smartfitness.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Seed Sample Member (user@smartfitness.com / password)
INSERT INTO users (full_name, email, password_hash, role, age, gender, height_cm, weight_kg) VALUES
('Aung Kyaw', 'user@smartfitness.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 26, 'male', 172.00, 68.50);

-- Seed Sample Exercises
INSERT INTO exercises (name, category, difficulty, target_goal, calories_per_min, description) VALUES
('Brisk Walking', 'cardio', 'beginner', 'weight_loss', 5.50, 'Low-impact steady cardio ideal for fat burning and warm-ups.'),
('Jump Rope', 'hiit', 'intermediate', 'weight_loss', 12.00, 'High-intensity cardio that boosts stamina and burns calories rapidly.'),
('Bodyweight Squats', 'strength', 'beginner', 'muscle_gain', 6.50, 'Fundamental lower-body movement targeting quads, glutes, and core.'),
('Push-Ups', 'strength', 'beginner', 'muscle_gain', 7.00, 'Upper-body compound exercise for chest, shoulders, and triceps.'),
('Dumbbell Deadlifts', 'strength', 'intermediate', 'muscle_gain', 8.00, 'Builds posterior chain strength across hamstrings, glutes, and back.'),
('Plank Hold', 'core', 'beginner', 'general_fitness', 4.50, 'Isometric core stability drill that improves posture.'),
('Sun Salutation Yoga', 'flexibility', 'beginner', 'flexibility', 3.50, 'Flowing sequence that lengthens muscles and relieves joint stiffness.'),
('Mountain Climbers', 'hiit', 'intermediate', 'endurance', 10.50, 'Dynamic full-body conditioning move for agility and heart rate.'),
('Cycling Intervals', 'cardio', 'intermediate', 'endurance', 9.50, 'Alternating high and moderate resistance intervals for aerobic capacity.'),
('Dynamic Hip Mobility', 'flexibility', 'beginner', 'flexibility', 3.00, 'Gentle stretches to improve range of motion in hips and lower back.');

-- Seed Sample Trainers
INSERT INTO trainers (name, specialization, email, phone) VALUES
('Coach Min Htet', 'Strength & Conditioning', 'minhtet@smartfitness.com', '09-400111222'),
('Coach Su Myat', 'Yoga & Mobility', 'sumyat@smartfitness.com', '09-400333444'),
('Coach Htet Aung', 'HIIT & Cardio Endurance', 'htetaung@smartfitness.com', '09-400555666');

-- Seed Sample Gym Classes
INSERT INTO gym_classes (title, trainer_id, schedule_datetime, capacity, description, status) VALUES
('Morning Fat-Burn HIIT', 3, DATE_ADD(NOW(), INTERVAL 2 DAY), 20, 'Energetic 45-minute circuit designed to maximize calorie burn.', 'scheduled'),
('Sunrise Vinyasa Yoga', 2, DATE_ADD(NOW(), INTERVAL 3 DAY), 15, 'Flowing poses focused on flexibility, breathing, and stress relief.', 'scheduled'),
('Full-Body Strength Lab', 1, DATE_ADD(NOW(), INTERVAL 4 DAY), 18, 'Guided resistance session covering squats, presses, and core work.', 'scheduled');

-- Seed Sample Progress & BMI for Demo User
INSERT INTO bmi_records (user_id, height_cm, weight_kg, bmi_value, category) VALUES
(2, 172.00, 71.00, 24.00, 'Normal'),
(2, 172.00, 68.50, 23.15, 'Normal');

INSERT INTO fitness_goals (user_id, goal_type, target_weight_kg, activity_level, status) VALUES
(2, 'muscle_gain', 72.00, 'moderate', 'active');

INSERT INTO progress_logs (user_id, log_date, weight_kg, workout_minutes, calories_burned, notes) VALUES
(2, DATE_SUB(CURDATE(), INTERVAL 6 DAY), 70.20, 40, 280.00, 'Upper body strength'),
(2, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 69.50, 35, 310.00, 'Morning HIIT session'),
(2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 68.90, 50, 360.00, 'Full body + stretching'),
(2, CURDATE(), 68.50, 45, 340.00, 'Feeling stronger today');
