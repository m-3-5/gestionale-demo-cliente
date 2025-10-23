<?php
require 'includes/header.php'; 
?>
<div>
    <h1><?php echo htmlspecialchars($settings['public_chisiamo_title']); ?></h1>
    <div style="font-size: 1.1rem; line-height: 1.6; background: #fff; padding: 2rem; border-radius: 8px;">
        <?php echo nl2br(htmlspecialchars($settings['public_chisiamo_content'])); ?>
    </div>
</div>
<?php 
require 'includes/footer.php'; 
?>