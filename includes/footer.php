</main>

<!-- Footer -->
<footer class="py-4 mt-5">
    <div class="container">
        <div class="row">

            <!-- Brand -->
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-film" style="color: var(--primary);"></i> CineBook</h5>
                <p>Your favourite destination for booking movie tickets online. Simple, fast and reliable.</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-3">
                <h5>Quick Links</h5>
                <a href="../customer/index.php" class="d-block mb-1">
                    <i class="fas fa-chevron-right" style="font-size:0.7rem;"></i> Home
                </a>
                <a href="../customer/movies.php" class="d-block mb-1">
                    <i class="fas fa-chevron-right" style="font-size:0.7rem;"></i> Movies
                </a>
                <?php if (isLoggedIn()): ?>
                <a href="../customer/my-bookings.php" class="d-block mb-1">
                    <i class="fas fa-chevron-right" style="font-size:0.7rem;"></i> My Bookings
                </a>
                <?php endif; ?>
            </div>

            <!-- Contact -->
            <div class="col-md-4 mb-3">
                <h5>Contact Us</h5>
                <p class="mb-1">
                    <i class="fas fa-envelope" style="color: var(--primary); margin-right:5px;"></i>
                    info@cinebook.com
                </p>
                <p class="mb-1">
                    <i class="fas fa-phone" style="color: var(--primary); margin-right:5px;"></i>
                    0300-1234567
                </p>
                <p class="mb-1">
                    <i class="fas fa-map-marker-alt" style="color: var(--primary); margin-right:5px;"></i>
                    Lahore, Pakistan
                </p>
            </div>

        </div>

        <hr>

        <div class="text-center">
            <p class="mb-0">&copy; 2026 CineBook. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Main JS -->
<script src="../assets/js/main.js"></script>

</body>
</html>