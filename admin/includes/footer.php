</div><!-- .main-content -->

<footer class="admin-footer">
Bardial Inmobiliaria &copy; <?php echo date('Y'); ?> · Panel de Administración
</footer>
</div><!-- .main-wrapper -->

<script src="../assets/vendor/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }
});
(function () {
    var btn = document.getElementById('adminThemeToggle');
    if (!btn) return;
    btn.addEventListener('click', function () {
        var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        var next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        try { localStorage.setItem('bardial-theme', next); } catch (e) {}
    });
})();
</script>
</body>
</html>