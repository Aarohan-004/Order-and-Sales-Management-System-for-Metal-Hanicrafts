<?php
// includes/footer.php
$is_admin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
?>

<?php if (!$is_admin): ?>
<footer class="mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><?php echo defined('APP_NAME') ? APP_NAME : 'Handicraft Store'; ?></h5>
                <p class="small">Preserving the ancient art of Nepalese metal craftsmanship. We bring authentic statues, singing bowls, and ritual items directly from Patan to the world.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop Collection</a></li>
                    <li><a href="cart.php">My Cart</a></li>
                    <li><a href="login.php">Login / Register</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Contact</h5>
                <p class="small">
                    <i class="bi bi-geo-alt me-2"></i> Patan Industrial Estate, Lagankhel<br>
                    <i class="bi bi-envelope me-2"></i> dhaloutudhyog@gmail.com<br>
                    <i class="bi bi-telephone me-2"></i> +977 01-5421375
                </p>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center small text-secondary">
            &copy; <?php echo date('Y'); ?> <?php echo defined('APP_NAME') ? APP_NAME : 'Nepal Dhalout Udhyog'; ?>. All Rights Reserved.
        </div>
    </div>
</footer>
<?php else: ?>
    </div> <!-- Close admin-content -->
</main> <!-- Close admin-main -->
<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($is_admin): ?>
<!-- Admin Sidebar Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('adminSidebar');
    const mainContent = document.getElementById('adminMain');
    const toggleBtn = document.getElementById('sidebarToggle');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const overlay = document.getElementById('sidebarOverlay');
    
    const isMobile = () => window.innerWidth <= 768;
    
    // Desktop: Load sidebar state from localStorage
    if (!isMobile()) {
        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
        }
    }
    
    // Desktop toggle - collapse/expand
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            if (!isMobile()) {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                
                // Save state
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            }
        });
    }
    
    // Mobile toggle - show/hide
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        });
    }
    
    // Close sidebar on overlay click (mobile)
    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }
    
    // Close sidebar when clicking a link on mobile
    const navLinks = sidebar.querySelectorAll('.nav-link-admin');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (isMobile()) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (!isMobile()) {
            // Desktop mode - remove mobile classes
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        } else {
            // Mobile mode - remove desktop classes
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('expanded');
        }
    });
});
</script>
<?php else: ?>
<!-- Custom JS -->
<script src="assets/js/script.js"></script>
<?php endif; ?>

</body>
</html>
