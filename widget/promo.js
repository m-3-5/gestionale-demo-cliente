// /gestionale/widget/promo.js (VERSIONE CON PULSANTE "VEDI TUTTE")
(function() {
    const widgetContainer = document.getElementById('piramide-promo-widget');
    if (!widgetContainer) { return; }

    const apiUrl = 'https://inm35.net/gestionale/api/public/get_promotions.php';
    const allPromosUrl = 'https://inm35.net/gestionale/promozioni.php'; // Link alla pagina di tutte le promo

    const styles = `
        #piramide-promo-widget * { box-sizing: border-box; }
        .promo-widget-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; font-family: sans-serif; }
        .promo-widget-card { border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-decoration: none; color: #333; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.2s; display: block; }
        .promo-widget-card:hover { transform: translateY(-5px); }
        .promo-widget-card img { width: 100%; height: 180px; object-fit: cover; display: block; }
        .promo-widget-card-content { padding: 1rem; }
        .promo-widget-card h3 { margin: 0 0 0.5rem 0; font-size: 1.2rem; color: #005f73; }
        .promo-widget-card p { margin: 0; font-size: 0.9rem; line-height: 1.4; }
        .promo-widget-label { position: absolute; top: 1rem; left: 1rem; background-color: #4CAF50; color: white; padding: 0.3rem 0.8rem; border-radius: 5px; font-size: 0.9rem; font-weight: bold; }
        .promo-widget-image-container { position: relative; }
        
        /* --- STILE PER IL NUOVO PULSANTE --- */
        .promo-widget-footer { text-align: center; margin-top: 2rem; }
        .promo-widget-all-btn { display: inline-block; padding: 0.8rem 1.5rem; background-color: #005f73; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
    `;
    const styleSheet = document.createElement("style");
    styleSheet.innerText = styles;
    document.head.appendChild(styleSheet);

    fetch(apiUrl)
        .then(response => response.json())
        .then(promotions => {
            if (!promotions || promotions.length === 0) {
                widgetContainer.innerHTML = '<p>Nessuna promozione attiva al momento.</p>';
                return;
            }

            let html = '<div class="promo-widget-grid">';
            promotions.forEach(promo => {
                const link = promo.whatsapp_link ? `href="${promo.whatsapp_link}" target="_blank"` : 'href="#!" style="cursor:default;"';
                html += `
                    <a ${link} class="promo-widget-card">
                        <div class="promo-widget-image-container">
                            ${promo.label_text ? `<span class="promo-widget-label">${promo.label_text}</span>` : ''}
                            <img src="${promo.image_url}" alt="${promo.title}">
                        </div>
                        <div class="promo-widget-card-content">
                            <h3>${promo.title}</h3>
                            <p>${promo.description ? promo.description.substring(0, 100) : ''}...</p>
                        </div>
                    </a>
                `;
            });
            html += '</div>';

            // --- AGGIUNTA DEL PULSANTE SOTTO LA GRIGLIA ---
            html += `
                <div class="promo-widget-footer">
                    <a href="${allPromosUrl}" target="_blank" class="promo-widget-all-btn">Vedi Tutte le Promozioni</a>
                </div>
            `;
            // --- FINE AGGIUNTA ---

            widgetContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Errore widget promozioni:', error);
            widgetContainer.innerHTML = '<p>Impossibile caricare le promozioni.</p>';
        });
})();