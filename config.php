<?php
// /gestionale/config.php

// --- IMPOSTAZIONI DATABASE ---
// Modifica queste righe con le tue credenziali reali
define('DB_HOST', 'localhost');
define('DB_NAME', 'admin_gestionale');
define('DB_USER', 'gestionale_'); // Inserisci il tuo nome utente completo
define('DB_PASS', 'e&hC88t98'); // Inserisci la tua password


// --- AVVIO SESSIONE ---
// Necessario per il sistema di login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- CONNESSIONE AL DATABASE ---
// Da qui in poi non modificare nulla
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset("utf8mb4");
} catch (Exception $e) {
    error_log($e->getMessage());
    // In un ambiente di produzione, mostra un messaggio generico
    exit('Errore di connessione al database. Contattare l\'amministratore.');
}
// --- CARICA LE FUNZIONI GLOBALI ---
// Aggiungi questa riga alla fine del file
require_once __DIR__ . '/includes/functions.php';