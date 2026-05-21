<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE HTML>
<html>
<head>
<title> ghumofiro.online /</title>
<link rel="icon" type="image/png" href="favicon.png">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="applijewelleryion/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,700,600' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700,300' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Oswald' rel='stylesheet' type='text/css'>
<link href="css/font-awesome.css" rel="stylesheet">
<script src="js/jquery-1.12.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
<script src="js/wow.min.js"></script>
<script> new WOW().init(); </script>

<!-- Custom Styles for Horizontal Package List -->
<style>
.package-list {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding: 20px 0;
    scroll-snap-type: x mandatory;
}

.destination-card {
    position: relative;
    flex: 0 0 auto;
    width: 260px;
    height: 380px;
    border-radius: 20px;
    overflow: hidden;
    scroll-snap-align: start;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.destination-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.destination-card .overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    padding: 20px 15px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.75), transparent 70%);
    color: #fff;
    text-align: center;
}

.destination-card h4 {
    margin: 0 0 10px;
    font-size: 20px;
    font-weight: 600;
}

.explore-btn {
    display: inline-block;
    padding: 8px 20px;
    background-color: red;
    color: #fff;
    border-radius: 25px;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    transition: background 0.3s ease;
}

.explore-btn:hover {
    background-color: darkred;
}

.package-list {
    display: flex;
    /* ... other styles ... */
}

/* destination-card and others... */

/* ✅ Add your scrollbar styles HERE */
.package-list::-webkit-scrollbar {
    height: 8px;
}
.package-list::-webkit-scrollbar-thumb {
    background-color: rgba(0, 0, 0, 0.2);
    border-radius: 10px;
}
</style>




</head>

<body>
<?php include('includes/header.php');?>

<div class="banner">
	<div class="container">
		<!-- Banner content (optional) -->
	</div>
</div>

<!-- Holiday Section -->
<div class="container">
	<div class="holiday">
		<h3>Package List</h3>

		<!-- Horizontal Scroll Package List -->
		<div class="package-list">
		<?php
		$sql = "SELECT * from tbltourpackages order by rand() limit 4";
		$query = $dbh->prepare($sql);
		$query->execute();
		$results = $query->fetchAll(PDO::FETCH_OBJ);

		if ($query->rowCount() > 0) {
			foreach ($results as $result) {
		?>
			<div class="destination-card">
    <img src="admin/pacakgeimages/<?php echo htmlentities($result->PackageImage); ?>" alt="Package Image">
    <div class="overlay">
        <h4><?php echo htmlentities($result->PackageName); ?></h4>
        <a href="package-details.php?pkgid=<?php echo htmlentities($result->PackageId); ?>" class="explore-btn">Explore</a>
    </div>
</div>

		<?php
			}
		}
		?>
		</div>

		<!-- View More Link -->
		<div><a href="package-list.php" class="view">View More Packages</a></div>
	</div>
</div>

<!-- Booking Redirect Section -->
<style>
    .booking-section {
        padding: 60px 20px;
        background: #f5f7fa;
        text-align: center;
    }

    .booking-title {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        margin-bottom: 40px;
    }

    .booking-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px 20px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }

    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .booking-icon {
        font-size: 48px;
        margin-bottom: 15px;
        color: #007bff;
    }

    .booking-btn {
        margin-top: 20px;
        padding: 10px 25px;
        border-radius: 25px;
        font-weight: 600;
    }
</style>

<div class="booking-section">
    <div class="container">
        <h2 class="booking-title">Book Your Travel Now</h2>
        <div class="row justify-content-center">

            <!-- Hotel Booking -->
            <div class="col-md-4">
                <div class="booking-card">
                    <div class="booking-icon">🏨</div>
                    <h4>Hotel Booking</h4>
                    <p>Discover and book top-rated hotels with OYO Rooms.</p>
                    <a href="https://www.oyorooms.com" target="_blank" class="btn btn-primary booking-btn">Book with OYO</a>
                </div>
            </div>

            <!-- Flight Booking -->
            <div class="col-md-4">
                <div class="booking-card">
                    <div class="booking-icon">✈️</div>
                    <h4>Flight Booking</h4>
                    <p>Find the best flight deals for your destination with ixigo.</p>
                    <a href="https://www.ixigo.com" target="_blank" class="btn btn-success booking-btn">Book with Ixigo</a>
                </div>
            </div>

            <!-- Train Booking -->
            <div class="col-md-4">
                <div class="booking-card">
                    <div class="booking-icon">🚆</div>
                    <h4>Train Booking</h4>
                    <p>Get train reservations quickly and securely via IRCTC.</p>
                    <a href="https://www.irctc.co.in" target="_blank" class="btn btn-danger booking-btn">Book with IRCTC</a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- End Booking Section -->


<!-- Routes Section -->
<div class="routes">
	<div class="container">
		<div class="col-md-4 routes-left wow fadeInRight animated" data-wow-delay=".5s">
			<div class="rou-left"><a href="#"><i class="glyphicon glyphicon-list-alt"></i></a></div>
			<div class="rou-rgt wow fadeInDown animated" data-wow-delay=".5s">
				<h3>4</h3><p>Enquiries</p>
			</div>
		</div>
		<div class="col-md-4 routes-left">
			<div class="rou-left"><a href="#"><i class="fa fa-user"></i></a></div>
			<div class="rou-rgt">
				<h3>5</h3><p>Registered users</p>
			</div>
		</div>
		<div class="col-md-4 routes-left wow fadeInRight animated" data-wow-delay=".5s">
			<div class="rou-left"><a href="#"><i class="fa fa-ticket"></i></a></div>
			<div class="rou-rgt">
				<h3>2</h3><p>Booking</p>
			</div>
		</div>
		<div class="clearfix"></div>
	</div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>GhumoFiro Help Chat</title>
  <style>
    /* Base Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f7f9fc;
      height: 100vh;
    }

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>GhumoFiro Help Chat</title>
  <style>
    /* Base Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f7f9fc;
      height: 100vh;
    }

    /* Chatbox */
    #chatbox-container {
      position: fixed;
      bottom: 24px;
      right: 24px;
      width: 360px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      z-index: 999;
      display: flex;
      flex-direction: column;
      background: #ffffff;
      transition: all 0.3s ease-in-out;
    }

    /* Header */
    #chatbox-header {
      background: linear-gradient(to right, #FF9933, #FFFFFF, #138808);
      padding: 16px 18px;
      font-weight: 700;
      color: #054187;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      font-size: 17px;
    }

    #chatbox-header svg {
      height: 20px;
      width: 20px;
      margin-right: 8px;
    }

    #chatbox-header span {
      display: flex;
      align-items: center;
    }

    #chatbox-toggle-btn {
      all: unset;
      font-size: 20px;
      color: #054187;
      cursor: pointer;
      font-weight: bold;
    }

    /* Messages */
    #chatbox-messages {
      padding: 16px;
      height: 320px;
      overflow-y: auto;
      background-color: #fafafa;
      scroll-behavior: smooth;
      display: flex;
      flex-direction: column;
    }

    .message {
      padding: 12px 16px;
      margin-bottom: 10px;
      max-width: 75%;
      border-radius: 14px;
      font-size: 14px;
      line-height: 1.5;
      word-wrap: break-word;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      white-space: pre-line; /* preserve line breaks */
    }

    .message.user {
      background: linear-gradient(135deg, #138808, #0a5c05);
      color: #fff;
      align-self: flex-end;
      border-bottom-right-radius: 4px;
      text-align: right;
    }

    .message.bot {
      background: linear-gradient(135deg, #ff9933, #e68a00);
      color: #3a1b00;
      align-self: flex-start;
      border-bottom-left-radius: 4px;
      text-align: left;
    }

    /* Input */
    #chatbox-input-area {
      display: flex;
      align-items: center;
      padding: 10px 14px;
      border-top: 1px solid #eee;
      background: #ffffff;
    }

    #chatbox-input {
      flex-grow: 1;
      border: 1px solid #ccc;
      border-radius: 20px;
      padding: 10px 14px;
      font-size: 14px;
      transition: 0.3s;
      resize: none;
    }

    #chatbox-input:focus {
      border-color: #138808;
      outline: none;
    }

    #chatbox-send-btn {
      background: #138808;
      color: white;
      border: none;
      padding: 8px 16px;
      margin-left: 10px;
      border-radius: 20px;
      cursor: pointer;
      transition: background-color 0.2s ease;
      font-weight: 600;
    }

    #chatbox-send-btn:hover {
      background: #0c6b05;
    }

    /* Scrollbar */
    #chatbox-messages::-webkit-scrollbar {
      width: 5px;
    }

    #chatbox-messages::-webkit-scrollbar-thumb {
      background-color: rgba(0, 0, 0, 0.1);
      border-radius: 3px;
    }

    /* Minimized state */
    #chatbox-container.minimized #chatbox-messages,
    #chatbox-container.minimized #chatbox-input-area {
      display: none;
    }
  </style>
</head>
<body>
  <div id="chatbox-container">
    <div id="chatbox-header">
      <span>
        <svg viewBox="0 0 24 24" fill="none">
          <circle cx="12" cy="12" r="10" stroke="#054187" stroke-width="1.5"/>
          <g stroke="#054187" stroke-width="1.2" stroke-linecap="round">
            <line x1="12" y1="2" x2="12" y2="22"/>
            <line x1="2" y1="12" x2="22" y2="12"/>
            <line x1="5.5" y1="5.5" x2="18.5" y2="18.5"/>
            <line x1="5.5" y1="18.5" x2="18.5" y2="5.5"/>
          </g>
        </svg>
        GhumoFiro Help Chat
      </span>
      <button id="chatbox-toggle-btn">&#x2212;</button>
    </div>
    <div id="chatbox-messages"></div>
    <form id="chatbox-input-area">
      <textarea id="chatbox-input" rows="1" maxlength="300" placeholder="Type your message..."></textarea>
      <button type="submit" id="chatbox-send-btn">Send</button>
    </form>
  </div>

  <script>
    const container = document.getElementById("chatbox-container");
    const toggleBtn = document.getElementById("chatbox-toggle-btn");
    const messages = document.getElementById("chatbox-messages");
    const input = document.getElementById("chatbox-input");
    const form = document.getElementById("chatbox-input-area");

    const STORAGE_KEY = 'chatbox_minimized';

    toggleBtn.addEventListener("click", () => {
      container.classList.toggle("minimized");
      const isMinimized = container.classList.contains("minimized");
      toggleBtn.innerHTML = isMinimized ? "&#x2b;" : "&#x2212;";
      localStorage.setItem(STORAGE_KEY, isMinimized ? '1' : '0');
    });

    if (localStorage.getItem(STORAGE_KEY) === '1') {
      container.classList.add("minimized");
      toggleBtn.innerHTML = "&#x2b;";
    }

    // Tour packages data
    const indianTours = `
🇮🇳 *Popular Indian Tour Packages* 🇮🇳

1. **Golden Triangle Tour (Delhi - Agra - Jaipur)**
   - Day 1: Delhi sightseeing - Red Fort, Qutub Minar, India Gate
   - Day 2: Agra - Taj Mahal, Agra Fort
   - Day 3: Jaipur - Amber Fort, City Palace
   - Price: ₹15,000 per person

2. **Kerala Backwaters & Hill Stations**
   - Day 1: Kochi sightseeing - Fort Kochi, Chinese Fishing Nets
   - Day 2: Alleppey houseboat cruise
   - Day 3: Munnar - Tea Gardens and Eravikulam National Park
   - Price: ₹20,000 per person

3. **Rajasthan Desert Safari**
   - Day 1: Jodhpur - Mehrangarh Fort, Jaswant Thada
   - Day 2: Jaisalmer - Desert Safari and Camel Ride
   - Day 3: Pushkar - Holy lake and Brahma Temple
   - Price: ₹18,000 per person

Type a package name or "more info" to learn details or "help" for assistance.
    `;

    // Function to add message
    const addMessage = (text, type = 'bot') => {
      if (!text.trim()) return;
      const msg = document.createElement("div");
      msg.className = `message ${type}`;
      msg.textContent = text;
      messages.appendChild(msg);
      messages.scrollTop = messages.scrollHeight;
    };

    // Function for bot responses based on user input
    const handleBotResponse = (inputText) => {
      const text = inputText.toLowerCase();

      if (text.includes('indian tour') || text.includes('tours') || text.includes('packages')) {
        addMessage(indianTours, 'bot');
      }
      else if (text.includes('golden triangle')) {
        addMessage(`Golden Triangle Tour Details:
Day 1: Delhi sightseeing including Red Fort, Qutub Minar, India Gate.
Day 2: Visit Taj Mahal and Agra Fort in Agra.
Day 3: Explore Jaipur's Amber Fort and City Palace.
Price: ₹15,000 per person.`, 'bot');
      }
      else if (text.includes('kerala')) {
        addMessage(`Kerala Backwaters & Hill Stations Details:
Day 1: Kochi sightseeing - Fort Kochi, Chinese Fishing Nets.
Day 2: Relax on a houseboat cruise in Alleppey.
Day 3: Visit Munnar's tea gardens and Eravikulam National Park.
Price: ₹20,000 per person.`, 'bot');
      }
      else if (text.includes('rajasthan')) {
        addMessage(`Rajasthan Desert Safari Details:
Day 1: Jodhpur sightseeing - Mehrangarh Fort, Jaswant Thada.
Day 2: Jaisalmer desert safari with camel rides.
Day 3: Pushkar visit - Holy lake and Brahma Temple.
Price: ₹18,000 per person.`, 'bot');
      }
      else if (text.includes('help')) {
        addMessage(`Hello! You can ask about our Indian tour packages.
Try typing:
- "Indian tours"
- "Golden Triangle"
- "Kerala"
- "Rajasthan"
to get detailed day-to-day plans and pricing.`, 'bot');
      }
      else {
        addMessage("Sorry, I didn't understand that. Type 'help' to see what I can assist with.", 'bot');
      }
    };

input.addEventListener('keydown', (e) => {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault(); // Prevent newline insertion
    const text = input.value.trim();
    if (!text) return;
    addMessage(text, "user");
    input.value = "";
    handleBotResponse(text);
  }
});

    // Greet user on load
    window.onload = () => {
      addMessage("Welcome to GhumoFiro! Type 'Indian tours' to see our popular packages or 'help' for assistance.", "bot");
    };
  </script>
</body>
</html>




</body>
</html>
