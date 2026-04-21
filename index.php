<?php
$p = basename($_GET['page'] ?? 'home');
$allowed = ['home','services','about','faq','contact','accounts','lookups','transactions','registry'];

if (!in_array($p, $allowed)) $p = 'home';

define('BASE_PATH', __DIR__);

include 'includes/header.php';
?>

<main>
    <?php include "pages/{$p}.php"; ?>
</main>

<?php include 'includes/footer.php'; ?>