<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfect Responsive Fade Slider with Countdown</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Navbar */
    .navbar {
      background: #fff;
      padding: 10px 0;
      text-align: center;
    }

    .navbar-brand {
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .navbar-brand img {
      height: 95px;
    }

    /* ✅ Wedding Text */
    .wedding-text {
      margin-top: 5px;
      font-family: 'Georgia', serif;
      font-size: 22px;
      font-weight: 600;
      color: #6610f2;
      letter-spacing: 1px;
    }

    .guest-name {
      font-size: 20px;
      color: #000;
      font-weight: 500;
    }

    /* Slider Container */
    .slide-2 {
      position: relative;
      width: 95%;
      max-width: 1200px;
      margin: 30px auto;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .sl-slider-wrapper {
      position: relative;
      width: 100%;
      height: 550px;
    }

    .sl-slide {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      opacity: 0;
      transition: opacity 1.2s ease-in-out;
    }

    .sl-slide.active {
      opacity: 1;
      z-index: 2;
    }

    /* ✅ Image fills full box */
    .sl-slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center center;
      filter: brightness(85%);
      transition: transform 0.5s ease;
    }

    /* Navigation Dots */
    .nav-dots {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
    }

    .nav-dots span {
      display: inline-block;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.5);
      margin: 0 5px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .nav-dots .nav-dot-current {
      background: #fff;
    }

    /* Countdown Box */
    .countdown-box {
      width: 95%;
      max-width: 1200px;
      margin: 20px auto;
      background: linear-gradient(135deg, #ffc800, #6610f2);
      color: #fff;
      border-radius: 15px;
      padding: 25px 15px;
      text-align: center;
      display: flex;
      justify-content: center;
      gap: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      flex-wrap: wrap;
    }

    .time-section {
      text-align: center;
    }

    .time-section h2 {
      font-size: 40px;
      font-weight: bold;
      margin: 0;
    }

    .time-section p {
      font-size: 16px;
      margin: 5px 0 0;
      letter-spacing: 1px;
    }

    /* ✅ Fixed Side Images */
    .side-fixed-image {
      position: fixed;
      top: 50%;
      transform: translateY(-50%);
      z-index: 9999;
      width: 120px;
      opacity: 0.95;
      transition: all 0.3s ease;
    }

    .left-fixed-image {
      left: 0;
      width: 12%;
      height: 50%;
    }

    .right-fixed-image {
      right: 0;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sl-slider-wrapper {
        height: 400px;
      }
      .time-section h2 {
        font-size: 30px;
      }
      .side-fixed-image {
        width: 90px;
      }
    }

    @media (max-width: 768px) {
      .slide-2 {
        width: 100%;
        margin: 0;
        border-radius: 0;
        box-shadow: none;
      }
      .sl-slider-wrapper {
        height: 100vh;
      }
      .navbar-brand img {
        height: 45px;
      }
      .countdown-box {
        flex-direction: column;
        gap: 15px;
      }
      .side-fixed-image {
        width: 70px;
        opacity: 0.9;
      }
      .wedding-text {
        font-size: 18px;
      }
      .guest-name {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>

  <!-- ✅ Fixed Left and Right PNGs -->
  <img src="{{ asset('/') }}assets/img/left.png" alt="Left Image" class="side-fixed-image left-fixed-image">
  <img src="{{ asset('/') }}assets/img/right.png" alt="Right Image" class="side-fixed-image right-fixed-image">

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container text-center">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('/') }}assets/img/ganesh.jpg" alt="Logo">
        <br>
        <div class="wedding-text">Wedding Invitation</div>

        @if($name)
           <div class="guest-name">For <span id="guestName">Welcome, {{ $name }}!</span></div>
        @else
            <div class="guest-name">For <span id="guestName">Welcome, Guest!</span></div>
        @endif

        
      </a>
    </div>
  </nav>

  <!-- Slider -->
  <div class="slide-2">
    <div class="sl-slider-wrapper" id="sliderWrapper">

      <div class="sl-slide active">
        <img src="{{ asset('/') }}assets/img/slide1/WhatsApp1.jpeg" alt="Slide 1">
      </div>

      <div class="sl-slide">
        <img src="{{ asset('/') }}assets/img/slide1/WhatsApp2.jpeg" alt="Slide 2">
      </div>

      <div class="sl-slide">
        <img src="{{ asset('/') }}assets/img/slide1/WhatsApp3.jpeg" alt="Slide 3">
      </div>

      <div class="nav-dots" id="navDots">
        <span class="nav-dot-current"></span>
        <span></span>
        <span></span>
      </div>

    </div>
  </div>

  <!-- Countdown Timer Box -->
  <div class="countdown-box">
    <div class="time-section">
      <h2 id="days">00</h2>
      <p>Days</p>
    </div>
    <div class="time-section">
      <h2 id="hours">00</h2>
      <p>Hours</p>
    </div>
    <div class="time-section">
      <h2 id="minutes">00</h2>
      <p>Minutes</p>
    </div>
    <div class="time-section">
      <h2 id="seconds">00</h2>
      <p>Seconds</p>
    </div>
  </div>

  <!-- JS -->
  <script>
    const slides = document.querySelectorAll('.sl-slide');
    const dots = document.querySelectorAll('#navDots span');
    let index = 0;
    const total = slides.length;

    function showSlide(i) {
      slides.forEach((slide, n) => {
        slide.classList.toggle('active', n === i);
      });
      dots.forEach((dot, n) => {
        dot.classList.toggle('nav-dot-current', n === i);
      });
      index = i;
    }

    setInterval(() => {
      index = (index + 1) % total;
      showSlide(index);
    }, 5000);

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => showSlide(i));
    });

    // Countdown Logic
    const targetDate = new Date("Dec 3, 2025 23:59:59").getTime();

    function updateCountdown() {
      const now = new Date().getTime();
      const diff = targetDate - now;

      const days = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((diff % (1000 * 60)) / 1000);

      document.getElementById("days").innerText = days.toString().padStart(2, '0');
      document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
      document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
      document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    // ✅ Optional: dynamic guest name from URL
    const params = new URLSearchParams(window.location.search);
    const name = params.get("name");
    if (name) {
      document.getElementById("guestName").innerText = decodeURIComponent(name);
    }
  </script>

</body>
</html>
