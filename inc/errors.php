<?php foreach ($_SESSION['errors'] ?? [] as $error): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endforeach; ?>
                <?php unset($_SESSION['errors']);  ?>