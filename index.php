
<!DOCTYPE html>
<html>
<head>

    <title>MediCare Hospital</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        /* GENERAL */

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: white;
        }

        h2 {
            color: indigo;
            font-weight: bold;
        }

        .section-padding {
            padding: 70px 0;
        }


        /* NAVBAR */

        .navbar {
            background-color: white;
            padding: 15px;
            box-shadow: 0 2px 8px lavender;
        }

        .navbar-brand {
            color: indigo;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-link {
            color: black;
            margin-left: 15px;
        }

        .nav-link:hover {
            color: purple;
        }

        .login-btn {
            background-color: indigo;
            color: white;
            border-radius: 20px;
            padding: 10px 25px;
        }

        .login-btn:hover {
            background-color: purple;
            color: white;
        }


        /* HOME */

        .home {
            background-color: lavender;
            padding: 80px 0;
        }

        .home h1 {
            font-size: 50px;
            font-weight: bold;
            color: indigo;
        }

        .home h1 span {
            color: purple;
        }

        .home p {
            font-size: 17px;
            margin-top: 20px;
            margin-bottom: 25px;
        }

        .home-img {
            width: 100%;
            border-radius: 20px;
        }


        /* BUTTONS */

        .main-btn {
            background-color: indigo;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            border: none;
        }

        .main-btn:hover {
            background-color: purple;
            color: white;
        }

        .learn-btn {
            border: 2px solid indigo;
            color: indigo;
            border-radius: 25px;
            padding: 10px 25px;
        }


        /* ABOUT */

        .about {
            background-color: white;
        }

        .about p {
            max-width: 750px;
            margin: 20px auto;
            line-height: 1.8;
        }


        /* DEPARTMENTS */

        .departments {
            background-color: lavender;
        }

        .department-card {
            background-color: white;
            padding: 30px;
            margin-bottom: 20px;
            border-radius: 15px;
            text-align: center;
            transition: 0.3s;
        }

        .department-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 5px 15px thistle;
        }


        /* SERVICES */

        .services {
            background-color: white;
        }

        .service-card {
            background-color: lavender;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-8px);
        }


        /* LOGIN */

        .login-section {
            background-color: lavender;
        }

        .login-card {
            background-color: white;
            padding: 35px 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px thistle;
        }

        .login-card h3 {
            color: indigo;
            margin-bottom: 20px;
        }

        .login-card input {
            padding: 12px;
            border-radius: 8px;
        }


        /* CONTACT */

        .contact {
            background-color: white;
        }

        .contact p {
            margin: 15px;
        }


        /* FOOTER */

        footer {
            background-color: indigo;
            color: white;
            text-align: center;
            padding: 20px;
        }


        /* RESPONSIVE */

        @media (max-width: 768px) {

            .home h1 {
                font-size: 35px;
            }

            .home-img {
                margin-top: 30px;
            }

        }

    </style>

</head>

<body>


    <!-- NAVIGATION BAR -->

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <a class="navbar-brand" href="#home">
                💜 MediCare Hospital
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#departments">Departments</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>

                </ul>

                <a href="#login" class="btn login-btn ms-lg-3">
                    Login
                </a>

            </div>

        </div>

    </nav>


    <!-- HOME SECTION -->

    <section class="home" id="home">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h1>
                        Your Health,<br>
                        Our <span>Priority!</span>
                    </h1>

                    <p>
                        Welcome to MediCare Hospital.
                        We provide quality healthcare services
                        with experienced doctors and modern facilities.
                    </p>

                    <a href="#login" class="btn main-btn">
                        Book Appointment
                    </a>

                    <a href="#about" class="btn learn-btn">
                        Learn More
                    </a>

                </div>

                <div class="col-md-6">

                    <img
                        src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=900"
                        class="home-img"
                        alt="Hospital">

                </div>

            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->

    <section class="about section-padding" id="about">

        <div class="container text-center">

            <h2>About Our Hospital</h2>

            <p>
                MediCare Hospital is dedicated to providing
                excellent healthcare services to everyone.
                Our mission is to make healthcare accessible,
                comfortable and reliable.
            </p>

        </div>

    </section>


    <!-- DEPARTMENTS -->

    <section class="departments section-padding" id="departments">

        <div class="container">

            <h2 class="text-center">Our Departments</h2>

            <div class="row mt-4">

                <div class="col-md-4">

                    <div class="department-card">

                        <h3>❤️ Cardiology</h3>

                        <p>Heart care and cardiac treatments.</p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="department-card">

                        <h3>🧠 Neurology</h3>

                        <p>Brain and nervous system treatments.</p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="department-card">

                        <h3>🦴 Orthopedics</h3>

                        <p>Bone, joint and muscle care.</p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- SERVICES -->

    <section class="services section-padding" id="services">

        <div class="container text-center">

            <h2>Our Services</h2>

            <div class="row mt-4">

                <div class="col-md-3">

                    <div class="service-card">

                        <h3>🩺</h3>

                        <h5>General Checkup</h5>

                        <p>Regular health checkups.</p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="service-card">

                        <h3>💊</h3>

                        <h5>Pharmacy</h5>

                        <p>Medicine and prescriptions.</p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="service-card">

                        <h3>🚑</h3>

                        <h5>Emergency Care</h5>

                        <p>Emergency medical support.</p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="service-card">

                        <h3>🔬</h3>

                        <h5>Laboratory</h5>

                        <p>Medical testing facilities.</p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- LOGIN SECTION -->

    <section class="login-section section-padding" id="login">

        <div class="container text-center">

            <h2>Welcome to MediCare</h2>

            <p>Choose your login type to continue.</p>

            <div class="row justify-content-center mt-4">


                <!-- STAFF LOGIN -->

                <div class="col-md-4">

                    <div class="login-card">

                        <h3>👨‍⚕️ Staff Login</h3>

                        <p>Access staff dashboard and manage patients.</p>

                        <form action="login.php" method="POST">

                            <input type="hidden" name="role" value="staff">

                            <input type="email"
                                name="email"
                                class="form-control mb-3"
                                placeholder="Staff Email"
                                required>

                            <input type="password"
                                name="password"
                                class="form-control mb-3"
                                placeholder="Password"
                                required>

                            <button type="submit" class="btn main-btn">
                                Staff Login
                            </button>

                        </form>

                    </div>

                </div>


                <!-- PATIENT LOGIN -->

                <div class="col-md-4">

                    <div class="login-card">

                        <h3>🧑 Patient Login</h3>

                        <p>View appointments and medical information.</p>

                        <form action="login.php" method="POST">

                            <input type="hidden" name="role" value="patient">

                            <input type="email"
                                name="email"
                                class="form-control mb-3"
                                placeholder="Patient Email"
                                required>

                            <input type="password"
                                name="password"
                                class="form-control mb-3"
                                placeholder="Password"
                                required>

                            <button type="submit" class="btn main-btn">
                                Patient Login
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CONTACT -->

    <section class="contact section-padding" id="contact">

        <div class="container text-center">

            <h2>Contact Us</h2>

            <p>Email: medicare@gmail.com</p>

            <p>Phone: +91 98765 43210</p>

            <p>Address: Coimbatore, Tamil Nadu</p>

        </div>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>© 2026 MediCare Hospital. All Rights Reserved.</p>

    </footer>


    <!-- BOOTSTRAP JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
