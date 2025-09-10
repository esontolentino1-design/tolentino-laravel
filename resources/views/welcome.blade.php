<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Eson Condominium</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="../../../jerson/assets/img/logo.jpeg" rel="icon">
  <link href="../../../jerson/assets/img/logo.jpeg" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../../jerson/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../../jerson/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../../jerson/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../../jerson/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../../jerson/assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Scout
  * Template URL: https://bootstrapmade.com/scout-bootstrap-multipurpose-template/
  * Updated: May 05 2025 with Bootstrap v5.3.5
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">ESON</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Dashboard</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Condominium</a></li>
          <li><a href="#team">Team</a></li>
          </li>
          <li><a href="#contact">Contact</a></li>
          <a href="#"onclick='event.preventDefault(); document.getElementById("logout-form").submit();'>Logout</a>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
      <form action="{{ route('logout') }}" method='POST' id="logout-form">
                @csrf
                </form>

      

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <div class="container" data-aos="fade-up">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content" data-aos="fade-up" data-aos-delay="100">
              <div class="hero-tag">
                <i class="bi bi-rocket-takeoff"></i>
                <span>Eson Condominium</span>
              </div>
              <h1>Rent your <span class="highlight">Favorite Condominium</span> to Stay</h1>
              <p class="lead">Finding the right room shouldn’t be stressful that’s where we come in.
                 At Eson Condominium, we offer clean, comfortable, and affordable rooms tailored to fit your lifestyle, 
                 whether you're staying for a 
                month or making it your next home.</p>
              <ul class="hero-features">
                <li><i class="bi bi-check-circle"></i> Room rental, redefined.</li>
                <li><i class="bi bi-check-circle"></i> Clean, safe, and ready for you that’s our standard.</li>
                <li><i class="bi bi-check-circle"></i> Comfortable spaces. Affordable prices. Flexible terms.</li>
              </ul>
              <div class="hero-cta">
                <a href="#services" class="btn btn-primary">Explore Our Condominium Services</a>
                <a href="tel:+1 (555) 987-6543" class="btn btn-link"><i class="bi bi-telephone"></i> +1 (555) 987-6543</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-image-wrapper" data-aos="fade-up" data-aos-delay="300">
              <img src="../../../jerson/assets/img/about/about-square-13.webp" alt="" class="img-fluid hero-image">
              <div class="stat-card top-right">
                <div class="stat-value">18.9K</div>
                <div class="stat-label">Check in just 1year</div>
                <div class="stat-icon">
                  <i class="bi bi-graph-up-arrow"></i>
                </div>
              </div>
              <div class="stat-card bottom-left">
                <div class="stat-value">4.8(15.9K Rating)</div>
                <div class="stat-label">Star Rating in just 1year</div>
                <div class="stat-icon">
                  <i class="bi bi-graph-up"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center mb-5">
          <div class="col-lg-8 text-center" data-aos="fade-up" data-aos-delay="200">
            <h2 class="section-heading">Our Vision &amp; Mission</h2>
            <p class="lead">To provide safe, affordable, and comfortable Condominium rentals with 
              flexible terms and exceptional service, making housing accessible for students, 
              workers, and travelers alike. To become a trusted leader in room rentals, 
              creating connected communities and reimagining modern, hassle-free living across cities.</p>
          </div>
        </div>

        <div class="row g-4 mb-5">
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <div class="feature-box">
              <div class="icon-container">
                <i class="bi bi-lightbulb"></i>
              </div>
              <h4>Innovation</h4>
              <p>We simplify room rentals through digital booking, flexible lease options, 
                and smart living spaces designed for modern lifestyles.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-box">
              <div class="icon-container">
                <i class="bi bi-graph-up-arrow"></i>
              </div>
              <h4>Growth</h4>
              <p>We continuously improve our services and expand our reach to provide 
                better housing solutions for more people in more places.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-box">
              <div class="icon-container">
                <i class="bi bi-shield-check"></i>
              </div>
              <h4>Integrity</h4>
              <p>We build trust through honest communication, transparent pricing, and consistently reliable service.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="icon-container">
                <i class="bi bi-people-fill"></i>
              </div>
              <h4>Collaboration</h4>
              <p>We work closely with tenants, partners, and communities to create welcoming, supportive living environments for everyone.</p>
            </div>
          </div>
        </div>

        <div class="row align-items-center about-showcase">
          <div class="col-lg-6 order-lg-2" data-aos="fade-left" data-aos-delay="300">
            <div class="about-image-grid">
              <img src="../../../jerson/assets/img/about/about-15.webp" class="img-grid-main" alt="Our company vision">
              <img src="../../../jerson/assets/img/about/about-17.webp" class="img-grid-secondary" alt="Our team">
              <img src="../../../jerson/assets/img/about/about-square-5.jpeg" class="img-grid-tertiary" alt="Our workspace">
              <div class="experience-badge" data-aos="zoom-in" data-aos-delay="500">
                <span class="years">15+</span>
                <span class="text">Years of Excellence</span>
              </div>
            </div>
          </div>
          <div class="col-lg-6 order-lg-1" data-aos="fade-right" data-aos-delay="200">
            <div class="about-content-box">
              <h3>Transforming Condominium Since 2005</h3>
              <p class="mb-4">We’ve helped organizations adapt, grow, and thrive in an ever-changing market.
                 Our innovative solutions are tailored to meet each client’s unique needs.
                 With over a decade of experience, we continue to deliver results that make a lasting impact.</p>

              <div class="progress-item">
                <div class="d-flex justify-content-between">
                  <span class="progress-title">Strategic Planning</span>
                  <span class="progress-percent">94%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" role="progressbar" style="width: 94%" aria-valuenow="94" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="progress-item">
                <div class="d-flex justify-content-between">
                  <span class="progress-title">Business Development</span>
                  <span class="progress-percent">87%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" role="progressbar" style="width: 87%" aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <div class="progress-item">
                <div class="d-flex justify-content-between">
                  <span class="progress-title">Market Research</span>
                  <span class="progress-percent">92%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" role="progressbar" style="width: 92%" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>

              <a href="about.html" class="btn btn-discover mt-4">Learn More About Us</a>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-6 col-md-12">
            <div class="stats-overview text-center text-lg-start" data-aos="fade-right" data-aos-delay="200">
              <h3>Our growth in numbers</h3>
              <p>Our condominium project has seen steady growth through higher occupancy rates and rising property values.
                 By enhancing amenities and focusing on quality and sustainability, 
                we’ve strengthened our position as a preferred choice in the market.</p>
            </div>
          </div>

          <div class="col-lg-6 col-md-12">
            <div class="stats-grid" data-aos="zoom-in" data-aos-delay="300">
              <div class="stats-card">
                <div class="stats-icon">
                  <i class="bi bi-people-fill"></i>
                </div>
                <div class="stats-content">
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span><span class="plus">+</span>
                  </div>
                  <p>Happy Clients</p>
                </div>
              </div>

              <div class="stats-card">
                <div class="stats-icon">
                  <i class="bi bi-folder2-open"></i>
                </div>
                <div class="stats-content">
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span><span class="plus">+</span>
                  </div>
                  <p>Completed Projects</p>
                </div>
              </div>

              <div class="stats-card">
                <div class="stats-icon">
                  <i class="bi bi-headset"></i>
                </div>
                <div class="stats-content">
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="1453" data-purecounter-duration="1" class="purecounter"></span><span class="plus">+</span>
                  </div>
                  <p>Support Hours</p>
                </div>
              </div>

              <div class="stats-card">
                <div class="stats-icon">
                  <i class="bi bi-person-workspace"></i>
                </div>
                <div class="stats-content">
                  <div class="stats-number">
                    <span data-purecounter-start="0" data-purecounter-end="32" data-purecounter-duration="1" class="purecounter"></span><span class="plus">+</span>
                  </div>
                  <p>Expert Team Members</p>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Stats Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Condominium</h2>
        <p>Where comfort meets convenience — Welcome to your new condo life.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="services-row">
          <div class="row">
            <div class="col-lg-4">
              <div class="services-headline" data-aos="fade-up">
                <p class="services-subtitle">Eson Condominium</p>
                <h2 class="services-title">Stay to Our Quality Rooms</h2>
              </div>

              <div class="services-description" data-aos="fade-up" data-aos-delay="100">
                <p>Welcome to our condominium community — we're delighted to have you here! 
                  If you need anything or have any questions, please don't hesitate to reach out.</p>
              </div>

              <div class="services-image-container" data-aos="fade-up" data-aos-delay="200">
                <div class="services-image">
                  <img src="../../../jerson/assets/img/services/services-12.webp" alt="Services" class="img-fluid">
                </div>
              </div>
            </div>

            <div class="col-lg-8">
              <div class="services-grid">
                <div class="row gy-4">
                  <!-- Service Item 1 -->
                  <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                      <div class="service-content text-center">
                        <div class="service-info">
                          <h3><a href="#">ROOM 01 - 2 Beds</a></h3>
                          <p>25$ for 1month______45$ for 2months

                          </p>
                          <div class="service-action">
                            <a href="service-details.html" class="read-more-btn">Check In <i class="bi bi-arrow-right"></i></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Service Item 2 -->
                  <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                      <div class="service-content text-center">
                        
                        <div class="service-info">
                          <h3><a href="#">ROOM 02 - 3 Beds</a></h3>
                          <p>30$ for 1month______55$ for 2months</p>
                          <div class="service-action">
                            <a href="service-details.html" class="read-more-btn">Check In <i class="bi bi-arrow-right"></i></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Service Item 3 -->
                  <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                      <div class="service-content text-center">
                        
                        <div class="service-info">
                          <h3><a href="#">ROOM 03 - MasterbedRoom</a></h3>
                          <p>27$ for 1month______52$ for 2months</p>
                          <div class="service-action">
                            <a href="service-details.html" class="read-more-btn">Check In <i class="bi bi-arrow-right"></i></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Service Item 4 -->
                  <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-card">
                      <div class="service-content text-center">
                        
                        <div class="service-info">
                          <h3><a href="#">ROOM 04 - 2 MasterbedRoom</a></h3>
                          <p>52$ for 1month______99$ for 2months</p>
                          <div class="service-action">
                            <a href="service-details.html" class="read-more-btn">Check In <i class="bi bi-arrow-right"></i></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Clients Section -->
    <section id="clients" class="clients section">

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="clients-slider">
          <div class="clients-track track-1" data-aos="fade-right" data-aos-delay="200">
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a1.jpeg" class="img-fluid" alt="Client 1">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a2.jpeg" class="img-fluid" alt="Client 2">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a3.jpeg" class="img-fluid" alt="Client 3">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a4.jpeg" class="img-fluid" alt="Client 4">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a5.jpeg" class="img-fluid" alt="Client 5">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a6.jpeg" class="img-fluid" alt="Client 6">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a7.jpeg" class="img-fluid" alt="Client 7">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a8.jpeg" class="img-fluid" alt="Client 8">
            </div>

            <!-- Duplicate for seamless looping -->
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a1.jpeg" class="img-fluid" alt="Client 1">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a2.jpeg" class="img-fluid" alt="Client 2">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a3.jpeg" class="img-fluid" alt="Client 3">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a4.jpeg" class="img-fluid" alt="Client 4">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a5.jpeg" class="img-fluid" alt="Client 5">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a6.jpeg" class="img-fluid" alt="Client 6">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a7.jpeg" class="img-fluid" alt="Client 7">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a8.jpeg" class="img-fluid" alt="Client 8">
            </div>
          </div>
        </div>

        <div class="clients-slider">
          <div class="clients-track track-2" data-aos="fade-left" data-aos-delay="300">
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a8.jpeg" class="img-fluid" alt="Client 8">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a7.jpeg" class="img-fluid" alt="Client 7">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a6.jpeg" class="img-fluid" alt="Client 6">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a5.jpeg" class="img-fluid" alt="Client 5">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a4.jpeg" class="img-fluid" alt="Client 4">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a3.jpeg" class="img-fluid" alt="Client 3">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a2.jpeg" class="img-fluid" alt="Client 2">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a1.jpeg" class="img-fluid" alt="Client 1">
            </div>

            <!-- Duplicate for seamless looping -->
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a8.jpeg" class="img-fluid" alt="Client 8">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a7.jpeg" class="img-fluid" alt="Client 7">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a6.jpeg" class="img-fluid" alt="Client 6">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a5.jpeg" class="img-fluid" alt="Client 5">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a4.jpeg" class="img-fluid" alt="Client 4">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a3.jpeg" class="img-fluid" alt="Client 3">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a2.jpeg" class="img-fluid" alt="Client 2">
            </div>
            <div class="clients-slide">
              <img src="../../../jerson/assets/img/clients/a1.jpeg" class="img-fluid" alt="Client 1">
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Clients Section -->

    <!-- Team Section -->
    <section id="team" class="team section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Team</h2>
        <p>Eson Condominium Team </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-4 team-intro" data-aos="fade-right" data-aos-delay="200">
            <div class="team-intro-content">
              <h2>Meet Eson Condominium Team</h2>
              <p></p>
              <div class="team-navigation">
                <button class="team-nav-prev"><i class="bi bi-arrow-left"></i></button>
                <button class="team-nav-next"><i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>

          <div class="col-lg-8 team-carousel-wrap">
            <div class="team-carousel swiper init-swiper">
              <script type="application/json" class="swiper-config">
                {
                  "loop": true,
                  "speed": 800,
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": 1,
                  "spaceBetween": 20,
                  "navigation": {
                    "nextEl": ".team-nav-next",
                    "prevEl": ".team-nav-prev"
                  },
                  "breakpoints": {
                    "576": {
                      "slidesPerView": 2,
                      "spaceBetween": 20
                    },
                    "992": {
                      "slidesPerView": 2,
                      "spaceBetween": 30
                    }
                  }
                }
              </script>
              <div class="swiper-wrapper">

                <div class="swiper-slide">
                  <div class="member-card">
                    <div class="member-image">
                      <img src="../../../jerson/assets/img/person/eson.jpg" class="img-fluid" alt="" loading="lazy">
                    </div>
                    <div class="member-info">
                      <h3>Tolentino, Jerson C.</h3>
                      <span>Chief Executive Officers</span>
                      <div class="member-social">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                      </div>
                      <div class="member-bio">
                        <p>Brgy. Lutac Ciyt of Naga, Cebu | 0916123576 | DoB 07-11-2005 | Bachelor of Science in Information Technology </p>
                      </div>
                    </div>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="member-card">
                    <div class="member-image">
                      <img src="../../../jerson/assets/img/person/a5.jpeg" class="img-fluid" alt="" loading="lazy">
                    </div>
                    <div class="member-info">
                      <h3>Parame, Gayle F.</h3>
                      <span>Team Leader of Kupals Team</span>
                      <div class="member-social">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                      </div>
                      <div class="member-bio">
                        <p></p>
                      </div>
                    </div>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="member-card">
                    <div class="member-image">
                      <img src="../../../jerson/assets/img/person/a3.jpeg" class="img-fluid" alt="" loading="lazy">
                    </div>
                    <div class="member-info">
                      <h3>Axle Lapiz</h3>
                      <span>Marketing Specialist</span>
                      <div class="member-social">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                      </div>
                      <div class="member-bio">
                        <p></p>
                      </div>
                    </div>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="member-card">
                    <div class="member-image">
                      <img src="../../../jerson/assets/img/person/a6.jpeg" class="img-fluid" alt="" loading="lazy">
                    </div>
                    <div class="member-info">
                      <h3>Diodana Sedemo</h3>
                      <span>Lead Developer</span>
                      <div class="member-social">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                      </div>
                      <div class="member-bio">
                        <p></p>
                      </div>
                    </div>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="member-card">
                    <div class="member-image">
                      <img src="../../../jerson/assets/img/person/a4.jpeg" class="img-fluid" alt="" loading="lazy">
                    </div>
                    <div class="member-info">
                      <h3>Mary Jane Alfeche</h3>
                      <span>UI/UX Designer</span>
                      <div class="member-social">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                      </div>
                      <div class="member-bio">
                        <p></p>
                      </div>
                    </div>
                  </div>
                </div><!-- End slide item -->

              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- /Team Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p></p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-main-wrapper">
          <div class="map-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>

          <div class="contact-content">
            <div class="contact-cards-container" data-aos="fade-up" data-aos-delay="300">
              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="contact-text">
                  <h4>Location</h4>
                  <p>Lutac City of Naga, Cebu</p>
                </div>
              </div>

              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="contact-text">
                  <h4>Email</h4>
                  <p>esontolentino1@gmail.com</p>
                </div>
              </div>

              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-telephone"></i>
                </div>
                <div class="contact-text">
                  <h4>Call</h4>
                  <p>+1 (212) 555-7890</p>
                </div>
              </div>

              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-clock"></i>
                </div>
                <div class="contact-text">
                  <h4>Open Hours</h4>
                  <p>Monday-Friday: 9AM - 6PM</p>
                </div>
              </div>
            </div>

            <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
              <h3>Get in Touch</h3>
              <p></p>

              <form action="forms/contact.php" method="post" class="php-email-form">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required="">
                  </div>
                  <div class="col-md-6 form-group mt-3 mt-md-0">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
                  </div>
                </div>
                <div class="form-group mt-3">
                  <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required="">
                </div>
                <div class="form-group mt-3">
                  <textarea class="form-control" name="message" rows="5" placeholder="Message" required=""></textarea>
                </div>

                <div class="my-3">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>
                </div>

                <div class="form-submit">
                  <button type="submit">Send Message</button>
                  <div class="social-links">
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Eson</span>
          </a>
          <div class="footer-contact pt-3">
            <p></p>
            <p>Lutac City of Naga, Cebu</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
            <p><strong>Email:</strong> <span>esontolentino1@gmail.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>3B_KUPAL</h4>
          <ul>
            <li><a href="#">JERSON TOLENTINO</a></li>
            <li><a href="#">GAYLE PARAME</a></li>
            <li><a href="#">Mark Reaven Aliganga </a></li>
            <li><a href="#">Axle Lapiz</a></li>
            <li><a href="#">JN Sismar</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>3B_Birthdate</h4>
          <ul>
            <li><a href="#">07/11/2005</a></li>
            <li><a href="#">04/21/1995</a></li>
            <li><a href="#">09/19/1998</a></li>
            <li><a href="#">12/25/1990</a></li>
            <li><a href="#">11/01/1989</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>3B_GMAIL/NUMBER </h4>
          <ul>
            <li><a href="#">JERSONTOLENTINO@gmail.com_09086123</a></li>
            <li><a href="#">GAYLEPARAME@gmail.com_093240123</a></li>
            <li><a href="#">MarkReavenAliganga@gmail.com_091648123</a></li>
            <li><a href="#">AxleLapiz@gmail.com_0982648123</a></li>
            <li><a href="#">JNSismar@gmail.com_091238241</a></li>
          </ul>
        </div>

      </div>
    </div>

    
      
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="../../../jerson/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../../jerson/assets/vendor/php-email-form/validate.js"></script>
  <script src="../../../jerson/assets/vendor/aos/aos.js"></script>
  <script src="../../../jerson/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="../../../jerson/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../../../jerson/assets/js/main.js"></script>

</body>

</html>