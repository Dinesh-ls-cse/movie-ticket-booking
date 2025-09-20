<?php
// At the top of confirmation.php:

// Get booking ID from URL
$bookingId = isset($_GET['booking_id']) ? $_GET['booking_id'] : 'BMS' . rand(100000, 999999);

// Get movie details from URL parameters or session
session_start();
$movieName = isset($_GET['movie']) ? $_GET['movie'] : (isset($_SESSION['movie']) ? $_SESSION['movie'] : 'Movie Title');
$theaterName = isset($_GET['theater']) ? $_GET['theater'] : (isset($_SESSION['theater']) ? $_SESSION['theater'] : 'Theater Name');
$showDate = isset($_GET['date']) ? $_GET['date'] : (isset($_SESSION['date']) ? $_SESSION['date'] : 'Show Date');
$showTime = isset($_GET['time']) ? $_GET['time'] : (isset($_SESSION['time']) ? $_SESSION['time'] : 'Show Time');
$selectedSeats = isset($_GET['seats']) ? explode(',', $_GET['seats']) : (isset($_SESSION['seats']) ? $_SESSION['seats'] : ['A1', 'A2']);
$amount = isset($_GET['amount']) ? $_GET['amount'] : (isset($_SESSION['amount']) ? $_SESSION['amount'] : 300);
$paymentId = isset($_GET['payment_id']) ? $_GET['payment_id'] : 'PAY' . rand(1000000, 9999999);

// Debug information
error_log("Confirmation page - Movie Name: " . $movieName);

// Get current date and time for the transaction
$transactionDate = date('d M Y, h:i A');

// Connect to database and store booking details
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "cinema_booking";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Connection failed, but we'll continue with the page display
    $dbError = "Database connection failed: " . $conn->connect_error;
} else {
    // Format seats for database storage
    $seatsString = is_array($selectedSeats) ? implode(',', $selectedSeats) : $selectedSeats;
    
    // Prepare and execute SQL statement
    $stmt = $conn->prepare("INSERT INTO bookings (booking_id, movie_name, theater_name, show_date, show_time, seats, amount, payment_id, transaction_date) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("ssssssdss", $bookingId, $movieName, $theaterName, $showDate, $showTime, $seatsString, $amount, $paymentId, $transactionDate);
        $stmt->execute();
        $stmt->close();
    }
    
    $conn->close();
}

// Simple movie database with fixed poster paths
$movieDatabase = [
    "GOAT (The Greatest of All Time)" => [
        "title" => "GOAT (The Greatest of All Time)",
        "language" => "Tamil",
        "poster" => "images/goat.jpg",
    ],
    "Good Bad Ugly" => [
        "title" => "Good Bad Ugly",
        "language" => "Tamil, Telugu, Hindi",
        "poster" => "images/goodbadugly.jpg",
    ],
    "Vettaiyan" => [
        "title" => "Vettaiyan",
        "language" => "Tamil",
        "poster" => "images/vettaiyan.jpg",
    ],
    "Deadpool & Wolverine" => [
        "title" => "Deadpool & Wolverine",
        "language" => "English",
        "poster" => "images/deadpool-wolverine-comics-.jpg",
    ],
    "Kalki 2898 AD" => [
        "title" => "Kalki 2898 AD",
        "language" => "Telugu",
        "poster" => "images/kalki.jpg",
    ],
    "GOAT" => [
        "title" => "GOAT (The Greatest of All Time)",
        "language" => "Tamil",
        "poster" => "images/goat.jpg",
    ],
];

// Check if the movie exists in our database
// First try exact match
if (isset($movieDatabase[$movieName])) {
    $movie = $movieDatabase[$movieName];
    error_log("Found exact match for: " . $movieName);
} else {
    // If not found, try to find a partial match
    $found = false;
    foreach ($movieDatabase as $key => $data) {
        if (stripos($key, $movieName) !== false || stripos($movieName, $key) !== false) {
            $movie = $data;
            $found = true;
            error_log("Found partial match: " . $key . " for: " . $movieName);
            break;
        }
    }
    
    // If still not found, use default values
    if (!$found) {
        error_log("No match found for: " . $movieName . ", using default values");
        $movie = [
            "title" => $movieName, // Use the passed movie name as title
            "language" => "Multiple Languages",
            "poster" => "images/placeholder.jpg"
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - CinemaHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
        }
        
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .confirmation-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .confirmation-header {
            background-color: #4caf50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .confirmation-header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .confirmation-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .confirmation-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        .booking-details {
            padding: 20px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #666;
            font-size: 14px;
        }
        
        .detail-value {
            font-weight: 600;
            text-align: right;
        }
        
        .qr-code {
            text-align: center;
            padding: 20px;
            border-top: 1px dashed #ddd;
        }
        
        .qr-code img {
            width: 150px;
            height: 150px;
            margin-bottom: 10px;
        }
        
        .qr-code p {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .booking-id {
            font-weight: 600;
            font-size: 16px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .action-button {
            flex: 1;
            padding: 12px;
            text-align: center;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        
        .btn-primary {
            background-color: #f84464;
            color: white;
            border: none;
        }
        
        .btn-secondary {
            background-color: white;
            color: #f84464;
            border: 1px solid #f84464;
        }
        
        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .confirmation-header h1 {
                font-size: 20px;
            }
            
            .confirmation-icon {
                font-size: 50px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-card" id="ticket-content">
            <div class="confirmation-header">
                <div class="confirmation-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Booking Confirmed!</h1>
                <p>Your movie tickets have been booked successfully</p>
            </div>
            
            <div class="booking-details">
                <div class="detail-row">
                    <div class="detail-label">Movie</div>
                    <div class="detail-value"><?php echo htmlspecialchars($movieName); ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Theater</div>
                    <div class="detail-value"><?php echo htmlspecialchars($theaterName); ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Date & Time</div>
                    <div class="detail-value"><?php echo htmlspecialchars($showDate . ', ' . $showTime); ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Seats</div>
                    <div class="detail-value"><?php echo htmlspecialchars(is_array($selectedSeats) ? implode(', ', $selectedSeats) : $selectedSeats); ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Amount Paid</div>
                    <div class="detail-value">₹<?php echo $amount; ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Payment ID</div>
                    <div class="detail-value"><?php echo $paymentId; ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Transaction Date</div>
                    <div class="detail-value"><?php echo $transactionDate; ?></div>
                </div>
            </div>
            
            <div class="qr-code">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($bookingId); ?>" alt="QR Code">
                <p>Booking ID</p>
                <p class="booking-id"><?php echo $bookingId; ?></p>
                <p>Show this QR code at the theater entrance</p>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="index.html" class="action-button btn-primary">Home</a>
            <button id="download-ticket" class="action-button btn-secondary">Download Ticket</button>
        </div>
        
        <div class="footer-note">
            <p>A confirmation has been sent to your email and mobile number.</p>
            <?php if (isset($dbError)): ?>
                <p style="color: red; font-size: 12px;">Note: <?php echo $dbError; ?></p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // PDF Download functionality
            document.getElementById('download-ticket').addEventListener('click', function() {
                // Use html2canvas to capture the ticket content
                html2canvas(document.getElementById('ticket-content')).then(function(canvas) {
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF('p', 'mm', 'a4');
                    
                    // Calculate the width and height to maintain aspect ratio
                    const imgData = canvas.toDataURL('image/png');
                    const imgWidth = 210; // A4 width in mm (210mm)
                    const pageHeight = 297; // A4 height in mm (297mm)
                    const imgHeight = canvas.height * imgWidth / canvas.width;
                    
                    pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
                    pdf.save('movie-ticket-<?php echo $bookingId; ?>.pdf');
                });
            });
        });
    </script>
</body>
</html>
