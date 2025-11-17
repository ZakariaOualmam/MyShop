<?php
http_response_code(500);
require_once 'includes/header.php';
?>

<div class="container">
    <div class="error-page">
        <h1>500 - Internal Server Error</h1>
        <p>Something went wrong on our end. We're working to fix the problem.</p>
        <a href="index.php" class="btn btn-primary">Go to Homepage</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
