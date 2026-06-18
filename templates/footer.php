<?php if ($layout !== 'auth' && $layout !== 'landing'): ?>
    <footer class="footer">
        &copy; <?= date('Y') ?> XWZ School — Student Registration System. All rights reserved.
    </footer>
    </div> <!-- /main-wrapper -->
<?php endif; ?>

<!-- Mobile sidebar toggle script -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
</script>
</body>
</html>
