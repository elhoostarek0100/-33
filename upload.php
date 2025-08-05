<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $targetDir = "uploads/";

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'pdf', 'docx'];

    if (!in_array($fileType, $allowedTypes)) {
        echo "❌ هذا النوع من الملفات غير مدعوم.";
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $listFile = 'file_list.json';
            $existing = [];

            if (file_exists($listFile)) {
                $existing = json_decode(file_get_contents($listFile), true);
            }

            if (!in_array($fileName, $existing)) {
                $existing[] = $fileName;
                file_put_contents($listFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }

            echo "✅ تم رفع الملف بنجاح.";
        } else {
            echo "❌ حدث خطأ أثناء رفع الملف.";
        }
    }
}
?>
