## V1:

did absolutely nothing, Gemini only reads location data and makes up the fill level based on this.
// Display Coords
        document.getElementById('coords').innerText = `LAT: ${latitude} | LON: ${longitude}`;

        // Logic: Map Longitude (-180 to 180) to a fill percentage (0 to 100)
        // This makes the "tank" fill and empty as it orbits the Earth.
        let fillLevel = Math.abs(parseFloat(longitude)) / 1.8;
        fillLevel = Math.floor(fillLevel);


## V2:

implement lightstreamer to fetch actual data, turns it calls unexisting variables

## V3:

Apparently many assumptions about lightstreamer just working... starting from scratch, adding some more details and limitations


## V4: 

started from scratch using chatgpt, uses websockets!, but not correctly yet

### Websockets:


## V4.1:

still not reading the value properly

## V4.2:

chatgpt suggests cURL now for more reliable "reading"

### Curl:


## V5:

npm install playwright, finally succesfully showing percentage!


# How to run:

extract to preferred location:

    cd scraper
    npm install playwright
    npx playwright install