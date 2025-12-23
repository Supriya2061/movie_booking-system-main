<?php
// footer.php - fixed layout footer
?>

<style>
/* GLOBAL FIX (applied automatically) */
html, body {
    height: 100%;
    margin: 0;
}
.footer-area {
    width: 100%;
    background-color: #1f2937;
    color: #e5e7eb;
    padding: 18px 22px;
    font-size: 14px;

    display: flex;
    flex-direction: column;   /* ⭐ ADD THIS */
    justify-content: center;
    align-items: center;
    text-align: center;

    border-top: 1px solid #374151;
    box-shadow: 0 -2px 10px rgba(0,0,0,0.15);
}

@media (max-width: 600px) {
    .footer-area {
        flex-direction: column;
    }
}

</style>


<!-- FOOTER -->
<footer class="footer-area">
    <div class="footer-left">
        © <?php echo date('Y'); ?> Cineflix - Movie Booking System
    </div>

    <div class="footer-center">
        All Rights Reserved | College Project
    </div>
</footer>



