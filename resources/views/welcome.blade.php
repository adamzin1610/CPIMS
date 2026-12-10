
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C-PIMS | Construction Management</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
        }

        .logo span {
            color: #fbbf24;
        }

        .hero {
            min-height: 480px;
            padding: 100px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(15,23,42,.95),
                rgba(15,23,42,.65)),
                url('https://images.unsplash.com/photo-1503387762-592deb58ef4e')
                center/cover;
            color: white;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 55px);
            margin-bottom: 20px;
            line-height: 1.15;
        }

        .hero p {
            color: #cbd5e1;
            line-height: 1.8;
            font-size: 17px;
            margin-bottom: 28px;
        }

        .button {
            display: inline-block;
            background: #f59e0b;
            color: #172554;
            padding: 14px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .features {
            padding: 65px 8%;
            text-align: center;
        }

        .features h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .features-intro {
            color: #64748b;
            margin-bottom: 35px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .feature {
            background: white;
            padding: 30px 22px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .feature-icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .feature h3 {
            margin-bottom: 12px;
        }

        .feature p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        footer {
            background: #172554;
            color: #cbd5e1;
            text-align: center;
            padding: 25px;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .hero {
                padding: 75px 6%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">C-<span>PIMS</span></div>
    <div>Construction Management System</div>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Construction Project Issue & Progress Management</h1>

        <p>
            A centralized platform to report construction defects,
            assign corrective tasks, monitor project progress and
            manage site activities efficiently.
        </p>

        <a href="#" class="button">System Coming Soon</a>
    </div>
</section>

<section class="features">
    <h2>System Features</h2>

    <p class="features-intro">
        Manage construction activities through one centralized platform.
    </p>

    <div class="feature-grid">

        <div class="feature">
            <div class="feature-icon">🏗️</div>
            <h3>Project Management</h3>
            <p>Organize construction projects and monitor their progress.</p>
        </div>

        <div class="feature">
            <div class="feature-icon">🔍</div>
            <h3>Defect Reporting</h3>
            <p>Record site defects, descriptions, severity and photographs.</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📋</div>
            <h3>Task Assignment</h3>
            <p>Assign corrective tasks and monitor their completion.</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📊</div>
            <h3>Progress Monitoring</h3>
            <p>View project statistics and issue resolution progress.</p>
        </div>

    </div>
</section>

<footer>
    Construction Project Issue & Progress Management System
    <br><br>
    Diploma Software Engineering Project | C-PIMS
</footer>

</body>
</html>
