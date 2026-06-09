<?php
require_once 'inc/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = trim($_POST['user-name'] ?? '');
    $phone = trim($_POST['tel-number'] ?? '');
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Введите имя';
    }
    
    if (empty($phone)) {
        $errors[] = 'Введите номер телефона';
    }
    
    $photo_name = null;
    
    if (isset($_FILES['download']) && $_FILES['download']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['download']['tmp_name'];
        $original_name = $_FILES['download']['name'];
        $file_ext = pathinfo($original_name, PATHINFO_EXTENSION);
        
        // Разрешенные расширения
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_ext), $allowed)) {
            // Генерируем уникальное имя файла
            $photo_name = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $upload_path = 'upload/' . $photo_name;
            
            if (!move_uploaded_file($file_tmp, $upload_path)) {
                $photo_name = null;
            }
        }
    }
    
    if (empty($errors)) {
        $query = "INSERT INTO `feedback` (`name`, `phone`, `photo`) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, 'sss', $name, $phone, $photo_name);
        
        if (mysqli_stmt_execute($stmt)) {
            // Успешно — перенаправляем на страницу "спасибо"
            header('Location: answer.php');
            exit();
        } else {
            $errors[] = 'Ошибка базы данных: ' . mysqli_error($connect);
        }
    }
    
    if (!empty($errors)) {
        echo '<h3>Ошибки:</h3><ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul><a href="javascript:history.back()">Назад</a>';
    }
    
} else {
    header('Location: index2.php');
    exit();
}
?>