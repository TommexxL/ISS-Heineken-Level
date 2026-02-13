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

                <div class="fixed top-4 right-4 bg-black/80 border border-green-900 p-4 rounded-lg z-50 text-[10px]">
                <div class="flex items-center gap-2 mb-2">
                    <input type="checkbox" id="mock-mode" class="accent-green-500">
                    <label for="mock-mode" class="text-green-500 font-bold uppercase">Enable Mock Mode</label>
                </div>
                <input type="range" id="mock-slider" min="0" max="100" value="50" class="w-full accent-yellow-500">
                <p class="text-gray-500 mt-1 italic">Slide to simulate tank fill</p>
                </div>

    <div class="glass-container">
        <div class="heineken-star">★</div>
        <div id="beer-fill" class="beer" style="height: 50%;">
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
            // Configuration
        const UPA_TELEMETRY_ID = "NODE3000005";
        const CACHE_KEY = "last_known_upa_level";

        window.onload = function() {
            // 1. Initialize UI with Last Known Value
            const cachedValue = localStorage.getItem(CACHE_KEY) || 0;
            updateUI(cachedValue);

            const { LightstreamerClient, Subscription } = Lightstreamer;
            const lsClient = new LightstreamerClient("https://push.lightstreamer.com", "ISSLIVE");
            const sub = new Subscription("MERGE", [UPA_TELEMETRY_ID], ["Value"]);

            // 2. The Mock Toggle Logic
            const mockToggle = document.getElementById('mock-mode');
            
            sub.addListener({
                onItemUpdate: function(update) {
                    // Ignore real data if we are in "Mock Mode"
                    if (mockToggle && mockToggle.checked) return;

                    const rawValue = update.getValue("Value");
                    if (rawValue) {
                        const percentage = parseFloat(rawValue).toFixed(1);
                        processUpdate(percentage);
                    }
                }
            });

            // Handle Mock Slider Input
            document.getElementById('mock-slider')?.addEventListener('input', (e) => {
                if (mockToggle.checked) {
                    processUpdate(e.target.value);
                }
            });

            function processUpdate(val) {
                localStorage.setItem(CACHE_KEY, val);
                updateUI(val);
                console.log(`[UPA DATA] Value: ${val}%`);
            }

            function updateUI(val) {
                const fill = document.getElementById('beer-fill');
                const text = document.getElementById('percent');
                if (fill) fill.style.height = `${val}%`;
                if (text) text.innerText = `${val}%`;
            }

            // 3. Connect
            lsClient.connect();
            lsClient.subscribe(sub);
        };
    </script>
</body>
</html>