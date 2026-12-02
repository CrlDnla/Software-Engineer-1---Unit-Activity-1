<?php
$isGuestPage = $isGuestPage ?? false;
?>
<?php if ($isGuestPage): ?>
</main>
<?php else: ?>
        </main>
        <footer class="app-footer">
            <span>&copy; <?= date('Y') ?> Student Task and Submission Management System</span>
        </footer>
    </div>
</div>
<?php endif; ?>
<script src="assets/js/main.js"></script>
</body>
</html>