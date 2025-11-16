    <?php if (isset($_SESSION['logged_in'])): ?></main>
        </div>
        </div><?php endif; ?><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 secondssetTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
        var bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
        });
        }, 5000);
    </script>
    </body>

    </html>