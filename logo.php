<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Business Hub</title>
  <style>
.hub-grid {
  display: grid;
  grid-template-columns: 1.2fr 1.3fr;
  gap: 30px;
  align-items: start;
}

/* LEFT IMAGE — scrolls normally */
.hub-image-wrapper {
  height: auto;
}

.hub-image {
  width: 100%;
  border-radius: 25px;
  display: block;
}

/* RIGHT BOXES STICKY */
.sticky-box {
  position: sticky;
  top: 120px; /* distance from top */
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px;
}

/* Icon Circle */
.icon-wrap {
  width: 58px;
  height: 58px;
  background: #000000;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 15px;
}

/* Gradient Backgrounds */
.blue-bg {
  background: linear-gradient(15deg, #e6f2ff, #ffffff);
}

.pink-bg {
  background: linear-gradient(15deg, #ffe9f4, #ffffff);
}

/* Trial Button */
.trial-button {
  text-align: center;
  margin-top: 25px;
  margin-left: 50%;
  width: 180px;
  height: 150px;
}
  </style>
</head>
<body>
<section class="business-hub-section">
  <div class="container">

    <div class="business-hub">
      <h2 class="crm-section-title">A Business Hub Built to Scale With You</h2>
      <p class="crm-section-desc">
        Transform the way your team works with powerful tools, expert guidance and flexible solutions designed to grow your business—no matter the size.
      </p>
    </div>

    <div class="hub-grid">

      <!-- LEFT IMAGE -->
      <div class="hub-image-wrapper">
        <img src="./girl-image.webp" class="hub-image" alt="team">
      </div>

      <!-- RIGHT STICKY CARDS -->
      <div class="hub-cards sticky-box">
        <div class="hub-card blue-bg">
          <div class="icon-wrap"><img src="./support-team.svg" height="30" width="30"></div>
          <h4>Dedicated Support Team</h4>
          <p>Get real human support whenever you need…</p>
        </div>

        <div class="hub-card pink-bg">
          <div class="icon-wrap"><img src="./scalable-solution.svg" height="30" width="30"></div>
          <h4>Scalable Solutions</h4>
          <p>Whether you're a startup or enterprise…</p>
        </div>

        <div class="hub-card pink-bg">
          <div class="icon-wrap"><img src="./tailored-solution.svg" height="30" width="30"></div>
          <h4>Tailored Solutions</h4>
          <p>Customize workflows, automate processes…</p>
        </div>

        <div class="hub-card blue-bg">
          <div class="icon-wrap"><img src="./industry-experience.svg" height="30" width="30"></div>
          <h4>Combined Industry Experience</h4>
          <p>Trusted by industry specialists…</p>
        </div>
      </div>

    </div>

  </div>
</section>

<section class="counters-section">
  <div class="container">
    <h2 class="crm-section-title aos-init" data-aos="fade-up">Our Leads</h2>

    <div class="rows">
      <div class="cols counter-box" data-aos="fade-up" data-aos-delay="100">
        <h3 class="counter" data-target="75+">75+</h3>
        <p class="crm-small-desc">Total Leads</p>
      </div>

      <div class="cols counter-box" data-aos="fade-up" data-aos-delay="200">
        <h3 class="counter" data-target="50">50</h3>
        <p class="crm-small-desc">Active Leads</p>
      </div>

      <div class="cols counter-box" data-aos="fade-up" data-aos-delay="300">
        <h3 class="counter" data-target="60">60</h3>
        <p class="crm-small-desc">Total won</p>
      </div>

      <div class="cols counter-box" data-aos="fade-up" data-aos-delay="400">
        <h3 class="counter" data-target="25">25</h3>
        <p class="crm-small-desc">Toatl lost</p>
      </div>
    </div>
  </div>
</section>

</body>
</html>
