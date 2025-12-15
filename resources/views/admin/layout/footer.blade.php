<footer class="footer">
    <div class="container-fluid d-flex justify-content-between">
        <nav class="pull-left">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Help
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Licenses
                    </a>
                </li>
            </ul>
        </nav>
        <div class="copyright">
            {{ date('Y') }}, made with 
            <a href="#">sakar khatiwada</a>
        </div>
        <div>
            Distributed by
            <a target="_blank" href="#">{{ config('app.name') }}</a>.
        </div>
    </div>
</footer>