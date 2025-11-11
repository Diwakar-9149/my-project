<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Skills</title>
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

body {
  background-color: #f7f7f7;
  color: #333;
}

.skill-section {
  padding: 80px 10%;
  background: linear-gradient(to right, #e0e7ff, #ffffff);
}

.skill-section h2 {
  text-align: center;
  font-size: 2rem;
  color: #4f46e5;
  margin-bottom: 10px;
}

.skill-section p {
  text-align: center;
  margin-bottom: 40px;
  font-size: 1rem;
  color: #555;
}

.skills-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}

.skill-card {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.skill-card:hover {
  transform: translateY(-5px);
}

.skill-card h3 {
  margin-bottom: 15px;
  color: #4f46e5;
  font-size: 1.2rem;
}

.skill-bar {
  background: #e5e7eb;
  border-radius: 10px;
  height: 10px;
  overflow: hidden;
}

.skill-level {
  height: 100%;
  background: #4f46e5;
  border-radius: 10px;
  transition: width 0.5s ease-in-out;
}
  </style>
</head>
<body>
  <section class="skill-section">
    <div class="container">
      <h2>My Skills</h2>
      <p>Here are some of my technical skills and expertise in web design and development.</p>

      <div class="skills-grid">
        <div class="skill-card">
          <h3>HTML5</h3>
          <div class="skill-bar">
            <div class="skill-level" style="width: 60%"></div>
          </div>
        </div>

        <div class="skill-card">
          <h3>CSS3</h3>
          <div class="skill-bar">
            <div class="skill-level" style="width: 50%"></div>
          </div>
        </div>

        <div class="skill-card">
          <h3>JavaScript</h3>
          <div class="skill-bar">
            <div class="skill-level" style="width: 40%"></div>
          </div>
        </div>

        <div class="skill-card">
          <h3>PHP</h3>
          <div class="skill-bar">
            <div class="skill-level" style="width: 60%"></div>
          </div>
        </div>

        <div class="skill-card">
          <h3>Photoshop</h3>
          <div class="skill-bar">
            <div class="skill-level" style="width: 40%"></div>
          </div>
        </div>

        <div class="skill-card">
          <h3>Laravel</h3>
          <div class="skill-bar">
            <div class="skill-level" style="width: 50%"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</body>
</html>