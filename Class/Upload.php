<?php
class Upload {
    public function uploadimage($file) {
        $target_dir = "Resources/Images/";
        
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $name = date("YmdHis");
        $filetype = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $target_file = $target_dir . $name . '.' . $filetype;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            return 'Image Uploaded';
        } else {
            return 'Image not Uploaded';
        }
    }
}
?>