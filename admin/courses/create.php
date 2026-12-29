<?php 
    include __DIR__ .'/../../includes/header.php';
    include __DIR__ .'/../../config/database.php';
?>

<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/../../includes/navbar.php'; ?>
        </div>

        <main class=" main-content  flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">
            
        </main>



    </div>

</div>