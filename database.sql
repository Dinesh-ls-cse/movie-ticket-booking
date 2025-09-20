-- Use the cinema_booking database
USE cinema_booking;

-- Create movies table
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    language VARCHAR(100),
    genre VARCHAR(255),
    rating VARCHAR(10),
    duration VARCHAR(50),
    release_date VARCHAR(50),
    poster_path VARCHAR(255),
    description TEXT,
    director VARCHAR(100),
    music VARCHAR(100),
    cinematography VARCHAR(100),
    production VARCHAR(100)
);

-- Create theaters table
CREATE TABLE theaters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    location VARCHAR(100),
    amenities TEXT
);

-- Create showtimes table
CREATE TABLE showtimes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT,
    theater_id INT,
    show_date DATE,
    show_time VARCHAR(20),
    format VARCHAR(10),
    is_premium BOOLEAN,
    base_price DECIMAL(10,2),
    FOREIGN KEY (movie_id) REFERENCES movies(id),
    FOREIGN KEY (theater_id) REFERENCES theaters(id)
);

-- Create seats table
CREATE TABLE seats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    theater_id INT,
    row_name CHAR(1),
    seat_number INT,
    seat_type VARCHAR(20),
    FOREIGN KEY (theater_id) REFERENCES theaters(id)
);

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at DATETIME
);

-- Create bookings table
CREATE TABLE bookings (
    booking_id VARCHAR(20) PRIMARY KEY,
    movie_name VARCHAR(255),
    theater_name VARCHAR(255),
    show_date VARCHAR(50),
    show_time VARCHAR(20),
    seats TEXT,
    amount DECIMAL(10,2),
    payment_id VARCHAR(50),
    transaction_date VARCHAR(50),
    customer_email VARCHAR(100),
    customer_phone VARCHAR(15),
    booking_status VARCHAR(20)
);

-- Create user_bookings table
CREATE TABLE user_bookings (
    user_id INT,
    booking_id VARCHAR(20),
    PRIMARY KEY (user_id, booking_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

-- Create seat_bookings table
CREATE TABLE seat_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(20),
    showtime_id INT,
    seat_id INT,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
    FOREIGN KEY (showtime_id) REFERENCES showtimes(id),
    FOREIGN KEY (seat_id) REFERENCES seats(id)
);

-- Insert data into the movies table
INSERT INTO movies (title, language, genre, rating, duration, release_date, poster_path, description, director, music, cinematography, production) VALUES
('GOAT (The Greatest of All Time)', 'Tamil', 'Action, Sci-Fi', '9.9/10', '2h 30min', 'Coming Soon', 'images/goat.jpg', 'GOAT is a high-concept action sci-fi film featuring Vijay in dual roles. The story revolves around futuristic technology, time travel, and an emotional bond between past and future generations.', 'Venkat Prabhu', 'Yuvan Shankar Raja', 'Siddhartha Nuni', 'AGS Entertainment'),
('Good Bad Ugly', 'Tamil, Telugu, Hindi', 'Action, Drama, Thriller', '8.6/10', '2h 20min', '10 Apr, 2025', 'images/goodbadugly.jpg', 'Good Bad Ugly is a Tamil movie starring Ajith Kumar and Trisha Krishnan in prominent roles. It is written and directed by Adhik Ravichandran.', 'Adhik Ravichandran', 'G. V. Prakash Kumar', 'TBA', 'Naveen Yerneni, Ravi Shankar Yalamanchili'),
('Vettaiyan', 'Tamil', 'Action, Drama', '8.5/10', '2h 45min', 'In Theaters Now', 'images/vettaiyan.jpg', 'Vettaiyan is an action-packed drama featuring Rajinikanth in the lead role. The film follows the story of a veteran police officer who takes on a dangerous mission to bring down a powerful criminal syndicate.', 'T.J. Gnanavel', 'Anirudh Ravichander', 'S.R. Kathir', 'Lyca Productions'),
('Deadpool & Wolverine', 'English', 'Action, Comedy, Superhero', '9.0/10', '2h 7min', 'In Theaters Now', 'images/deadpool-wolverine-comics-.jpg', 'Wade Wilson aka Deadpool teams up with Wolverine in this action-packed, comedy-filled superhero adventure. The duo embarks on a journey across the multiverse, facing old enemies and making new allies along the way.', 'Shawn Levy', 'Rob Simonsen', 'Kris Kachikis', 'Marvel Studios'),
('Kalki 2898 AD', 'Telugu', 'Sci-Fi, Action', '8.7/10', '2h 55min', 'In Theaters Now', 'images/kalki.jpg', 'Set in the year 2898 AD, this epic sci-fi action film explores a post-apocalyptic world where humanity struggles for survival. The story revolves around the prophesied return of Lord Vishnus final avatar, Kalki, who is destined to end the age of darkness.', 'Nag Ashwin', 'Santhosh Narayanan', 'Djordje Stojiljkovic', 'Vyjayanthi Movies'),
('Manjummel Boys', 'Malayalam', 'Adventure, Thriller', '8.3/10', '2h 15min', 'In Theaters Now', 'images/Manjummel Boys.jpg', 'Based on true events, Manjummel Boys follows a group of friends from Kerala who embark on a vacation to Kodaikanal, Tamil Nadu. Their trip takes a terrifying turn when one of them gets trapped in the notorious Guna Caves, leading to a nail-biting rescue mission.', 'Chidambaram', 'Sushin Shyam', 'Shyju Khalid', 'Parava Films'),
('Indian 2', 'Tamil', 'Action, Thriller', '7.9/10', '2h 40min', 'In Theaters Now', 'images/indian-2.jpg', 'The sequel to the 1996 blockbuster Indian, this film continues the story of Senapathy, a freedom fighter turned vigilante who returns to fight corruption in modern-day India.', 'S. Shankar', 'Anirudh Ravichander', 'Ravi Varman', 'Lyca Productions'),
('Maharaja', 'Tamil', 'Comedy, Drama', '8.1/10', '2h 35min', 'In Theaters Now', 'images/Maharaja.jpg', 'Maharaja follows the story of a barber who embarks on a quest to find his missing pet, leading him into a web of crime and corruption.', 'Nithilan Swaminathan', 'G.V. Prakash Kumar', 'Dinesh Purushothaman', 'Dream Warrior Pictures'),
('Siren', 'Tamil', 'Thriller, Action', '7.8/10', '2h 20min', 'In Theaters Now', 'images/siren.jpg', 'Siren is a gripping thriller that follows a man who becomes entangled in a dangerous game of cat and mouse after witnessing a crime.', 'Antony Bhagyaraj', 'G.V. Prakash Kumar', 'Aravind Singh', 'Sathya Jyothi Films'),
('A Quiet Place: Day One', 'English', 'Horror, Thriller', '7.5/10', '1h 55min', 'In Theaters Now', 'images/a-quiet-place-day-one.jpg', 'A prequel to the hit horror franchise, A Quiet Place: Day One chronicles the beginning of the alien invasion that forced humanity into silence.', 'Michael Sarnoski', 'Jóhann Jóhannsson', 'Patrick Scola', 'Platinum Dunes'),
('Inside Out 2', 'English', 'Animation, Comedy', '8.7/10', '1h 45min', 'In Theaters Now', 'images/Inside Out 2.jpg', 'Inside Out 2 continues the journey inside Rileys mind as she enters adolescence. As new emotions join the team, including Anxiety, Envy, and Embarrassment, Joy and the original emotions must learn to navigate this complex new emotional landscape.', 'Kelsey Mann', 'Andrea Datzman', 'Animation', 'Pixar Animation Studios'),
('Bad Boys: Ride or Die', 'English', 'Action, Comedy', '7.6/10', '2h 5min', 'In Theaters Now', 'images/Bad Boys.jpg', 'The Bad Boys Mike Lowrey and Marcus Burnett are back for another high-octane adventure. When their former captain is implicated in a crime, the duo goes rogue to clear his name, facing dangerous enemies and explosive situations along the way.', 'Adil El Arbi, Bilall Fallah', 'Lorne Balfe', 'Robrecht Heyvaert', 'Columbia Pictures'),
('Tillu Square', 'Telugu', 'Comedy, Drama', '7.8/10', '2h 10min', 'In Theaters Now', 'images/Tillu Square.jpg', 'The sequel to DJ Tillu follows the misadventures of the titular character as he navigates love, crime, and comedy.', 'Mallik Ram', 'Ram Miriyala', 'Sai Prakash', 'Sithara Entertainments'),
('Baby', 'Telugu', 'Romance, Drama', '8.2/10', '2h 15min', 'In Theaters Now', 'images/baby.jpg', 'Baby is a coming-of-age romantic drama that explores the complexities of young love and the challenges of growing up in a conservative society.', 'Sai Rajesh', 'Vijay Bulganin', 'Sai Sriram', 'Mass Movie Makers'),
('Premalu', 'Malayalam', 'Romance, Comedy', '8.0/10', '2h 20min', 'In Theaters Now', 'images/premalu.jpg', 'Premalu is a heartwarming romantic comedy that follows the journey of two young individuals who meet in Hyderabad and develop a deep connection.', 'Girish A.D.', 'Vishnu Vijay', 'Appu Prabhakar', 'Bhavana Studios'),
('Stree 2', 'Hindi', 'Horror, Comedy', '8.4/10', '2h 25min', 'In Theaters Now', 'images/stree 2.jpg', 'The sequel to the hit horror-comedy Stree returns to the haunted town of Chanderi, where a new supernatural threat emerges.', 'Amar Kaushik', 'Sachin-Jigar', 'Amalendu Chaudhary', 'Maddock Films'),
('Fighter', 'Hindi', 'Action, Drama', '7.7/10', '2h 40min', 'In Theaters Now', 'images/fighter.jpg', 'Fighter is a high-octane action drama that follows the journey of Indian Air Force pilots as they undertake a dangerous mission to protect their nation.', 'Siddharth Anand', 'Vishal-Shekhar', 'Satchith Paulose', 'Viacom18 Studios'),
('Kaatera', 'Kannada', 'Action, Drama', '7.9/10', '2h 30min', 'In Theaters Now', 'images/kaatera.jpg', 'Set in the 1970s, Kaatera is a period drama that follows a farmers fight against injustice and oppression.', 'Tharun Sudhir', 'V. Harikrishna', 'Sudhakar S. Raj', 'Rockline Productions'),
('Bagheera', 'Kannada', 'Action, Thriller', '7.5/10', '2h 20min', 'In Theaters Now', 'images/bagheera.jpg', 'Bagheera follows the story of a vigilante who takes on the criminal underworld to fight for justice.', 'Dr. Suri', 'B. Ajaneesh Loknath', 'Satya Hegde', 'Hombale Films');

-- Insert data into the theaters table
INSERT INTO theaters (name, location, amenities) VALUES
('PVR Cinemas - Phoenix MarketCity', 'Chennai', 'Parking, Food Court, Recliner Seats, Dolby Atmos'),
('INOX - Chennai Citi Centre', 'Chennai', 'Parking, Food Court'),
('Cinepolis - Forum Vijaya Mall', 'Chennai', 'Parking, Food Court, Recliner Seats, Dolby Atmos'),
('Luxe Cinemas - Velachery', 'Chennai', 'Parking, Food Court, Recliner Seats, Dolby Atmos, Lounge'),
('Fun Cinemas - Prozone Mall', 'Coimbatore', 'Parking, Food Court, Recliner Seats'),
('INOX - Race Course', 'Coimbatore', 'Parking, Food Court, Dolby Atmos'),
('KG Cinemas - Peelamedu', 'Coimbatore', 'Parking, Food Court'),
('INOX - Milan\em Mall', 'Madurai', 'Parking, Food Court, Dolby Atmos'),
('Vetri Cinemas - Villapuram', 'Madurai', 'Parking, Food Court'),
('Vishal De Mall - Mattuthavani', 'Madurai', 'Parking, Food Court, Recliner Seats'),
('Alankar Cinemas', 'Salem', 'Parking, Food Court'),
('Arrs Multiplex', 'Salem', 'Parking, Food Court, Recliner Seats'),
('Sri Saraswathi Theatre', 'Salem', 'Parking'),
('Kalaiarangam Cinemas', 'Tiruchirappalli', 'Parking, Food Court'),
('SPI Cinemas - Trichy Mall', 'Tiruchirappalli', 'Parking, Food Court, Recliner Seats, Dolby Atmos'),
('Devicineplex', 'Tirunelveli', 'Parking, Food Court'),
('V Cinema', 'Tirunelveli', 'Parking'),
('PVR - Grand Mall', 'Vellore', 'Parking, Food Court, Recliner Seats'),
('Alankar Theatre', 'Vellore', 'Parking'),
('GV Cinema', 'Thanjavur', 'Parking, Food Court'),
('KRG Cinemas', 'Thanjavur', 'Parking'),
('Thangam Cinemas', 'Erode', 'Parking, Food Court'),
('Kongu Cinemas', 'Erode', 'Parking'),
('New Karthika Theatre', 'Thoothukudi', 'Parking'),
('AGS Cinemas', 'Thoothukudi', 'Parking, Food Court, Recliner Seats');

-- Create a function to get theater_id by name
DELIMITER //
CREATE FUNCTION IF NOT EXISTS get_theater_id(theater_name VARCHAR(255)) 
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE theater_id INT;
    SELECT id INTO theater_id FROM theaters WHERE name = theater_name LIMIT 1;
    RETURN theater_id;
END //
DELIMITER ;

-- Create a function to get movie_id by title
DELIMITER //
CREATE FUNCTION IF NOT EXISTS get_movie_id(movie_title VARCHAR(255)) 
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE movie_id INT;
    SELECT id INTO movie_id FROM movies WHERE title = movie_title LIMIT 1;
    RETURN movie_id;
END //
DELIMITER ;

-- Insert data into the showtimes table
INSERT INTO showtimes (movie_id, theater_id, show_date, show_time, format, is_premium, base_price) VALUES
-- GOAT showtimes
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('PVR Cinemas - Phoenix MarketCity'), '2025-04-25', '10:30 AM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('PVR Cinemas - Phoenix MarketCity'), '2025-04-25', '1:45 PM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('PVR Cinemas - Phoenix MarketCity'), '2025-04-25', '4:30 PM', 'IMAX', 1, 450),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('PVR Cinemas - Phoenix MarketCity'), '2025-04-25', '7:15 PM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('PVR Cinemas - Phoenix MarketCity'), '2025-04-25', '10:00 PM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('INOX - Chennai Citi Centre'), '2025-04-25', '11:15 AM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('INOX - Chennai Citi Centre'), '2025-04-25', '2:30 PM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('INOX - Chennai Citi Centre'), '2025-04-25', '5:45 PM', '2D', 0, 130),
(get_movie_id('GOAT (The Greatest of All Time)'), get_theater_id('INOX - Chennai Citi Centre'), '2025-04-25', '9:00 PM', '4DX', 1, 450),

-- Deadpool & Wolverine showtimes
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Cinepolis - Forum Vijaya Mall'), '2025-04-25', '10:00 AM', '2D', 0, 130),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Cinepolis - Forum Vijaya Mall'), '2025-04-25', '1:00 PM', '2D', 0, 130),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Cinepolis - Forum Vijaya Mall'), '2025-04-25', '4:00 PM', 'IMAX', 1, 450),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Cinepolis - Forum Vijaya Mall'), '2025-04-25', '7:00 PM', '2D', 0, 130),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Cinepolis - Forum Vijaya Mall'), '2025-04-25', '10:00 PM', '4DX', 1, 450),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Luxe Cinemas - Velachery'), '2025-04-25', '9:30 AM', '2D', 0, 130),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Luxe Cinemas - Velachery'), '2025-04-25', '12:45 PM', '2D', 0, 130),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Luxe Cinemas - Velachery'), '2025-04-25', '3:30 PM', 'IMAX', 1, 450),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Luxe Cinemas - Velachery'), '2025-04-25', '6:15 PM', '2D', 0, 130),
(get_movie_id('Deadpool & Wolverine'), get_theater_id('Luxe Cinemas - Velachery'), '2025-04-25', '9:30 PM', '4DX', 1, 450),

-- Kalki 2898 AD showtimes
(get_movie_id('Kalki 2898 AD'), get_theater_id('Fun Cinemas - Prozone Mall'), '2025-04-25', '10:15 AM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('Fun Cinemas - Prozone Mall'), '2025-04-25', '1:30 PM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('Fun Cinemas - Prozone Mall'), '2025-04-25', '4:45 PM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('Fun Cinemas - Prozone Mall'), '2025-04-25', '8:00 PM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('INOX - Race Course'), '2025-04-25', '11:00 AM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('INOX - Race Course'), '2025-04-25', '2:15 PM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('INOX - Race Course'), '2025-04-25', '5:30 PM', '2D', 0, 130),
(get_movie_id('Kalki 2898 AD'), get_theater_id('INOX - Race Course'), '2025-04-25', '8:45 PM', '2D', 0, 130),

-- Vettaiyan showtimes
(get_movie_id('Vettaiyan'), get_theater_id('INOX - Milan\em Mall'), '2025-04-25', '10:00 AM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('INOX - Milan\em Mall'), '2025-04-25', '1:30 PM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('INOX - Milan\em Mall'), '2025-04-25', '4:45 PM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('INOX - Milan\em Mall'), '2025-04-25', '8:00 PM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('Vetri Cinemas - Villapuram'), '2025-04-25', '11:00 AM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('Vetri Cinemas - Villapuram'), '2025-04-25', '2:30 PM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('Vetri Cinemas - Villapuram'), '2025-04-25', '6:00 PM', '2D', 0, 130),
(get_movie_id('Vettaiyan'), get_theater_id('Vetri Cinemas - Villapuram'), '2025-04-25', '9:30 PM', '2D', 0, 130);

-- Insert data into the seats table
-- First, let's create a procedure to generate seats for each theater
DELIMITER //
CREATE PROCEDURE generate_theater_seats(IN theater_id INT)
BEGIN
    DECLARE row_char CHAR(1);
    DECLARE seat_num INT;
    DECLARE max_seats INT;
    DECLARE row_counter INT DEFAULT 0;
    
    -- Loop through rows A-M
    WHILE row_counter < 13 DO
        SET row_char = CHAR(65 + row_counter); -- ASCII for A is 65
        
        -- Determine number of seats per row based on row letter
        CASE row_char
            WHEN 'A' THEN SET max_seats = 10;
            WHEN 'B' THEN SET max_seats = 16;
            WHEN 'C' THEN SET max_seats = 16;
            WHEN 'D' THEN SET max_seats = 16;
            WHEN 'E' THEN SET max_seats = 24;
            WHEN 'F' THEN SET max_seats = 24;
            WHEN 'G' THEN SET max_seats = 24;
            WHEN 'H' THEN SET max_seats = 24;
            WHEN 'I' THEN SET max_seats = 24;
            WHEN 'J' THEN SET max_seats = 24;
            WHEN 'K' THEN SET max_seats = 28;
            WHEN 'L' THEN SET max_seats = 28;
            WHEN 'M' THEN SET max_seats = 28;
            ELSE SET max_seats = 20;
        END CASE;
        
        -- Determine seat type based on row
        SET seat_num = 1;
        WHILE seat_num <= max_seats DO
            -- First two rows are premium
            IF row_char IN ('A', 'B') THEN
                INSERT INTO seats (theater_id, row_name, seat_number, seat_type)
                VALUES (theater_id, row_char, seat_num, 'premium');
            -- Next three rows are executive
            ELSEIF row_char IN ('C', 'D', 'E') THEN
                INSERT INTO seats (theater_id, row_name, seat_number, seat_type)
                VALUES (theater_id, row_char, seat_num, 'premium');
            -- Rest are standard
            ELSE
                INSERT INTO seats (theater_id, row_name, seat_number, seat_type)
                VALUES (theater_id, row_char, seat_num, 'standard');
            END IF;
            
            SET seat_num = seat_num + 1;
        END WHILE;
        
        SET row_counter = row_counter + 1;
    END WHILE;
END //
DELIMITER ;

-- Generate seats for each theater
CALL generate_theater_seats(get_theater_id('PVR Cinemas - Phoenix MarketCity'));
CALL generate_theater_seats(get_theater_id('INOX - Chennai Citi Centre'));
CALL generate_theater_seats(get_theater_id('Cinepolis - Forum Vijaya Mall'));
CALL generate_theater_seats(get_theater_id('Luxe Cinemas - Velachery'));
CALL generate_theater_seats(get_theater_id('Fun Cinemas - Prozone Mall'));
CALL generate_theater_seats(get_theater_id('INOX - Race Course'));
CALL generate_theater_seats(get_theater_id('INOX - Milan\em Mall'));
CALL generate_theater_seats(get_theater_id('Vetri Cinemas - Villapuram'));

-- Insert sample users
INSERT INTO users (name, email, password, created_at) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()), -- password: password
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()),
('Raj Kumar', 'raj@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()),
('Priya Sharma', 'priya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()),
('Michael Johnson', 'michael@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());


-- Link bookings to users
INSERT INTO user_bookings (user_id, booking_id) VALUES
(1, 'BMS123456'),
(2, 'BMS123457'),
(3, 'BMS123458'),
(4, 'BMS123459'),
(5, 'BMS123460');

-- Insert sample seat bookings
-- First, let's create a function to get seat_id
DELIMITER //
CREATE FUNCTION get_seat_id(theater_id INT, row_name CHAR(1), seat_num INT) 
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE seat_id INT;
    SELECT id INTO seat_id FROM seats 
    WHERE theater_id = theater_id AND row_name = row_name AND seat_number = seat_num
    LIMIT 1;
    RETURN seat_id;
END //
DELIMITER ;

-- Now insert seat bookings
INSERT INTO seat_bookings (booking_id, showtime_id, seat_id) VALUES
-- Booking 1: GOAT at PVR Phoenix MarketCity
('BMS123456', 3, get_seat_id(get_theater_id('PVR Cinemas - Phoenix MarketCity'), 'A', 1)),
('BMS123456', 3, get_seat_id(get_theater_id('PVR Cinemas - Phoenix MarketCity'), 'A', 2)),

-- Booking 2: Deadpool & Wolverine at Cinepolis
('BMS123457', 13, get_seat_id(get_theater_id('Cinepolis - Forum Vijaya Mall'), 'C', 5)),
('BMS123457', 13, get_seat_id(get_theater_id('Cinepolis - Forum Vijaya Mall'), 'C', 6)),
('BMS123457', 13, get_seat_id(get_theater_id('Cinepolis - Forum Vijaya Mall'), 'C', 7)),

-- Booking 3: Kalki 2898 AD at INOX Race Course
('BMS123458', 22, get_seat_id(get_theater_id('INOX - Race Course'), 'F', 10)),
('BMS123458', 22, get_seat_id(get_theater_id('INOX - Race Course'), 'F', 11)),
('BMS123458', 22, get_seat_id(get_theater_id('INOX - Race Course'), 'F', 12)),
('BMS123458', 22, get_seat_id(get_theater_id('INOX - Race Course'), 'F', 13)),

-- Booking 4: Vettaiyan at Vetri Cinemas
('BMS123459', 31, get_seat_id(get_theater_id('Vetri Cinemas - Villapuram'), 'D', 8)),
('BMS123459', 31, get_seat_id(get_theater_id('Vetri Cinemas - Villapuram'), 'D', 9)),

-- Booking 5: GOAT at INOX Chennai Citi Centre
('BMS123460', 8, get_seat_id(get_theater_id('INOX - Chennai Citi Centre'), 'B', 3)),
('BMS123460', 8, get_seat_id(get_theater_id('INOX - Chennai Citi Centre'), 'B', 4)),
('BMS123460', 8, get_seat_id(get_theater_id('INOX - Chennai Citi Centre'), 'B', 5));

-- Create some pre-booked seats for upcoming shows (to show as unavailable in the seat selection)
INSERT INTO seat_bookings (booking_id, showtime_id, seat_id) VALUES
-- Some pre-booked seats for GOAT at PVR
('BMS123461', 1, get_seat_id(get_theater_id('PVR Cinemas - Phoenix MarketCity'), 'A', 5)),
('BMS123461', 1, get_seat_id(get_theater_id('PVR Cinemas - Phoenix MarketCity'), 'A', 6)),
('BMS123461', 1, get_seat_id(get_theater_id('PVR Cinemas - Phoenix MarketCity'), 'B', 7)),
('BMS123461', 1, get_seat_id(get_theater_id('PVR Cinemas - Phoenix MarketCity'), 'B', 8)),

-- Some pre-booked seats for Deadpool & Wolverine at Luxe
('BMS123462', 16, get_seat_id(get_theater_id('Luxe Cinemas - Velachery'), 'C', 9)),
('BMS123462', 16, get_seat_id(get_theater_id('Luxe Cinemas - Velachery'), 'D', 10)),
('BMS123462', 16, get_seat_id(get_theater_id('Luxe Cinemas - Velachery'), 'E', 11)),

-- Some pre-booked seats for Kalki at Fun Cinemas
('BMS123463', 21, get_seat_id(get_theater_id('Fun Cinemas - Prozone Mall'), 'F', 12)),
('BMS123463', 21, get_seat_id(get_theater_id('Fun Cinemas - Prozone Mall'), 'G', 13)),
('BMS123463', 21, get_seat_id(get_theater_id('Fun Cinemas - Prozone Mall'), 'H', 14)),

-- Some pre-booked seats for Vettaiyan at INOX Milan'em Mall
('BMS123464', 29, get_seat_id(get_theater_id('INOX - Milan\em Mall'), 'I', 15)),
('BMS123464', 29, get_seat_id(get_theater_id('INOX - Milan\em Mall'), 'J', 16)),
('BMS123464', 29, get_seat_id(get_theater_id('INOX - Milan\em Mall'), 'K', 17)),
('BMS123464', 29, get_seat_id(get_theater_id('INOX - Milan\em Mall'), 'L', 18)),
('BMS123464', 29, get_seat_id(get_theater_id('INOX - Milan\em Mall'), 'M', 19));

-- Drop the temporary functions and procedures
DROP FUNCTION IF EXISTS get_theater_id;
DROP FUNCTION IF EXISTS get_movie_id;
DROP FUNCTION IF EXISTS get_seat_id;
DROP PROCEDURE IF EXISTS generate_theater_seats;

-- Verify data was inserted correctly
SELECT 'Movies count:' AS 'Table Check', COUNT(*) AS 'Record Count' FROM movies
UNION
SELECT 'Theaters count:', COUNT(*) FROM theaters
UNION
SELECT 'Showtimes count:', COUNT(*) FROM showtimes
UNION
SELECT 'Seats count:', COUNT(*) FROM seats
UNION
SELECT 'Bookings count:', COUNT(*) FROM bookings
UNION
SELECT 'Seat bookings count:', COUNT(*) FROM seat_bookings
UNION
SELECT 'Users count:', COUNT(*) FROM users
UNION
SELECT 'User bookings count:', COUNT(*) FROM user_bookings;