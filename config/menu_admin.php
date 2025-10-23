<?php
// /gestionale/config/menu_admin.php
return [
    ['label' => 'Dashboard', 'url' => 'index.php', 'setting_key' => null],
    ['label' => 'Costruttore Home', 'url' => 'builder.php?slug=home', 'setting_key' => null],
	['label' => 'Ordini', 'url' => 'ordini.php', 'setting_key' => 'private_ecommerce_enabled'], // <-- NUOVA VOCE
    ['label' => 'Prodotti', 'url' => 'prodotti.php', 'setting_key' => 'products_section_enabled'],
    ['label' => 'Servizi', 'url' => 'servizi.php', 'setting_key' => 'services_section_enabled'],
    ['label' => 'Clienti', 'url' => 'clienti.php', 'setting_key' => 'crm_enabled'],
	['label' => 'Spedizioni', 'url' => 'spedizioni.php', 'setting_key' => 'private_ecommerce_enabled'],
	'promozioni' => [
    'label' => 'Promozioni',
    'icon' => 'fas fa-tags',
    'url' => 'promozioni.php'
],
	'profilo' => [
    'label' => 'Profilo',
    'icon'  => 'fas fa-user', // Esempio di icona FontAwesome
    'url'   => 'profilo.php'
],
];