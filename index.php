<!DOCTYPE html>
<html>
<head>
    <title>Beer Tank Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .glass {
            width: 200px;
            height: 350px;
            border: 5px solid #ccc;
            border-radius: 10px 10px 40px 40px;
            position: relative;
            overflow: hidden;
            background: #f8f9fa;
        }

        .beer {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: linear-gradient(to top, #f7b733, #fc4a1a);
            transition: height 1s ease;
        }

        .foam {
            height: 20px;
            background: white;
        }
    </style>
</head>
<body class="bg-dark text-white d-flex justify-content-center align-items-center vh-100">

<div class="text-center">
    <h1>🍺 Tank Level</h1>

    <div class="glass mx-auto my-4">
        <div id="beer" class="beer">
            <div class="foam"></div>
        </div>
    </div>

    <h2><span id="percentage">0</span>%</h2>
</div>

<script>

    const ws = new WebSocket("wss://example");

    ws.onmessage = function(event) {
        const data = JSON.parse(event.data);
        console.log(data.NODE3000005);
    };

function updateBeer() {
    fetch('fetch.php')
        .then(res => res.json())
        .then(data => {

            if (typeof data.percentage === "undefined") return;

            const percent = Math.min(100, Math.max(0, parseInt(data.percentage)));
            console.log(percent);
            document.getElementById('percentage').innerText = percent;
            document.getElementById('beer').style.height = percent + '%';
        });
        

};

// Load immediately
updateBeer();

// Refresh every 5 seconds
setInterval(updateBeer, 5000);
</script>

</body>
</html>