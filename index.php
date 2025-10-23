<?php
// /gestionale/index.php (NUOVA VERSIONE)
require_once __DIR__ . '/includes/header.php';

// 1. Definisci lo slug della pagina corrente
$currentPageSlug = 'home';

// 2. Recupera tutti i blocchi attivi per questa pagina, in ordine
// Usiamo $db dalla nostra connessione globale in config.php
$stmt = $db->prepare("SELECT section_type, content FROM page_sections WHERE page_slug = ? AND is_active = 1 ORDER BY display_order ASC");
$stmt->bind_param("s", $currentPageSlug);
$stmt->execute();
$sections_result = $stmt->get_result();

// 3. Loop e inclusione dinamica dei blocchi
if ($sections_result->num_rows > 0) {
    while ($section = $sections_result->fetch_assoc()) {
        // Estrai il tipo di sezione e i suoi dati JSON
        $sectionType = $section['section_type'];
        $sectionData = json_decode($section['content'], true);

        // Costruisci il path del file del blocco
        $sectionFile = __DIR__ . "/page-sections/{$sectionType}.php";

        // Includi il file del blocco, che avrà accesso a $sectionData
        if (file_exists($sectionFile)) {
            // Rendi la connessione al database disponibile anche all'interno dei blocchi
            global $db;
            include $sectionFile;
        } else {
            // Messaggio di debug se un file blocco non viene trovato
            echo "<p style='color:red; text-align:center;'>Errore: File blocco non trovato: {$sectionFile}</p>";
        }
    }
} else {
    echo "<div style='padding: 4rem 2rem; text-align: center;'><p>Nessuna sezione configurata per questa pagina. Accedi al pannello di controllo per iniziare a costruirla.</p></div>";
}

require_once __DIR__ . '/includes/footer.php';
?>