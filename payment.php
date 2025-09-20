<?php
// Get booking details from URL parameters
$movieName = isset($_GET['movie']) ? $_GET['movie'] : '';
$theaterId = isset($_GET['theater']) ? $_GET['theater'] : '';
$showDate = isset($_GET['date']) ? $_GET['date'] : '';
$showTime = isset($_GET['time']) ? $_GET['time'] : '';
$selectedSeats = isset($_GET['seats']) ? explode(',', $_GET['seats']) : [];

// Debug information
error_log("Payment page - Movie Name: " . $movieName);

// Calculate ticket details
$ticketCount = count($selectedSeats);
$ticketPrice = 130; // Base price per ticket
$convenienceFee = 20; // Fee per ticket
$subtotal = $ticketPrice * $ticketCount;
$totalFees = $convenienceFee * $ticketCount;
$totalAmount = $subtotal + $totalFees;

// Store these values in session for later use
session_start();
$_SESSION['movie'] = $movieName;
$_SESSION['theater'] = $theaterId;
$_SESSION['date'] = $showDate;
$_SESSION['time'] = $showTime;
$_SESSION['seats'] = $selectedSeats;
$_SESSION['amount'] = $totalAmount;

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

// Debug information
error_log("Movie Title after processing: " . $movie['title']);
error_log("Movie Poster: " . $movie['poster']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - CinemaHub</title>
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
            color: #333;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header styles */
        .payment-header {
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .back-button {
            margin-right: 15px;
            cursor: pointer;
            font-size: 20px;
            color: #666;
        }
        
        .header-title {
            font-size: 20px;
            font-weight: 600;
        }
        
        /* Booking summary */
        .booking-summary {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .summary-header {
            background-color: #f8f8f8;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-header h2 {
            font-size: 18px;
            color: #333;
        }
        
        .movie-details {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .movie-poster {
            width: 80px;
            height: 120px;
            border-radius: 4px;
            overflow: hidden;
            margin-right: 15px;
            background-color: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .movie-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .movie-info h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .movie-meta {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .theater-info {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .showtime-info {
            font-size: 14px;
            color: #666;
        }
        
        .ticket-details {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .ticket-details h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .seat-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .price-summary {
            padding: 15px;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .price-row.total {
            font-weight: 600;
            font-size: 16px;
            border-top: 1px dashed #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        /* Payment methods */
        .payment-methods {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .payment-header {
            background-color: #f8f8f8;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .payment-header h2 {
            font-size: 18px;
            color: #333;
        }
        
        .payment-tabs {
            display: flex;
            border-bottom: 1px solid #eee;
            background-color: #f8f8f8;
        }
        
        .payment-tab {
            padding: 15px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            flex: 1;
            text-align: center;
            border-bottom: 3px solid transparent;
        }
        
        .payment-tab.active {
            border-bottom-color: #f84464;
            color: #f84464;
            background-color: #fff;
        }
        
        .payment-content {
            padding: 20px;
        }
        
        /* Credit card form */
        .card-form {
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #666;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .card-icons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .card-icon {
            width: 40px;
            height: 25px;
            background-color: #f8f8f8;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        .terms-checkbox input {
            margin-top: 3px;
        }
        
        .terms-checkbox label {
            font-size: 13px;
            color: #666;
        }
        
        .terms-checkbox a {
            color: #f84464;
            text-decoration: none;
        }
        
        .pay-button {
            background-color: #f84464;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        .pay-button:hover {
            background-color: #e5395a;
        }
        
        /* Other payment methods */
        .other-methods {
            display: none; /* Hidden by default */
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 10px;
            cursor: pointer;
        }
        
        .payment-option:hover {
            background-color: #f9f9f9;
        }
        
        .payment-option-icon {
            width: 40px;
            height: 40px;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #666;
        }
        
        .payment-option-info {
            flex: 1;
        }
        
        .payment-option-title {
            font-weight: 600;
            margin-bottom: 3px;
        }
        
        .payment-option-desc {
            font-size: 13px;
            color: #666;
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .movie-details {
                flex-direction: column;
            }
            
            .movie-poster {
                margin-bottom: 15px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .payment-tab {
                padding: 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="payment-header">
            <div class="back-button" onclick="window.history.back()">
                <i class="fas fa-arrow-left"></i>
            </div>
            <div class="header-title">Secure Payment</div>
        </div>
        
        <!-- Booking Summary -->
        <div class="booking-summary">
            <div class="summary-header">
                <h2>Booking Summary</h2>
            </div>
            
            <div class="movie-details">
                <div class="movie-poster">
                    <img src="<?php echo htmlspecialchars($movie['poster']); ?>" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                         onerror="this.onerror=null; this.src='images/placeholder.jpg'; console.log('Image failed to load, using placeholder');">
                </div>
                <div class="movie-info">
                    <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                    <div class="movie-meta"><?php echo htmlspecialchars($movie['language']); ?> • U/A</div>
                    <div class="theater-info"><?php echo htmlspecialchars($theaterId); ?></div>
                    <div class="showtime-info"><?php echo htmlspecialchars($showDate); ?> • <?php echo htmlspecialchars($showTime); ?></div>
                </div>
            </div>
            
            <div class="ticket-details">
                <h3>Ticket Details</h3>
                <div class="seat-info">
                    <span>GOLD - <?php echo htmlspecialchars(implode(', ', $selectedSeats)); ?></span>
                    <span>₹<?php echo $subtotal; ?></span>
                </div>
                <div class="seat-info">
                    <span><?php echo $ticketCount; ?> Ticket(s)</span>
                    <span>₹<?php echo $ticketPrice; ?> per ticket</span>
                </div>
            </div>
            
            <div class="price-summary">
                <div class="price-row">
                    <span>Subtotal</span>
                    <span>₹<?php echo $subtotal; ?></span>
                </div>
                <div class="price-row">
                    <span>Convenience Fee</span>
                    <span>₹<?php echo $totalFees; ?></span>
                </div>
                <div class="price-row total">
                    <span>Total Amount</span>
                    <span>₹<?php echo $totalAmount; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Payment Methods -->
        <div class="payment-methods">
            <div class="payment-header">
                <h2>Payment Options</h2>
            </div>
            
            <div class="payment-tabs">
                <div class="payment-tab active" data-tab="card">Credit/Debit Card</div>
                <div class="payment-tab" data-tab="upi">UPI</div>
                <div class="payment-tab" data-tab="wallet">Wallets</div>
                <div class="payment-tab" data-tab="netbanking">Net Banking</div>
            </div>
            
            <div class="payment-content">
                <!-- Credit Card Form -->
                <div class="card-form" id="card-payment">
                    <div class="card-icons">
                        <div class="card-icon"><i class="fab fa-cc-visa"></i></div>
                        <div class="card-icon"><i class="fab fa-cc-mastercard"></i></div>
                        <div class="card-icon"><i class="fab fa-cc-amex"></i></div>
                        <div class="card-icon"><i class="fab fa-cc-diners-club"></i></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" placeholder="Enter card number" maxlength="16">
                    </div>
                    
                    <div class="form-group">
                        <label for="name-on-card">Name on Card</label>
                        <input type="text" id="name-on-card" placeholder="Enter name as on card">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry">Expiry (MM/YY)</label>
                            <input type="text" id="expiry" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="password" id="cvv" placeholder="CVV" maxlength="3">
                        </div>
                    </div>
                    
                    <div class="terms-checkbox">
                        <input type="checkbox" id="terms">
                        <label for="terms">
                            I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <button class="pay-button">Pay ₹<?php echo $totalAmount; ?></button>
                </div>
                
                <!-- Other payment methods (hidden by default) -->
                <div class="other-methods" id="upi-payment">
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">Google Pay</div>
                            <div class="payment-option-desc">Pay using Google Pay UPI</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">PhonePe</div>
                            <div class="payment-option-desc">Pay using PhonePe UPI</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">Paytm UPI</div>
                            <div class="payment-option-desc">Pay using Paytm UPI</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">Any UPI ID</div>
                            <div class="payment-option-desc">Pay using any UPI ID</div>
                        </div>
                    </div>
                </div>
                
                <div class="other-methods" id="wallet-payment">
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">Paytm</div>
                            <div class="payment-option-desc">Pay using Paytm wallet</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">Amazon Pay</div>
                            <div class="payment-option-desc">Pay using Amazon Pay wallet</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">MobiKwik</div>
                            <div class="payment-option-desc">Pay using MobiKwik wallet</div>
                        </div>
                    </div>
                </div>
                
                <div class="other-methods" id="netbanking-payment">
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">HDFC Bank</div>
                            <div class="payment-option-desc">Pay using HDFC Bank</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">ICICI Bank</div>
                            <div class="payment-option-desc">Pay using ICICI Bank</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">State Bank of India</div>
                            <div class="payment-option-desc">Pay using SBI</div>
                        </div>
                    </div>
                    
                    <div class="payment-option">
                        <div class="payment-option-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="payment-option-info">
                            <div class="payment-option-title">Axis Bank</div>
                            <div class="payment-option-desc">Pay using Axis Bank</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Debug the image loading
            console.log("Movie title:", "<?php echo htmlspecialchars($movie['title']); ?>");
            console.log("Poster path:", "<?php echo htmlspecialchars($movie['poster']); ?>");
            
            // Payment tab switching
            const paymentTabs = document.querySelectorAll('.payment-tab');
            
            paymentTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    paymentTabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all payment methods
                    document.querySelectorAll('.card-form, .other-methods').forEach(method => {
                        method.style.display = 'none';
                    });
                    
                    // Show selected payment method
                    const tabName = this.getAttribute('data-tab');
                    if (tabName === 'card') {
                        document.getElementById('card-payment').style.display = 'block';
                    } else {
                        document.getElementById(`${tabName}-payment`).style.display = 'block';
                    }
                });
            });
            
            // Form validation
            const cardNumber = document.getElementById('card-number');
            const nameOnCard = document.getElementById('name-on-card');
            const expiry = document.getElementById('expiry');
            const cvv = document.getElementById('cvv');
            const termsCheckbox = document.getElementById('terms');
            const payButton = document.querySelector('.pay-button');
            
            // Card number input - numbers only
            cardNumber.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Expiry date formatting (MM/YY)
            expiry.addEventListener('input', function() {
                let value = this.value.replace(/[^0-9]/g, '');
                
                if (value.length > 2) {
                    this.value = value.substring(0, 2) + '/' + value.substring(2, 4);
                } else {
                    this.value = value;
                }
            });
            
            // CVV - numbers only
            cvv.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Pay button click
            payButton.addEventListener('click', function() {
                // Simple validation
                if (!cardNumber.value || cardNumber.value.length < 16) {
                    alert('Please enter a valid card number');
                    return;
                }
                
                if (!nameOnCard.value) {
                    alert('Please enter the name on card');
                    return;
                }
                
                if (!expiry.value || expiry.value.length < 5) {
                    alert('Please enter a valid expiry date (MM/YY)');
                    return;
                }
                
                if (!cvv.value || cvv.value.length < 3) {
                    alert('Please enter a valid CVV');
                    return;
                }
                
                if (!termsCheckbox.checked) {
                    alert('Please agree to the terms and conditions');
                    return;
                }
                
                // Generate a payment ID
                const paymentId = 'PAY' + Math.floor(Math.random() * 9000000 + 1000000);
                
                // Redirect to confirmation page with all booking details
                window.location.href = 'confirmation.php?booking_id=BMS' + Math.floor(Math.random() * 900000 + 100000) + 
                                      '&movie=<?php echo urlencode($movie['title']); ?>' + 
                                      '&theater=<?php echo urlencode($theaterId); ?>' + 
                                      '&date=<?php echo urlencode($showDate); ?>' + 
                                      '&time=<?php echo urlencode($showTime); ?>' + 
                                      '&seats=<?php echo urlencode(implode(',', $selectedSeats)); ?>' + 
                                      '&amount=<?php echo $totalAmount; ?>' +
                                      '&payment_id=' + paymentId;
            });
            
            // Payment option click for other methods
            document.querySelectorAll('.payment-option').forEach(option => {
                option.addEventListener('click', function() {
                    // Generate a payment ID
                    const paymentId = 'PAY' + Math.floor(Math.random() * 9000000 + 1000000);
                    
                    // Redirect to confirmation page with all booking details
                    window.location.href = 'confirmation.php?booking_id=BMS' + Math.floor(Math.random() * 900000 + 100000) + 
                                          '&movie=<?php echo urlencode($movie['title']); ?>' + 
                                          '&theater=<?php echo urlencode($theaterId); ?>' + 
                                          '&date=<?php echo urlencode($showDate); ?>' + 
                                          '&time=<?php echo urlencode($showTime); ?>' + 
                                          '&seats=<?php echo urlencode(implode(',', $selectedSeats)); ?>' + 
                                          '&amount=<?php echo $totalAmount; ?>' +
                                          '&payment_id=' + paymentId;
                });
            });
        });
    </script>
</body>
</html>
