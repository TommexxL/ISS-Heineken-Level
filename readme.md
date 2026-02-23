# How to run:

extract to preferred location:

    cd scraper
    npm install playwright
    npx playwright install
    
    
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

a communications protocol allowing instant response between server and client. allows a server to push data to the client, reducing bandwidth usage

## V4.1:

still not reading the value properly

## V4.2:

chatgpt suggests cURL now for more reliable "reading"

### Curl:

basically a browser without a browser, opens a page, loads data from it, without showing anything on the screen.

## V5:

npm install playwright, finally succesfully showing percentage!

### Crawler/scraper:

apparently it already uses a scraper, which actually reads the already known variable. instead of having to use a crawler to "find" our variable.