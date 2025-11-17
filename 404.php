<?php
http_response_code(404);
require_once 'includes/header.php';
?>

<div class="container">
    <div class="error-page">
        <h1>404 - Page Not Found</h1>
        <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
        <a href="index.php" class="btn btn-primary">Go to Homepage</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
