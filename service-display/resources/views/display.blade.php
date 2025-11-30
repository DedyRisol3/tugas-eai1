<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Display Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        .blink-bg {
            animation: blinker 1s linear infinite;
        }

        @keyframes blinker {
            50% {
                background-color: #fef08a;
                color: #000;
            }
        }
    </style>
</head>

<body class="bg-gray-900 h-screen w-full flex flex-col overflow-hidden">

    <header class="bg-blue-900 text-white p-4 flex justify-between items-center shadow-lg z-10">
        <div class="flex items-center gap-4">
            <div
                class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-blue-900 font-bold text-xl">
                L</div>
            <div>
                <h1 class="text-2xl font-bold tracking-wider">LAYANAN PELANGGAN</h1>
                <p class="text-sm text-blue-200">Melayani dengan sepenuh hati</p>
            </div>
        </div>
        <div class="text-right">
            <div id="clock" class="text-3xl font-mono font-bold">00:00:00</div>
            <div id="date" class="text-sm text-blue-200">...</div>
        </div>
    </header>

    <div class="flex-1 flex p-4 gap-4 overflow-hidden">
        <div class="w-2/3 bg-black rounded-xl flex items-center justify-center border border-gray-700 overflow-hidden">
            <iframe class="w-full h-full rounded-xl"
                src="https://www.youtube.com/embed/2_VuNuTHGsg?autoplay=1&mute=1&controls=0&showinfo=0&rel=0&loop=1&playlist=2_VuNuTHGsg&modestbranding=1"
                title="Video Promosi" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
            </iframe>
        </div>

        <div class="w-1/3 flex flex-col gap-4">
            <div id="cardA"
                class="flex-1 bg-white rounded-xl shadow-xl flex flex-col border-l-8 border-blue-600 transition-all duration-300">
                <div class="bg-gray-100 p-3 text-center border-b">
                    <h2 class="text-2xl font-bold text-gray-700">CS</h2>
                </div>
                <div class="flex-1 flex items-center justify-center bg-white">
                    <span id="sessionA" class="text-[8rem] font-black text-blue-600 leading-none">--</span>
                </div>
                <div class="bg-blue-600 text-white text-center py-2 text-sm font-semibold">LOKET 1</div>
            </div>

            <div id="cardB"
                class="flex-1 bg-white rounded-xl shadow-xl flex flex-col border-l-8 border-green-600 transition-all duration-300">
                <div class="bg-gray-100 p-3 text-center border-b">
                    <h2 class="text-2xl font-bold text-gray-700">TELLER</h2>
                </div>
                <div class="flex-1 flex items-center justify-center bg-white">
                    <span id="sessionB" class="text-[8rem] font-black text-green-600 leading-none">--</span>
                </div>
                <div class="bg-green-600 text-white text-center py-2 text-sm font-semibold">LOKET 2</div>
            </div>
        </div>
    </div>

</body>

</html>
