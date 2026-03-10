<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Best Month Ever - Midnight Edition</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Smooth scrolling for the whole page */
        html {
            scroll-behavior: smooth;
        }

        body {
            background: #050510;
            color: white;
            overflow-x: hidden;
            /* Allow vertical scrolling only after click */
            overflow-y: hidden; 
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            background: linear-gradient(135deg, #0f0c29, #000000, #24243e);
        }

        .moon {
            position: absolute;
            top: -150px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 100px;
            background: #fdfae1;
            border-radius: 50%;
            box-shadow: 0 0 60px rgba(253, 250, 225, 0.3);
            transition: all 2.5s cubic-bezier(0.23, 1, 0.32, 1);
            z-index: 1;
        }
        .moon.show { top: 8%; }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 3rem;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            max-width: 500px;
            z-index: 10;
            transition: all 1.5s ease-in-out;
        }

        /* Expansion Animation */
        .expand-box {
            max-width: 100%;
            width: 90%;
            height: 80vh;
            border-radius: 40px;
            background: rgba(255, 255, 255, 0.02);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h1 { font-size: 3.5rem; margin-bottom: 1rem; }
        .highlight { color: #82aaff; font-weight: bold; }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: transparent;
            color: #82aaff;
            border: 2px solid #82aaff;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.4s;
            font-size: 1.1rem;
        }
        .btn:hover {
            background: #82aaff;
            color: #050510;
            box-shadow: 0 0 20px #82aaff;
        }

        /* Article Section */
        .article-section {
            padding: 100px 20px;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(50px);
            transition: all 1.5s ease;
        }
        .article-section.visible {
            opacity: 1;
            transform: translateY(0);
        }

        article h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            color: #82aaff;
        }

        article p {
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            color: #c3cee3;
        }

        /* Star background */
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            opacity: 0.5;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <div class="hero">
        <div class="moon" id="moon"></div>
        
        <div class="container" id="mainContainer">
            <h1 id="title">JANUARY</h1>
            <p id="subtext">A new chapter in the midnight sky.</p>
            <button class="btn" id="goBtn" onclick="initiateMidnight()">Begin Journey</button>
        </div>
    </div>

    <section class="article-section" id="article">
        <article>
            <h2>The Best Day In 2025</h2>
            <p>Welcome to the best month in 2025 by Nathan</p>
            <p></p>
            <p>Sick right</p>
        </article>
    </section>

    <script>
        // Create random background stars
        for (let i = 0; i < 100; i++) {
            let star = document.createElement('div');
            star.className = 'star';
            let size = Math.random() * 3 + 'px';
            star.style.width = size;
            star.style.height = size;
            star.style.top = Math.random() * 100 + '%';
            star.style.left = Math.random() * 100 + '%';
            document.querySelector('.hero').appendChild(star);
        }

        function initiateMidnight() {
            const container = document.getElementById('mainContainer');
            const moon = document.getElementById('moon');
            const article = document.getElementById('article');
            const btn = document.getElementById('goBtn');

            // 1. Expand the box
            container.classList.add('expand-box');
            
            // 2. Drop the moon
            moon.classList.add('show');

            // 3. Hide button and change text
            btn.style.opacity = '0';
            setTimeout(() => { btn.style.display = 'none'; }, 500);

            // 4. Enable scrolling and move down
            document.body.style.overflowY = 'auto';
            
            setTimeout(() => {
                // Smoothly scroll to the article section
                article.scrollIntoView({ behavior: 'smooth' });
                article.classList.add('visible');
            }, 1000);
        }
    </script>
</body>
</html>