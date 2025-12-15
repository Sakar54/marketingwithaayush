<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    peacock: "#0e7490",
                    "peacock-light": "#d7f2f2",
                },
                keyframes: {
                    slideLeft: {
                        from: { opacity: "0", transform: "translateX(-60px)" },
                        to: { opacity: "1", transform: "translateX(0)" },
                    },
                    slideRight: {
                        from: { opacity: "0", transform: "translateX(60px)" },
                        to: { opacity: "1", transform: "translateX(0)" },
                    },
                },
                animation: {
                    "slide-left": "slideLeft 1s ease forwards",
                    "slide-right": "slideRight 1s ease forwards",
                },
            },
        },
    };
</script>

<style>
    body {
        font-family: "Poppins", sans-serif;
    }

    .navbar-hidden {
        transform: translateY(-100%);
    }

    #sidebar::-webkit-scrollbar {
        width: 6px;
    }

    #sidebar::-webkit-scrollbar-track {
        background: #d7f2f2;
    }

    #sidebar::-webkit-scrollbar-thumb {
        background: #0e7490;
        border-radius: 3px;
    }

    .typing-container {
        position: relative;
    }

    .typing-text {
        display: inline-block;
    }

    .cursor {
        display: inline-block;
        width: 3px;
        height: 1.2em;
        background: #0e7490;
        margin-left: 2px;
        animation: blink 1s infinite;
    }

    @keyframes blink {

        0%,
        50% {
            opacity: 1;
        }

        51%,
        100% {
            opacity: 0;
        }
    }

    .logo-marketing {
        background: linear-gradient(45deg, #f97316, #0e7490);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .navbar-content {
        opacity: 0;
        transform: translateX(-30px);
    }

    @keyframes slideInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .navbar-content li {
        position: relative;
        padding: 8px 16px;
        transition: all 0.3s ease;
    }

    .navbar-content li:hover {
        color: #fb923c !important;
        text-shadow: 0 0 8px rgba(251, 146, 60, 0.6), 0 0 16px rgba(251, 146, 60, 0.4);
    }

    .navbar-content li::after {
        content: "";
        position: absolute;
        bottom: 6px;
        left: 16px;
        width: 0;
        height: 2px;
        background-color: #0e7490;
        transition: width 0.4s ease;
    }

    .navbar-content li:hover::after {
        width: calc(100% - 32px);
    }

    .section-animate {
        transition: all 0.8s ease;
    }

    .section-animate.animate {
        opacity: 1 !important;
        transform: translateX(0) translateY(0) !important;
    }

    .animate-slide-left {
        opacity: 0;
        transform: translateX(-50px);
        transition: all 0.6s ease;
    }

    .animate-slide-right {
        opacity: 0;
        transform: translateX(50px);
        transition: all 0.6s ease;
    }

    .animate-fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }

    .animate-slide-left.animate,
    .animate-slide-right.animate,
    .animate-fade-up.animate {
        opacity: 1;
        transform: translateX(0) translateY(0);
    }

    .footer-content {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.8s ease;
    }

    .footer-content.animate {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 640px) {
        .typing-container {
            font-size: 1rem;
        }

        .sidebar-item {
            font-size: 1rem;
        }

        .grid {
            gap: 1rem;
        }
    }

    img {
        max-width: 100%;
        height: auto;
    }
</style>