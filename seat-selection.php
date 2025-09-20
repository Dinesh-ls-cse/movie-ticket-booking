<?php
// Start session to store booking data
session_start();

// Get movie parameters from URL
$movieName = isset($_GET['movie']) ? $_GET['movie'] : '';
$theaterId = isset($_GET['theater']) ? $_GET['theater'] : '';
$showTime = isset($_GET['time']) ? $_GET['time'] : '';
$format = isset($_GET['format']) ? $_GET['format'] : '';
$date = isset($_GET['date']) ? $_GET['date'] : '';

// Store these values in session for later use
$_SESSION['movie'] = $movieName;
$_SESSION['theater'] = $theaterId;
$_SESSION['date'] = $date;
$_SESSION['time'] = $showTime;

// Debug information
error_log("Movie Name received: " . $movieName);

// Function to get movie data
function getMovieData($movieName) {
    // Movie database (in a real app, this would come from MySQL)
    $movieDatabase = [
        "GOAT (The Greatest of All Time)" => [
            "title" => "GOAT (The Greatest of All Time)",
            "language" => "Tamil",
            "genre" => "Action, Sci-Fi",
            "rating" => "9.9/10",
            "duration" => "2h 30min",
            "releaseDate" => "Coming Soon",
            "poster" => "images/goat.jpg",
            "description" => "GOAT is a high-concept action sci-fi film featuring Vijay in dual roles.",
        ],
        "Good Bad Ugly" => [
            "title" => "Good Bad Ugly",
            "language" => "Tamil, Telugu, Hindi",
            "genre" => "Action, Drama, Thriller",
            "rating" => "8.6/10",
            "duration" => "2h 20min",
            "releaseDate" => "10 Apr, 2025",
            "poster" => "images/goodbadugly.jpg",
            "description" => "Good Bad Ugly is a Tamil movie starring Ajith Kumar and Trisha Krishnan in prominent roles.",
        ],
        "Vettaiyan" => [
            "title" => "Vettaiyan",
            "language" => "Tamil",
            "genre" => "Action, Drama",
            "rating" => "8.5/10",
            "duration" => "2h 45min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/vettaiyan.jpg",
            "description" => "Vettaiyan is an action-packed drama featuring Rajinikanth in the lead role.",
        ],
        "Deadpool & Wolverine" => [
            "title" => "Deadpool & Wolverine",
            "language" => "English",
            "genre" => "Action, Comedy, Superhero",
            "rating" => "9.0/10",
            "duration" => "2h 7min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/deadpool-wolverine-comics-.jpg",
            "description" => "Wade Wilson aka Deadpool teams up with Wolverine in this action-packed, comedy-filled superhero adventure.",
        ],
        "Kalki 2898 AD" => [
            "title" => "Kalki 2898 AD",
            "language" => "Telugu",
            "genre" => "Sci-Fi, Action",
            "rating" => "8.7/10",
            "duration" => "2h 55min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/kalki.jpg",
            "description" => "Set in the year 2898 AD, this epic sci-fi action film explores a post-apocalyptic world.",
        ],
    ];

    // First try exact match
    if (isset($movieDatabase[$movieName])) {
        return $movieDatabase[$movieName];
    }
    
    // If not found, try to find a partial match
    foreach ($movieDatabase as $key => $data) {
        if (stripos($key, $movieName) !== false || stripos($movieName, $key) !== false) {
            return $data;
        }
    }
    
    // Return default data if movie not found
    return [
        "title" => $movieName, // Use the passed movie name as title
        "language" => "Multiple Languages",
        "genre" => "Various Genres",
        "rating" => "8.0/10",
        "duration" => "2h 30min",
        "releaseDate" => "In Theaters Now",
        "poster" => "images/placeholder.jpg",
        "description" => "Experience this exciting film on the big screen!",
    ];
}

// Function to get theater data
function getTheaterData($theaterId) {
    // Theater database (in a real app, this would come from MySQL)
    $theaterDatabase = [
        "PVR Cinemas - Phoenix MarketCity" => [
            "name" => "PVR Cinemas - Phoenix MarketCity",
            "location" => "Chennai",
            "amenities" => ["Food", "Recliner", "Parking"],
        ],
        "INOX - Chennai Citi Centre" => [
            "name" => "INOX - Chennai Citi Centre",
            "location" => "Chennai",
            "amenities" => ["Parking", "Food"],
        ],
        "Cinepolis - Forum Vijaya Mall" => [
            "name" => "Cinepolis - Forum Vijaya Mall",
            "location" => "Chennai",
            "amenities" => ["Parking", "Food", "Recliner", "Dolby Atmos"],
        ],
        "Ramba A/C Dolby Atmos: Trichy" => [
            "name" => "Ramba A/C Dolby Atmos: Trichy",
            "location" => "Trichy",
            "amenities" => ["Parking", "Food", "Dolby Atmos"],
        ],
        "Luxe Cinemas - Velachery" => [
            "name" => "Luxe Cinemas - Velachery",
            "location" => "Chennai",
            "amenities" => ["Parking", "Food", "Recliner", "Dolby Atmos"],
        ],
        "Fun Cinemas - Prozone Mall" => [
            "name" => "Fun Cinemas - Prozone Mall",
            "location" => "Coimbatore",
            "amenities" => ["Parking", "Food", "Recliner"],
        ],
        "INOX - Race Course" => [
            "name" => "INOX - Race Course",
            "location" => "Coimbatore",
            "amenities" => ["Parking", "Food", "Dolby Atmos"],
        ],
    ];

    // Return theater data if found, otherwise return default data
    if (isset($theaterDatabase[$theaterId])) {
        return $theaterDatabase[$theaterId];
    } else {
        // Return default data if theater not found
        return [
            "name" => $theaterId,
            "location" => "Various Locations",
            "amenities" => ["Standard Amenities"],
        ];
    }
}

// Function to get available showtimes for a theater
function getShowtimes($theaterId, $format) {
    // In a real app, this would come from a database
    $showtimesDatabase = [
        "PVR Cinemas - Phoenix MarketCity" => [
            ["time" => "10:30 AM", "format" => "2D"],
            ["time" => "1:45 PM", "format" => "2D"],
            ["time" => "4:30 PM", "format" => "IMAX"],
            ["time" => "7:15 PM", "format" => "2D"],
            ["time" => "10:00 PM", "format" => "2D"]
        ],
        "INOX - Chennai Citi Centre" => [
            ["time" => "11:15 AM", "format" => "2D"],
            ["time" => "2:30 PM", "format" => "2D"],
            ["time" => "5:45 PM", "format" => "2D"],
            ["time" => "9:00 PM", "format" => "4DX"]
        ],
        "Cinepolis - Forum Vijaya Mall" => [
            ["time" => "10:00 AM", "format" => "2D"],
            ["time" => "1:00 PM", "format" => "2D"],
            ["time" => "4:00 PM", "format" => "IMAX"],
            ["time" => "7:00 PM", "format" => "2D"],
            ["time" => "10:00 PM", "format" => "4DX"]
        ],
        "Luxe Cinemas - Velachery" => [
            ["time" => "9:30 AM", "format" => "2D"],
            ["time" => "12:45 PM", "format" => "2D"],
            ["time" => "3:30 PM", "format" => "IMAX"],
            ["time" => "6:15 PM", "format" => "2D"],
            ["time" => "9:30 PM", "format" => "4DX"]
        ],
        "Fun Cinemas - Prozone Mall" => [
            ["time" => "10:15 AM", "format" => "2D"],
            ["time" => "1:30 PM", "format" => "2D"],
            ["time" => "4:45 PM", "format" => "2D"],
            ["time" => "8:00 PM", "format" => "2D"]
        ],
        "INOX - Race Course" => [
            ["time" => "11:00 AM", "format" => "2D"],
            ["time" => "2:15 PM", "format" => "2D"],
            ["time" => "5:30 PM", "format" => "2D"],
            ["time" => "8:45 PM", "format" => "2D"]
        ],
        "Ramba A/C Dolby Atmos: Trichy" => [
            ["time" => "10:00 AM", "format" => "2D"],
            ["time" => "1:30 PM", "format" => "2D"],
            ["time" => "6:40 PM", "format" => "2D"],
            ["time" => "10:30 PM", "format" => "2D"]
        ]
    ];

    // Return showtimes if found, otherwise return default showtimes
    if (isset($showtimesDatabase[$theaterId])) {
        // Filter showtimes by format if specified
        if (!empty($format)) {
            return array_filter($showtimesDatabase[$theaterId], function($showtime) use ($format) {
                return $showtime['format'] === $format;
            });
        }
        return $showtimesDatabase[$theaterId];
    } else {
        // Return default showtimes if theater not found
        return [
            ["time" => "10:00 AM", "format" => "2D"],
            ["time" => "1:30 PM", "format" => "2D"],
            ["time" => "6:40 PM", "format" => "2D"],
            ["time" => "10:30 PM", "format" => "2D"]
        ];
    }
}

// Get movie and theater data
$movie = getMovieData($movieName);
$theater = getTheaterData($theaterId);
$showtimes = getShowtimes($theaterId, $format);

// Format the date for display
$formattedDate = !empty($date) ? $date : date('l, M d, Y');

// Define some sold seats for demonstration
$soldSeats = ["A5", "A6", "B7", "B8", "C9", "D10", "E11", "F12", "G13", "H14", "I15", "J16", "K17", "L18", "M19"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> | Seat Selection - CinemaHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        /* Header styles */
        .movie-header {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
        }
        
        .back-button {
            margin-right: 15px;
            cursor: pointer;
            font-size: 20px;
        }
        
        .movie-info h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .movie-info p {
            font-size: 14px;
            color: #666;
        }
        
        .ticket-count {
            margin-left: auto;
            border: 1px solid #ddd;
            padding: 8px 12px;
            border-radius: 4px;
            display: flex;
            align-items: center;
        }
        
        .ticket-count span {
            margin-right: 10px;
        }
        
        /* Time selection */
        .time-selection {
            display: flex;
            gap: 15px;
            padding: 15px;
            overflow-x: auto;
        }
        
        .time-option {
            min-width: 120px;
            padding: 10px;
            text-align: center;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .time-option.active {
            background-color: #4caf50;
            color: white;
        }
        
        .time-option:not(.active) {
            background-color: white;
            border: 1px solid #ddd;
        }
        
        .time-option .time {
            font-size: 16px;
            font-weight: 600;
        }
        
        .time-option .format {
            font-size: 12px;
            color: #666;
        }
        
        /* Seat selection area */
        .seat-selection {
            padding: 20px;
        }
        
        .price-category {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
        }
        
        .price-category p {
            color: #666;
            font-size: 14px;
        }
        
        .screen-container {
            position: relative;
            margin-bottom: 40px;
        }
        
        .screen {
            width: 80%;
            height: 30px;
            background-color: #e0e0e0;
            margin: 0 auto;
            border-top-left-radius: 100%;
            border-top-right-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 14px;
        }
        
        .screen-line {
            height: 2px;
            background-color: #999;
            width: 100%;
            margin-top: 10px;
        }
        
        .seat-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
        }
        
        .legend-box {
            width: 16px;
            height: 16px;
            border: 1px solid #ccc;
            border-radius: 3px;
            margin-right: 8px;
        }
        
        .legend-box.selected {
            background-color: #4caf50;
            border-color: #4caf50;
        }
        
        .legend-box.sold {
            background-color: #e0e0e0;
            border-color: #ccc;
        }
        
        .legend-text {
            font-size: 14px;
        }
        
        .seat-layout {
            overflow-x: auto;
            padding-bottom: 20px;
        }
        
        .seat-container {
            min-width: 900px;
        }
        
        .seat-row {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .row-label {
            width: 30px;
            text-align: center;
            font-weight: 600;
            color: #666;
        }
        
        .seats {
            display: flex;
            flex: 1;
            gap: 4px;
            justify-content: center;
        }
        
        .seat {
            width: 28px;
            height: 28px;
            border: 1px solid #ccc;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s;
            margin-right: 2px;
        }
        
        .seat:hover:not(.sold) {
            background-color: #e8f5e9;
        }
        
        .seat.selected {
            background-color: #4caf50;
            border-color: #4caf50;
            color: white;
        }
        
        .seat.sold {
            background-color: #e0e0e0;
            border-color: #ccc;
            cursor: not-allowed;
            color: #999;
        }
        
        .seat-gap {
            margin-right: 15px;
        }
        
        /* Footer */
        .booking-footer {
            border-top: 1px solid #e0e0e0;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            bottom: 0;
            background-color: white;
        }
        
        .selected-seats p:first-child,
        .total-amount p:first-child {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .selected-seats p:last-child,
        .total-amount p:last-child {
            font-weight: 600;
        }
        
        .continue-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .continue-btn:hover {
            background-color: #d32f2f;
        }
        
        .continue-btn:disabled {
            background-color: #ffcdd2;
            cursor: not-allowed;
        }
    </style>
</head>
<body>    
    <div class="container">
        <!-- Header with movie details -->
        <div class="movie-header">
            <div class="back-button">
                <i class="fas fa-arrow-left"></i>
            </div>
            <div class="movie-info">
                <h1><?php echo htmlspecialchars($movie['title']); ?></h1>
                <p><?php echo htmlspecialchars($theaterId); ?> | <?php echo $formattedDate; ?>, <?php echo htmlspecialchars($showTime); ?></p>
            </div>
            <div class="ticket-count">
                <span id="ticket-count-display">2 Tickets</span>
                <i class="fas fa-edit"></i>
            </div>
        </div>

        <!-- Time selection -->
        <div class="time-selection">
            <?php foreach ($showtimes as $time): ?>
                <div class="time-option <?php echo ($showTime == $time['time']) ? 'active' : ''; ?>">
                    <div class="time"><?php echo htmlspecialchars($time['time']); ?></div>
                    <div class="format"><?php echo htmlspecialchars($time['format']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Seat selection area -->
        <div class="seat-selection">
            <!-- Price category -->
            <div class="price-category">
                <p>Rs. 130 GOLD CLASS</p>
            </div>

            <!-- Screen -->
            <div class="screen-container">
                <div class="screen">SCREEN</div>
                <div class="screen-line"></div>
            </div>

            <!-- Seat layout -->
            <div class="seat-layout">
                <div class="seat-container">
                    <?php
                    // Define rows and seats per row
                    $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'];
                    $seatsPerRow = [
                        'A' => 10,
                        'B' => 16,
                        'C' => 16,
                        'D' => 16,
                        'E' => 24,
                        'F' => 24,
                        'G' => 24,
                        'H' => 24,
                        'I' => 24,
                        'J' => 24,
                        'K' => 28,
                        'L' => 28,
                        'M' => 28
                    ];

                    // Generate seat rows
                    foreach ($rows as $row) {
                        echo '<div class="seat-row">';
                        echo '<div class="row-label">' . $row . '</div>';
                        echo '<div class="seats">';
                        
                        for ($i = 1; $i <= $seatsPerRow[$row]; $i++) {
                            $seatId = $row . $i;
                            $seatClass = 'seat';
                            
                            // Check if seat is sold
                            if (in_array($seatId, $soldSeats)) {
                                $seatClass .= ' sold';
                            }
                            
                            // Add gap after every 12 seats or 9 seats for visual grouping
                            $gapClass = '';
                            if ($i % 12 == 0 || $i % 12 == 9) {
                                $gapClass = ' seat-gap';
                            }
                            
                            echo '<div class="' . $seatClass . $gapClass . '" data-seat-id="' . $seatId . '">' . $i . '</div>';
                        }
                        
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Legend -->
            <div class="seat-legend">
                <div class="legend-item">
                    <div class="legend-box"></div>
                    <span class="legend-text">Available</span>
                </div>
                <div class="legend-item">
                    <div class="legend-box selected"></div>
                    <span class="legend-text">Selected</span>
                </div>
                <div class="legend-item">
                    <div class="legend-box sold"></div>
                    <span class="legend-text">Sold</span>
                </div>
            </div>
        </div>

        <!-- Footer with payment button -->
        <div class="booking-footer">
            <div class="selected-seats">
                <p>Selected Seats</p>
                <p id="selected-seats-display">None</p>
            </div>
            <div class="total-amount">
                <p>Total Amount</p>
                <p id="total-amount-display">₹ 0</p>
            </div>
            <button class="continue-btn" id="continue-btn" disabled>Continue to Payment</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Configuration
            const ticketPrice = 130;
            const maxTickets = 10;
            let selectedSeats = [];
            let ticketCount = 2; // Default ticket count
            
            // Update ticket count display
            document.getElementById('ticket-count-display').textContent = `${ticketCount} Tickets`;
            
            // Add click event to all available seats
            const seats = document.querySelectorAll('.seat:not(.sold)');
            seats.forEach(seat => {
                seat.addEventListener('click', function() {
                    const seatId = this.dataset.seatId;
                    
                    // If seat is already selected, unselect it
                    if (this.classList.contains('selected')) {
                        this.classList.remove('selected');
                        selectedSeats = selectedSeats.filter(id => id !== seatId);
                    } 
                    // If not selected and we haven't reached max tickets, select it
                    else if (selectedSeats.length < ticketCount) {
                        this.classList.add('selected');
                        selectedSeats.push(seatId);
                    }
                    
                    // Update UI
                    updateSelectedSeatsDisplay();
                    updateTotalAmount();
                    updateContinueButton();
                });
            });
            
            // Update selected seats display
            function updateSelectedSeatsDisplay() {
                const display = document.getElementById('selected-seats-display');
                if (selectedSeats.length === 0) {
                    display.textContent = 'None';
                } else {
                    // Sort seats for better display
                    selectedSeats.sort();
                    display.textContent = selectedSeats.join(', ');
                }
            }
            
            // Update total amount
            function updateTotalAmount() {
                const display = document.getElementById('total-amount-display');
                const total = selectedSeats.length * ticketPrice;
                display.textContent = `₹ ${total}`;
            }
            
            // Update continue button state
            function updateContinueButton() {
                const continueBtn = document.getElementById('continue-btn');
                continueBtn.disabled = selectedSeats.length === 0;
            }
            
            // Continue to payment
            document.getElementById('continue-btn').addEventListener('click', function() {
                // Get the exact movie name from the page title or header
                const movieTitle = document.querySelector('.movie-info h1').textContent;
                const theaterName = "<?php echo addslashes($theaterId); ?>";
                const showTime = "<?php echo addslashes($showTime); ?>";
                const date = "<?php echo addslashes($date); ?>";
                
                // Create URL for payment page
                const paymentUrl = `payment.php?movie=${encodeURIComponent(movieTitle)}&theater=${encodeURIComponent(theaterName)}&date=${encodeURIComponent(date)}&time=${encodeURIComponent(showTime)}&seats=${encodeURIComponent(selectedSeats.join(','))}`;
                
                // Debug the URL
                console.log("Payment URL:", paymentUrl);
                
                // Redirect to payment page
                window.location.href = paymentUrl;
            });
            
            // Back button functionality
            document.querySelector('.back-button').addEventListener('click', function() {
                // Go back to movie details page
                window.history.back();
            });
            
           // Time selection functionality
           document.querySelectorAll('.time-option').forEach(option => {
                option.addEventListener('click', function() {
                    // Get the exact movie name from the page title or header
                    const movieTitle = document.querySelector('.movie-info h1').textContent;
                    const theaterName = "<?php echo addslashes($theaterId); ?>";
                    const format = this.querySelector('.format').textContent;
                    const time = this.querySelector('.time').textContent;
                    const date = "<?php echo addslashes($date); ?>";
                    
                    // Redirect to the same page with different time
                    window.location.href = `seat-selection.php?movie=${encodeURIComponent(movieTitle)}&theater=${encodeURIComponent(theaterName)}&date=${encodeURIComponent(date)}&time=${encodeURIComponent(time)}&format=${encodeURIComponent(format)}`;
                });
            });
            
            // Ticket count editor functionality
            document.querySelector('.ticket-count').addEventListener('click', function() {
                const newCount = prompt('How many tickets would you like to book? (Max 10)', ticketCount);
                if (newCount !== null) {
                    const count = parseInt(newCount);
                    if (!isNaN(count) && count > 0 && count <= maxTickets) {
                        ticketCount = count;
                        document.getElementById('ticket-count-display').textContent = `${ticketCount} Tickets`;
                        
                        // If we now have more selected seats than allowed, unselect some
                        if (selectedSeats.length > ticketCount) {
                            // Unselect excess seats
                            const excessSeats = selectedSeats.slice(ticketCount);
                            excessSeats.forEach(seatId => {
                                const seatElement = document.querySelector(`.seat[data-seat-id="${seatId}"]`);
                                if (seatElement) {
                                    seatElement.classList.remove('selected');
                                }
                            });
                            
                            // Update selected seats array
                            selectedSeats = selectedSeats.slice(0, ticketCount);
                            
                            // Update UI
                            updateSelectedSeatsDisplay();
                            updateTotalAmount();
                            updateContinueButton();
                        }
                    } else {
                        alert(`Please enter a valid number between 1 and ${maxTickets}.`);
                    }
                }
            });
        });
    </script>
</body>
</html>
