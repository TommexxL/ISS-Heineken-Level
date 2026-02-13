async function updateISSData() {
    try {
        const response = await fetch('http://api.open-notify.org/iss-now.json');
        const data = await response.json();
        const { latitude, longitude } = data.iss_position;

        // Display Coords
        document.getElementById('coords').innerText = `LAT: ${latitude} | LON: ${longitude}`;

        // Logic: Map Longitude (-180 to 180) to a fill percentage (0 to 100)
        // This makes the "tank" fill and empty as it orbits the Earth.
        let fillLevel = Math.abs(parseFloat(longitude)) / 1.8;
        fillLevel = Math.floor(fillLevel);

        // Update UI
        const beer = document.getElementById('beer-level');
        const text = document.getElementById('percent-text');
        
        beer.style.height = `${fillLevel}%`;
        text.innerText = `${fillLevel}%`;

        // Dynamic Vibe Coded Status
        const status = document.getElementById('vibe-status');
        if (fillLevel > 80) status.innerText = "OVERFLOW";
        else if (fillLevel > 50) status.innerText = "CHILLING";
        else status.innerText = "FRESH";

    } catch (error) {
        console.error("Houston, we have a problem:", error);
    }
}

// Refresh every 5 seconds
setInterval(updateISSData, 5000);
updateISSData();