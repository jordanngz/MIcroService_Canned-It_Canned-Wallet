<footer class="footer mt-5">
    <div class="container-xxl">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-wallet"></i> Canned Wallet</h5>
                <p class="text-muted small">Platform digital wallet terpercaya untuk mengelola e-money Anda dengan mudah dan aman.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled small">
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">Dashboard</a></li>
                        <li><a href="{{ route('wallet.topup') }}" class="text-muted text-decoration-none">Top Up</a></li>
                        <li><a href="{{ route('loyalty.index') }}" class="text-muted text-decoration-none">Loyalty Points</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-muted text-decoration-none">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-muted text-decoration-none">Register</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Contact Us</h5>
                <ul class="list-unstyled small">
                    <li><i class="fas fa-envelope"></i> support@cannedwallet.com</li>
                    <li><i class="fas fa-phone"></i> +62 800 0000</li>
                    <li><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="text-center small">
            <p>&copy; 2025 Canned Wallet - Microservice for E-Money Management. All Rights Reserved.</p>
        </div>
    </div>
</footer>
