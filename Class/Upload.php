<?php

class Upload {
    public function uploadimage($file) {
        if (!is_array($file) || empty($file['name']) || empty($file['tmp_name'])) {
            return 'No valid image file provided.';
        }

        $target_dir = "Resources/Images/";

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0775, true);
        }

        $filetype = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($filetype, $allowedExtensions, true)) {
            return 'Unsupported image file type.';
        }

        $name = date("YmdHis") . '_' . bin2hex(random_bytes(4));
        $target_file = $target_dir . $name . '.' . $filetype;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            return 'Image Uploaded';
        }

        return 'Image not Uploaded';
    }
}