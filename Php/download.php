<?php
// Include database configuration
include '../config/config.php';

// Check if resource_id is provided
if (isset($_GET['resource_id'])) {

    // Sanitize input
    $id = intval($_GET['resource_id']);

    // Prepare SQL statement
    $query = $con->prepare("SELECT file_url, title FROM resource WHERE resource_id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $file = '../uploads/' . $row['file_url'];
        $filename = basename($file);

        if (file_exists($file)) {

            // Get file extension
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            // Set appropriate content type
            $mimeTypes = [
                'mp4' => 'video/mp4',
                'mov' => 'video/quicktime',
                'avi' => 'video/x-msvideo',
                'mkv' => 'video/x-matroska',
                'webm' => 'video/webm',
                'pdf' => 'application/pdf',
                'zip' => 'application/zip',
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                // Add more as needed
            ];

            // Use default if unknown
            $contentType = isset($mimeTypes[$extension]) ? $mimeTypes[$extension] : 'application/octet-stream';

            // Send headers
            header('Content-Description: File Transfer');
            header('Content-Type: ' . $contentType);
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));

            // Output file
            readfile($file);
            exit;

        } else {
            echo "<h2>File not found.</h2>";
            echo "<p>The file might have been moved or deleted from the server.</p>";
        }

    } else {
        echo "<h2>Invalid Resource</h2>";
        echo "<p>No resource found for the given ID.</p>";
    }

} else {
    echo "<h2>No Resource Specified</h2>";
    echo "<p>Please provide a resource ID to download.</p>";
}
?>
