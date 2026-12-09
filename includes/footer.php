<footer class="footer">
    <p>&copy; 2026 Recuero´s libres de gluten. Proyecto académico DAW · Raúl Borrero Bernal.</p>
</footer>

<script>
    // Datos que necesita js/app.js
    window.APP = {
        baseUrl: <?= json_encode(base_url()) ?>,
        usuarioLogueado: <?= usuario_logueado() ? 'true' : 'false' ?>,
        csrfToken: <?= json_encode(csrf_token()) ?>
    };
</script>
<script src="<?= e(url('js/app.js')) ?>"></script>
</body>
</html>
