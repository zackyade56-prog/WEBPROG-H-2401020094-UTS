<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes Harian</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6dd5fa, #2980b9);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            width: 70%;
            max-width: 600px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.7s ease-in-out;
            text-align: center;
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            color: #2980b9;
            margin-bottom: 15px;
        }

        .quote {
            font-size: 20px;
            padding: 20px;
            background: #f1f9ff;
            border-left: 5px solid #2980b9;
            border-radius: 6px;
            min-height: 60px;
            opacity: 1;
            transition: opacity 0.4s;
        }

        .btn {
            margin-top: 20px;
            background: #2980b9;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1f5f88;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="title">✨ Quotes Harian ✨</div>

        <div class="quote" id="quoteBox"></div>

        <button class="btn" onclick="generateQuote()">🔄 Quotes Random</button>
    </div>

    <script>
        const quotes = @json($quotes);

        function generateQuote() {
            const box = document.getElementById('quoteBox');
            box.style.opacity = 0;

            setTimeout(() => {
                const random = quotes[Math.floor(Math.random() * quotes.length)];
                box.innerHTML = random;
                box.style.opacity = 1;
            }, 300);
        }

        generateQuote(); // tampilkan pertama kali
    </script>

</body>
</html>
