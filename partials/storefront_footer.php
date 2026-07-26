<?php
$footerBusinessName = getSetting($pdo, 'business_name', 'My Store');
?>
</main>

<footer class="storefront-footer">
    <p>
        <i class="fa-solid fa-heart" style="color: #d6336c;"></i>
        &copy; <?= date('Y') ?> <?= htmlspecialchars($footerBusinessName) ?>. All rights reserved.
    </p>
</footer>

</body>
</html>
