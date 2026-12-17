<style>
    .trang-chu-giang-sinh {
        max-width: 1200px;
        margin: 40px auto !important;
        padding: 0 24px !important;
    }
    .trang-chu-giang-sinh .hero-pixel {
        display: block;
        min-height: 0;
        padding: clamp(14px, 3vw, 30px) !important;
        overflow: hidden;
        border: 2px solid #2ec4b6 !important;
        border-radius: 12px !important;
        background: #0b1020 !important;
        box-shadow: 0 18px 55px rgba(0, 0, 0, .45), inset 0 0 0 5px #172238;
    }
    .hero-banner-svg,
    .pixel-divider-svg {
        display: block;
        width: 100%;
        height: auto;
    }
    .hero-banner-svg {
        shape-rendering: crispEdges;
        border: 2px solid #1f2937;
    }
    .pixel-divider-svg {
        margin: 18px 0 24px;
        overflow: visible;
    }
    .pixel-star,
    .pixel-light {
        animation: pixel-twinkle 1.8s steps(2, end) infinite;
        transform-box: fill-box;
        transform-origin: center;
    }
    .pixel-star:nth-of-type(3n) { animation-delay: .6s; }
    .pixel-light:nth-of-type(2n) { animation-delay: .45s; }
    .pixel-light:nth-of-type(3n) { animation-delay: .9s; }
    .pixel-snow {
        animation: pixel-snow-fall 5s linear infinite;
    }
    .pixel-snow:nth-of-type(2n) { animation-delay: -2.4s; }
    .pixel-snow:nth-of-type(3n) { animation-duration: 6.5s; }
    .pixel-smoke {
        animation: pixel-smoke-rise 2.8s steps(7, end) infinite;
    }
    .pixel-copy {
        padding: 0 10px 12px;
        color: #d7e1d9;
        text-align: center;
    }
    .pixel-copy h1 {
        margin: 0 0 10px;
        color: #f1faee;
        font-size: clamp(25px, 4vw, 38px);
        line-height: 1.2;
        text-shadow: 3px 3px #8c2431;
    }
    .pixel-copy p {
        margin: 0 auto 20px;
        color: #a8dadc;
        line-height: 1.7;
    }
    .pixel-copy a {
        display: inline-block;
        padding: 12px 22px;
        border: 2px solid #ffd166;
        border-radius: 4px;
        background: #8c2431;
        color: #fff3b0;
        font-weight: bold;
        text-decoration: none;
        box-shadow: 4px 4px 0 #461923;
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }
    .pixel-copy a:hover {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 #461923;
        background: #a52c3b;
    }
    @keyframes pixel-twinkle {
        0%, 100% { opacity: 1; }
        50% { opacity: .25; }
    }
    @keyframes pixel-snow-fall {
        from { transform: translateY(-24px); opacity: 0; }
        15%, 85% { opacity: .9; }
        to { transform: translateY(260px); opacity: 0; }
    }
    @keyframes pixel-smoke-rise {
        from { transform: translateY(0); opacity: .85; }
        to { transform: translateY(-28px); opacity: 0; }
    }
    @media (max-width: 600px) {
        .trang-chu-giang-sinh {
            margin: 24px auto !important;
            padding: 0 12px !important;
        }
        .pixel-divider-svg {
            margin: 12px 0 18px;
        }
        .pixel-copy {
            padding: 0 2px 10px;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .pixel-star,
        .pixel-light,
        .pixel-snow,
        .pixel-smoke {
            animation: none;
        }
    }
</style>

<main class="trang-chu-giang-sinh">
    <section class="hero-pixel">
        <svg class="hero-banner-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 280" role="img" aria-labelledby="pixel-banner-title">
            <title id="pixel-banner-title">Giáng sinh pixel tại cửa hàng thuê game</title>
            <rect width="900" height="280" fill="#0b1020"/>
            <rect y="92" width="900" height="72" fill="#10172a"/>
            <rect y="164" width="900" height="84" fill="#162038"/>
            <rect x="640" y="40" width="24" height="24" fill="#ffd166" opacity=".16"/>
            <rect x="644" y="44" width="16" height="16" fill="#ffd166"/>
            <rect x="652" y="44" width="8" height="12" fill="#10172a"/>
            <rect x="648" y="44" width="4" height="4" fill="#fff3b0"/>

            <g fill="#1e293b">
                <rect x="160" y="216" width="60" height="24"/>
                <rect x="176" y="204" width="28" height="12"/>
                <rect x="240" y="220" width="96" height="20"/>
                <rect x="268" y="208" width="40" height="12"/>
                <rect x="572" y="216" width="88" height="24"/>
                <rect x="596" y="204" width="40" height="12"/>
            </g>
            <rect y="240" width="900" height="12" fill="#cbd5e1"/>
            <rect y="248" width="900" height="32" fill="#f1faee"/>
            <rect x="20" y="236" width="128" height="8" fill="#e2f1f8"/>
            <rect x="688" y="236" width="180" height="8" fill="#e2f1f8"/>

            <g fill="#ffd166">
                <rect class="pixel-star" x="196" y="48" width="4" height="4"/>
                <rect class="pixel-star" x="444" y="32" width="4" height="4"/>
                <rect class="pixel-star" x="796" y="52" width="4" height="4"/>
            </g>
            <g fill="#f1faee">
                <rect class="pixel-star" x="260" y="34" width="4" height="4"/>
                <rect class="pixel-star" x="556" y="46" width="4" height="4"/>
                <rect class="pixel-star" x="128" y="40" width="4" height="12"/>
                <rect x="124" y="44" width="12" height="4"/>
            </g>
            <g fill="#a8dadc">
                <rect class="pixel-star" x="336" y="54" width="4" height="4"/>
                <rect class="pixel-star" x="720" y="36" width="4" height="4"/>
            </g>

            <path d="M12 18H888" stroke="#30363d" stroke-width="4"/>
            <g>
                <rect class="pixel-light" x="46" y="24" width="8" height="8" fill="#e63946"/>
                <rect class="pixel-light" x="106" y="24" width="8" height="8" fill="#ffd166"/>
                <rect class="pixel-light" x="166" y="24" width="8" height="8" fill="#2ec4b6"/>
                <rect class="pixel-light" x="226" y="24" width="8" height="8" fill="#f1faee"/>
                <rect class="pixel-light" x="286" y="24" width="8" height="8" fill="#e63946"/>
                <rect class="pixel-light" x="346" y="24" width="8" height="8" fill="#ffd166"/>
                <rect class="pixel-light" x="406" y="24" width="8" height="8" fill="#2ec4b6"/>
                <rect class="pixel-light" x="466" y="24" width="8" height="8" fill="#f1faee"/>
                <rect class="pixel-light" x="526" y="24" width="8" height="8" fill="#e63946"/>
                <rect class="pixel-light" x="586" y="24" width="8" height="8" fill="#ffd166"/>
                <rect class="pixel-light" x="646" y="24" width="8" height="8" fill="#2ec4b6"/>
                <rect class="pixel-light" x="706" y="24" width="8" height="8" fill="#f1faee"/>
                <rect class="pixel-light" x="766" y="24" width="8" height="8" fill="#e63946"/>
                <rect class="pixel-light" x="826" y="24" width="8" height="8" fill="#ffd166"/>
            </g>

            <g shape-rendering="crispEdges">
                <path d="M96 62l-8 12h6v6h12v-6h6l-8-12z" fill="#ffd166"/>
                <rect x="92" y="80" width="12" height="12" fill="#2ec4b6"/>
                <rect x="84" y="92" width="28" height="16" fill="#1b7a6e"/>
                <rect x="88" y="92" width="20" height="8" fill="#2ec4b6"/>
                <rect x="72" y="108" width="52" height="28" fill="#14534b"/>
                <rect x="76" y="108" width="44" height="20" fill="#1b7a6e"/>
                <rect x="80" y="112" width="36" height="12" fill="#2ec4b6"/>
                <rect x="56" y="136" width="84" height="36" fill="#14534b"/>
                <rect x="60" y="136" width="76" height="28" fill="#1b7a6e"/>
                <rect x="68" y="140" width="60" height="16" fill="#2ec4b6"/>
                <rect x="44" y="172" width="108" height="40" fill="#0f3d37"/>
                <rect x="48" y="172" width="100" height="32" fill="#14534b"/>
                <rect x="56" y="176" width="84" height="20" fill="#1b7a6e"/>
                <path d="M44 208h20v4H44zm88 0h20v4h-20zM56 168h16v4H56zm68 0h16v4h-16z" fill="#f1faee"/>
                <rect x="88" y="212" width="20" height="28" fill="#6b4226"/>
                <rect x="92" y="212" width="8" height="28" fill="#8c5835"/>
                <rect x="52" y="220" width="24" height="20" fill="#e63946"/>
                <rect x="62" y="220" width="4" height="20" fill="#ffd166"/>
                <rect x="116" y="224" width="24" height="16" fill="#2ec4b6"/>
                <rect x="126" y="224" width="4" height="16" fill="#e63946"/>
                <rect class="pixel-star" x="94" y="96" width="6" height="6" fill="#e63946"/>
                <rect class="pixel-star" x="82" y="120" width="6" height="6" fill="#ffd166"/>
                <rect class="pixel-star" x="108" y="152" width="6" height="6" fill="#e63946"/>
                <rect class="pixel-star" x="68" y="184" width="6" height="6" fill="#ffd166"/>
            </g>

            <g shape-rendering="crispEdges">
                <rect x="812" y="116" width="16" height="36" fill="#64748b"/>
                <g class="pixel-smoke" fill="#cbd5e1">
                    <rect x="816" y="96" width="8" height="8"/>
                    <rect x="822" y="84" width="10" height="8"/>
                </g>
                <path d="M752 136h64v12h12v12h12v10h-8v70H736v-70h-8v-10h12v-12h12z" fill="#334155"/>
                <rect x="752" y="132" width="64" height="8" fill="#f1faee"/>
                <rect x="740" y="144" width="88" height="8" fill="#e2f1f8"/>
                <rect x="736" y="168" width="96" height="72" fill="#5c3a21"/>
                <rect x="740" y="176" width="88" height="4" fill="#7a4e2d"/>
                <rect x="740" y="192" width="88" height="4" fill="#7a4e2d"/>
                <rect x="750" y="196" width="22" height="44" fill="#3e2716"/>
                <rect x="786" y="188" width="32" height="28" fill="#ffd166"/>
                <rect x="790" y="192" width="24" height="20" fill="#fff3b0"/>
                <rect x="800" y="192" width="4" height="20" fill="#3e2716"/>
                <rect x="790" y="200" width="24" height="4" fill="#3e2716"/>
            </g>

            <g fill="#f1faee">
                <rect class="pixel-snow" x="60" y="0" width="4" height="4"/>
                <rect class="pixel-snow" x="276" y="12" width="4" height="4"/>
                <rect class="pixel-snow" x="540" y="4" width="4" height="4"/>
                <rect class="pixel-snow" x="760" y="18" width="4" height="4"/>
                <rect class="pixel-snow" x="148" y="8" width="4" height="4"/>
                <rect class="pixel-snow" x="380" y="0" width="4" height="4"/>
                <rect class="pixel-snow" x="632" y="10" width="4" height="4"/>
                <rect class="pixel-snow" x="844" y="6" width="4" height="4"/>
            </g>

            <rect x="190" y="62" width="520" height="25" fill="#161b22" opacity=".95"/>
            <rect x="190" y="62" width="520" height="2" fill="#2ec4b6"/>
            <rect x="190" y="85" width="520" height="2" fill="#2ec4b6"/>
            <text x="450" y="79" text-anchor="middle" fill="#ffd166" font-family="Courier New, monospace" font-size="12" font-weight="bold" letter-spacing="1">★ MERRY CHRISTMAS · GAME EDITION ★</text>
            <text x="453" y="137" text-anchor="middle" fill="#e63946" font-family="Courier New, monospace" font-size="32" font-weight="bold">CHÚC MỪNG GIÁNG SINH</text>
            <text x="450" y="133" text-anchor="middle" fill="#f1faee" font-family="Courier New, monospace" font-size="32" font-weight="bold">CHÚC MỪNG GIÁNG SINH</text>
            <text x="450" y="168" text-anchor="middle" fill="#a8dadc" font-family="Courier New, monospace" font-size="16" font-weight="bold">CỬA HÀNG THUÊ GAME</text>
            <text x="450" y="201" text-anchor="middle" fill="#cbd5e1" font-family="Courier New, monospace" font-size="13">&gt; mở quà, săn game, tận hưởng mùa lễ hội</text>

            <path d="M0 0h900v4H0zM0 276h900v4H0zM0 0h4v280H0zM896 0h4v280h-4z" fill="#2ec4b6"/>
            <path d="M0 0h16v4H0zm0 0h4v16H0zm884 0h16v4h-16zm12 0h4v16h-4z" fill="#ffd166"/>
            <path d="M0 276h16v4H0zm0-12h4v16H0zm884 12h16v4h-16zm12-12h4v16h-4z" fill="#e63946"/>
        </svg>

        <svg class="pixel-divider-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 34" role="img" aria-label="Dây đèn Giáng sinh pixel nhấp nháy">
            <path d="M8 8Q225 30 450 8T892 8" fill="none" stroke="#475569" stroke-width="3"/>
            <g>
                <rect class="pixel-light" x="42" y="10" width="10" height="12" fill="#e63946"/>
                <rect class="pixel-light" x="126" y="17" width="10" height="12" fill="#ffd166"/>
                <rect class="pixel-light" x="210" y="20" width="10" height="12" fill="#2ec4b6"/>
                <rect class="pixel-light" x="294" y="21" width="10" height="12" fill="#f1faee"/>
                <rect class="pixel-light" x="378" y="17" width="10" height="12" fill="#e63946"/>
                <rect class="pixel-light" x="462" y="10" width="10" height="12" fill="#ffd166"/>
                <rect class="pixel-light" x="546" y="17" width="10" height="12" fill="#2ec4b6"/>
                <rect class="pixel-light" x="630" y="20" width="10" height="12" fill="#f1faee"/>
                <rect class="pixel-light" x="714" y="21" width="10" height="12" fill="#e63946"/>
                <rect class="pixel-light" x="798" y="17" width="10" height="12" fill="#ffd166"/>
                <rect class="pixel-light" x="882" y="10" width="10" height="12" fill="#2ec4b6"/>
            </g>
        </svg>

        <div class="pixel-copy">
            <h1>Chào mừng bạn đến với cửa hàng thuê game</h1>
            <p>Khám phá các trò chơi, nhận ưu đãi mùa lễ hội và theo dõi đơn thuê của bạn tại đây.</p>
            <a href="index.php?page_layout=troChoi.php">Xem trò chơi</a>
        </div>
    </section>
</main>
