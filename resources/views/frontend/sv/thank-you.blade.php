<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grattis!</title>
    <link rel="icon" type="image/png" href="{{ asset('frontend/assets/fi/dist/images/cropped-Favicon-32x32.png') }}">
    <meta name="robots" content="noindex, nofollow">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f5f5f5;
            font-family: 'Montserrat', sans-serif;
            color: #333;
            text-align: center;
            padding: 1rem;
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
        }
        .logo-img {
            width: 100px;
            margin-bottom: 1.2rem;
        }
        h2 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        p {
            font-weight: 400;
            font-size: 1.2rem;
            margin-bottom: 1.2rem;
            line-height: 1.6;
        }
        .countdown {
            font-weight: bold;
            font-size: 1.5rem;
            display: inline-block;
            margin-top: 1rem;
            color: #d9534f;
            min-width: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <script type="text/javascript">
            var timeleft = 5;
            var downloadTimer = setInterval(function(){
                timeleft--;
                document.getElementById("countdowntimer").textContent = timeleft;
                if(timeleft <= 0)
                    clearInterval(downloadTimer);
            },1000);
        </script>

        <h2>Tack för registreringen!</h2>
        <p>Snart kommer din personliga manager att ringa dig från ett internationellt nummer med nödvändig information för att få tillgång till plattformen. Vänligen svara på samtalet för att aktivera ditt konto.</p>
        <br><br>
        <i><p>Du kommer att omdirigeras till plattformen om <span id="countdowntimer" class="countdown">5</span> sekunder...</p></i>
    </div>

    <script type="text/javascript">
        // Decode the URL in case it was URL-encoded by the server
        var url = decodeURIComponent('{{ request('redirect_url') }}');

        setTimeout(function() {
            if (url) {
                window.location.href = url;
            }
        }, 5000); // Redirect after 5 seconds
    </script>
</body>
</html>
