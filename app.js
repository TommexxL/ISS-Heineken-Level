// Wait for the library to actually exist in the window
window.onload = function() {
    if (typeof Lightstreamer === 'undefined') {
        console.error("Lightstreamer SDK failed to load. Check your internet or the CDN link.");
        document.getElementById('conn-status').innerText = "SDK ERROR";
        return;
    }

    // Modern LS clients usually export directly to the Lightstreamer namespace
    const { LightstreamerClient, Subscription } = Lightstreamer;

    // 1. Setup Connection to NASA's specific Adapter Set "ISSLIVE"
    const lsClient = new LightstreamerClient("https://push.lightstreamer.com", "ISSLIVE");
    
    // 2. Define the Subscription
    // Item: NODE3000005 (Urine Tank)
    // Field: Value (The percentage)
    const sub = new Subscription("MERGE", ["NODE3000005"], ["Value"]);

    // 3. Data Listener
    sub.addListener({
        onItemUpdate: function(update) {
            const rawValue = update.getValue("Value");
            const percentage = parseFloat(rawValue).toFixed(1);
            
            // UI Updates
            const fillElement = document.getElementById('beer-fill');
            const textElement = document.getElementById('percent');
            
            if (fillElement && textElement) {
                fillElement.style.height = `${percentage}%`;
                textElement.innerText = `${percentage}%`;
            }
            
            console.log(`[VIBE CHECK] Tank at ${percentage}%`);
        }
    });

    // 4. Status Listener for the Badge
    lsClient.addListener({
        onStatusChange: function(status) {
            const badge = document.getElementById('conn-status');
            if (badge) {
                badge.innerText = status;
                // Green glow if connected
                badge.style.boxShadow = status.includes("CONNECTED") ? "0 0 10px #00ff00" : "none";
            }
        }
    });

    // 5. Ignition
    lsClient.connect();
    lsClient.subscribe(sub);
};