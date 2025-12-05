<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0"> 
        <title>Inklidox Technologies Private Limited</title>
        <meta name="description" content="Inklidox Technologies Private Limited">
        
               <meta name="Robots" content="NOINDEX,NOALL" />
<meta name="YahooSeeker" content="NOINDEX, NOFOLLOW" />
<meta name="msnbot" content="NOINDEX, NOFOLLOW" />
<meta name="googlebot" content="NOINDEX, NOFOLLOW" />
<meta name="allow-search" content="NO" />
        
        <?php include('includes/head.php'); ?>
        
    </head> 

    <style>


.crm-section-title {
  font-size: 35px;
  font-weight: 700;
  margin-bottom: 30px;
}

.crm-section-desc {
 color: #545454;
  font-size: 15px;
  margin-bottom: 4%;
}

.crm-small-title{
   font-size: 22px;
  font-weight: 700;
   margin-bottom: 8px;
}

.crm-small-desc{
    font-size: 14px;
  color: #545454;
  margin-top: 10px;
  
}
.crm-para-text{
  text-align: justify;
  max-width: 600px;
}
.btn-started {
  background: linear-gradient(to bottom, #000, #333);
  color: white;
  padding: 14px 20px;
  border-radius: 8px;
  border: none;
  font-weight: 600;
  transition: 0.3s ease;
  text-decoration: none;
  width: 100%;
  display: block;   
  text-align: center; 
}

.btn-started:hover{
  background: #1A4EA3;
  /* color: #000; */
  transform: translateY(-5px);
}


/* tools */

.integration-section{
  padding: 40px;
  text-align: center;
}
.logo-box {
  background: #fff;
  border: 1px solid #e3e3e3;
  border-radius: 12px;
  padding: 10px;
  text-align: center;
  transition: 0.3s ease;
  width: 80px;
}

.logo-box img {
  width: 40px;
  height: auto;
  opacity: .8;
}

.logo-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  opacity: 1;
}
.integrations-wrap {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 30px;
  flex-wrap: nowrap;
  overflow-x: auto;
  padding-bottom: 10px;
  margin-top: 20px;
}

.logo-box {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.logo-box img {
  width: 60px;
  height: auto;
}

.logo-box {
  position: relative;
}

.logo-box::after {
  content: "";
  position: absolute;
  width: 80px;
  height: 80px;
  background: radial-gradient(circle, rgba(255,255,255,0.2), transparent 70%);
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  filter: blur(16px);
  z-index: -1;
}
.integration-section::before {
  content: "";
  position: absolute;
  width: 900px;
  height: 900px;
  background: radial-gradient(circle, rgba(45,140,255,0.25), transparent 70%);
  top: -300px;
  left: -200px;
  filter: blur(80px);
  animation: glowMove 18s ease-in-out infinite;
}

@keyframes glowMove {
  0%, 100% { transform: translate(0,0); opacity: 0.6; }
  50% { transform: translate(200px, 200px); opacity: 1; }
}


/* business */

.business-hub{
  text-align: center;
}

.business-hub-section {
    padding: 80px 0 0 40px;
}

/* .hub-grid {
  display: grid;
  grid-template-columns: 1.2fr 1.3fr;
  gap: 30px;
  align-items: center;
}
.hub-image {
  position: sticky;
  top: 80px; 
  height: fit-content;
}


.hub-image img {
  width: 100%;
  border-radius: 25px;
  object-fit: cover;
} */

.hub-cards {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px;
}


.hub-card {
  background: rgba(255, 255, 255, 0.72);
  border-radius: 20px;
  padding: 28px;
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255,255,255,0.5);
  box-shadow: 0 8px 25px rgba(0,0,0,0.06);
  transition: 0.3s ease;
  background-image: linear-gradient(135deg, #e8f1ff, #fafafa);
}

.hub-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.hub-grid {
  display: grid;
  grid-template-columns: 1.2fr 1.3fr;
  gap: 30px;
  align-items: start;
}

.hub-image {
  position: sticky;
  top: 80px;
  height: fit-content;
}

.hub-image img {
  width: 100%;
  border-radius: 25px;
  object-fit: cover;
}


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

/* Gradient backgrounds */
.blue-bg {
  background: linear-gradient(15deg, #e6f2ff, #ffffff);
}

.pink-bg {
  background: linear-gradient(15deg, #ffe9f4, #ffffff);
}
.trial-button{
  text-align: center;
  margin-top: 25px;
    margin-left: 50%;
    width: 180px;
    height: 150px;
}


/* feature */

.features-section{
  background: #f8f9fa;
    padding-top: 5%;
    text-align: center;
    margin-bottom: 5%;
}


.feature-cards {
  background: #ffffff;
  padding: 30px;
  border-radius: 20px;
  border: 1px solid #E6E6E6;
  transition: 0.4s;
  cursor: pointer;
  box-shadow: 0 5px 20px rgba(26,78,163,0.08);
  position: relative;
  overflow: hidden;
  width: 100%;
  max-width: 350px;
  margin: 0 auto;
   backdrop-filter: blur(4px);
  border: 1px solid rgba(26,78,163,0.35);
  margin-bottom: 20px;
}
.feature-cards:hover {
  background: linear-gradient(135deg,#ffffff,#f0f6ff);
}

.feature-cards-center {
  transform: scale(1.05);
  box-shadow: 0 0 30px rgba(26,78,163,0.25);
}


.icon-circle {
  width: 70px;
  height: 70px;
  background: #fffbfb;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 0 auto 15px;
  box-shadow: 0 0 18px rgba(26,78,163,0.45);
}


/* .feature-cards {
  animation: cardFloat 6s ease-in-out infinite;
} */

@keyframes cardFloat {
  0%,100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}


/* orbit */

 .orbit-section {
    background: #111;
    color: #fff;
    padding: 80px 0;
    border-radius: 30px;
  }

  .orbit-title {
    font-size: 48px;
    font-weight: 700;
    color:#fff;
  }

  .highlight { 
    color: #1A4EA3; 
  }

  .orbit-text {
    font-size: 18px;
    margin: 20px 0;
    color: #ccc;
  }

  .orbit-btn {
    background: #1A4EA3;
    padding: 14px 32px;
    border-radius: 50px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    display: inline-block;
  }
  .orbit-btn:hover{
    color:#000;
  }

  .orbit-wrapper {
    width: 450px;
    height: 450px;
    margin: auto;
    position: relative;
  }

  .center-logo img {
    width: 110px;
    border-radius: 50%;
    background: #1b1b1b;
    padding: 12px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10;
  }

  
  .orbit-rotation {
    width: 100%;
    height: 100%;
    position: absolute;
    animation: rotate 18s linear infinite;
    transform-origin: center;
  }

 
  .orbit-item {
    position: absolute;
    text-align: center;
    width: 140px;
  }

  .orbit-item img {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: #2b2b2b;
    padding: 10px;
    margin-bottom: 6px;
    transition: transform 0.4s ease;
  }

  .pulse {
    animation: scalePulse 0.6s ease-in-out;
  }

  @keyframes scalePulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.25); }
    100% { transform: scale(1); }
  }


  .orbit-item small { 
    font-size: 12px; 
    color: #999; 
    display: block; 
    line-height: 1.3; 
  }

 
  .pos1 { 
    top: -10%; 
    left: 50%; 
    transform: translateX(-50%); 
  }
  .pos2 { 
    bottom: -1%; 
    left: -7%; 
    transform: translateX(0); 
  }
  .pos3 { 
    bottom: 1%; 
    left: 90%; 
    transform: translateX(-50%); 
  }

  .orbit-lines {
    position: absolute;
    top: 0;
    left: 0;
    width: 450px;
    height: 450px;
    z-index: 1;
  }

  line {
    stroke: #1A4EA3;
    stroke-width: 2;
    stroke-dasharray: 6 6;
    animation: moveDots 1.6s linear infinite;
  }

  @keyframes moveDots {
    from { stroke-dashoffset: 0; }
    to   { stroke-dashoffset: -40; }
  }

  .moving-dot {
    fill: #1A4EA3;
    r: 5;
    animation: dotMove 1.6s linear infinite;
  }

  @keyframes dotMove {
    0% { offset-distance: 0%; }
    100% { offset-distance: 100%; }
  }


/* case study */

.case-wrapper {
  position: relative;
  width: 100%;
  padding: 80px 0;
}

.case-heading {
  text-align: center;
  margin-bottom: 80px;
}

.case-slides {
  height: 350vh; 
  position: relative;
}

.case-slide {
  height: 25%;
  display: flex;
  justify-content: center;
  align-items: center;
  scroll-snap-align: start;
  position: sticky;
  top: 0;
  gap: 40px;
  padding: 20px 20px;
  z-index: 10;
  background: #f8f9fa;
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.case-slide .left img {
  width: 680px;
  height: 350px;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.case-slide .case-slide-head {
  font-size: 32px;
  margin-bottom: 15px;
  color:#fff;
}

.case-slide .right p {
  font-size: 18px;
  color: #818181;
}

.case-slide:nth-child(even) {
  background: #000000;
  color: white;
}


/* count */
.counters-section{
  margin-top: 5%;
}

.rows {
  display: flex;
  justify-content: space-between;
  gap: 20px;
  margin-top: 40px;
}

.cols {
  flex: 1;
  text-align: center;
}

.counter-box {
  background: #f7f9fc;
  padding: 20px 10px;
  border-radius: 20px;
  border: 1px solid rgba(26, 78, 163, 0.25);
  transition: 0.4s ease;
}

.counter-box:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(26,78,163,0.25);
}

.counter {
  font-size: 30px;
  font-weight: 700;
  color: #1A4EA3;
}


/* pricing */

.pricing-section{
  padding-top: 40px;
}

.pricing-card {
  background: rgba(255,255,255,0.6);
  backdrop-filter: blur(10px);
  border-radius: 16px;
  padding: 35px 30px;
  text-align: left;
  position: relative;
  overflow: hidden;
  box-shadow: 0px 0px 30px rgba(0,0,0,0.06);
  margin-bottom:20px;
}

.pricing-card.pink {
  background: linear-gradient(5deg, #ffe9f4, #ffffff);
}

.pricing-card.blue {
  background: linear-gradient(5deg, #e6f2ff, #ffffff);
}

.plan-label {
  background: white;
  padding: 6px 16px;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 500;
  display: inline-block;
  margin-bottom: 18px;
}

.price {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 20px;
}

.features {
  list-style: none;
  padding-left: 0;
  margin-bottom: 28px;
}

.features li {
  position: relative;
  padding-left: 32px;
  margin-bottom: 10px;
  font-size: 15px;
  color: #333;
}

.features li::before {
  content: "";
  position: absolute;
  left: 0;
  top: 4px;
  width: 18px;
  height: 18px;
  background-image: url('./check-mark.svg'); 
  background-size: cover;
  background-repeat: no-repeat;
}

.popup{
  width: 640px; 
  background: #fff;
  border-radius: 16px;
  padding: 35px;
  animation: scalePop .35s ease;
  position: relative;
  z-index: 10000; /* ADD THIS */
}


.overlay{
  position: fixed; 
  inset: 0;
  background: rgba(0,0,0,0.4);
  display: none; 
  justify-content: center; 
  align-items: center;
  backdrop-filter: blur(5px);
  z-index: 9999;
}


@keyframes scalePop{
  0%{transform: scale(.6); opacity:0;}
  100%{transform: scale(1); opacity:1;}
}

.close-btn{
  width: 20px; 
  position: absolute; 
  top: 18px; 
  right: 18px;
  cursor: pointer; 
  opacity:.6; 
  transition:.3s;
}
.close-btn:hover{
  opacity:1;
}

.input-box{
  position: relative;
  flex: 1;
  margin-bottom: 18px;
}

.input-box input,
.input-box select{
  width: 100%;
  padding: 18px 16px;
  font-size: 16px;
  border: 1.5px solid #ccc;
  border-radius: 10px;
  background: transparent;
  outline: none;
  transition: .3s;
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background-image: url('./down.svg'); /* your SVG arrow */
  background-repeat: no-repeat;
  background-position: right 16px center;
  background-size: 16px 16px;
  padding-right: 40px; /* space for arrow */
}

.input-box input:focus,
.input-box select:focus{
  border-color: #007bff;
  box-shadow: 0 0 0 3px rgba(0,123,255,.2);
  background: #f6fffe;
}

.input-box label{
  position: absolute;
  top: 14px; 
  left: 25px;
  font-size: 15px;
  color: #777;
  transition: .3s;
  pointer-events: none;
}

.input-box input:focus + label,
.input-box input:valid + label,
.input-box select:focus + label,
.input-box select:valid + label{
  top: -8px;
  background: #fff;
  padding: 0 6px;
  font-size: 13px;
  color: #007bff;
}

.checkbox{
  display: flex; 
  align-items: center;
  gap: 8px; 
  margin: 12px 0 20px;
}

.submit-btn{
  width:100%; 
  padding: 14px;
  background:#007bff;
  color:#fff;
  border:none; 
  border-radius:10px;
  font-size:16px; 
  cursor:pointer;
  transition:.3s;
}
.submit-btn:hover{
  transform: translateY(-2px);
  /* box-shadow: 0 6px 15px rgba(0,0,0,.15); */
  background:#000;
}



/* ============================
   RESPONSIVE MEDIA QUERIES
============================ */

/* Mobile screens max-width 768px */
@media (max-width: 768px)  {
  .integration-section {
    padding: 20px 10px;
  }
  .integration-section:before{
    display: none;
  }

   .crm-section-title {
    font-size: 24px;
    line-height: 1.4;
    padding: 0 10px;
    margin-bottom: 10px;
    text-align: center;
  }

  .crm-section-desc {
    font-size: 14px;
    line-height: 1.4;
    padding: 0 12px;
    text-align: center;
  }


  .integrations-wrap {
    gap: 14px;
    overflow-x: auto;
    /* flex-wrap: nowrap;
    justify-content: flex-start; */
    flex-wrap: wrap;
    justify-content: center;
  }

  .logo-box {
    width: 70px;
    height: 70px;
    padding: 8px;
  }

  .logo-box img {
    width: 40px;
  }


  .hub-grid {
    grid-template-columns: 1fr !important;
    gap: 20px;
  }

  .hub-image img {
 display: none;
  }

  .hub-cards {
    grid-template-columns: 1fr !important;
    gap: 15px;
  }

  .hub-card {
    padding: 22px;
    text-align: center;
  }

  .icon-wrap {
    margin: 0 auto 12px;
  }

  .business-hub-section {
    padding: 10px 20px;
  }
  .trial-button{
    margin-left: 20%;
    height: 70px;
  }



    .popup {
    width: 92%;
    padding: 22px;
  }

  .input-box {
    width: 100%;
  }

  .title {
    font-size: 22px;
    text-align: center;
  }

  .desc {
    font-size: 14px;
    text-align: center;
  }

  .close-btn {
    width: 18px;
    top: 12px;
    right: 12px;
  }

  .submit-btn {
    padding: 12px;
    font-size: 15px;
  }


   .features-section {
    padding-top: 15%;
    margin-bottom: 15%;
  }

 
  .feature-cards {
    max-width: 100%;
    /* padding: 22px; */
    margin-bottom: 18px;
  }

  .icon-circle {
    width: 60px;
    height: 60px;
  }

  .crm-small-title {
    font-size: 18px;
  }

  .crm-small-desc {
    font-size: 14px;
  }

  
  .orbit-section {
    padding: 50px 0;
    text-align: center;
  }

  .orbit-title {
    font-size: 28px;
    line-height: 38px;
  }

  .orbit-text {
    font-size: 15px;
    padding: 0 10px;
    line-height: 22px;
    margin-bottom: 15px;
  }

  .orbit-btn {
    padding: 12px 26px;
    font-size: 15px;
    margin-bottom: 25px;
  }

  .orbit-wrapper {
    width: 320px;
    height: 320px;
    margin-top: 40px;
  }

  .center-logo img {
    width: 85px;
  }

  .orbit-item {
    width: 100px;
  }

  .orbit-item img {
    width: 55px;
    height: 55px;
  }

  .pos1 { 
    top: -8%; 
    left: 47%; 
    transform: translateX(-50%); 
  }
  .pos2 { 
    bottom: 7%; 
    left: -5%;
  }
  .pos3 { 
    bottom: 7%; 
    left: 85%; 
  }

  .orbit-lines {
    width: 320px;
    height: 300px;
    left: -24%;
    top: -15%;
    transform: scaleY(0.7);
  }

.orbit-item small{
  display: none;
}

.case-slide {
    flex-direction: column;
    text-align: center;
    gap: 20px;
    padding: 30px 15px;
    margin-bottom: 15px;
    position: static;
    height: auto;
    border-radius: 20px;
  }

  .case-wrapper{
    padding: 30px;
  }

  .case-heading {
    margin-bottom: 20px;
  }

  .case-slide .left img {
    width: 100%;
    height: auto;
    /* max-width: 100%; */
  }

  .case-slide .right p {
    font-size: 14px;
  }

  .case-slides {
    height: auto;
  }
  .case-slide .case-slide-head{
    font-size: 18px;
  }


.counter{
    font-size: 20px;
  }
.counter-box{
  padding: 10px 10px;
}
.rows{
  margin-top: 20px;
}
.counters-section{
  margin: 0;
}
  .pricing-section {
    padding: 30px 0;
  }

  .pricing-card {
    padding: 30px 22px;
    /* text-align: center; */
    margin-top: 10px;
  }

  .price {
    font-size: 28px;
  }

  .features li {
    padding-left: 28px;
    font-size: 14px;
  }

  .features li::before {
    width: 14px;
    height: 14px;
  }

  .btn-started {
    display: inline-block;
    width: 100%;
    text-align: center;
  }
}



@media(min-width:769px) and (max-width:902px) {
  .integrations-wrap {
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
  }

  .logo-box {
    width: 85px;
    height: 85px;
  }

  .logo-box img {
    width: 55px;
  }
  .hub-grid {
    grid-template-columns: 1fr !important;
  }

  .hub-cards {
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
  }

  .hub-card {
    padding: 26px;
  }
  .hub-image img {
 display: none;
  }
  .trial-button{
    margin-left: 30%;
    height: 70px;
  }
   .popup {
    width: 80%;
    padding: 28px;
  }

  .input-box input,
  .input-box select {
    padding: 16px 14px;
    font-size: 15px;
  }

  .title {
    font-size: 24px;
  }

  .desc {
    font-size: 15px;
  }
   .popup {
    width: 70%;
    padding: 35px;
  }

  .title {
    font-size: 26px;
  }

  .desc {
    font-size: 16px;
  }
   .feature-cards {
    height: 350px;
    width: 220px;
    padding: 20px;
  }

  .crm-section-title {
    font-size: 30px;
  }

  .crm-section-desc {
    font-size: 15px;
  }

  .icon-circle {
    width: 65px;
    height: 65px;
  }

  .crm-small-title {
    font-size: 20px;
  }

  .crm-small-desc {
    font-size: 15px;
  }
    .orbit-title {
    font-size: 36px;
    line-height: 46px;
  }

  .orbit-wrapper {
    width: 380px;
    height: 380px;
  }

  .center-logo img {
    width: 90px;
  }

  .orbit-item img {
    width: 55px;
    height: 55px;
  }

  .orbit-item {
    width: 120px;
  }

  .orbit-lines {
    width: 380px;
    height: 380px;
    left: -9%;
    top: -15%;
  }
  .pos2 {
    bottom: -2%;
    left: -10%;
    top: 70%;
  }
   .case-slide {
    gap: 20px;
    padding: 40px 25px;
    height: 20%;
  }

  .case-slide .left img {
    width: 420px;
    height: auto;
  }

  .case-slide .right p {
    font-size: 17px;
  }
  .pricing-card {
    padding: 32px 25px;
  }

  .price {
    font-size: 30px;
  }

  .features li {
    font-size: 15px;
  }
}



@media(min-width:901px) and (max-width:1200px) {
  .integrations-wrap {
    gap: 24px;
    flex-wrap: wrap;
    justify-content: center;
  }

  .logo-box {
    width: 90px;
    height: 90px;
  }

  .logo-box img {
    width: 60px;
  }
  .hub-grid {
    grid-template-columns: 1fr 1fr;
    gap: 25px;
  }

  .hub-cards {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }

  .hub-card {
    padding: 26px;
  }
  .hub-image img {
 display: none;
  }
   .popup {
    width: 70%;
    padding: 35px;
  }

  .title {
    font-size: 26px;
  }

  .desc {
    font-size: 16px;
  }
    .feature-cards {
    max-width: 330px;
    padding: 30px;
  }

  .crm-section-title {
    font-size: 32px;
  }

  .crm-section-desc {
    font-size: 16px;
  }

  .crm-small-title {
    font-size: 20px;
  }

  .crm-small-desc {
    font-size: 15px;
  }

  .orbit-title {
    font-size: 42px;
  }

  .orbit-wrapper {
    width: 420px;
    height: 420px;
  }

  .center-logo img {
    width: 100px;
  }

  .orbit-item img {
    width: 60px;
    height: 60px;
  }

  .orbit-lines {
    width: 420px;
    height: 420px;
  }

  .case-slide {
    gap: 25px;
  }

  .case-slide .left img {
    width: 520px;
    height: auto;
  }

  .case-slide .right p {
    font-size: 18px;
  }

  .pricing-card {
    padding: 34px 28px;
  }

  .price {
    font-size: 31px;
  }
  
}





      </style>
    
    <body>
        
        <?php include('includes/header.php'); ?> 
       
   <main>
       
      
   <section class="our-breadcurmb-section">
       <div class="container">
           <div class="row justify-content-center">
                
            <div class="breadcurmb-heading">
                <h1>The Only Platform You Need to Manage, Connect & Scale Your Business</h1>
                <ul class="breadcrumb-list">
                    <li><a href="/">Home</a></li>
                    <li>CRM</li>
                </ul>
              </div>
              <!-- revethi -->
              <?php include('includes/inklidox-logo.php'); ?>
           </div>

       </div>
  
</section>
    
       
 <section class="crm-section">

<section class="integration-section">
  <div class="container">
    <h2 class="crm-section-title" data-aos="fade-up">Works Perfectly With the Tools You Already Use</h2>
    <p class="crm-section-desc" data-aos="fade-up" data-aos-delay="100">
      Integrate with Gmail, Voice, WhatsApp, Website, Analytics, Payments and more in just one click.
    </p>

    <div class="integrations-wrap">
      <div class="logo-box"><a href="#"><img src="./gmail.svg" alt="gmail"></a></div>
      <div class="logo-box"><a href="#"><img src="./voice.svg" alt="voice"></a></div>
      <div class="logo-box"><a href="#"><img src="./whatsapp.svg" alt="whatsapp"></a></div>
      <div class="logo-box"><a href="#"><img src="./browser.svg" alt="browser"></a></div>
      <div class="logo-box"><a href="#"><img src="./folder.svg" alt="folder"></a></div>
      <div class="logo-box"><a href="#"><img src="./calender.svg" alt="calendar"></a></div>
      <div class="logo-box"><a href="#"><img src="./mobile.svg" alt="mobile"></a></div>
      <div class="logo-box"><a href="#"><img src="./analytics.svg" alt="analytics"></a></div>
      <div class="logo-box"><a href="#"><img src="./payment.svg" alt="payment"></a></div>
      <div class="logo-box"><a href="#"><img src="./global.svg" alt="global"></a></div>
    </div>
  </div>
</section>
<!-- tool end -->

<!-- business hub -->

<section class="business-hub-section">
  <div class="container">
    <div class=" business-hub">
      <h2 class="crm-section-title">A Business Hub Built to Scale With You</h2>
      <p class="crm-section-desc">
      Transform the way your team works with powerful tools, expert guidance and flexible solutions designed to grow your business—no matter the size.
      </p>
    </div>

    <div class="hub-grid">

      <div class="hub-image">
        <img src="./girl-image.webp" alt="team" />
      </div>
      

        <div class="hub-cards">

  <div class="hub-card blue-bg">
    <div class="icon-wrap"><img src="./support-team.svg" height="30px" width="30px"></div>
    <h4 class="crm-small-title">Dedicated Support Team</h4>
    <p class="crm-small-desc">Get real human support whenever you need. Our experts are available to help you implement, train and solve challenges in real-time.</p>
  </div>

  <div class="hub-card pink-bg">
    <div class="icon-wrap"><img src="./scalable-solution.svg" height="30px" width="30px"></div>
    <h4 class="crm-small-title">Scalable Solutions</h4>
    <p class="crm-small-desc">Whether you're a startup or enterprise, our platform adapts as you grow—add modules, users and features without limits.</p>
  </div>

  <div class="hub-card pink-bg">
    <div class="icon-wrap"><img src="./tailored-solution.svg" height="30px" width="30px"></div>
    <h4 class="crm-small-title">Tailored Solutions</h4>
    <p class="crm-small-desc">Customize workflows, automate processes and build CRM experiences perfectly matched to your business needs.</p>
  </div>

  <div class="hub-card blue-bg">
    <div class="icon-wrap"><img src="./industry-experience.svg" height="30px" width="30px"></div>
    <h4 class="crm-small-title">Combined Industry Experience</h4>
    <p class="crm-small-desc">Trusted by industry specialists with years of operational & technical expertise to guide your success journey.</p>
  </div>

</div>


    </div>
   <div class="trial-button">
  <button class="btn-started" id="openPopup">Start Free Trial</button>
</div>


    <!-- <div class="trial-button">
      <button class="btn-started open-btn" id="openPopup"> Start Free Trial</button>
    </div> -->
  </div>
</section>

<div id="popupOverlay" class="overlay">
  <div class="popup">
    <img src="./close.svg" class="close-btn" id="closePopup" />

    <h2 class="title">Start Free Trial</h2>
    <p class="desc">Complete the form to begin your trial. Our team will reach out to help you.</p>

    <form>
      <div class="row">
        <div class="input-box">
          <input type="text" required />
          <label>First Name</label>
        </div>

        <div class="input-box">
          <input type="text" required />
          <label>Last Name</label>
        </div>
      </div>

      <div class="row">
        <div class="input-box">
          <select required>
            <option value="" disabled selected></option>
            <option>Designer</option>
            <option>Developer</option>
            <option>Manager</option>
            <option>CEO</option>
          </select>
          <label>Job Title</label>
        </div>

        <div class="input-box">
          <input type="email" required />
          <label>Work Email</label>
        </div>
      </div>

      <div class="row">
        <div class="input-box">
          <input type="text" required />
          <label>Company</label>
        </div>

        <div class="input-box">
          <select required>
            <option value="" disabled selected></option>
            <option>1-10</option>
            <option>10-50</option>
            <option>50-200</option>
            <option>200+</option>
          </select>
          <label>Employees</label>
        </div>
      </div>

      <div class="row">
        <div class="input-box">
          <input type="tel" required />
          <label>Phone</label>
        </div>

        <div class="input-box">
          <select required>
            <option value="" disabled selected></option>
            <option>India</option>
            <option>United States</option>
            <option>UK</option>
            <option>UAE</option>
          </select>
          <label>Country / Region</label>
        </div>
      </div>

      <div class="input-box full">
        <select required>
          <option value="" disabled selected></option>
          <option>Customer Support Features</option>
          <option>Sales Dashboard</option>
          <option>Reports & Analytics</option>
        </select>
        <label>Choose your trial</label>
      </div>

      <div class="checkbox">
        <input type="checkbox" required />
        <span>I agree to the Terms & Services</span>
      </div>

      <button class="submit-btn">START MY FREE TRIAL</button>
    </form>
  </div>
</div>


<!-- business hub end -->

<!-- feature start -->

<section class="features-section">
  <div class="container ">
    <h2 class="crm-section-title" data-aos="fade-up">Common Challenges Businesses Face Today</h2>
    <p class="crm-section-desc " data-aos="fade-up" data-aos-delay="200">
      Managing leads across multiple tools causes lost opportunities, poor coordination, and weak decisions. Here are the challenges most teams deal with daily:
    </p>

    <div class="row justify-content-center">

      
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="feature-cards">
          <div class="icon-circle">
            <img src="./missed-leads.svg" height="30px" width="30px"></div>
          <h4 class="crm-small-title">Missed Leads & Poor Follow-Ups</h4>
<p class="crm-small-desc">Without a structured follow-up system, potential customers slip away, reducing conversions and affecting revenue.</p>

        </div>
      </div>

      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="feature-cards">
          <div class="icon-circle"><img src="./scattered-customer-data.svg" height="30px" width="30px"></div>
         <h4 class="crm-small-title">Scattered Customer Data</h4>
<p class="crm-small-desc">Customer information spread across multiple tools makes tracking conversations difficult and slows down productivity.</p>

        </div>
      </div>


      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="feature-cards">
          <div class="icon-circle"><img src="./lack-of-team-visibility.svg" height="30px" width="30px"></div>
          <h4 class="crm-small-title">Lack of Team Visibility</h4>
<p class="crm-small-desc">Without performance tracking, teams lose clarity on progress and priorities, struggle to identify bottlenecks, and miss opportunities to optimize productivity.</p>

        </div>
      </div>

      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="feature-cards">
         <div class="icon-circle"><img src="./manual-reports.svg" height="30px" width="30px"></div>
          <h4 class="crm-small-title">Manual Reports & Delayed Decisions</h4>
<p class="crm-small-desc">Manually collecting data wastes time and results in slow, reactive decisions instead of strategic growth planning.</p>

        </div>
      </div>

      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="feature-cards">
         <div class="icon-circle"><img src="./inconsistent.svg" height="30px" width="30px"></div>
          <h4 class="crm-small-title">Inconsistent Customer Experience</h4>
<p class="crm-small-desc">Unorganized processes lead to delayed responses and inconsistent service, impacting customer satisfaction.</p>

     
     
</div>
</div>

    </div>
  </div>
</section>

<!-- feature end -->

<!-- orbit start -->

<section class="orbit-section">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-lg-6">
        <h1 class="orbit-title">All Leads Connected Seamlessly in <span class="highlight">One CRM</span></h1>
        <p class="orbit-text">Stop switching between apps. Connect WhatsApp, Phone Calls & Website to capture every lead instantly without losing opportunities.</p>
        <a href="#" class="orbit-btn">Get Started</a>
      </div>

      <div class="col-lg-6">
        <div class="orbit-wrapper">

          <div class="center-logo">
            <img src="./inklidox-crm-logo.png">
          </div>

        
<svg class="orbit-lines">

  <line id="line1" x1="225" y1="40" x2="225" y2="225"></line>
  <circle class="moving-dot" style="offset-path: path('M225 40 L225 225'); animation-delay: 0.4s;"></circle>

  <line id="line2" x1="370" y1="330" x2="225" y2="225"></line>
  <circle class="moving-dot" style="offset-path: path('M370 330 L225 225'); animation-delay: 0.8s;"></circle>


  <line id="line3" x1="70" y1="350" x2="225" y2="225"></line>
  <circle class="moving-dot" style="offset-path: path('M70 350 L225 225'); animation-delay: 0.8s;"></circle>
</svg>


          <div class="orbit-rotation">
            <div class="orbit-item pos1" id="logo1">
              <img src="./whatsapp.svg">
              <p class="crm-small-desc">WhatsApp</p>
              <small>Integrate your WhatsApp seamlessly.</small>
            </div>

            <div class="orbit-item pos2" id="logo2">
              <img src="./browser.svg">
              <p class="crm-small-desc">Website</p>
              <small>Never lose online leads.</small>
            </div>

            <div class="orbit-item pos3" id="logo3">
              <img src="./mobile.svg">
              <p class="crm-small-desc">Phone Calls</p>
              <small>Capture calls in one place.</small>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- orbit end -->

<!-- case study start -->


       <section class="case-wrapper">
  <div class="case-heading">
    <h2 class="crm-section-title">Case Studies</h2>
    <p class="crm-section-desc">Crafting meaningful digital experiences through strategy and design.</p>
  </div>

  <div class="case-slides">
    <div class="case-slide">
      <div class="left"><img src="./crm-dashboard.png" /></div>
      <div class="right">
        <h3 class="crm-small-title">Dashboard Overview</h3>
        <p class="crm-small-desc crm-para-text">A dynamic analytics dashboard designed to help sales and marketing teams track performance in real time. The interface focuses on clarity, bringing together KPIs, revenue growth, and activity tracking in a single clean layout. Users can quickly identify trends, compare monthly progress, and monitor team results without manual reporting. The dashboard ensures faster decision-making and improves business visibility across departments. Built for both managers and executives who rely on instant insights.</p>
      </div>
    </div>

    <div class="case-slide">
      <div class="left"><img src="./crm-report.png" /></div>
      <div class="right">
        <h3 class="crm-small-title case-slide-head">Smart Reports</h3>
        <p class="crm-small-desc crm-para-text">A powerful reporting engine that automates the entire process of data compilation and formatting. Users can generate downloadable PDF and Excel reports within seconds, eliminating hours of manual work. The system provides accurate insights with customizable filters, allowing teams to analyze details at different levels. Interactive charts, comparison metrics, and real-time updates make reporting effortless and transparent. This solution significantly boosts productivity and operational efficiency.</p>
      </div>
    </div>

    <div class="case-slide">
      <div class="left"><img src="./crm-team.png" /></div>
      <div class="right">
        <h3 class="crm-small-title">Team Collaboration</h3>
        <p class="crm-small-desc crm-para-text">A centralized workspace designed to enhance communication and teamwork across multiple roles and departments. Team members can share updates, assign tasks, collaborate on projects, and track progress in real time. Built-in notifications and discussion threads ensure that every detail is captured and no task is missed. Managers can oversee workloads and timelines while employees stay aligned and informed. The experience creates a more connected, transparent, and productive team environment.</p>
      </div>
    </div>

    <div class="case-slide">
      <div class="left"><img src="./crm-performance.png" /></div>
      <div class="right">
        <h3 class="crm-small-title case-slide-head">Performance Tracking</h3>
        <p class="crm-small-desc crm-para-text">A complete performance monitoring system that evaluates employee goals, achievements, and productivity. Users can visualize performance trends through detailed charts and score-based evaluations. The platform helps managers identify strengths, areas for improvement, and training needs with real measurable data. With automated performance summaries and data-driven insights, businesses can make confident HR decisions. The tool builds a culture of accountability and growth within the organization.</p>
      </div>
    </div>
  </div>
</section>

<!-- case study end -->

<!-- count start -->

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

<!-- count end -->

<!-- price start -->

<section class="pricing-section">
  <div class="container">
    <h2 class="crm-section-title">Our Best Pricing</h2>
    <p class="crm-section-desc">Finos provides online payment solutions, including credit card processing, digital wallets, and banking services.</p>

    <div class="row">

      <!-- Card 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="pricing-card pink">
          <span class="plan-label">Basic Plan</span>
          <h3 class="price">$ 29.00</h3>
          <ul class="features">
            <li>1 team</li>
            <li>Schedule meetings as a team</li>
            <li>Round-Robin, Fixed Round-Robin</li>
            <li>Collective Events</li>
            <li>Advanced Routing Forms</li>
          </ul>
                 <a href="#" class="btn-started">Get Started</a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="pricing-card blue">
          <span class="plan-label">Executive Pro</span>
          <h3 class="price">$ 120.00</h3>
          <ul class="features">
            <li>1 team</li>
            <li>Schedule meetings as a team</li>
            <li>Round-Robin, Fixed Round-Robin</li>
            <li>Collective Events</li>
            <li>Advanced Routing Forms</li>
          </ul>
                 <a href="#" class="btn-started">Get Started</a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="pricing-card pink">
          <span class="plan-label">Executive Plan</span>
          <h3 class="price">$ 90.00</h3>
          <ul class="features">
            <li>1 team</li>
            <li>Schedule meetings as a team</li>
            <li>Round-Robin, Fixed Round-Robin</li>
            <li>Collective Events</li>
            <li>Advanced Routing Forms</li>
          </ul>
            <a href="#" class="btn-started">Get Started</a>
        </div>
        
      </div>

    </div>
  </div>
</section>

</section>       





  
 
   </main>
    
   


        <?php include('includes/footer.php'); ?>
        
        <?php include('includes/script.php'); ?>
      
        <script>



  const openPopup = document.getElementById("openPopup");
  const popupOverlay = document.getElementById("popupOverlay");
  const closePopup = document.getElementById("closePopup");

  openPopup.addEventListener("click", () => {
    popupOverlay.style.display = "flex";
  });

  closePopup.addEventListener("click", () => {
    popupOverlay.style.display = "none";
  });

  
  popupOverlay.addEventListener("click", (e) => {
    if (e.target === popupOverlay) {
      popupOverlay.style.display = "none";
    }
  });



          </script>

    </body>
</html>