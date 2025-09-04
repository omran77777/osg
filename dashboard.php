<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require 'config.php';
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }

$totalMessages = $conn->query("SELECT COUNT(*) AS c FROM messages")->fetch_assoc()['c'] ?? 0;
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
// التحقق من تسجيل الدخول


// إحصائيات الرسائل والمشاريع والزيارات
$totalProjects = $conn->query("SELECT COUNT(*) AS c FROM projects")->fetch_assoc()['c'] ?? 0;
$totalMessages = $conn->query("SELECT COUNT(*) AS c FROM messages")->fetch_assoc()['c'] ?? 0;
$totalVisits   = $conn->query("SELECT COUNT(*) AS c FROM visits")->fetch_assoc()['c'] ?? 0;

// جلب كل الرسائل
$messagesResult = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");

// إضافة مشروع
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $imageName = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['image']['name']);
        if(!is_dir('uploads')) mkdir('uploads', 0755, true);
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $imageName);
        $image = $imageName;
    }

    $stmt = $conn->prepare("INSERT INTO projects (title, description, image, link, category, price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $title, $description, $image, $link, $category, $price);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php?added=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة تحكم البورتفوليو</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root { --primary: #007bff; --secondary: #6c757d; --success: #28a745; --danger: #dc3545; --light: #f8f9fa; --dark: #343a40; }
body { font-family: "Cairo", Arial, sans-serif; background: var(--light); margin: 0; direction: rtl; }
.navbar { display: flex; justify-content: space-between; align-items: center; background: var(--primary); padding: 15px 25px; color: #fff; }
.navbar .logo { font-size: 1.5em; font-weight: bold; }
.navbar .admin-info { display: flex; align-items: center; gap: 12px; }
.navbar .admin-info img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; }
.navbar .admin-info span { font-weight: 600; }
.navbar .logout { background: var(--danger); color: #fff; padding: 6px 12px; border-radius: 8px; text-decoration: none; transition: background 0.3s; }
.navbar .logout:hover { background: #a71d2a; }

.container { width: 90%; margin: 25px auto; }
/* إحصائيات */
.stats { display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-around; margin-bottom: 30px; }
.stat-card { flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s; }
.stat-card:hover { transform: translateY(-5px); }
.stat-card i { font-size: 2em; color: var(--primary); }
.stat-card h2 { font-size: 2em; margin: 10px 0; color: var(--dark); }
.stat-card p { color: var(--secondary); }

/* رسائل */
.messages { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 30px; }
.msg-card { border-bottom: 1px solid #eee; padding: 10px 0; }
.msg-card:last-child { border-bottom: none; }
.msg-card h4 { margin: 0; color: var(--primary); }
.msg-card p { margin: 5px 0; }

/* إضافة مشروع */
.form-add { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 30px; }
.form-add input, .form-add textarea, .form-add button { width: 100%; margin: 10px 0; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
.form-add button { background: var(--primary); color: white; border: none; font-size: 1em; cursor: pointer; }
.form-add button:hover { background: #0056b3; }

/* المشاريع */
.projects { display: grid; grid-template-columns: repeat(auto-fill,minmax(280px,1fr)); gap: 20px; }
.card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 15px; text-align: center; transition: transform 0.3s; }
.card:hover { transform: translateY(-5px); }
.card img { max-width: 100%; height: 180px; object-fit: cover; border-radius: 12px; }
.card h3 { margin: 10px 0; }
.card .delete { color: var(--danger); font-weight: bold; text-decoration: none; cursor:pointer; display:inline-block; margin-top:8px; }
.toast { position: fixed; bottom: 20px; right: 20px; background: var(--success); color: #fff; padding: 15px 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); font-weight: 600; z-index: 9999; opacity: 0; transition: opacity 0.5s, transform 0.5s; }
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">لوحة التحكم</div>
    <div class="admin-info" style="position: relative;">
        <!-- صورة Admin بشكل دائري مع إطار تراكب -->
        <div style="position: relative; width: 50px; height: 50px;">
            <img src="Photos/main.jpg" alt="Admin Photo" style="
                width: 100%;
                height: 100%;
                border-radius: 50%;
                object-fit: cover;
                border: 3px solid var(--white-color);
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                transition: transform 0.3s;
            ">
            <span style="
                position: absolute;
                bottom: -5px;
                right: -5px;
                width: 12px;
                height: 12px;
                background: var(--success);
                border: 2px solid var(--white-color);
                border-radius: 50%;
                box-shadow: 0 0 5px rgba(0,0,0,0.2);
            " title="متصل"></span>
        </div>
        <span style="margin-right:10px; font-weight:600;">مرحبا، Admin</span>
        <a href="logout.php" class="logout">خروج</a>
    </div>
</div>
<div class="container">

  <!-- إحصائيات -->
  <div class="stats">
    <div class="stat-card">
      <i class="fas fa-folder-open"></i>
      <h2><?= $totalProjects ?></h2>
      <p>عدد المشاريع</p>
    </div>
    <div class="stat-card">
      <i class="fas fa-envelope"></i>
      <h2><?= $totalMessages ?></h2>
      <p>عدد الرسائل</p>
    </div>
    <div class="stat-card">
      <i class="fas fa-eye"></i>
      <h2><?= $totalVisits ?></h2>
      <p>عدد الزيارات</p>
    </div>
  </div>

  <!-- الرسائل -->
  <!-- الرسائل -->
<h2>📩 الرسائل الواردة (<?= $totalMessages ?>)</h2>
<div class="messages">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="msg-card" id="msg-<?= $row['id'] ?>">
        <h4><?= htmlspecialchars($row['name']) ?> (<?= htmlspecialchars($row['email']) ?>)</h4>
        <p><?= htmlspecialchars($row['message']) ?></p>
        <small><?= $row['created_at'] ?></small>
        <br>
        <!-- زر الحذف -->
        <span class="delete-msg" data-id="<?= $row['id'] ?>" title="حذف الرسالة" 
              style="color:var(--danger); cursor:pointer; display:inline-block; margin-top:8px;">
            <i class="fas fa-trash"></i> حذف
        </span>
    </div>
    <?php endwhile; ?>
</div>
<script>
// حذف المشروع بدون إعادة تحميل الصفحة
document.querySelectorAll('.delete').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.preventDefault();
        const id = this.dataset.id;
        if(confirm("هل أنت متأكد من حذف المشروع؟")){
            fetch("delete_project.php?id=" + id)
            .then(res => res.text())
            .then(res => {
                if(res === "success"){
                    this.closest('.card').remove();
                    showToast("✅ تم حذف المشروع بنجاح!");
                } else {
                    alert("حدث خطأ أثناء الحذف!");
                }
            });
        }
    });
});

// حذف الرسائل مع توست نجاح
document.querySelectorAll('.delete-msg').forEach(btn => {
    btn.addEventListener('click', function(){
        const id = this.dataset.id;
        if(confirm("هل تريد حذف هذه الرسالة؟")){
            fetch("delete_message.php?id=" + id)
            .then(res => res.text())
            .then(data => {
                if(data === "success"){
                    document.getElementById("msg-" + id).remove();
                    showToast("✅ تم حذف الرسالة بنجاح!");
                } else {
                    alert("❌ حدث خطأ أثناء الحذف");
                }
            });
        }
    });
});

// دالة عرض التوست
function showToast(message){
    const toast = document.createElement('div');
    toast.classList.add('toast');
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => { 
        toast.style.opacity = '1'; 
        toast.style.transform = 'translateY(-10px)'; 
    }, 100);
    setTimeout(() => { 
        toast.style.opacity = '0'; 
        toast.style.transform = 'translateY(0)'; 
        setTimeout(() => toast.remove(), 500); 
    }, 3000);
}
</script>

  <!-- إضافة مشروع -->
  <form method="POST" enctype="multipart/form-data" class="form-add">
      <input type="text" name="title" placeholder="عنوان المشروع" required>
      <textarea name="description" placeholder="وصف المشروع" required></textarea>
      <input type="text" name="link" placeholder="رابط المشروع">
      <input type="text" name="category" placeholder="تصنيف المشروع">
      <input type="text" name="price" placeholder="السعر">
      <input type="file" name="image" accept="image/*">
      <button type="submit" name="add">إضافة مشروع</button>
  </form>

  <!-- المشاريع -->
  <div class="projects">
      <?php
      $projectsResult = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
      while($row = $projectsResult->fetch_assoc()){
          echo '<div class="card">
                  <img src="uploads/'.$row['image'].'" alt="'.$row['title'].'">
                  <h3>'.$row['title'].'</h3>
                  <p>'.$row['description'].'</p>
                  <p>تصنيف: '.$row['category'].' | السعر: '.$row['price'].'</p>
                  <a href="'.$row['link'].'" target="_blank">زيارة المشروع</a><br>
                  <span class="delete" data-id="'.$row['id'].'">حذف</span>
                </div>';
      }
      ?>
  </div>
</div>

<?php if(isset($_GET['added'])): ?>
<script>
const toast = document.createElement('div');
toast.classList.add('toast');
toast.innerHTML = "✅ تم رفع المشروع بنجاح! 🎉";
document.body.appendChild(toast);
setTimeout(() => { toast.style.opacity = '1'; toast.style.transform = 'translateY(-10px)'; }, 100);
setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(0)'; setTimeout(() => toast.remove(), 500); }, 5000);
</script>
<?php endif; ?>

<script>
// حذف المشروع بدون إعادة تحميل الصفحة
document.querySelectorAll('.delete').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.preventDefault();
        const id = this.dataset.id;
        if(confirm("هل أنت متأكد من حذف المشروع؟")){
            fetch("delete_project.php?id=" + id)
            .then(res => res.text())
            .then(res => {
                if(res === "success"){
                    this.closest('.card').remove();
                } else {
                    alert("حدث خطأ أثناء الحذف!");
                }
            });
        }
    });
});

</script>

</body>
</html>
