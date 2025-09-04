<?php include "config.php"; 

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Imran Portfolio</title>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/2d3b67b0d0.js" crossorigin="anonymous"></script>

<!-- CSS -->
<link rel="stylesheet" href="CSS/style.css">
</head>
<style>
    
</style>
<body>

<!-- Header -->
<header id="header">
    <a href="#" class="header-title">Imran</a>
    <nav class="navigation">
        <a href="#main">Home</a>
        <a href="#Services">Services</a>
        <a href="#About">About</a>
        <a href="#Portfoilo">Portfolio</a>
        <a href="#Contact">Contact</a>
    </nav>
</header>

<!-- Main Section -->
<section class="main" id="main">
    <div class="main-content">
        <h1>Hello, I am Imran <br><span>Graphic Designer</span></h1>
        <p>I create modern, creative designs for logos, branding, and social media visuals. Let’s make your brand stand out!</p>
        <a href="#Contact" class="main-btn">Contact Me</a>
    </div>
    <div class="main-image">
        <img src="Photos/main.jpg" alt="Main Image">
    </div>
</section>
<!-- About Section -->
<section id="About">
    <div class="about-image">
        <img src="Photos/about.jpg" alt="About Image">
    </div>
    <div class="about-content">
        <h2>About Me</h2>
        <p>My name is Imran, a passionate graphic designer. I focus on creative solutions for branding, logo design, and digital media to help businesses shine.</p>
    </div>
</section>
<!-- Services Section -->
<section class="Services" id="Services">
    <h2 class="title">My Services</h2>
    <div class="services-content">
        <div class="card"><i class="fas fa-palette"></i><h3>Logo Design</h3><p>Unique, professional logos for your brand identity.</p></div>
        <div class="card"><i class="fas fa-camera"></i><h3>Photography</h3><p>High-quality photos for all purposes, creative shots included.</p></div>
        <div class="card"><i class="fas fa-edit"></i><h3>Photo Editing</h3><p>Retouching and editing to create stunning visuals.</p></div>
    </div>
</section>

<!-- Portfolio Section -->

<section class="Services" id="Portfoilo">
        <h2 class="title">My Portfolio</h2>

    <!-- Filter Buttons -->
    <div class="filter-btns">
        <button type="button" class="btn active" data-filter="all">All</button>
        <button type="button" class="btn" data-filter="logo">Logo</button>
        <button type="button" class="btn" data-filter="brand">Brand</button>
        <button type="button" class="btn" data-filter="social">Social Media</button>
    </div>

    <!-- Projects Grid -->
<!-- Projects Grid -->
    <div class="cards-grid">
        <?php
        // عرض المشاريع من قاعدة البيانات
        $result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
        while($row = $result->fetch_assoc()):
            $imgPath = 'uploads/' . $row['image'];
            if(!file_exists($imgPath) || empty($row['image'])) {
                $imgPath = 'Photos/default.jpg';
            }
        ?>
        <div class="card-item <?php echo htmlspecialchars($row['category']); ?>">
            <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            <div class="card-info">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p>Price: <?php echo htmlspecialchars($row['price']); ?></p>
                <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank" class="card-btn">View</a>
            </div>
        </div>
        <?php endwhile; ?>
</div>
    <div class="cards-grid">
        <div class="card-item logo">
            <img src="Photos/work1.jpg" alt="Logo Design">
            <div class="card-info">
                <h3>Logo Design</h3>
                <p>Price: $50</p>
                <a href="#" class="card-btn">View</a>
            </div>
        </div>
        <div class="card-item brand">
            <img src="Photos/work2.jpg" alt="Brand Identity">
            <div class="card-info">
                <h3>Brand Identity</h3>
                <p>Price: $120</p>
                <a href="#" class="card-btn">View</a>
            </div>
        </div>
        <div class="card-item social">
            <img src="Photos/Work3.jpg" alt="Social Media">
            <div class="card-info">
                <h3>Social Media</h3>
                <p>Price: $40</p>
                <a href="#" class="card-btn">View</a>
            </div>
        </div>
    </div>
</section

 -->
<section id="Contact" style="margin-bottom: 50px;">
    <h2 class="title">Contact Me</h2>
    <br>
    <br>
    <br>

    <div class="contact-cards">
        <div class="card2"><i class="fas fa-map-marker-alt"></i><h3>Address</h3><p>Sudan - WadiHalfa</p></div>
        <div class="card2"><i class="fas fa-phone"></i><h3>Phone</h3><p>0126018129</p></div>
        <div class="card2"><i class="fas fa-envelope"></i><h3>Email</h3><p style="font-size: 12px;">imranmustafinho@gmail.com</p></div>
    </div>

<div class="form">
  <form id="contactForm">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="message" placeholder="Message" rows="5" required></textarea>
    <input type="submit" value="Send">
  </form>
</div>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
  e.preventDefault();
  const formData = new FormData(this);

  fetch("save_message.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    if(data === "success"){
      alert("✅ تم إرسال رسالتك بنجاح");
      this.reset();
    } else {
      alert("❌ حدث خطأ أثناء الإرسال");
    }
  })
  .catch(() => alert("⚠️ لا يمكن الاتصال بالسيرفر"));
});
</script>


</section>
<footer>
    <div class="logo">OMRAN</div>
    <p>Creative solutions and digital design for modern businesses.</p>

    <div class="social-icons">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-linkedin-in"></i></a>
      <a href="#"><i class="fab fa-behance"></i></a>
    </div>

    <div class="bottom-text">© 2025 Omran. All Rights Reserved.</div>
  </footer>

<!-- JS for Filter -->
<script>
const filterBtns = document.querySelectorAll('.filter-btns .btn');
const cards = document.querySelectorAll('.cards-grid .card-item');

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;
        cards.forEach(card => {
            if(filter === 'all' || card.classList.contains(filter)){
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>
</body>
</html>
