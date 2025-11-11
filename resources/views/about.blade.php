<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Me</title>
  <link rel="stylesheet" href="{{ asset('css/about.css') }}" />
</head>
<body>
  <section class="about-section">
    <div class="about-container">
      <div class="about-image">
        <img src="{{ asset('image/raja.png') }}" alt="Raja" />
      </div>
      <div class="about-content">
        <h2>About Me</h2>
        <h3>I'm Raja — Web Designer</h3>
        <p>
          I’m a passionate and creative <strong>Web Developer</strong> with a focus on
          crafting visually appealing, user-friendly, and responsive websites.
          I love blending creativity with technical skills to bring ideas to life.
          <br><br>
          My goal is to design digital experiences that not only look good but
          also provide a smooth and enjoyable user experience.
        </p>

        <div class="about-info">
          <p><strong>Name:</strong> Raja Diwakar</p>
          <p><strong>Email:</strong> raja@example.com</p>
          <p><strong>Location:Bareilly</strong> India</p>
        </div>

        <div class="about-buttons">
          <a href="{{asset('cv/cv.pdf')}}" class="btn" target="blank">Download CV</a>
          <a href="#contact" class="btn btn-primary">Hire Me</a>
        </div>
      </div>
    </div>
  </section>
</body>
</html>