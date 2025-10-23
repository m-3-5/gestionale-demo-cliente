<?php
// /gestionale/promozioni.php
require 'includes/header.php';

// Recupera dal database solo le promozioni attive
$promotions_result = $db->query("SELECT * FROM promotions WHERE is_active = 1 ORDER BY created_at DESC");
?>

<section class="content-section">
    <h1 class="page-title">Promozioni Speciali</h1>
    <p class="page-intro">
        Scopri le nostre offerte esclusive pensate per te. Prenota subito o acquista direttamente online!
    </p>

    <div class="promotions-grid">
        <?php if ($promotions_result->num_rows > 0): ?>
            <?php while($promo = $promotions_result->fetch_assoc()): ?>
              
<div class="promo-card">
    <a href="promozione.php?id=<?php echo $promo['id']; ?>" class="promo-card-link">
        <div class="promo-card-image">
            <?php if (!empty($promo['label_text'])): ?>
                <span class="promo-label"><?php echo htmlspecialchars($promo['label_text']); ?></span>
            <?php endif; ?>
            <img src="<?php echo htmlspecialchars($promo['image_url'] ?? 'assets/images/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($promo['title']); ?>">
        </div>
        <div class="promo-card-content">
            <h3><?php echo htmlspecialchars($promo['title']); ?></h3>
            <p><?php echo substr(strip_tags($promo['description']), 0, 100) . '...'; ?></p>
        </div>
    </a>
    <div class="promo-card-actions">
        <?php
        $whatsapp_number = $settings['contact_whatsapp_number'] ?? '';
        if (!empty($whatsapp_number)):
            $clean_whatsapp_number = preg_replace('/[^0-9]/', '', $whatsapp_number);
            $whatsapp_message = "Ciao, sono interessato alla promozione: \"" . $promo['title'] . "\"";
        ?>
            <a href="https://wa.me/<?php echo $clean_whatsapp_number; ?>?text=<?php echo urlencode($whatsapp_message); ?>" target="_blank" class="btn-secondary">
                <i class="fab fa-whatsapp"></i> Prenota Ora
            </a>
        <?php endif; ?>
    </div>
</div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center;">Al momento non ci sono promozioni attive. Torna a trovarci presto!</p>
        <?php endif; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>