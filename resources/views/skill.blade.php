<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Skills</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- Google Font (optional) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color:lightgray;
            color: #333;
            margin: 0;
            padding: 0;
        }

        section#skills {
            padding: 80px 0;
            text-align: center;
            
        }

        section#skills h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #222;
        }

        section#skills p.subtitle {
            color: #666;
            font-size: 1rem;
            margin-bottom: 50px;
        }

        .skills-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .skill-card {
            background: white;
            width: 280px;
            border-radius: 15px;
            padding: 30px 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 10);
            transition: all 0.3s ease;
        }

        .skill-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 15);
        }

        .skill-card i {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .skill-card h4 {
            margin-bottom: 10px;
            font-weight: 600;
            color: #222;
        }

        .skill-card p {
            font-size: 0.95rem;
            color: #666;
        }

        /* Color accents */
        .text-primary { color: #007bff; }
        .text-success { color: #28a745; }
        .text-warning { color: #ffc107; }
    </style>
</head>
<body>

<section id="skills">
    <h2>💼 My Skills</h2>
    <p class="subtitle">Technologies & Tools I work with</p>

    <div class="skills-container">

        <div class="skill-card">
            <i class="fa-solid fa-code text-primary"></i>
            <h4>Web Development</h4>
            <p>HTML, CSS, JavaScript, PHP, Laravel</p>
        </div>

        <div class="skill-card">
            <i class="fa-solid fa-database text-success"></i>
            <h4>Database Management</h4>
            <p>MySQL</p>
        </div>

        <div class="skill-card">
            <i class="fa-solid fa-gears text-warning"></i>
            <h4>Tools & Frameworks</h4>
            <p>Git, VS Code,Tailwind CSS</p>
        </div>

    </div>
</section>

</body>
</html>