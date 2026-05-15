<!-- Footer Section -->
    <footer class="footer mt-auto py-4 bg-white shadow-sm border-top">
        <div class="container text-center">
            <p class="mb-1 text-dark font-weight-bold" style="letter-spacing: 1px; text-transform: uppercase;">
                Hisab Kitab &copy; <?php echo date('Y'); ?>
            </p>
            <p class="text-muted mb-0" style="font-size: 14px;">
                Designed & Developed by 
                <span class="text-primary font-weight-bold">Vision Coders</span>
            </p>
        </div>
    </footer>

    <!-- Essential Scripts -->
    
    <!-- jQuery and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    
    <!-- Bootstrap 4 JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <!-- Font Awesome (Direct CDN for icons to work properly) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom Global Scripts -->
    <script>
        $(document).ready(function() {
            // Auto-hide success/error alerts after 4 seconds
            setTimeout(function() {
                $(".alert").addClass('animate__animated animate__fadeOut'); // Animation add korle bhalo lage
                $(".alert").fadeOut('slow');
            }, 4000);

            // Tooltip activation for better UI
            $('[data-toggle="tooltip"]').tooltip();

            // Active Menu Highlighting (Optional but very useful)
            var currentUrl = window.location.href;
            $('.nav-link').each(function() {
                if (currentUrl.includes($(this).attr('href'))) {
                    $(this).addClass('active');
                }
            });
        });
    </script>
</body>
</html>