<?php
// /gestionale/paga_preventivo.php
require 'includes/header.php';

$token = $_GET['token'] ?? null;
if (!$token) {
    echo "<section class='content-section'><p>Link di pagamento non valido.</p></section>";
    require 'includes/footer.php';
    exit();
}

// Recupera i dati del preventivo/pagamento
$stmt = $db->prepare("SELECT * FROM quotes WHERE token = ? AND status = 'pending'");
$stmt->bind_param("s", $token);
$stmt->execute();
$quote = $stmt->get_result()->fetch_assoc();

if (!$quote) {
    echo "<section class='content-section'><p>Questo link di pagamento non è più valido o è già stato utilizzato.</p></section>";
    require 'includes/footer.php';
    exit();
}
?>

<section class="content-section">
    <h1 class="page-title">Riepilogo Pagamento</h1>
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <p><strong>Stai per acquistare:</strong></p>
        <h2 style="color: var(--colore-secondario);"><?php echo htmlspecialchars($quote['description']); ?></h2>
        <hr>
        <p style="font-size: 2rem; font-weight: bold; color: var(--colore-primario); text-align: right;">
            Totale: <?php echo number_format($quote['amount'], 2, ',', '.'); ?> €
        </p>
        <hr>
        <p>Procedendo, confermi l'acquisto. Verrai contattato per i dettagli della consegna o erogazione del servizio.</p>
        <form action="order_actions.php" method="POST">
            <input type="hidden" name="action" value="confirm_direct_payment">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <button type="submit" class="btn-primary" style="width: 100%; font-size: 1.2rem; padding: 1rem;">Conferma e Paga</button>
        </form>
    </div>
</section>

<?php require 'includes/footer.php'; ?>