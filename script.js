document.addEventListener("DOMContentLoaded", () => {
  // Add CSS for the location dropdown
  const style = document.createElement("style")
  style.textContent = `
  .location-selector {
    position: relative;
    cursor: pointer;
    user-select: none;
  }
  .location-dropdown {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background-color: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    border-radius: 4px;
    width: 200px;
    z-index: 1000;
    margin-top: 5px;
    max-height: 300px;
    overflow-y: auto;
  }
  .location-dropdown-item {
    padding: 10px 15px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
  }
  .location-dropdown-item:hover {
    background-color: #f9f9f9;
  }
  .location-dropdown-item:last-child {
    border-bottom: none;
  }
  .location-selector.active .location-dropdown {
    display: block;
  }
  
  /* User menu styles */
  .user-menu {
    position: relative;
    cursor: pointer;
  }
  
  .user-menu-dropdown {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background-color: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    border-radius: 4px;
    width: 200px;
    z-index: 1000;
    margin-top: 5px;
  }
  
  .user-menu-dropdown a {
    display: block;
    padding: 10px 15px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
    text-decoration: none;
  }
  
  .user-menu-dropdown a:hover {
    background-color: #f9f9f9;
  }
  
  .user-menu-dropdown a:last-child {
    border-bottom: none;
  }
  
  .user-menu.active .user-menu-dropdown {
    display: block;
  }
  
  .user-greeting {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  
  .user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background-color: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #333;
  }
`
  document.head.appendChild(style)

  // Check if user is logged in
  fetch("check_login.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.logged_in) {
        // User is logged in, update UI
        updateUIForLoggedInUser(data.user_name)
      }
    })
    .catch((error) => {
      console.error("Error checking login status:", error)
    })

  // Hero Slider
  const slides = document.querySelectorAll(".slide")
  const prevBtn = document.getElementById("prev")
  const nextBtn = document.getElementById("next")
  let currentSlide = 0
  let slideInterval

  function startSlideShow() {
    slideInterval = setInterval(nextSlide, 5000)
  }

  function nextSlide() {
    slides[currentSlide].classList.remove("current")
    currentSlide = (currentSlide + 1) % slides.length
    slides[currentSlide].classList.add("current")
  }

  function prevSlide() {
    slides[currentSlide].classList.remove("current")
    currentSlide = (currentSlide - 1 + slides.length) % slides.length
    slides[currentSlide].classList.add("current")
  }

  if (slides.length > 0 && prevBtn && nextBtn) {
    startSlideShow()

    prevBtn.addEventListener("click", () => {
      clearInterval(slideInterval)
      prevSlide()
      startSlideShow()
    })

    nextBtn.addEventListener("click", () => {
      clearInterval(slideInterval)
      nextSlide()
      startSlideShow()
    })
  }

  // Language Filter
  const languageBtns = document.querySelectorAll(".language-btn")
  const movieCards = document.querySelectorAll(".movie-card")

  languageBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const language = this.getAttribute("data-language")

      // Update active button
      languageBtns.forEach((btn) => btn.classList.remove("active"))
      this.classList.add("active")

      // Filter movies
      if (language === "all") {
        movieCards.forEach((card) => (card.style.display = "block"))
      } else {
        movieCards.forEach((card) => {
          if (card.getAttribute("data-language") === language) {
            card.style.display = "block"
          } else {
            card.style.display = "none"
          }
        })
      }
    })
  })

  // Modal Functionality
  const loginBtn = document.querySelector(".btn-login")
  const loginModal = document.getElementById("loginModal")
  const registerModal = document.getElementById("registerModal")
  const closeBtns = document.querySelectorAll(".close")
  const showRegisterLink = document.getElementById("showRegister")
  const showLoginLink = document.getElementById("showLogin")

  if (loginBtn) {
    loginBtn.addEventListener("click", () => {
      if (loginModal) {
        loginModal.style.display = "flex"
      }
    })
  }

  closeBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      if (loginModal) loginModal.style.display = "none"
      if (registerModal) registerModal.style.display = "none"
    })
  })

  if (showRegisterLink) {
    showRegisterLink.addEventListener("click", (e) => {
      e.preventDefault()
      if (loginModal) loginModal.style.display = "none"
      if (registerModal) registerModal.style.display = "flex"
    })
  }

  if (showLoginLink) {
    showLoginLink.addEventListener("click", (e) => {
      e.preventDefault()
      if (registerModal) registerModal.style.display = "none"
      if (loginModal) loginModal.style.display = "flex"
    })
  }

  window.addEventListener("click", (e) => {
    if (e.target === loginModal) {
      loginModal.style.display = "none"
    }
    if (e.target === registerModal) {
      registerModal.style.display = "none"
    }
  })

  // Date Selector in Movie Details
  const dateItems = document.querySelectorAll(".date-item")
  dateItems.forEach((item) => {
    item.addEventListener("click", function () {
      dateItems.forEach((date) => date.classList.remove("active"))
      this.classList.add("active")

      // Update available theaters based on date
      updateTheaterAvailability()
    })
  })

  // Function to update theater availability based on selected date
  function updateTheaterAvailability() {
    const selectedDate = document.querySelector(".date-item.active")
    if (!selectedDate) return

    const dateText = selectedDate.querySelector(".date").textContent
    const theaters = document.querySelectorAll(".theater-item")

    theaters.forEach((theater) => {
      // Show all theaters by default
      theater.style.display = "block"

      // Get all showtimes in this theater
      const showtimes = theater.querySelectorAll(".showtime")
      let hasAvailableShowtimes = false

      showtimes.forEach((showtime) => {
        // For demo purposes, make some showtimes unavailable on certain dates
        // In a real app, this would come from the database
        const time = showtime.querySelector(".time").textContent
        const isAvailable = !(
          (dateText === "16" && time.includes("10:")) ||
          (dateText === "18" && time.includes("9:")) ||
          (dateText === "20" && theater.querySelector("h3").textContent.includes("INOX"))
        )

        if (isAvailable) {
          showtime.style.display = "flex"
          hasAvailableShowtimes = true
        } else {
          showtime.style.display = "none"
        }
      })

      // Hide theaters with no available showtimes
      if (!hasAvailableShowtimes) {
        theater.style.display = "none"
      }
    })
  }

  // Initialize theater availability on page load
  if (document.querySelector(".theater-list")) {
    updateTheaterAvailability()
  }

  // Showtime Selection
  const showtimes = document.querySelectorAll(".showtime")
  showtimes.forEach((showtime) => {
    showtime.addEventListener("click", function (e) {
      e.preventDefault()
      const movieTitle = document.querySelector("h1").textContent
      const theaterName = this.closest(".theater-item").querySelector("h3").textContent
      const showTime = this.querySelector(".time").textContent
      const format = this.querySelector(".format").textContent
      const date = document.querySelector(".date-selector .date-item.active")
      const dateText = date
        ? `${date.querySelector(".date").textContent} ${date.querySelector(".month").textContent}`
        : "Today"

      window.location.href = `seat-selection.html?movie=${encodeURIComponent(movieTitle)}&theater=${encodeURIComponent(theaterName)}&date=${encodeURIComponent(dateText)}&time=${encodeURIComponent(showTime)}&format=${encodeURIComponent(format)}`
    })
  })

  // Seat Selection
  const seats = document.querySelectorAll(".seat:not(.booked)")
  const premiumCount = document.getElementById("premium-count")
  const executiveCount = document.getElementById("executive-count")
  const normalCount = document.getElementById("normal-count")
  const premiumTotal = document.getElementById("premium-total")
  const executiveTotal = document.getElementById("executive-total")
  const normalTotal = document.getElementById("normal-total")
  const totalAmount = document.getElementById("total-amount")
  const proceedBtn = document.getElementById("proceedBtn")

  if (seats.length > 0) {
    let selectedPremium = 0
    let selectedExecutive = 0
    let selectedNormal = 0
    const premiumPrice = 450
    const executivePrice = 350
    const normalPrice = 250
    const convenienceFee = 30

    function updateSummary() {
      if (premiumCount) premiumCount.textContent = selectedPremium
      if (executiveCount) executiveCount.textContent = selectedExecutive
      if (normalCount) normalCount.textContent = selectedNormal

      const premiumTotalValue = selectedPremium * premiumPrice
      const executiveTotalValue = selectedExecutive * executivePrice
      const normalTotalValue = selectedNormal * normalPrice
      const total = premiumTotalValue + executiveTotalValue + normalTotalValue + convenienceFee

      if (premiumTotal) premiumTotal.textContent = `₹${premiumTotalValue}`
      if (executiveTotal) executiveTotal.textContent = `₹${executiveTotalValue}`
      if (normalTotal) normalTotal.textContent = `₹${normalTotalValue}`
      if (totalAmount) totalAmount.textContent = `₹${total}`

      if (proceedBtn) {
        if (selectedPremium > 0 || selectedExecutive > 0 || selectedNormal > 0) {
          proceedBtn.disabled = false
        } else {
          proceedBtn.disabled = true
        }
      }
    }

    seats.forEach((seat) => {
      seat.addEventListener("click", function () {
        this.classList.toggle("selected")

        const seatId = this.getAttribute("data-seat")
        const row = seatId.charAt(0)

        if (this.classList.contains("selected")) {
          if (row === "A" || row === "B") {
            selectedPremium++
          } else if (row === "C" || row === "D" || row === "E") {
            selectedExecutive++
          } else {
            selectedNormal++
          }
        } else {
          if (row === "A" || row === "B") {
            selectedPremium--
          } else if (row === "C" || row === "D" || row === "E") {
            selectedExecutive--
          } else {
            selectedNormal--
          }
        }

        updateSummary()
      })
    })

    if (proceedBtn) {
      proceedBtn.addEventListener("click", function () {
        if (!this.disabled) {
          // Get movie and theater info from URL
          const urlParams = new URLSearchParams(window.location.search)
          const movieName = urlParams.get("movie")
          const theaterName = urlParams.get("theater")
          const date = urlParams.get("date")
          const time = urlParams.get("time")
          const format = urlParams.get("format")

          // Get selected seats
          const selectedSeats = Array.from(document.querySelectorAll(".seat.selected"))
            .map((seat) => seat.getAttribute("data-seat"))
            .join(", ")

          window.location.href = `payment.html?movie=${encodeURIComponent(movieName)}&theater=${encodeURIComponent(theaterName)}&date=${encodeURIComponent(date)}&time=${encodeURIComponent(time)}&format=${encodeURIComponent(format)}&seats=${encodeURIComponent(selectedSeats)}&amount=${encodeURIComponent(totalAmount.textContent.replace("₹", ""))}`
        }
      })
    }
  }

  // Countdown Timer
  const countdownElement = document.getElementById("countdown")
  const paymentCountdownElement = document.getElementById("payment-countdown")

  function startCountdown(element, minutes, seconds) {
    if (!element) return

    let totalSeconds = minutes * 60 + seconds

    const countdownInterval = setInterval(() => {
      if (totalSeconds <= 0) {
        clearInterval(countdownInterval)
        alert("Your session has expired. Please start again.")
        window.location.href = "index.html"
        return
      }

      totalSeconds--
      const mins = Math.floor(totalSeconds / 60)
      const secs = totalSeconds % 60

      element.textContent = `${mins.toString().padStart(2, "0")}:${secs.toString().padStart(2, "0")}`
    }, 1000)
  }

  if (countdownElement) {
    startCountdown(countdownElement, 10, 0)
  }

  if (paymentCountdownElement) {
    startCountdown(paymentCountdownElement, 10, 0)
  }

  // Payment Tabs
  const paymentTabs = document.querySelectorAll(".payment-tab")
  const paymentContents = document.querySelectorAll(".payment-tab-content")

  paymentTabs.forEach((tab) => {
    tab.addEventListener("click", function () {
      const tabId = this.getAttribute("data-tab")

      paymentTabs.forEach((tab) => tab.classList.remove("active"))
      paymentContents.forEach((content) => content.classList.remove("active"))

      this.classList.add("active")
      document.getElementById(tabId).classList.add("active")
    })
  })

  // Credit Card Input Formatting
  const cardNumberInput = document.getElementById("card-number")
  const expiryDateInput = document.getElementById("expiry-date")

  if (cardNumberInput) {
    cardNumberInput.addEventListener("input", (e) => {
      const value = e.target.value.replace(/\D/g, "")
      let formattedValue = ""

      for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
          formattedValue += " "
        }
        formattedValue += value[i]
      }

      e.target.value = formattedValue
    })
  }

  if (expiryDateInput) {
    expiryDateInput.addEventListener("input", (e) => {
      let value = e.target.value.replace(/\D/g, "")

      if (value.length > 2) {
        value = value.substring(0, 2) + "/" + value.substring(2, 4)
      }

      e.target.value = value
    })
  }

  // Form Submissions with PHP backend integration
  const loginForm = document.getElementById("loginForm")
  const registerForm = document.getElementById("registerForm")
  const paymentForm = document.querySelector(".payment-form")

  if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
      e.preventDefault()

      const formData = new FormData(this)

      fetch("login.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.status) {
            // Login successful
            loginModal.style.display = "none"
            updateUIForLoggedInUser(data.user_name)
            alert(data.message)
          } else {
            // Show error message
            alert(data.message)
          }
        })
        .catch((error) => {
          console.error("Error:", error)
          alert("An error occurred during login. Please try again.")
        })
    })
  }

  if (registerForm) {
    registerForm.addEventListener("submit", function (e) {
      e.preventDefault()

      const formData = new FormData(this)

      fetch("register.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.status) {
            // Registration successful
            registerModal.style.display = "none"
            loginModal.style.display = "flex"
            alert(data.message)
          } else {
            // Show error message
            alert(data.message)
          }
        })
        .catch((error) => {
          console.error("Error:", error)
          alert("An error occurred during registration. Please try again.")
        })
    })
  }

  if (paymentForm) {
    paymentForm.addEventListener("submit", (e) => {
      e.preventDefault()
      alert("Payment successful! Your tickets have been booked.")
      window.location.href = "index.html"
    })
  }

  // Function to update UI for logged in user
  function updateUIForLoggedInUser(userName) {
    const userActionsDiv = document.querySelector(".user-actions")
    if (!userActionsDiv) return

    // Remove the login button
    const loginBtn = userActionsDiv.querySelector(".btn-login")
    if (loginBtn) {
      loginBtn.remove()
    }

    // Create user menu if it doesn't exist
    if (!document.getElementById("userMenu")) {
      const userMenuHTML = `
        <div class="user-menu" id="userMenu">
          <div class="user-greeting">
            <div class="user-avatar">${userName.charAt(0)}</div>
            <span>${userName}</span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="user-menu-dropdown">
            <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
            <a href="bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a>
            <a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </div>
      `

      // Insert the user menu before the menu toggle
      const menuToggle = userActionsDiv.querySelector(".menu-toggle")
      if (menuToggle) {
        menuToggle.insertAdjacentHTML("beforebegin", userMenuHTML)
      } else {
        userActionsDiv.insertAdjacentHTML("beforeend", userMenuHTML)
      }

      // Add event listener for user menu dropdown
      const userMenu = document.getElementById("userMenu")
      if (userMenu) {
        userMenu.addEventListener("click", function (e) {
          e.stopPropagation()
          this.classList.toggle("active")
        })

        // Close dropdown when clicking outside
        document.addEventListener("click", (e) => {
          if (userMenu && !userMenu.contains(e.target)) {
            userMenu.classList.remove("active")
          }
        })
      }

      // Add event listener for logout button
      const logoutBtn = document.getElementById("logoutBtn")
      if (logoutBtn) {
        logoutBtn.addEventListener("click", (e) => {
          e.preventDefault()

          fetch("logout.php")
            .then((response) => response.json())
            .then((data) => {
              if (data.status) {
                // Logout successful, reload page
                window.location.reload()
              }
            })
            .catch((error) => {
              console.error("Error:", error)
            })
        })
      }
    }
  }

  // Update navigation links in all pages
  const navLinksElements = document.querySelectorAll(".nav-links a")
  const currentPage = window.location.pathname.split("/").pop()

  navLinksElements.forEach((link) => {
    const href = link.getAttribute("href")
    if (href === currentPage || (currentPage === "" && href === "index.html")) {
      link.classList.add("active")
    } else {
      link.classList.remove("active")
    }
  })

  // Movies Page Filters
  const filterBtns = document.querySelectorAll(".filter-btn")

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const filterType = this.getAttribute("data-filter")
      const filterCategory = this.parentElement.parentElement.querySelector("h3").textContent.toLowerCase()

      // Remove active class from all buttons in this filter group
      this.parentElement.querySelectorAll(".filter-btn").forEach((button) => {
        button.classList.remove("active")
      })

      // Add active class to clicked button
      this.classList.add("active")

      // Filter movies or offers based on the selected filter
      if (currentPage === "movies.html") {
        filterMovies(filterType, filterCategory)
      } else if (currentPage === "offers.html") {
        filterOffers(filterType)
      }
    })
  })

  function filterMovies(filterType, filterCategory) {
    const movieCards = document.querySelectorAll(".movie-card")

    movieCards.forEach((card) => {
      if (filterType === "all") {
        card.style.display = "block"
      } else {
        const cardAttribute = card.getAttribute(`data-${filterCategory}`)
        if (cardAttribute === filterType) {
          card.style.display = "block"
        } else {
          card.style.display = "none"
        }
      }
    })
  }

  function filterOffers(filterType) {
    const offerCards = document.querySelectorAll(".offer-card")

    offerCards.forEach((card) => {
      if (filterType === "all") {
        card.style.display = "block"
      } else {
        const cardCategory = card.getAttribute("data-category")
        if (cardCategory === filterType) {
          card.style.display = "block"
        } else {
          card.style.display = "none"
        }
      }
    })
  }

  // Global location management
  // Store the selected location in localStorage
  function saveLocation(location) {
    localStorage.setItem("selectedLocation", location)
  }

  // Get the stored location
  function getLocation() {
    return localStorage.getItem("selectedLocation") || "Chennai"
  }

  // Update all location displays on the page
  function updateLocationDisplay() {
    const currentLocation = getLocation()
    const locationDisplays = document.querySelectorAll(".location-selector span, .current-location span")
    locationDisplays.forEach((display) => {
      display.textContent = currentLocation
    })
  }

  // Initialize location from localStorage
  updateLocationDisplay()

  // Theaters Page - District Selection for Tamil Nadu
  const cityBtns = document.querySelectorAll(".city-btn")
  const theatersContainers = {
    Chennai: document.getElementById("chennai-theaters"),
    Coimbatore: document.getElementById("coimbatore-theaters"),
    Madurai: document.getElementById("madurai-theaters"),
    Salem: null,
    Tiruchirappalli: null,
    Tirunelveli: null,
    Vellore: null,
    Thanjavur: null,
    Erode: null,
    Thoothukudi: null,
  }

  // Tamil Nadu theater data
  const tamilNaduTheaters = {
    Salem: [
      {
        name: "Alankar Cinemas",
        address: "Junction Main Road, Salem",
        rating: "4.1/5",
        amenities: ["parking", "food"],
        formats: ["2d", "3d"],
      },
      {
        name: "Arrs Multiplex",
        address: "Omalur Main Road, Salem",
        rating: "4.3/5",
        amenities: ["parking", "food", "recliner"],
        formats: ["2d", "3d"],
      },
      {
        name: "Sri Saraswathi Theatre",
        address: "Suramangalam, Salem",
        rating: "3.9/5",
        amenities: ["parking"],
        formats: ["2d"],
      },
    ],
    Tiruchirappalli: [
      {
        name: "Kalaiarangam Cinemas",
        address: "Salai Road, Tiruchirappalli",
        rating: "4.0/5",
        amenities: ["parking", "food"],
        formats: ["2d", "3d"],
      },
      {
        name: "SPI Cinemas - Trichy Mall",
        address: "Trichy Mall, Tiruchirappalli",
        rating: "4.4/5",
        amenities: ["parking", "food", "recliner", "dolby"],
        formats: ["2d", "3d", "imax"],
      },
    ],
    Tirunelveli: [
      {
        name: "Devicineplex",
        address: "South Bypass Road, Tirunelveli",
        rating: "4.2/5",
        amenities: ["parking", "food"],
        formats: ["2d", "3d"],
      },
      {
        name: "V Cinema",
        address: "Vannarpettai, Tirunelveli",
        rating: "3.8/5",
        amenities: ["parking"],
        formats: ["2d"],
      },
    ],
    Vellore: [
      {
        name: "PVR - Grand Mall",
        address: "Grand Mall, Vellore",
        rating: "4.3/5",
        amenities: ["parking", "food", "recliner"],
        formats: ["2d", "3d"],
      },
      {
        name: "Alankar Theatre",
        address: "Gandhi Nagar, Vellore",
        rating: "3.7/5",
        amenities: ["parking"],
        formats: ["2d"],
      },
    ],
    Thanjavur: [
      {
        name: "GV Cinema",
        address: "Medical College Road, Thanjavur",
        rating: "4.0/5",
        amenities: ["parking", "food"],
        formats: ["2d", "3d"],
      },
      {
        name: "KRG Cinemas",
        address: "Trichy Road, Thanjavur",
        rating: "3.9/5",
        amenities: ["parking"],
        formats: ["2d"],
      },
    ],
    Erode: [
      {
        name: "Thangam Cinemas",
        address: "Perundurai Road, Erode",
        rating: "4.1/5",
        amenities: ["parking", "food"],
        formats: ["2d", "3d"],
      },
      {
        name: "Kongu Cinemas",
        address: "Moolapalayam, Erode",
        rating: "3.8/5",
        amenities: ["parking"],
        formats: ["2d"],
      },
    ],
    Thoothukudi: [
      {
        name: "New Karthika Theatre",
        address: "VE Road, Thoothukudi",
        rating: "3.9/5",
        amenities: ["parking"],
        formats: ["2d"],
      },
      {
        name: "AGS Cinemas",
        address: "Bryant Nagar, Thoothukudi",
        rating: "4.2/5",
        amenities: ["parking", "food", "recliner"],
        formats: ["2d", "3d"],
      },
    ],
  }

  // Function to create theater card HTML
  function createTheaterCard(theater) {
    const amenitiesHTML = theater.amenities
      .map((amenity) => {
        const icon =
          amenity === "parking"
            ? "fas fa-parking"
            : amenity === "food"
              ? "fas fa-utensils"
              : amenity === "recliner"
                ? "fas fa-couch"
                : amenity === "dolby"
                  ? "fas fa-volume-up"
                  : ""
        const label =
          amenity === "parking"
            ? "Parking"
            : amenity === "food"
              ? "Food Court"
              : amenity === "recliner"
                ? "Recliner"
                : amenity === "dolby"
                  ? "Dolby Atmos"
                  : ""
        return `<span><i class="${icon}"></i> ${label}</span>`
      })
      .join("")

    const formatsHTML = theater.formats
      .map((format) => {
        const isPremium = format === "imax" || format === "4dx"
        return `<span class="format-badge${isPremium ? " premium" : ""}">${format.toUpperCase()}</span>`
      })
      .join("")

    return `
      <div class="theater-card" data-amenities="${theater.amenities.join(",")}" data-format="${theater.formats.join(",")}">
        <div class="theater-header">
          <h3>${theater.name}</h3>
          <div class="theater-rating">
            <i class="fas fa-star"></i>
            <span>${theater.rating}</span>
          </div>
        </div>
        <div class="theater-details">
          <p class="theater-address">
            <i class="fas fa-map-marker-alt"></i>
            ${theater.address}
          </p>
          <div class="theater-amenities-list">
            ${amenitiesHTML}
          </div>
          <div class="theater-formats">
            ${formatsHTML}
          </div>
        </div>
        <div class="theater-actions">
          <button class="btn-view-shows">View Shows</button>
        </div>
      </div>
    `
  }

  // Function to load theaters for a district
  function loadTheatersForDistrict(district) {
    // Check if we already have a container for this district
    if (!theatersContainers[district]) {
      // Create a container for this district's theaters
      const container = document.createElement("div")
      container.id = `${district.toLowerCase()}-theaters`
      container.className = "theaters-container"
      container.style.display = "none"

      // Add heading
      const heading = document.createElement("h2")
      heading.textContent = `Theaters in ${district}`
      container.appendChild(heading)

      // Create theaters grid
      const theatersGrid = document.createElement("div")
      theatersGrid.className = "theaters-grid"

      // Add theater cards
      if (tamilNaduTheaters[district]) {
        tamilNaduTheaters[district].forEach((theater) => {
          theatersGrid.innerHTML += createTheaterCard(theater)
        })
      }

      container.appendChild(theatersGrid)

      // Add to page
      const theatersSection = document.querySelector(".theaters-section")
      if (theatersSection) {
        theatersSection.appendChild(container)
        theatersContainers[district] = container
      }
    }
  }

  // City buttons click handler
  cityBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const district = this.textContent.trim()

      // Update active button
      cityBtns.forEach((btn) => btn.classList.remove("active"))
      this.classList.add("active")

      // Load theaters for this district if not already loaded
      loadTheatersForDistrict(district)

      // Hide all theater containers
      Object.values(theatersContainers).forEach((container) => {
        if (container) container.style.display = "none"
      })

      // Show the selected district's theaters
      if (theatersContainers[district]) {
        theatersContainers[district].style.display = "block"
      }
    })
  })

  // Initialize theaters page
  if (document.querySelector(".theaters-section")) {
    // Activate Chennai by default
    const chennaiBtn = document.querySelector('.city-btn[data-district="Chennai"]')
    if (chennaiBtn) {
      chennaiBtn.classList.add("active")
      if (theatersContainers.Chennai) {
        theatersContainers.Chennai.style.display = "block"
      }
    }
  }

  // Theater Filters
  const amenityFilters = document.querySelectorAll(".amenity-filter")
  const formatFilters = document.querySelectorAll(".format-filter")

  function applyTheaterFilters() {
    const selectedAmenities = Array.from(document.querySelectorAll(".amenity-filter:checked")).map(
      (checkbox) => checkbox.value,
    )
    const selectedFormats = Array.from(document.querySelectorAll(".format-filter:checked")).map(
      (checkbox) => checkbox.value,
    )

    const theaterCards = document.querySelectorAll(".theater-card")

    theaterCards.forEach((card) => {
      const cardAmenities = card.getAttribute("data-amenities").split(",")
      const cardFormats = card.getAttribute("data-format").split(",")

      let showCard = true

      // Check if card has all selected amenities
      if (selectedAmenities.length > 0) {
        showCard = selectedAmenities.every((amenity) => cardAmenities.includes(amenity))
      }

      // Check if card has any of the selected formats
      if (showCard && selectedFormats.length > 0) {
        showCard = selectedFormats.some((format) => cardFormats.includes(format))
      }

      card.style.display = showCard ? "block" : "none"
    })
  }

  amenityFilters.forEach((filter) => {
    filter.addEventListener("change", applyTheaterFilters)
  })

  formatFilters.forEach((filter) => {
    filter.addEventListener("change", applyTheaterFilters)
  })

  // Reset filters button
  const resetFiltersBtn = document.getElementById("reset-filters")
  if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener("click", () => {
      amenityFilters.forEach((filter) => {
        filter.checked = false
      })

      formatFilters.forEach((filter) => {
        filter.checked = false
      })

      const theaterCards = document.querySelectorAll(".theater-card")
      theaterCards.forEach((card) => {
        card.style.display = "block"
      })
    })
  }

  // View Shows button
  document.addEventListener("click", (e) => {
    if (e.target && e.target.classList.contains("btn-view-shows")) {
      const theaterName = e.target.closest(".theater-card").querySelector("h3").textContent
      const district = document.querySelector(".city-btn.active").getAttribute("data-district")

      // In a real app, this would redirect to a page showing all movies and showtimes for this theater
      alert(
        `Viewing shows for ${theaterName} in ${district}. This would redirect to a page with all movies and showtimes for this theater.`,
      )
    }
  })

  // Header Location Selector
  const headerLocationSelector = document.getElementById("headerLocationSelector")
  const locationDropdown = document.getElementById("locationDropdown")
  const currentLocationText = document.getElementById("currentLocation")
  const dropdownItems = document.querySelectorAll(".location-dropdown-item")

  if (headerLocationSelector) {
    headerLocationSelector.addEventListener("click", (e) => {
      e.stopPropagation()
      headerLocationSelector.classList.toggle("active")
    })

    // Handle district selection from dropdown
    dropdownItems.forEach((item) => {
      item.addEventListener("click", function (e) {
        e.stopPropagation()
        const districtName = this.getAttribute("data-district")

        // Save location to localStorage
        saveLocation(districtName)
        updateLocationDisplay()

        // Close dropdown
        headerLocationSelector.classList.remove("active")
      })
    })
  }

  // Close dropdown when clicking outside
  document.addEventListener("click", (e) => {
    if (headerLocationSelector && !headerLocationSelector.contains(e.target)) {
      headerLocationSelector.classList.remove("active")
    }
  })

  // Gift Cards Page
  const giftCardOptions = document.querySelectorAll(".gift-card-option")
  const customAmountInput = document.getElementById("custom-amount")
  const selectedAmount = document.getElementById("selected-amount")
  const giftCardForm = document.getElementById("gift-card-form")

  if (giftCardOptions.length > 0) {
    giftCardOptions.forEach((option) => {
      option.addEventListener("click", function () {
        // Remove active class from all options
        giftCardOptions.forEach((opt) => opt.classList.remove("active"))

        // Add active class to clicked option
        this.classList.add("active")

        // Update selected amount
        const amount = this.getAttribute("data-amount")
        if (amount === "custom") {
          customAmountInput.style.display = "block"
          customAmountInput.focus()
          if (customAmountInput.value) {
            selectedAmount.textContent = `₹${customAmountInput.value}`
          } else {
            selectedAmount.textContent = "₹0"
          }
        } else {
          customAmountInput.style.display = "none"
          selectedAmount.textContent = `₹${amount}`
        }
      })
    })

    if (customAmountInput) {
      customAmountInput.addEventListener("input", function () {
        selectedAmount.textContent = `₹${this.value || 0}`
      })
    }

    if (giftCardForm) {
      giftCardForm.addEventListener("submit", (e) => {
        e.preventDefault()

        let amount
        const activeOption = document.querySelector(".gift-card-option.active")

        if (activeOption.getAttribute("data-amount") === "custom") {
          amount = customAmountInput.value
        } else {
          amount = activeOption.getAttribute("data-amount")
        }

        const recipientName = document.getElementById("recipient-name").value
        const recipientEmail = document.getElementById("recipient-email").value
        const senderName = document.getElementById("sender-name").value
        const message = document.getElementById("gift-message").value

        alert(
          `Gift card of ₹${amount} will be sent to ${recipientName} (${recipientEmail}) from ${senderName} with your message.`,
        )
      })
    }
  }

  // Offers Page
  const offerCards = document.querySelectorAll(".offer-card")

  offerCards.forEach((card) => {
    const copyBtn = card.querySelector(".copy-code")
    if (copyBtn) {
      copyBtn.addEventListener("click", function () {
        const codeElement = card.querySelector(".offer-code")
        const code = codeElement.textContent

        // Copy to clipboard
        navigator.clipboard.writeText(code).then(() => {
          // Change button text temporarily
          const originalText = this.textContent
          this.textContent = "Copied!"

          setTimeout(() => {
            this.textContent = originalText
          }, 2000)
        })
      })
    }
  })

  // Search Functionality
  const searchInput = document.querySelector(".search-container input")
  const searchButton = document.querySelector(".search-container button")

  if (searchButton) {
    searchButton.addEventListener("click", performSearch)
  }

  if (searchInput) {
    searchInput.addEventListener("keypress", (e) => {
      if (e.key === "Enter") {
        performSearch()
      }
    })
  }

  function performSearch() {
    if (!searchInput) return

    const searchTerm = searchInput.value.trim().toLowerCase()
    if (searchTerm === "") return

    // In a real app, this would redirect to a search results page
    // For now, we'll just simulate it
    window.location.href = `search-results.html?q=${encodeURIComponent(searchTerm)}`
  }

  // Initialize search results page
  const searchResultsContainer = document.querySelector(".search-results-container")
  if (searchResultsContainer) {
    const urlParams = new URLSearchParams(window.location.search)
    const searchQuery = urlParams.get("q")

    if (searchQuery) {
      const searchQueryDisplay = document.getElementById("search-query")
      if (searchQueryDisplay) {
        searchQueryDisplay.textContent = searchQuery
      }

      // In a real app, you would fetch search results from the server
      // For now, we'll just display some dummy results
      const resultsCount = Math.floor(Math.random() * 10) + 1
      const searchResultsCountElement = document.getElementById("search-results-count")
      if (searchResultsCountElement) {
        searchResultsCountElement.textContent = resultsCount
      }
    }
  }

  // Mobile Menu Toggle
  const menuToggle = document.querySelector(".menu-toggle")
  const navLinks = document.querySelector(".nav-links")

  if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
      navLinks.classList.toggle("active")
    })
  }

  // Responsive adjustments
  function handleResponsiveLayout() {
    const windowWidth = window.innerWidth

    // Adjust movie cards layout
    const movieContainer = document.querySelector(".movie-container")
    if (movieContainer) {
      if (windowWidth < 768) {
        movieContainer.style.gridTemplateColumns = "repeat(2, 1fr)"
      } else if (windowWidth < 1024) {
        movieContainer.style.gridTemplateColumns = "repeat(3, 1fr)"
      } else {
        movieContainer.style.gridTemplateColumns = "repeat(5, 1fr)"
      }
    }

    // Adjust theaters grid layout
    const theatersGrid = document.querySelector(".theaters-grid")
    if (theatersGrid) {
      if (windowWidth < 768) {
        theatersGrid.style.gridTemplateColumns = "1fr"
      } else if (windowWidth < 1024) {
        theatersGrid.style.gridTemplateColumns = "repeat(2, 1fr)"
      } else {
        theatersGrid.style.gridTemplateColumns = "repeat(3, 1fr)"
      }
    }
  }

  // Call on page load and window resize
  handleResponsiveLayout()
  window.addEventListener("resize", handleResponsiveLayout)
})
