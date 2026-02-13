<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPA FLUID TELEMETRY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lightstreamer-client-web/lightstreamer.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;900&display=swap');
        body { background: #050505; font-family: 'Orbitron', sans-serif; overflow: hidden; }
        
        .glass-container {
            position: relative;
            width: 160px;
            height: 300px;
            border: 4px solid rgba(255,255,255,0.2);
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 50px rgba(0, 255, 0, 0.1);
        }

        .beer {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: linear-gradient(180deg, #ffcc00 0%, #e6ac00 100%);
            transition: height 2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: inset 0 0 20px rgba(255,255,255,0.3);
        }

        .foam {
            position: absolute;
            top: -10px;
            width: 100%;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            filter: blur(3px);
            opacity: 0.9;
        }

        .heineken-star {
            color: #ff2d2d;
            font-size: 2rem;
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            text-shadow: 0 0 10px rgba(255,0,0,0.5);
        }

        .status-badge {
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid #00ff00;
            color: #00ff00;
            padding: 2px 10px;
            border-radius: 4px;
            font-size: 0.7rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen">

    <div class="text-center mb-10">
        <h2 class="text-green-500 tracking-[0.3em] text-xs font-bold mb-2">LIVE ISS TELEMETRY</h2>
        <h1 class="text-white text-3xl font-black">UPA RECYCLING UNIT</h1>
    </div>

    <div class="glass-container">
        <div class="heineken-star">★</div>
        <div id="beer-fill" class="beer" style="height: 0%;">
            <div class="foam"></div>
        </div>
    </div>

    <div class="mt-8 text-center">
        <div class="flex items-center gap-4 mb-2">
            <span class="status-badge" id="conn-status">Connecting...</span>
            <span class="text-white text-5xl font-black" id="percent">--%</span>
        </div>
        <p class="text-gray-500 text-[10px] tracking-widest uppercase">Urine Processor Assembly (UPA) Tank Level</p>
    </div>

    <script>
        // 1. Setup Lightstreamer Connection (NASA Public Endpoint)
        const lsClient = new Lightstreamer.LightstreamerClient("https://push.lightstreamer.com", "ISSLIVE");
        
        // 2. Define the "Urine Tank" subscription
        // NODE3000005 = Urine Tank Percentage
        const sub = new Lightstreamer.Subscription("MERGE", ["NODE3000005"], ["Value"]);

        lsClient.connect();

        // 3. Handle incoming live data
        sub.addListener({
            onItemUpdate: function(update) {
                const rawValue = update.getValue("Value");
                const percentage = parseFloat(rawValue).toFixed(1);
                
                // Update the UI
                document.getElementById('percent').innerText = percentage + "%";
                document.getElementById('beer-fill').style.height = percentage + "%";
                
                // Console vibe check
                console.log(`[TELEMETRY] Urine Tank at ${percentage}%`);
            }
        });

        lsClient.addListener({
            onStatusChange: function(status) {
                document.getElementById('conn-status').innerText = status;
                if(status.includes("CONNECTED")) {
                    document.getElementById('conn-status').style.borderColor = "#00ff00";
                }
            }
        });

        lsClient.subscribe(sub);
    </script>
</body>
</html>