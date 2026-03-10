<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Best Month Ever - Midnight Edition</title>
    
    <link rel="stylesheet" href="https://pyscript.net/releases/2024.1.1/core.css" />
    <script type="module" src="https://pyscript.net/releases/2024.1.1/core.js"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: #050510; color: white; overflow-x: hidden; overflow-y: hidden; }

        .hero {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            background: linear-gradient(135deg, #0f0c29, #000000, #24243e);
        }

        .moon {
            position: absolute; top: -150px; left: 50%; transform: translateX(-50%);
            width: 100px; height: 100px; background: #fdfae1; border-radius: 50%;
            box-shadow: 0 0 60px rgba(253, 250, 225, 0.3);
            transition: all 2.5s cubic-bezier(0.23, 1, 0.32, 1); z-index: 1;
        }
        .moon.show { top: 8%; }

        .container {
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px);
            padding: 3rem; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center; max-width: 500px; z-index: 10; transition: all 1.5s ease-in-out;
        }

        .expand-box { max-width: 100%; width: 90%; height: 80vh; border-radius: 40px; }

        .btn {
            display: inline-block; padding: 15px 40px; background: transparent;
            color: #82aaff; border: 2px solid #82aaff; border-radius: 50px;
            font-weight: bold; cursor: pointer; transition: 0.4s;
        }
        .btn:hover { background: #82aaff; color: #050510; box-shadow: 0 0 20px #82aaff; }

        .article-section { padding: 100px 20px; max-width: 900px; margin: 0 auto; opacity: 0; transition: 1.5s; }
        .article-section.visible { opacity: 1; }

        /* Game Container Styling */
        #game-target {
            margin: 40px auto;
            border: 5px solid #82aaff;
            border-radius: 15px;
            overflow: hidden;
            width: 800px;
            height: 600px;
            background: black;
            box-shadow: 0 0 30px rgba(130, 170, 255, 0.3);
        }

        .star { position: absolute; background: white; border-radius: 50%; opacity: 0.5; }
    </style>
</head>
<body>

    <div class="hero">
        <div class="moon" id="moon"></div>
        <div class="container" id="mainContainer">
            <h1 id="title">The Best Month</h1>
            <p id="subtext">December.</p>
            <button class="btn" id="goBtn" onclick="initiateMidnight()">Start</button>
        </div>
    </div>

    <section class="article-section" id="article">
        <article style="text-align: center;">
            <h2 style="color: #82aaff; font-size: 2.5rem;">The Best Day In 2025</h2>
            <p style="margin: 20px 0;">Welcome to the best month in 2025 by Nathan</p>
            
            <div id="game-target">
                </div>

            <p style="font-size: 1.5rem; color: #82aaff;">Sick right?</p>
        </article>
    </section>

    <py-config>
        packages = ["pygame-ce"]
    </py-config>

    <py-script>
import pygame
import random
import asyncio

# Setup for Browser
pygame.init()
WIDTH, HEIGHT = 800, 600
screen = pygame.display.set_mode((WIDTH, HEIGHT))

# --- Paste your game variables here ---
BLACK, WHITE, RED, YELLOW, CYAN, GREEN = (0,0,0), (255,255,255), (255,0,0), (255,255,0), (0,255,255), (0,255,0)
font_ui = pygame.font.SysFont("Courier New", 24, bold=True)
box_rect = pygame.Rect(250, 280, 300, 180)
heart_pos = [box_rect.centerx, box_rect.centery]
bullets, blasts = [], []
hp, max_hp, heals_left = 100, 100, 5
invincible_timer, current_phase = 0, 1
survival_time = 15.0
start_ticks = pygame.time.get_ticks()

def spawn_bullet(speed_mult=1.0):
    return {"rect": pygame.Rect(random.randint(box_rect.left, box_rect.right-10), box_rect.top-20, 10, 10), "speed": random.uniform(4, 6) * speed_mult}

def trigger_side_blast():
    return {"side": random.choice(["left", "right", "up", "down"]), "timer": 40, "state": 0}

async def main():
    global hp, heals_left, current_phase, survival_time, start_ticks, invincible_timer
    running = True
    
    while running:
        screen.fill(BLACK)
        seconds_passed = (pygame.time.get_ticks() - start_ticks) / 1000
        time_left = max(0, survival_time - seconds_passed)

        for event in pygame.event.get():
            if event.type == pygame.QUIT: running = False
            if event.type == pygame.KEYDOWN:
                if event.key == pygame.K_x and heals_left > 0:
                    hp = min(max_hp, hp + 30); heals_left -= 1

        # Phase logic & Movement (Simplified for web)
        keys = pygame.key.get_pressed()
        if keys[pygame.K_LEFT] and heart_pos[0] > box_rect.left + 5: heart_pos[0] -= 5
        if keys[pygame.K_RIGHT] and heart_pos[0] < box_rect.right - 20: heart_pos[0] += 5
        if keys[pygame.K_UP] and heart_pos[1] > box_rect.top + 5: heart_pos[1] -= 5
        if keys[pygame.K_DOWN] and heart_pos[1] < box_rect.bottom - 20: heart_pos[1] += 5

        # --- Collision & Drawing ---
        heart_rect = pygame.Rect(heart_pos[0], heart_pos[1], 16, 16)
        pygame.draw.rect(screen, WHITE, box_rect, 4)
        if invincible_timer > 0: invincible_timer -= 1
        
        # Draw Heart
        if invincible_timer % 4 < 2: pygame.draw.rect(screen, RED, heart_rect)
        
        # Bullets Logic
        if random.random() < 0.05: bullets.append(spawn_bullet())
        for bul in bullets[:]:
            bul["rect"].y += bul["speed"]
            pygame.draw.rect(screen, WHITE, bul["rect"])
            if heart_rect.colliderect(bul["rect"]) and invincible_timer <= 0:
                hp -= 10; invincible_timer = 40

        # UI
        hp_text = font_ui.render(f"HP: {hp}  HEALS: {heals_left}", True, WHITE)
        screen.blit(hp_text, (250, 500))

        pygame.display.flip()
        await asyncio.sleep(0) # Required for PyScript to keep browser responsive

asyncio.run(main())
    </py-script>

    <script>
        // Star generator
        for (let i = 0; i < 80; i++) {
            let star = document.createElement('div');
            star.className = 'star';
            star.style.width = star.style.height = Math.random() * 3 + 'px';
            star.style.top = Math.random() * 100 + '%';
            star.style.left = Math.random() * 100 + '%';
            document.querySelector('.hero').appendChild(star);
        }

        function initiateMidnight() {
            document.getElementById('mainContainer').classList.add('expand-box');
            document.getElementById('moon').classList.add('show');
            document.getElementById('goBtn').style.display = 'none';
            document.body.style.overflowY = 'auto';
            
            setTimeout(() => {
                document.getElementById('article').scrollIntoView({ behavior: 'smooth' });
                document.getElementById('article').classList.add('visible');
            }, 1000);
        }
    </script>
</body>
</html>