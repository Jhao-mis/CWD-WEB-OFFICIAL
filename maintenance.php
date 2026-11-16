<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>404 - Maintenance | Calamba Water District</title>
    <link rel="icon" type="image/x-icon" href="./img/CWDIcon.png">
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, Helvetica, sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            padding: 28px 20px;
            background: linear-gradient(145deg, #eaf6ff, #f8fbff 52%, #e8f4ff);
            color: #17324d;
        }

        main {
            width: min(100%, 600px);
            position: relative;
            z-index: 1;
            padding: clamp(32px, 7vw, 56px) clamp(24px, 7vw, 60px);
            border: 1px solid rgb(255 255 255 / 90%);
            border-radius: 28px;
            background: #fff;
            box-shadow: 0 24px 70px rgb(27 81 126 / 13%);
            text-align: center;
        }

        .decoration {
            width: 300px;
            height: 300px;
            position: absolute;
            border-radius: 50%;
            background: rgb(68 163 221 / 9%);
            pointer-events: none;
        }

        .decoration-one {
            top: -155px;
            left: -115px;
        }

        .decoration-two {
            right: -170px;
            bottom: -180px;
            width: 380px;
            height: 380px;
        }

        .icon-wrap {
            width: 96px;
            height: 96px;
            display: grid;
            place-items: center;
            margin: 0 auto 24px;
            border-radius: 30px;
            background: linear-gradient(145deg, #e7f6ff, #f2faff);
            color: #1683c3;
        }

        .icon-wrap svg {
            width: 54px;
            height: 54px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 8px 13px;
            border-radius: 999px;
            background: #edf7ff;
            color: #176eaa;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #27a5d7;
            box-shadow: 0 0 0 4px rgb(39 165 215 / 14%);
        }

        h1 {
            margin: 0 0 14px;
            color: #153655;
            font-size: clamp(1.8rem, 6vw, 2.45rem);
            line-height: 1.2;
        }

        .message {
            max-width: 430px;
            margin: 0 auto;
            color: #587087;
            font-size: 1.05rem;
            line-height: 1.75;
        }

        .thanks {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid #e8eff5;
            color: #2874a5;
            font-size: 0.95rem;
            font-weight: 700;
        }

        @media (max-width: 420px) {
            main {
                border-radius: 22px;
            }

            .icon-wrap {
                width: 82px;
                height: 82px;
                border-radius: 25px;
            }

            .icon-wrap svg {
                width: 46px;
                height: 46px;
            }
        }
    </style>
</head>
<body>
    <div class="decoration decoration-one" aria-hidden="true"></div>
    <div class="decoration decoration-two" aria-hidden="true"></div>
    <main>
        <div class="icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M32 6C32 6 13 28.1 13 41.5C13 52 21.5 60 32 60C42.5 60 51 52 51 41.5C51 28.1 32 6 32 6Z" fill="currentColor" opacity=".18"/>
                <path d="M32 6C32 6 13 28.1 13 41.5C13 52 21.5 60 32 60C42.5 60 51 52 51 41.5C51 28.1 32 6 32 6Z" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                <path d="M23 43C23 48 26.8 51.5 32 51.5" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M44 13L50 7M48 20L56 18M39 8L40 2" stroke="#f0a744" stroke-width="3.5" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="status"><span class="status-dot"></span> A little maintenance</div>
        <h1>We&rsquo;ll be back soon!</h1>
        <p class="message">We&rsquo;re making a few improvements to serve you better. Our website is taking a short break, so please check back soon.</p>
        <p class="thanks">Thank you for your patience and understanding.</p>
    </main>
</body>
</html>
