<!-- Fonts -->
<script src="{{ asset('backend2/assets/js/plugin/webfont/webfont.min.js') }}"></script>
<script>
    WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
            families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
            urls: ["{{ asset('backend2/assets/css/fonts.min.css') }}"],
        },
        active: function () {
            sessionStorage.fonts = true;
        },
    });
</script>

<!-- CSS Files -->
<link rel="stylesheet" href="{{ asset('backend2/assets/css/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('backend2/assets/css/plugins.min.css') }}" />
<link rel="stylesheet" href="{{ asset('backend2/assets/css/kaiadmin.min.css') }}" />

<style>
    #preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        background-color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .preloader-content {
        text-align: center;
    }
    
    .spinner {
        width: 40px;
        height: 40px;
        position: relative;
    }
    
    .double-bounce1, .double-bounce2 {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background-color: #1572e8;
        opacity: 0.6;
        position: absolute;
        top: 0;
        left: 0;
        animation: sk-bounce 2.0s infinite ease-in-out;
    }
    
    .double-bounce2 {
        animation-delay: -1.0s;
    }
    
    @keyframes sk-bounce {
        0%, 100% { 
            transform: scale(0.0);
        } 50% { 
            transform: scale(1.0);
        }
    }
</style>