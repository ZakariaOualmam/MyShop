<?php
http_response_code(403);
require_once 'includes/header.php';
?>

<div class="container">
    <div class="error-page">
        <h1>403 - Forbidden</h1>
        <p>Sorry, you don't have permission to access this page.</p>
        <a href="index.php" class="btn btn-primary">Go to Homepage</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
