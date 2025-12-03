<!-- Core JS Files -->
<script src="{{ asset('backend2/assets/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('backend2/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('backend2/assets/js/core/bootstrap.min.js') }}"></script>

<!-- jQuery Scrollbar -->
<script src="{{ asset('backend2/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

<!-- Kaiadmin JS -->
<script src="{{ asset('backend2/assets/js/kaiadmin.min.js') }}"></script>

<!-- Kaiadmin DEMO methods, don't include it in your project! -->
<script src="{{ asset('backend2/assets/js/setting-demo.js') }}"></script>

<script>
    // Hide preloader when page loads
    $(window).on('load', function() {
        $('#preloader').fadeOut('slow');
    });
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    // Initialize popovers
    $('[data-bs-toggle="popover"]').popover();
</script>