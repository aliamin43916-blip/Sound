</main>

<footer class="site-footer">
    <div class="container-fluid px-4 py-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <strong class="text-white">🎵 SOUND</strong>
                <p class="small text-secondary mt-2 mb-0">Your music, your world. Stream tracks and videos with reviews and ratings.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-white">Navigation</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">Home</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>music.php">Music</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>videos.php">Videos</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>search.php">Search</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <p class="small text-secondary mb-0">&copy; <?php echo date('Y'); ?> SOUND Music Platform.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
