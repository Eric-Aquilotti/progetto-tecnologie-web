<?php
/**
 * Handle file upload for lost/found items
 * 
 * @param array $file The $_FILES['photo'] array
 * @param string $prefix Prefix for the filename (e.g., 'lost_' or 'found_')
 * @param bool $required Whether the photo is required
 * @return array Returns ['success' => bool, 'path' => string|null, 'error' => string|null]
 */
function handleImageUpload($file, $prefix = 'item_', $required = false)
{
    // Check if file was uploaded
    if (!isset($file) || $file['name'] === '') {
        if ($required) {
            return ['success' => false, 'path' => null, 'error' => 'La foto è obbligatoria.'];
        }
        return ['success' => true, 'path' => null, 'error' => null];
    }

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "L'immagine è troppo grande (supera il limite del server). Prova con una foto più leggera.",
            UPLOAD_ERR_PARTIAL => "Caricamento interrotto. Riprova.",
            UPLOAD_ERR_NO_FILE => $required ? 'La foto è obbligatoria.' : null,
            default => "Errore sconosciuto durante il caricamento (codice: {$file['error']})."
        };
        
        if ($errorMsg) {
            return ['success' => false, 'path' => null, 'error' => $errorMsg];
        }
        return ['success' => true, 'path' => null, 'error' => null];
    }

    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileTmpPath = $file['tmp_name'];
    $fileType = mime_content_type($fileTmpPath);

    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'path' => null, 'error' => 'Formato file non supportato. Usa JPG, PNG, GIF o WEBP.'];
    }

    // Create upload directory if it doesn't exist
    $baseDir = dirname(__DIR__);
    $uploadDir = $baseDir . '/assets/uploads/';
    $dbDir = 'assets/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate unique filename
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid($prefix, true) . '.' . $fileExtension;
    $destPath = $uploadDir . $newFileName;
    $dbPath = $dbDir . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($fileTmpPath, $destPath)) {
        return ['success' => true, 'path' => $dbPath, 'error' => null];
    } else {
        return ['success' => false, 'path' => null, 'error' => "Errore durante il salvataggio dell'immagine."];
    }
}
?>
