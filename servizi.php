<?php
require 'includes/header.php';
$limit = (int)($settings['public_services_display_limit'] ?? 0);
$query = "SELECT * FROM services ORDER BY id DESC";
if ($limit > 0) { $query .= " LIMIT " . $limit; }
$result = $db->query($query);
?>

<section class="content-section">
    <h2 class="section-title">I Nostri Servizi</h2>
    <div class="section-divider"></div>

    <div class="products-grid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($service = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <?php if(!empty($service['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
                    <?php endif; ?>
                    <div class="product-card-content">
                        <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                        <p class="product-price">
                            € <?php echo number_format($service['price'], 2, ',', '.'); ?>
                            <?php if(!empty($service['price_type'])): ?>
                                <span style="font-size: 1rem; color: #666; font-weight: 400;"><?php echo htmlspecialchars($service['price_type']); ?></span>
                            <?php endif; ?>
                        </p>
                        <p style="color: #666; flex-grow: 1;"><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
                        <?php if (!empty($settings['contact_whatsapp_number'])): ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($settings['contact_whatsapp_number']); ?>?text=Ciao, sarei interessato al servizio '<?php echo urlencode($service['name']); ?>'" target="_blank" class="btn-primary" style="margin-top: 1rem; background-color: #25D366;">
                                <i class="fab fa-whatsapp"></i> Richiedi Info
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="section-paragraph">Nessun servizio disponibile al momento.</p>
        <?php endif; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>