<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISS Fluid Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .beer-glass {
            width: 120px;
            height: 250px;
            border: 4px solid #ffffff33;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.1);
        }
        .liquid {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: linear-gradient(to top, #f1c40f, #f39c12);
            transition: height 1s ease-in-out;
        }
        .foam {
            position: absolute;
            top: -15px;
            width: 100%;
            height: 20px;
            background: white;
            border-radius: 50%;
            filter: blur(2px);
        }
        .starfield {
            background: radial-gradient(ellipse at bottom, #1B2735 0%, #090A0F 100%);
        }
    </style>
</head>
<body class="starfield min-h-screen text-white font-mono flex flex-col items-center justify-center p-6">

    <header class="text-center mb-8">
        <h1 class="text-3xl font-bold tracking-widest text-green-400 uppercase">System: U.P.A. Telemetry</h1>
        <p class="text-gray-400">Urine Processor Assembly | ISS Internal Status</p>
    </header>

    <main class="bg-black/40 border border-white/10 p-10 rounded-3xl backdrop-blur-md shadow-2xl flex flex-col items-center">
        
        <div class="beer-glass mb-6">
            <div id="beer-level" class="liquid" style="height: 0%;">
                <div class="foam"></div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 text-center">
            <div>
                <p class="text-xs text-gray-500 uppercase">Tank Capacity</p>
                <p id="percent-text" class="text-4xl font-black text-yellow-500">0%</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Vibe Status</p>
                <p id="vibe-status" class="text-xl text-green-400">COLD</p>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-white/10 w-full text-center">
            <p class="text-[10px] text-gray-500">CURRENT ISS COORDINATES</p>
            <p id="coords" class="text-sm text-blue-300 tracking-tighter italic">Fetching orbital data...</p>
        </div>
    </main>

    <script src="app.js"></script>
</body>
</html>