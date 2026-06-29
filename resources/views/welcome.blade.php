<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PRIMARY SEO -->
<title>City General Hospital | 24/7 Emergency, ICU, Lab & Diagnostic Services</title>

<meta name="description" content="City General Hospital provides 24/7 emergency care, ICU, NICU, X-ray, ultrasound, diagnostic lab, physiotherapy, and specialist doctors. Affordable and quality healthcare for all.">

<meta name="keywords" content="City General Hospital, Hospital in Shah Latif Town, Emergency hospital Karachi, ICU services, NICU hospital, X-ray lab, ultrasound services, diagnostic lab, physiotherapy clinic, doctors in Karachi, affordable healthcare, 24/7 hospital services">

<meta name="author" content="City General Hospital">

<meta name="robots" content="index, follow">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta property="og:title" content="City General Hospital | Quality Healthcare Services">
<meta property="og:description" content="24/7 Emergency, ICU, NICU, Lab, X-Ray, Ultrasound, and specialist doctors available at City General Hospital.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://your-domain.com">
<meta property="og:image" content="{{ asset('assets/hero.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="City General Hospital">
<meta name="twitter:description" content="24/7 Emergency, ICU, Lab, X-Ray, and specialist healthcare services.">
<meta name="twitter:image" content="{{ asset('assets/hero.jpg') }}">
<meta name="geo.region" content="PK-SD">
<meta name="geo.placename" content="Shah Latif Town, Karachi">
<meta name="geo.position" content="24.8607;67.0011">
<meta name="ICBM" content="24.8607, 67.0011">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        html,
        body {
            scroll-behavior: smooth;
            background: #0b0b0b;
            color: #fff;
            overflow-x: hidden;
        }

        /* Scroll Snap */
        body {
            scroll-snap-type: y mandatory;
        }

        section {
            scroll-snap-align: start;
            align-items: center;
            justify-content: center;
            padding: 80px 10%;
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            z-index: 999;

            background: rgba(15, 15, 15, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
        }

        .logo {
            font-weight: 800;
            font-size: 18px;
            color: #ff2d2d;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.8;
            transition: 0.3s;
        }

        .nav-links a:hover {
            opacity: 1;
            color: #ff2d2d;
        }

        .call-btn {
            background: #ff2d2d;
            color: #fff;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: 0.3s;
        }

        .call-btn:hover {
            background: #e60000;
        }

        /* HERO */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.9)),
            url('{{ asset('assets/hero.jpg') }}') center/cover;
            text-align: center;
            flex-direction: column;
            display: flex;
            min-height: 80vh;
            
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.8;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary {
            background: #ff2d2d;
            color: #fff;
        }

        .btn-primary:hover {
            background: #e60000;
        }

        .btn-outline {
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
        }

        .btn-outline:hover {
            border-color: #ff2d2d;
            color: #ff2d2d;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">
            <img src="{{asset('assets/logo.png')}}" alt="" width="110"
                style="vertical-align: middle; margin-right: 8px;">
        </div>

        <div class="nav-links">
            <a href="#hero">Home</a>
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </div>

        <a href="tel:+02135135415" class="call-btn">
            <i class="fas fa-phone"></i> Call Now
        </a>
    </div>

    <!-- HERO SECTION -->
    <section class="hero" id="hero">
        <div data-aos="fade-up">
            <h1 style="
            font-size: 50px;
            font-weight: 900;
            color: #ffffff;
            text-transform: uppercase;
            text-shadow: 0 0 20px rgba(255,45,45,0.4);
            letter-spacing: 2px;
        ">
                City General Hospital
            </h1>
            <p>Pharmacy • Clinical Laboratory • UltraSound • ECG • Diagnostic Lab</p>

            <div class="hero-buttons">
                <a href="tel:+02135135415" class="btn btn-primary">
                    Call Now
                </a>
                <a href="#about" class="btn btn-outline">
                    Explore Services
                </a>
            </div>
        </div>
    </section>
    <!-- ABOUT SECTION -->
    <section id="about" style="background:#0f0f0f;">
        <div style="display:flex; gap:60px; align-items:center; flex-wrap:wrap;">

            <!-- IMAGE -->
            <div style="flex:1; min-width:300px;" data-aos="fade-right">
                <img src="{{asset('assets/about.png')}}" alt="About City Hospital"
                    style="width:100%; border-radius:16px; border:1px solid rgba(255,255,255,0.1);">
            </div>

            <!-- CONTENT -->
            <div style="flex:1; min-width:300px;" data-aos="fade-left">

                <div style="width:60px; height:4px; background:#ff2d2d; margin-bottom:15px;"></div>

                <h2 style="font-size:34px; margin-bottom:15px;">
                    About Our Hospital
                </h2>

                <p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
                    City Hospital is a prominent healthcare hospital that provides quality healthcare
                    amenities at an affordable cost and welfare support to everyone, including the
                    under privileged. By offering a wide range of medical services and facilities,
                    we aim to improve the health and well-being of the communities we serve.
                    We strive to positively impact society by engaging in various social initiatives
                    and programs that benefit the needy. City Hospital believes everyone deserves
                    quality healthcare, regardless of background or income. We are committed to
                    delivering excellence in healthcare with compassion and care.

                </p>
                <h2 style="font-size:34px; margin-bottom:15px;">
                    LOCATION OF CITY HOSPITAL
                </h2>
                <p style="opacity:0.8; line-height:1.7;">
                    Location of CITY Hospital, CITY Hospital is located on main National Highway
                    in densely populated area of Shah Latif Town.The hospital is easily accessible
                    from all Bin Qasim Town, Shah Latif Town, Cattle Colony, & Bin Qasim
                    Industrial Area.
                </p>
                <h2 style="font-size:34px; margin-bottom:15px;">
                    CERTIFICATIONS OF CITY HOSPITAL
                </h2>
                <p style="opacity:0.8; line-height:1.7;">
                    Certifications are important for healthcare facilities as they help maintain
                    quality and safety standards. Achieving accreditation requires holding staff
                    to high standards for patient care. Studies have shown that accreditation
                    improves healthcare facilities' overall quality of care.
                </p>
                <div style="margin-top:25px;">
                    <a href="#services" class="btn btn-primary">View Services</a>
                </div>

            </div>
        </div>
    </section>
    <!-- Services SECTION -->
    <section id="services" style="background:#0f0f0f;">
        <div style="display:flex; gap:60px; align-items:center; flex-wrap:wrap;">

            <!-- CONTENT -->
            <div style="flex:1; min-width:300px;" data-aos="fade-left">

                <div style="width:60px; height:4px; background:#ff2d2d; margin-bottom:15px;"></div>

                <h2 style="font-size:34px; margin-bottom:15px;">
                    SERVICES OF CITY HOSPITAL
                </h2>

                <p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
                    At City Hospital, we offer complete
in-patient and out-patient care through automated and advanced equipment
and techniques, with the help of our highly-skilled and qualified team who
share the same mission and values. </p>
<p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
Our state-of-the-art equipment and technology enable us to provide accurate
diagnoses and effective treatments. We have more than 30 beds and
provide quality healthcare amenities to all. </p>
<p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
We strongly believe that everyone has a right to good health and well-being
and aim to make healthcare affordable and accessible to underprivileged
people who often face barriers to quality healthcare. City Hospital has a
welfare support system that helps people in need with financial assistance
and other services.

                </p>

            </div>
            <!-- IMAGE -->
            <div style="flex:1; min-width:300px;" data-aos="fade-right">
                <img src="{{asset('assets/services.png')}}" alt="Services at City Hospital"
                    style="width:100%; border-radius:16px; border:1px solid rgba(255,255,255,0.1);">
            </div>
        </div>
    
    </section>
    <style>
        /* =========================
   FOUNDER SECTION
========================= */

.founder-section{
    padding:100px 0;
}

.founder-card{
    border-radius:30px;
    overflow:hidden;
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    box-shadow:0 15px 50px rgba(0,0,0,.08);
}

.founder-gallery{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:15px;
    padding:25px;
}

.founder-gallery img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:20px;
    transition:.4s;
}

.founder-gallery img:hover{
    transform:scale(1.03);
}

.main-image{
    height:500px;
}

.side-image{
    height:500px;
}

.founder-content{
    padding:60px;
}

.founder-badge{
    display:inline-block;
    background:#0d6efd15;
    color:#0d6efd;
    padding:10px 18px;
    border-radius:50px;
    font-size:14px;
    font-weight:600;
    margin-bottom:20px;
}

.founder-content h2{
    font-size:42px;
    font-weight:800;
    color:white;
    margin-bottom:20px;
    line-height:1.2;
}

.founder-line{
    width:80px;
    height:4px;
    background:#0d6efd;
    border-radius:10px;
    margin-bottom:25px;
}

.founder-content p{
    font-size:17px;
    line-height:1.9;
    color:white;
    margin-bottom:25px;
}

.founder-content blockquote{
    margin:0;
    padding:20px 25px;
    border-left:4px solid #0d6efd;
    background:#f7faff;
    border-radius:12px;
    font-size:18px;
    font-style:italic;
    color:#333;
}

@media(max-width:991px){

    .founder-card{
        grid-template-columns:1fr;
    }

    .founder-gallery{
        grid-template-columns:1fr;
    }

    .main-image,
    .side-image{
        height:350px;
    }

    .founder-content{
        padding:35px;
    }

    .founder-content h2{
        font-size:32px;
    }
}
    </style>
    <section id="founder" class="founder-section">
    <div class="container">

        <div class="founder-card">

            <!-- Images -->
            <div class="founder-gallery">

                <div class="main-image">
                    <img src="{{ asset('assets/founder-1.jpeg') }}"
                         alt="Shaheed Dr Rasool Bux Abro">
                </div>

                <div class="side-image">
                    <img src="{{ asset('assets/founder-2.jpeg') }}"
                         alt="Shaheed Dr Rasool Bux Abro">
                </div>

            </div>

            <!-- Content -->
            <div class="founder-content">

                <div class="founder-badge">
                    Founder • City General Hospital
                </div>

                <h2>
                    Shaheed Dr. Rasool Bux Abro
                </h2>

                <div class="founder-line"></div>

                <p>
                    Shaheed Dr. Rasool Bux Abro was the visionary founder of
                    City General Hospital. Through his dedication, compassion,
                    and commitment to quality healthcare, he laid the foundation
                    for a medical institution focused on serving humanity with
                    excellence, integrity, and care.
                </p>

                <blockquote>
                    "A legacy of service, compassion, and commitment to better healthcare."
                </blockquote>

            </div>

        </div>

    </div>
</section>
    <!-- DOCTORS SECTION -->
<section id="doctors" style="background:#111; flex-direction:column; text-align:center;">

    <div data-aos="fade-up" style="margin-bottom:60px;">
        <div style="width:60px;height:4px;background:#ff2d2d;margin:0 auto 15px;"></div>

        <h2 style="font-size:38px;margin-bottom:10px;">
            Our Medical Specialists
        </h2>

        <p style="opacity:.8;max-width:700px;margin:0 auto;">
            Our experienced consultants, surgeons, physicians and physiotherapists
            are dedicated to delivering exceptional healthcare services with
            compassion, expertise and professionalism.
        </p>
    </div>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
        gap:25px;
        width:100%;
        max-width:1400px;
    ">

        <!-- GYNAECOLOGY -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>Gynecology Department</h3>

            <ul>
                <li>
                    <strong>Dr. Eum Shareef</strong><br>
                    MBBS, FCPS
                </li>

                <li>
                    <strong>Dr. Farah Tabbsum</strong><br>
                    MBBS, FCPS
                </li>

                <li>
                    <strong>Dr. Nadia Naz</strong><br>
                    MBBS, MCPS
                </li>
            </ul>
        </div>

        <!-- GENERAL SURGERY -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>General Surgery</h3>

            <ul>
                <li>
                    <strong>Prof. Ameer Ali Khaskheli</strong><br>
                    MBBS, FCPS
                </li>

                <li>
                    <strong>Dr. Suneel Kumar</strong><br>
                    MBBS, FCPS
                </li>
            </ul>
        </div>

        <!-- ORTHOPEDIC SURGERY -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>Orthopedic Surgery</h3>

            <ul>
                <li>
                    <strong>Dr. Irfan Ahmed</strong><br>
                    MBBS, FCPS
                </li>

                <li>
                    <strong>Dr. Zulfiqar Rajpar</strong><br>
                    MBBS, MS
                </li>
            </ul>
        </div>

        <!-- PEDIATRICS & RADIOLOGY -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>Pediatrics & Diagnostics</h3>

            <ul>
                <li>
                    <strong>Dr. Sudham Mandhan</strong><br>
                    MBBS, FCPS — Paediatrician
                </li>

                <li>
                    <strong>Dr. Habibullah</strong><br>
                    MBBS, MCPS — Radiologist
                </li>

                <li>
                    <strong>Dr. Javeria Noor</strong><br>
                    MBBS, FCPS — Family Physician
                </li>
            </ul>
        </div>

        <!-- ENT & ANESTHESIA -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>ENT & Anesthesia</h3>

            <ul>
                <li>
                    <strong>Dr. Muhammad Siddique</strong><br>
                    MBBS, DLO — ENT Surgeon
                </li>

                <li>
                    <strong>Dr. Parbat Singh</strong><br>
                    MBBS, MCPS — Anesthetist
                </li>

                <li>
                    <strong>Dr. Munwar Khan</strong><br>
                    MBBS, MCPS — Anesthetist
                </li>
            </ul>
        </div>

        <!-- MEDICAL SPECIALISTS -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>Medical Specialists</h3>

            <ul>
                <li>
                    <strong>Dr. Awais Khan</strong><br>
                    MBBS, FCPS — Physician / Pulmonologist
                </li>

                <li>
                    <strong>Dr. Asif Ali Memon</strong><br>
                    MBBS, Dip. Diab, MPhil, PhD — Diabetologist
                </li>

                <li>
                    <strong>Dr. M. Shah Bukhari</strong><br>
                    MBBS, MCPS — Diabetologist
                </li>

                <li>
                    <strong>Dr. Ahmed Usman</strong><br>
                    MBBS, MCPS — Dermatologist
                </li>

                <li>
                    <strong>Dr. Faisal</strong><br>
                    MBBS, FCPS — Urologist
                </li>
            </ul>
        </div>

        <!-- PHYSIOTHERAPY -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>Physiotherapy Department</h3>

            <ul>
                <li>
                    <strong>Dr. Memona Zehra</strong><br>
                    DPT — Physiotherapist
                </li>

                <li>
                    <strong>Dr. Muqaddas Manzoor</strong><br>
                    DPT — Physiotherapist
                </li>

                <li>
                    <strong>Dr. Ali Hussain Shar</strong><br>
                    DPT — Physiotherapist
                </li>
            </ul>
        </div>

        <!-- RESIDENT MEDICAL OFFICERS -->
        <div class="doctor-card" data-aos="fade-up">
            <h3>Resident Medical Officers (RMOs)</h3>

            <ul>
                <li>
                    <strong>Dr. Sahiba Akbar</strong><br>
                    MBBS
                </li>

                <li>
                    <strong>Dr. Wajiha Pervaiz</strong><br>
                    MBBS
                </li>

                <li>
                    <strong>Dr. Shakeel Ahmed</strong><br>
                    MBBS
                </li>

                <li>
                    <strong>Dr. Sumiya Akbar</strong><br>
                    MBBS
                </li>
            </ul>
        </div>

    </div>

</section>

<style>
.doctor-card{
    background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.08);
    border-radius:18px;
    padding:30px;
    backdrop-filter:blur(12px);
    text-align:left;
    transition:.3s;
}

.doctor-card:hover{
    transform:translateY(-6px);
    border-color:#ff2d2d;
    box-shadow:0 15px 35px rgba(255,45,45,.15);
}

.doctor-card h3{
    color:#ff2d2d;
    margin-bottom:20px;
    font-size:22px;
    border-bottom:2px solid rgba(255,45,45,.3);
    padding-bottom:10px;
}

.doctor-card ul{
    list-style:none;
    padding:0;
    margin:0;
}

.doctor-card li{
    padding:14px 0;
    border-bottom:1px solid rgba(255,255,255,.08);
    color:#ddd;
    line-height:1.7;
}

.doctor-card li:last-child{
    border-bottom:none;
}

.doctor-card strong{
    color:#fff;
    font-size:16px;
}
</style>
    <!-- EMERGENCY SECTION -->
    <section id="24/7" style="background:linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.9)),
         url('https://images.unsplash.com/photo-1581056771107-24ca5f033842') center/cover;">

        <div style="text-align:center;" data-aos="zoom-in">

            <div
                style="display:inline-block; padding:6px 14px; background:#ff2d2d; border-radius:6px; font-size:12px; margin-bottom:15px;">
                24/7 AVAILABLE
            </div>

            <h2 style="font-size:42px; margin-bottom:10px;">
                Emergency Care Unit
            </h2>

            <p style="opacity:0.85; max-width:600px; margin:0 auto 30px;">
                Immediate response emergency department equipped with life-saving equipment,
                trained staff, and rapid diagnosis system.
            </p>

            <!-- STATS -->
            <div style="display:flex; gap:40px; justify-content:center; flex-wrap:wrap; margin-bottom:30px;">

                <div>
                    <h3 style="font-size:28px; color:#ff2d2d;">30+</h3>
                    <p style="opacity:0.7;">Beds</p>
                </div>

                <div>
                    <h3 style="font-size:28px; color:#ff2d2d;">24/7</h3>
                    <p style="opacity:0.7;">Emergency Service</p>
                </div>

                <div>
                    <h3 style="font-size:28px; color:#ff2d2d;">5+</h3>
                    <p style="opacity:0.7;">Years Experience</p>
                </div>

            </div>

            <a href="tel:+923001234567" class="btn btn-primary">
                Call Emergency
            </a>

        </div>
    </section>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>
    <!-- X-RAY SECTION -->
    <section id="xray" style="background:#0b0b0b;">

        <div style="display:flex; gap:60px; align-items:center; flex-wrap:wrap;">

            <!-- IMAGE LEFT -->
            <div style="flex:1; min-width:300px;" data-aos="fade-right">
                <img src="{{asset('assets/x-ray.png')}}" alt="X-Ray Services at City Hospital"
                    style="width:100%; border-radius:16px; border:1px solid rgba(255,255,255,0.08);">
            </div>

            <!-- CONTENT RIGHT -->
            <div style="flex:1; min-width:300px;" data-aos="fade-left">

                <div style="width:60px; height:4px; background:#ff2d2d; margin-bottom:15px;"></div>

                <h2 style="font-size:36px; margin-bottom:15px;">
                    X-Ray & Radiology & ULTRASOUND Services
                </h2>

                <p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
                    Providing a comprehensive diagnostic facility under one roof. Our X-ray &
Ultrasound services are an attempt to deliver top quality X-ray & Ultrasound
services to our patients, with the same level of convenience and reliability.</p>
<p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
City Hospital has been providing quality X-ray & Ultrasound services for
the past 5 years. Over the years our portfolio of X-ray & Ultrasound services
has increased extensively, and we have also worked to reduce turnaround
times of all the diagnostic services offered at our facilities. Our competent
quality management teams ensure the accuracy of tests and the provision
of the best services to our patients
                </p>

                <!-- FEATURES -->
                <ul style="list-style:none; padding:0; opacity:0.85; line-height:2;">
                    <li>✔ Digital X-Ray Systems</li>
                    <li>✔ Fast Reporting</li>
                    <li>✔ Expert Radiologists</li>
                </ul>

                <div style="margin-top:25px;">
                    <a href="#contact" class="btn btn-primary">Book Scan</a>
                </div>

            </div>
        </div>
    </section>
    <!-- LABORATORY SECTION -->
    <section id="lab" style="background:#111111;">

        <div style="display:flex; gap:60px; align-items:center; flex-wrap:wrap;">

            <!-- CONTENT LEFT -->
            <div style="flex:1; min-width:300px;" data-aos="fade-right">

                <div style="width:60px; height:4px; background:#ff2d2d; margin-bottom:15px;"></div>

                <h2 style="font-size:36px; margin-bottom:15px;">
                    Diagnostic Laboratory
                </h2>

                <p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
                    Providing a comprehensive diagnostic facility under one roof. Our
Labortary services are an attempt to deliver top quality Labortary
services to our patients, with the same level of convenience and reliability.
                </p>
                <p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
                    City Hospital has been providing quality Labourtary services for the past
5 years. Over the years our portfolio of Labortary services has increased
extensively, and we have also worked to reduce turnaround times of all the
diagnostic services offered at our facilities. Our competent quality
management teams ensure the accuracy of tests and the provision of the
best services to our patients.
                </p>
                <p style="opacity:0.8; line-height:1.7; margin-bottom:20px;">
                    Our Lab provides consistent results which are driven through automation
and aligned technology and instrumentation platforms.
Standardized processes and procedures.
                </p>
            </div>

            <!-- IMAGE RIGHT -->
            <div style="flex:1; min-width:300px;" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67"
                    style="width:100%; border-radius:16px; border:1px solid rgba(255,255,255,0.08);">
            </div>

        </div>
    </section>
    <!-- CRITICAL CARE SECTION -->
<section id="critical-care"
    style="background:#0b0b0b; color:#fff; padding:80px 20px; text-align:center;">

    <!-- HEADER -->
    <div data-aos="fade-up">
        <div style="width:60px; height:4px; background:#ff2d2d; margin:0 auto 15px;"></div>

        <h2 style="font-size:38px; margin-bottom:10px;">
            Critical Care Units
        </h2>

        <p style="opacity:0.75; max-width:700px; margin:0 auto 50px; line-height:1.6;">
            Advanced monitoring and life-support systems for critically ill patients
            with 24/7 specialist supervision and modern intensive care facilities.
        </p>
    </div>

    <!-- CARDS WRAPPER -->
    <div style="display:flex; gap:30px; flex-wrap:wrap; justify-content:center;">

        <!-- NICU CARD -->
        <div data-aos="zoom-in"
            style="flex:1; min-width:300px; max-width:550px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            padding:35px;
            backdrop-filter: blur(10px);
            text-align:left;
            transition:0.3s;">

            <h3 style="font-size:26px; color:#ff2d2d; margin-bottom:15px;">
                NICU (Neonatal Intensive Care Unit)
            </h3>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                The first 28 days of life – the neonatal period – is the most vulnerable time
                for a child’s survival. Globally, neonatal mortality remains a major concern,
                with significant risk in early life.
            </p>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Pakistan faces one of the highest infant mortality rates in the world,
                highlighting the critical importance of specialized neonatal care.
                NICU is designed for newborns weighing less than 1800 grams or those
                born before 34 weeks of gestation.
            </p>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                It provides intensive life support for critically ill newborns who require
                breathing assistance, surgical intervention, or continuous monitoring.
            </p>

            <ul style="opacity:0.85; line-height:1.8; padding-left:18px;">
                <li>Sustained life support systems</li>
                <li>Comprehensive care for all gestational ages</li>
                <li>Advanced incubators and monitoring systems</li>
                <li>Immediate access to pediatric subspecialists</li>
            </ul>
        </div>

        <!-- ICU CARD -->
        <div data-aos="zoom-in"
            style="flex:1; min-width:300px; max-width:550px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            padding:35px;
            backdrop-filter: blur(10px);
            text-align:left;
            transition:0.3s;">

            <h3 style="font-size:26px; color:#ff2d2d; margin-bottom:15px;">
                ICU (Intensive Care Unit)
            </h3>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Patients with life-threatening conditions requiring continuous monitoring
                and organ support are admitted to the Intensive Care Unit (ICU),
                where trained specialists provide round-the-clock care.
            </p>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Critical care consultants and dedicated staff deliver advanced diagnostic
                and therapeutic services using modern medical equipment and expertise.
            </p>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Our ICU ensures strong ventilator support, one-on-one nursing care,
                and a structured system of high-dependency and step-down beds
                supported by specialized departments.
            </p>

            <ul style="opacity:0.85; line-height:1.8; padding-left:18px;">
                <li>24/7 critical care monitoring</li>
                <li>Ventilator and organ support systems</li>
                <li>One-to-one nursing care</li>
                <li>Integrated specialized medical services</li>
            </ul>
        </div>

    </div>
</section>
    <!-- ADMISSION SECTION -->
    <section id="admission" style="background:#111111; text-align:center; flex-direction:column;">

        <div data-aos="fade-up">
            <div style="width:60px; height:4px; background:#ff2d2d; margin:0 auto 15px;"></div>

            <h2 style="font-size:38px; margin-bottom:10px;">
                Patient Admission
            </h2>

            <p style="opacity:0.8; max-width:600px; margin:0 auto 40px;">
                Patients with illnesses in need of monitoring are admitted in Hospital where
expertly trained staff provides vigilant care round the clock. Consultants
along with their staff provide advanced, diagnostic and
services using modern facilities and clinical expertise. We have Different
types of rooms avalible for Patient admission
            </p>
        </div>

        <!-- CARDS -->
        <div style="display:flex; gap:30px; flex-wrap:wrap; justify-content:center;">

            <div data-aos="fade-up" style="flex:1; min-width:250px; max-width:350px;
                    background:#0b0b0b;
                    border:1px solid rgba(255,255,255,0.08);
                    padding:25px;
                    border-radius:14px;">

                <h3 style="color:#ff2d2d;">Private Room</h3>
                <p style="opacity:0.8; margin-top:10px;">
                    Fully equipped private rooms with comfort and privacy.
                </p>
            </div>

            <div data-aos="fade-up" style="flex:1; min-width:250px; max-width:350px;
                    background:#0b0b0b;
                    border:1px solid rgba(255,255,255,0.08);
                    padding:25px;
                    border-radius:14px;">

                <h3 style="color:#ff2d2d;">Semi Private</h3>
                <p style="opacity:0.8; margin-top:10px;">
                    Balanced care with affordability and shared facilities.
                </p>
            </div>

            <div data-aos="fade-up" style="flex:1; min-width:250px; max-width:350px;
                    background:#0b0b0b;
                    border:1px solid rgba(255,255,255,0.08);
                    padding:25px;
                    border-radius:14px;">

                <h3 style="color:#ff2d2d;">General Ward</h3>
                <p style="opacity:0.8; margin-top:10px;">
                    Cost-effective treatment with full medical supervision.
                </p>
            </div>

        </div>
    </section>
    <!-- CORPORATE ALLIANCES -->
    <section id="corporate" style="background:#0b0b0b; text-align:center;">

        <div data-aos="fade-up">
            <div style="width:60px; height:4px; background:#ff2d2d; margin:0 auto 15px;"></div>

            <h2 style="font-size:38px; margin-bottom:10px;">
                Corporate Alliances
            </h2>

            <p style="opacity:0.8; max-width:600px; margin:0 auto 40px;">
                Trusted by leading organizations and healthcare partners.
            </p>
        </div>

        <!-- LOGO GRID -->
            <div style="display:flex; gap:30px; flex-wrap:wrap; justify-content:center;">

        <div data-aos="zoom-in"
            style="flex:1; min-width:300px; max-width:550px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            padding:35px;
            backdrop-filter: blur(10px);
            text-align:left;
            transition:0.3s;">

            <h3 style="font-size:26px; color:#ff2d2d; margin-bottom:15px;">
                Enhanced Services
            </h3>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Collaborating with corporations allows City Hospital to
access broader resources, expertise, and opportunities. This translates to
improved quality of care and efficiency for patients, potentially offering
innovative treatments, technology, or streamlined processes.
            </p>
        </div>
        
        <div data-aos="zoom-in"
            style="flex:1; min-width:300px; max-width:550px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            padding:35px;
            backdrop-filter: blur(10px);
            text-align:left;
            transition:0.3s;">

            <h3 style="font-size:26px; color:#ff2d2d; margin-bottom:15px;">
                Community Outreach
            </h3>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Engaging with corporate partners enables City Hospital
to conduct vital health awareness campaigns, screening programs,
and CSR activities. This benefits the community by promoting preventative
healthcare, early detection of health issues, and addressing broader
social needs.
            </p>
        </div>
        
        <div data-aos="zoom-in"
            style="flex:1; min-width:300px; max-width:550px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            padding:35px;
            backdrop-filter: blur(10px);
            text-align:left;
            transition:0.3s;">

            <h3 style="font-size:26px; color:#ff2d2d; margin-bottom:15px;">
                Shared Value and Social Impact:
            </h3>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                City Hospital's perspective on corporate
alliances as a means for creating shared value and social impact is
commendable. This goes beyond simple transactional partnerships and
focuses on mutually beneficial collaborations that drive positive change for
both the hospital and the community.
            </p>
        </div>
        
        <div data-aos="zoom-in"
            style="flex:1; min-width:300px; max-width:550px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            padding:35px;
            backdrop-filter: blur(10px);
            text-align:left;
            transition:0.3s;">

            <h3 style="font-size:26px; color:#ff2d2d; margin-bottom:15px;">
                Gratitude and Recognition:
            </h3>

            <p style="opacity:0.85; line-height:1.7; margin-bottom:15px;">
                Expressing gratitude to its corporate allies
demonstrates City Hospital's commitment to building strong relationships
and valuing their partnerships. This fosters trust and encourages continued
collaboration.
            </p>
        </div>
        
            </div>
        

    </section>
    <style>
        .announcement-carousel{
    overflow:hidden;
    position:relative;
}

.announcement-track{
    display:flex;
    gap:20px;
    animation:scrollAnnouncements 18s linear infinite;
    width:max-content;
}

.announcement-card{
    min-width:320px;
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:16px;
    padding:25px;
    color:#fff;
    backdrop-filter:blur(10px);
    transition:0.3s;
}

.announcement-card:hover{
    transform:translateY(-5px);
    border-color:#ff2d2d;
}

.announcement-card h3{
    color:#ff2d2d;
    margin:10px 0;
    font-size:20px;
}

.announcement-card p{
    opacity:0.8;
    line-height:1.6;
}

.badge{
    display:inline-block;
    background:#ff2d2d;
    color:#fff;
    font-size:12px;
    padding:4px 10px;
    border-radius:6px;
}

@keyframes scrollAnnouncements{
    0% { transform:translateX(0); }
    100% { transform:translateX(-50%); }
}
    </style>
    <!-- ANNOUNCEMENTS SECTION -->
<section id="announcements" style="background:#0b0b0b; padding:80px 10%;">

    <div style="text-align:center; margin-bottom:40px;">
        <div style="width:60px; height:4px; background:#ff2d2d; margin:0 auto 15px;"></div>

        <h2 style="font-size:38px; margin-bottom:10px;">
            Latest Announcements
        </h2>

        <p style="opacity:0.8; max-width:600px; margin:0 auto;">
            Stay updated with the latest news, alerts, and updates from City General Hospital.
        </p>
    </div>

    <!-- CAROUSEL WRAPPER -->
    <div class="announcement-carousel">

        <div class="announcement-track">

            <!-- ANNOUNCEMENT ITEM 1 -->
            <div class="announcement-card">
                <span class="badge">New</span>
                <h3>Free Medical Camp</h3>
                <p>
                    City General Hospital is organizing a free medical camp this Sunday for general checkups.
                </p>
                <small>Posted: June 2026</small>
            </div>

            <!-- ANNOUNCEMENT ITEM 2 -->
            <div class="announcement-card">
                <span class="badge">Update</span>
                <h3>24/7 Emergency Service</h3>
                <p>
                    Our emergency department is now fully operational with upgraded ICU facilities.
                </p>
                <small>Posted: June 2026</small>
            </div>

            <!-- ANNOUNCEMENT ITEM 3 -->
            <div class="announcement-card">
                <span class="badge">Notice</span>
                <h3>New Specialist Doctor Joined</h3>
                <p>
                    We welcome Dr. Ahmed Usman (Dermatologist) to our medical team.
                </p>
                <small>Posted: June 2026</small>
            </div>

        </div>

    </div>
</section>

    <!-- CONTACT SECTION -->
    <section id="contact" style="background:#0f0f0f; flex-direction:column; text-align:center;">

        <div data-aos="fade-up">
            <div style="width:60px; height:4px; background:#ff2d2d; margin:0 auto 15px;"></div>

            <h2 style="font-size:38px; margin-bottom:10px;">
                Contact Us
            </h2>

            <p style="opacity:0.8; max-width:600px; margin:0 auto 40px;">
                We are available 24/7 for emergencies and patient support. Reach out anytime.
            </p>
        </div>

        <!-- CONTACT CARDS -->
        <div style="display:flex; gap:30px; flex-wrap:wrap; justify-content:center; margin-bottom:40px;">

            <div data-aos="fade-up" style="flex:1; min-width:250px; max-width:320px;
                    background:#0b0b0b;
                    border:1px solid rgba(255,255,255,0.08);
                    border-radius:14px;
                    padding:25px;">

                <h3 style="color:#ff2d2d;">📍 Address</h3>
                <p style="opacity:0.8; margin-top:10px;">
                    Shah Latif Town Near Babar Kanta<br>
Pak Squire Flat Second Corner.
                </p>
            </div>

            <div data-aos="fade-up" style="flex:1; min-width:250px; max-width:320px;
                    background:#0b0b0b;
                    border:1px solid rgba(255,255,255,0.08);
                    border-radius:14px;
                    padding:25px;">

                <h3 style="color:#ff2d2d;">📞 Phone</h3>
                <p style="opacity:0.8; margin-top:10px;">
                    021 35135415<br>
                    Emergency: 24/7
                </p>
            </div>

            <div data-aos="fade-up" style="flex:1; min-width:250px; max-width:320px;
                    background:#0b0b0b;
                    border:1px solid rgba(255,255,255,0.08);
                    border-radius:14px;
                    padding:25px;">

                <h3 style="color:#ff2d2d;">📧 Email</h3>
                <p style="opacity:0.8; margin-top:10px;">
                    info@citygeneralhospital.com
                </p>
            </div>

        </div>

        <!-- CALL BUTTON -->
        <a href="tel:+923001234567" class="btn btn-primary" data-aos="zoom-in">
            Call Hospital Now
        </a>

    </section>
    <!-- FOOTER -->
    <footer
        style="background:#0b0b0b; padding:40px 10%; text-align:center; border-top:1px solid rgba(255,255,255,0.05);">

        <h3 style="color:#ff2d2d; margin-bottom:10px;">
            City General Hospital
        </h3>

        <p style="opacity:0.7; margin-bottom:20px;">
            Compassion • Care • Excellence
        </p>

        <div style="opacity:0.6; font-size:14px;">
            © 2026 City General Hospital. All Rights Reserved.
        </div>

    </footer>
    <!-- WHATSAPP FLOAT -->
    <a href="https://wa.me/923001234567" target="_blank" style="position:fixed;
          bottom:20px;
          right:20px;
          background:#25D366;
          color:#fff;
          width:55px;
          height:55px;
          display:flex;
          align-items:center;
          justify-content:center;
          border-radius:50%;
          font-size:26px;
          z-index:999;
          box-shadow:0 10px 20px rgba(0,0,0,0.3);">
        <i class="fab fa-whatsapp"></i>
    </a>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>
</body>

</html>