<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $news_id = $_GET['delete_id'];
    mysqli_query($conn, "UPDATE news SET deleted = 1 WHERE id = $news_id");
    header("Location: dashboard.php?action=view_news");
    exit();
}

if (isset($_POST['add_category'])) {
    $cat_name = $_POST['category_name'];
    mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$cat_name')");
    header("Location: dashboard.php?action=view_categories");
    exit();
}

if (isset($_POST['add_news'])) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $category_id = $_POST['category_id'];
    $user_id = $_SESSION['user_id'];
    
    $image_name = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image_name);
    
    mysqli_query($conn, "INSERT INTO news (title, details, image, category_id, user_id) VALUES ('$title', '$details', '$image_name', $category_id, $user_id)");
    header("Location: dashboard.php?action=view_news");
    exit();
}

if (isset($_POST['update_news'])) {
    $news_id = $_POST['news_id'];
    $title = $_POST['title'];
    $details = $_POST['details'];
    $category_id = $_POST['category_id'];
    
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image_name);
        mysqli_query($conn, "UPDATE news SET title='$title', details='$details', image='$image_name', category_id=$category_id WHERE id=$news_id");
    } else {
        mysqli_query($conn, "UPDATE news SET title='$title', details='$details', category_id=$category_id WHERE id=$news_id");
    }
    header("Location: dashboard.php?action=view_news");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : 'view_news';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
</head>
<body>

    <table width="100%" border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td width="20%" valign="top">
                <h3>نظام الأخبار</h3>
                <p>مرحباً: <?php echo $_SESSION['user_name']; ?></p>
                <hr>
                <ul>
                    <li><a href="dashboard.php?action=add_category">إضافة فئة</a></li>
                    <li><a href="dashboard.php?action=view_categories">عرض الفئات</a></li>
                    <li><a href="dashboard.php?action=add_news">إضافة خبر</a></li>
                    <li><a href="dashboard.php?action=view_news">عرض جميع الأخبار</a></li>
                    <li><a href="dashboard.php?action=deleted_news">عرض الأخبار المحذوفة</a></li>
                    <li><a href="logout.php">تسجيل الخروج</a></li>
                </ul>
            </td>
            
            <td width="80%" valign="top">
                
                <?php if ($action == 'add_category'): ?>
                    <h2>إضافة فئة جديدة</h2>
                    <form action="dashboard.php" method="POST">
                        <label>اسم الفئة:</label>
                        <input type="text" name="category_name" required><br><br>
                        <input type="submit" name="add_category" value="حفظ الفئة">
                    </form>

                <?php elseif ($action == 'view_categories'): ?>
                    <h2>عرض الفئات المخزنة</h2>
                    <table border="1" width="100%" cellpadding="5">
                        <tr>
                            <th>رقم الفئة</th>
                            <th>اسم الفئة</th>
                        </tr>
                        <?php
                        $cats = mysqli_query($conn, "SELECT * FROM categories");
                        while ($row = mysqli_fetch_assoc($cats)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['category_name']}</td>
                                  </tr>";
                        }
                        ?>
                    </table>

                <?php elseif ($action == 'add_news'): ?>
                    <h2>إضافة خبر جديد</h2>
                    <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                        <label>عنوان الخبر:</label><br>
                        <input type="text" name="title" required><br><br>
                        
                        <label>الفئة:</label><br>
                        <select name="category_id" required>
                            <option value="">اختر الفئة</option>
                            <?php
                            $cats = mysqli_query($conn, "SELECT * FROM categories");
                            while($c = mysqli_fetch_assoc($cats)) {
                                echo "<option value='{$c['id']}'>{$c['category_name']}</option>";
                            }
                            ?>
                        </select><br><br>
                        
                        <label>تفاصيل الخبر:</label><br>
                        <textarea name="details" rows="5" cols="40" required></textarea><br><br>
                        
                        <label>صورة الخبر:</label><br>
                        <input type="file" name="image" required><br><br>
                        
                        <input type="submit" name="add_news" value="نشر الخبر">
                    </form>

                <?php elseif ($action == 'view_news'): ?>
                    <h2>عرض جميع الأخبار النشطة</h2>
                    <table border="1" width="100%" cellpadding="5">
                        <tr>
                            <th>الصورة</th>
                            <th>العنوان</th>
                            <th>الفئة</th>
                            <th>العمليات</th>
                        </tr>
                        <?php
                        $news = mysqli_query($conn, "SELECT news.*, categories.category_name FROM news 
                                                     JOIN categories ON news.category_id = categories.id 
                                                     WHERE news.deleted = 0");
                        while ($row = mysqli_fetch_assoc($news)) {
                            echo "<tr>
                                    <td><img src='uploads/{$row['image']}' width='80'></td>
                                    <td>{$row['title']}</td>
                                    <td>{$row['category_name']}</td>
                                    <td>
                                        <a href='dashboard.php?action=edit_news&id={$row['id']}'>تعديل</a> | 
                                        <a href='dashboard.php?delete_id={$row['id']}'>حذف</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </table>

                <?php elseif ($action == 'edit_news' && isset($_GET['id'])): ?>
                    <?php
                    $edit_id = $_GET['id'];
                    $news_res = mysqli_query($conn, "SELECT * FROM news WHERE id = $edit_id");
                    $current_news = mysqli_fetch_assoc($news_res);
                    ?>
                    <h2>تعديل الخبر</h2>
                    <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="news_id" value="<?php echo $current_news['id']; ?>">
                        
                        <label>عنوان الخبر:</label><br>
                        <input type="text" name="title" value="<?php echo $current_news['title']; ?>" required><br><br>
                        
                        <label>الفئة:</label><br>
                        <select name="category_id" required>
                            <?php
                            $cats = mysqli_query($conn, "SELECT * FROM categories");
                            while($c = mysqli_fetch_assoc($cats)) {
                                $selected = $c['id'] == $current_news['category_id'] ? 'selected' : '';
                                echo "<option value='{$c['id']}' $selected>{$c['category_name']}</option>";
                            }
                            ?>
                        </select><br><br>
                        
                        <label>تفاصيل الخبر:</label><br>
                        <textarea name="details" rows="5" cols="40" required><?php echo $current_news['details']; ?></textarea><br><br>
                        
                        <label>صورة الخبر (اختياري):</label><br>
                        <input type="file" name="image"><br>
                        <img src="uploads/<?php echo $current_news['image']; ?>" width="80"><br><br>
                        
                        <input type="submit" name="update_news" value="تحديث البيانات">
                    </form>

                <?php elseif ($action == 'deleted_news'): ?>
                    <h2>عرض الأخبار المحذوفة</h2>
                    <table border="1" width="100%" cellpadding="5">
                        <tr>
                            <th>الصورة</th>
                            <th>العنوان</th>
                            <th>الفئة</th>
                        </tr>
                        <?php
                        $news = mysqli_query($conn, "SELECT news.*, categories.category_name FROM news 
                                                     JOIN categories ON news.category_id = categories.id 
                                                     WHERE news.deleted = 1");
                        while ($row = mysqli_fetch_assoc($news)) {
                            echo "<tr>
                                    <td><img src='uploads/{$row['image']}' width='80'></td>
                                    <td>{$row['title']}</td>
                                    <td>{$row['category_name']}</td>
                                  </tr>";
                        }
                        ?>
                    </table>
                <?php endif; ?>

            </td>
        </tr>
    </table>

</body>
</html>