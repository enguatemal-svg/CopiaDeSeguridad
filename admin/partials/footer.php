        </main>
    </div>
</div>
<script src="../js/jquery-1.11.3.min.js"></script>
<script src="../bootstrap/js/bootstrap.min.js"></script>
<script>
(function () {
    var forms = document.querySelectorAll('form[data-confirm]');
    for (var i = 0; i < forms.length; i++) {
        forms[i].addEventListener('submit', function (event) {
            var message = this.getAttribute('data-confirm') || '¿Desea continuar?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    }
})();
</script>
</body>
</html>
