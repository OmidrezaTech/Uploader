<?php
$base_dir = "C:/ServerFiles/";

header('Content-Type: application/json');

$response = [
    'overall_status' => 'error',
    'overall_message' => '',
    'files' => []
];

if(isset($_POST["folderName"]) && isset($_FILES["files"])) {

    $folder_name = trim(basename($_POST["folderName"]));

    if (empty($folder_name)) {
        $response['overall_message'] = "نام پوشه وارد نشده است.";
        echo json_encode($response);
        exit();
    }

    $target_dir = $base_dir . $folder_name . "/";

    if (!file_exists($target_dir)) {
        if (!mkdir($target_dir, 0777, true)) {
            $response['overall_message'] = "خطا: امکان ساخت پوشه در سرور وجود ندارد.";
            echo json_encode($response);
            exit();
        }
    }

    $total_files = count($_FILES['files']['name']);
    $uploaded_count = 0;
    $error_count = 0;

    for($i = 0; $i < $total_files; $i++) {

        $fileName = basename($_FILES["files"]["name"][$i]);
        $target_file = $target_dir . $fileName;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $file_result = ['name' => $fileName, 'status' => 'error', 'message' => ''];

        if ($_FILES["files"]["error"][$i] > 0) {
            $file_result['message'] = "خطای عمومی فایل.";
        } elseif (file_exists($target_file)) {
            $file_result['message'] = "فایل تکراری است.";
        } elseif ($_FILES["files"]["size"][$i] > 5000000000) {
            $file_result['message'] = "حجم فایل زیاد است.";
        } else {
            $allowed_types = array("jpg", "png", "jpeg", "gif", "pdf", "docx", "doc", "zip", "rar", "txt");
            if(!in_array($imageFileType, $allowed_types)) {
                $file_result['message'] = "فرمت فایل مجاز نیست.";
            } else {
                // آپلود فایل
                if (move_uploaded_file($_FILES["files"]["tmp_name"][$i], $target_file)) {
                    $file_result['status'] = 'success';
                    $file_result['message'] = 'موفق';
                    $uploaded_count++;
                } else {
                    $file_result['message'] = "خطا در ذخیره سازی.";
                }
            }
        }

        $response['files'][] = $file_result;
        if ($file_result['status'] === 'error') $error_count++;
    }

    if ($uploaded_count > 0) {
        $response['overall_status'] = 'success';
        $response['overall_message'] = "عملیات آپلود به پایان رسید.";
    } else {
        $response['overall_message'] = "هیچ فایلی با موفقیت آپلود نشد.";
    }

} else {
    $response['overall_message'] = "داده‌ای ارسال نشده است.";
}

echo json_encode($response);