{{-- ================================================================
     SAYT ROBOT-YORDAMCHISI — rasmdagi 3D-robotga o'xshab qilingan
     (dumaloq oq korpus, katta qora vizor, quloq-podlar, silindrsimon
     "g'ildirakli" oyoq-poyabzallar, bitta ko'tarilgan qo'lida qizil dona)
     - Yurganda tana yumshoq bukiladi, oyoqlar SEKIN va SILLIQ qadam tashlaydi
       (avvalgidek "qiltiriq"/tez-tez qimirlash yo'q)
     - Bir necha marta joy almashtirgandan so'ng o'ng-past burchakka
       "joylashib oladi", tik turadi va o'zidan ma'lumot kartasini ochadi
     - Karta 2 daqiqa ochiq turadi, so'ng yopiladi va robot yana
       yugurib yurishni davom ettiradi
     - Bosilganda ham istalgan vaqtda kartani ochadi/yopadi

     ISHLATISH: shu faylni resources/views/partials/site-robot.blade.php
     qilib saqlang, so'ng layouts/app.blade.php faylida </body> tegidan
     OLDIN quyidagini yozing:

         @include('partials.site-robot')
================================================================ --}}

<button type="button" id="siteRobotBtn" title="Yordamchi bilan bog'lanish">
    <div class="robot-figure" id="robotFigure">

        {{-- Bosh: dumaloq, katta qora vizor + ikki yon quloq-pod --}}
        <div class="robot-head">
            <div class="robot-ear robot-ear-left"></div>
            <div class="robot-ear robot-ear-right"></div>
            <div class="robot-visor">
                <div class="robot-visor-shine"></div>
            </div>
        </div>

        {{-- Tana: keng, dumaloq yelka + torscha bel --}}
        <div class="robot-torso">
            <div class="robot-torso-shine"></div>
        </div>
        <div class="robot-waist"></div>

        {{-- Yelka bo'g'inlari --}}
        <div class="robot-joint robot-shoulder-left"></div>
        <div class="robot-joint robot-shoulder-right"></div>

        {{-- Chap qo'l — osilib turadi --}}
        <div class="robot-arm-upper robot-arm-upper-left">
            <div class="robot-arm-lower robot-arm-lower-left">
                <div class="robot-hand robot-hand-left"></div>
            </div>
        </div>

        {{-- O'ng qo'l — chap qo'l bilan bir xil, tekis osilib turadi --}}
        <div class="robot-arm-upper robot-arm-upper-right">
            <div class="robot-arm-lower robot-arm-lower-right">
                <div class="robot-hand robot-hand-right"></div>
            </div>
        </div>

        {{-- Son bo'g'inlari --}}
        <div class="robot-joint robot-hip-left"></div>
        <div class="robot-joint robot-hip-right"></div>

        {{-- Oyoqlar: son -> boldir -> silindrsimon g'ildirakli poyabzal --}}
        <div class="robot-leg-upper robot-leg-upper-left">
            <div class="robot-leg-lower robot-leg-lower-left">
                <div class="robot-foot robot-foot-left">
                    <span class="robot-wheel"></span>
                </div>
            </div>
        </div>
        <div class="robot-leg-upper robot-leg-upper-right">
            <div class="robot-leg-lower robot-leg-lower-right">
                <div class="robot-foot robot-foot-right">
                    <span class="robot-wheel"></span>
                </div>
            </div>
        </div>
    </div>
</button>

<div id="siteRobotCard">
    <button type="button" id="siteRobotCardClose" aria-label="Yopish">
        <i class="fas fa-times"></i>
    </button>

    <div class="site-robot-card-head">
        <span class="site-robot-card-avatar"><i class="fas fa-robot"></i></span>
        <div>
            <strong>Kutubxona yordamchisi</strong>
            <small>Sizga foydali havolalar</small>
        </div>
    </div>

    <div class="site-robot-card-body">
        <p>Bizning elektron kundalik tizimimiz bilan tanishing:</p>
        <a href="https://kundalik.com" target="_blank" rel="noopener" class="site-robot-link">
            <i class="fas fa-globe"></i> kundalik.com
        </a>

        <p>Yangiliklar va e'lonlardan xabardor bo'lish uchun Telegram kanalimizga qo'shiling:</p>
        <a href="https://t.me/KUTUBXONA_WEB" target="_blank" rel="noopener" class="site-robot-link site-robot-link-tg">
            <i class="fab fa-telegram"></i> Telegram kanal
        </a>

        <div class="site-robot-qr">
            <img src="{{ asset('images/kutubxona.png') }}" alt="Telegram QR kod" loading="lazy">
            <span><i class="fas fa-qrcode"></i> Telefon kamerasi bilan skanerlang</span>
        </div>
    </div>
</div>

<style>
    /* ================================================================
       ROBOT TUGMASI — rasmdagi dumaloq oq-kulrang, ko'k/qora
       aksentli, silindrsimon g'ildirakli robot figurasi
    ================================================================ */
    :root {
        --robot-white: #fdfefe;
        --robot-white-shadow: #dbe3ea;
        --robot-navy: #1f2a3c;
        --robot-blue: #2f6fed;
        --robot-blue-light: #6fa4ff;
        --robot-outline: #1c2431;
        --robot-red: #e0473f;
    }

    #siteRobotBtn {
        position: fixed;
        right: 16px;
        bottom: 16px;
        width: 54px;
        height: 92px;
        background: transparent;
        border: none;
        padding: 0;
        cursor: pointer;
        z-index: 1900;
        opacity: 0;
        transition:
            left 1.6s ease-in-out,
            top 1.6s ease-in-out,
            right 0.6s ease,
            bottom 0.6s ease,
            opacity 0.6s ease;
        filter: drop-shadow(0 8px 8px rgba(20, 30, 45, 0.35));
    }
    #siteRobotBtn:hover .robot-figure {
        transform: scale(1.08);
    }

    .robot-figure {
        position: relative;
        width: 100%;
        height: 100%;
        transition: transform 0.2s ease;
    }
    .robot-figure.face-left { transform: scaleX(-1); }
    #siteRobotBtn:hover .robot-figure.face-left { transform: scaleX(-1) scale(1.08); }

    /* ==== Bosh: katta dumaloq, oq, qora vizor, yon quloq-podlar ==== */
    .robot-head {
        position: absolute;
        top: 0;
        left: 50%;
        width: 30px;
        height: 26px;
        background: radial-gradient(circle at 35% 30%, var(--robot-white) 0%, var(--robot-white-shadow) 100%);
        border-radius: 50% 50% 46% 46%;
        border: 1.5px solid var(--robot-outline);
        transform: translateX(-50%);
        z-index: 3;
        box-shadow: inset 0 -3px 3px rgba(150, 165, 185, 0.4);
    }
    .robot-ear {
        position: absolute;
        top: 6px;
        width: 6px;
        height: 10px;
        background: linear-gradient(180deg, var(--robot-white), var(--robot-white-shadow));
        border: 1.5px solid var(--robot-outline);
        border-radius: 3px;
    }
    .robot-ear-left  { left: -5px; }
    .robot-ear-right { right: -5px; }

    .robot-visor {
        position: absolute;
        top: 9px;
        left: 50%;
        width: 21px;
        height: 9px;
        background: linear-gradient(160deg, #232d3d, #0b0f16 70%);
        clip-path: polygon(8% 100%, 92% 100%, 100% 25%, 50% 0%, 0% 25%);
        transform: translateX(-50%);
        overflow: hidden;
    }
    .robot-visor-shine {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 7px;
        height: 4px;
        background: rgba(255, 255, 255, 0.35);
        border-radius: 50%;
        transform: rotate(-20deg);
    }

    /* ==== Tana: keng dumaloq yelka + torscha bel (rasmdagidek) ==== */
    .robot-torso {
        position: absolute;
        top: 24px;
        left: 50%;
        width: 30px;
        height: 22px;
        background: radial-gradient(circle at 35% 25%, var(--robot-white) 0%, var(--robot-white-shadow) 100%);
        border-radius: 15px 15px 12px 12px;
        border: 1.5px solid var(--robot-outline);
        transform: translateX(-50%);
        z-index: 1;
        box-shadow: inset 0 -4px 4px rgba(150, 165, 185, 0.35);
        overflow: hidden;
    }
    .robot-torso-shine {
        position: absolute;
        top: 2px;
        left: 4px;
        width: 8px;
        height: 6px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
    }
    .robot-waist {
        position: absolute;
        top: 44px;
        left: 50%;
        width: 16px;
        height: 15px;
        background: linear-gradient(180deg, var(--robot-white-shadow), var(--robot-white) 60%);
        border: 1.5px solid var(--robot-outline);
        border-radius: 8px;
        transform: translateX(-50%);
        z-index: 0;
        box-shadow: inset 0 -3px 3px rgba(150, 165, 185, 0.35);
    }
    .robot-waist::before {
        content: "";
        position: absolute;
        top: -3px;
        left: -3px;
        width: 5px;
        height: 6px;
        background: var(--robot-navy);
        border: 1.5px solid var(--robot-outline);
        border-radius: 2px;
    }
    .robot-waist::after {
        content: "";
        position: absolute;
        top: -3px;
        right: -3px;
        width: 5px;
        height: 6px;
        background: var(--robot-navy);
        border: 1.5px solid var(--robot-outline);
        border-radius: 2px;
    }

    /* ==== Bo'g'inlar (yelka / son) — ko'k metall sharcha ==== */
    .robot-joint {
        position: absolute;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--robot-blue);
        border: 1.5px solid var(--robot-outline);
        z-index: 2;
        box-shadow: 0 0 3px rgba(47, 111, 237, 0.6);
    }
    .robot-shoulder-left  { top: 25px; left: -2px; }
    .robot-shoulder-right { top: 25px; right: -2px; }
    .robot-hip-left  { top: 53px; left: 10px; }
    .robot-hip-right { top: 53px; right: 10px; }

    /* ==== Qo'llar — yupqa, oq, ko'k bo'g'inli ==== */
    .robot-arm-upper {
        position: absolute;
        top: 30px;
        width: 5px;
        height: 13px;
        background: linear-gradient(180deg, var(--robot-white), var(--robot-white-shadow));
        border: 1.5px solid var(--robot-outline);
        border-radius: 3px;
        transform-origin: top center;
        z-index: 2;
    }
    .robot-arm-upper-left  { left: -2px; transform: rotate(4deg); }
    .robot-arm-upper-right { right: -2px; transform: rotate(-4deg); }

    .robot-arm-lower {
        position: absolute;
        top: 11px;
        left: -1.5px;
        width: 6px;
        height: 12px;
        background: linear-gradient(180deg, var(--robot-white-shadow), var(--robot-white));
        border: 1.5px solid var(--robot-outline);
        border-radius: 3px;
        transform-origin: top center;
    }
    .robot-arm-lower::before {
        content: "";
        position: absolute;
        top: -3px;
        left: 50%;
        width: 8px;
        height: 6px;
        background: var(--robot-blue);
        border: 1.5px solid var(--robot-outline);
        border-radius: 50%;
        transform: translateX(-50%);
        z-index: -1;
    }
    .robot-arm-lower-left  { transform: rotate(2deg); }
    .robot-arm-lower-right { transform: rotate(-2deg); }

    .robot-hand {
        position: absolute;
        top: 10px;
        left: -1.5px;
        width: 8px;
        height: 7px;
        background: var(--robot-white);
        border: 1.5px solid var(--robot-outline);
        border-radius: 45% 45% 50% 50%;
        box-shadow: inset -1px -1px 1px rgba(150, 165, 185, 0.5);
    }
    .robot-pill {
        position: absolute;
        top: -4px;
        left: 1px;
        width: 5px;
        height: 3px;
        background: linear-gradient(90deg, var(--robot-red) 50%, var(--robot-white) 50%);
        border: 1px solid var(--robot-outline);
        border-radius: 2px;
        transform: rotate(-25deg);
    }

    /* ==== Oyoqlar — son (yupqa ko'k) + boldir + silindrsimon poyabzal ==== */
    .robot-leg-upper {
        position: absolute;
        top: 55px;
        width: 6px;
        height: 10px;
        background: linear-gradient(180deg, var(--robot-white), var(--robot-white-shadow));
        border: 1.5px solid var(--robot-outline);
        border-radius: 3px;
        transform-origin: top center;
        z-index: 1;
    }
    .robot-leg-upper-left  { left: 9px; }
    .robot-leg-upper-right { right: 9px; }

    .robot-leg-lower {
        position: absolute;
        top: 9px;
        left: -1px;
        width: 6px;
        height: 9px;
        background: linear-gradient(180deg, var(--robot-white-shadow), var(--robot-white));
        border: 1.5px solid var(--robot-outline);
        border-radius: 3px;
        transform-origin: top center;
    }

    .robot-foot {
        position: absolute;
        bottom: -18px;
        left: -5px;
        width: 16px;
        height: 18px;
        background: linear-gradient(180deg, var(--robot-white), var(--robot-white-shadow));
        border: 1.5px solid var(--robot-outline);
        border-radius: 7px 7px 6px 6px;
        transform-origin: top center;
        z-index: 1;
    }
    .robot-wheel {
        position: absolute;
        bottom: 2px;
        right: -4px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--robot-navy);
        border: 1.5px solid var(--robot-outline);
    }

    /* ================================================================
       ANIMATSIYALAR — sekin, silliq, "qiltiriq" bo'lmaydigan yurish
    ================================================================ */

    /* --- YUGURISH holati: kichik burchak, uzun davomiylik, ease-in-out
       -> oyoqlar tez-tez qaltirab emas, sekin va bir maromda qadam tashlaydi --- */
    .robot-figure.walking .robot-leg-upper-left  { animation: robotLegUpperLeft 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-leg-upper-right { animation: robotLegUpperRight 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-leg-lower-left  { animation: robotLegLowerLeft 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-leg-lower-right { animation: robotLegLowerRight 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-foot-left  { animation: robotFootLeft 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-foot-right { animation: robotFootRight 0.9s ease-in-out infinite; }

    .robot-figure.walking .robot-arm-upper-left  { animation: robotArmUpperLeft 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-arm-lower-left  { animation: robotArmLowerLeft 0.9s ease-in-out infinite; }
    /* o'ng qo'l doim ko'tarilgan holatda qoladi (rasmdagidek), faqat sal tebranadi */
    .robot-figure.walking .robot-arm-upper-right { animation: robotArmUpperRight 0.9s ease-in-out infinite; }
    .robot-figure.walking .robot-arm-lower-right { animation: robotArmLowerRight 0.9s ease-in-out infinite; }

    .robot-figure.walking .robot-head,
    .robot-figure.walking .robot-torso,
    .robot-figure.walking .robot-waist {
        animation: robotBounce 0.9s ease-in-out infinite;
    }

    @keyframes robotLegUpperLeft {
        0%, 100% { transform: rotate(22deg); }
        50% { transform: rotate(-22deg); }
    }
    @keyframes robotLegUpperRight {
        0%, 100% { transform: rotate(-22deg); }
        50% { transform: rotate(22deg); }
    }
    @keyframes robotLegLowerLeft {
        0%, 100% { transform: rotate(-14deg); }
        50% { transform: rotate(12deg); }
    }
    @keyframes robotLegLowerRight {
        0%, 100% { transform: rotate(12deg); }
        50% { transform: rotate(-14deg); }
    }
    @keyframes robotFootLeft {
        0%, 100% { transform: rotate(8deg); }
        50% { transform: rotate(-6deg); }
    }
    @keyframes robotFootRight {
        0%, 100% { transform: rotate(-6deg); }
        50% { transform: rotate(8deg); }
    }
    @keyframes robotArmUpperLeft {
        0%, 100% { transform: rotate(-18deg); }
        50% { transform: rotate(18deg); }
    }
    @keyframes robotArmLowerLeft {
        0%, 100% { transform: rotate(10deg); }
        50% { transform: rotate(-8deg); }
    }
    @keyframes robotArmUpperRight {
        0%, 100% { transform: rotate(4deg); }
        50% { transform: rotate(-4deg); }
    }
    @keyframes robotArmLowerRight {
        0%, 100% { transform: rotate(-8deg); }
        50% { transform: rotate(6deg); }
    }
    @keyframes robotBounce {
        0%, 100% { transform: translateX(-50%) translateY(0); }
        50% { transform: translateX(-50%) translateY(-2px); }
    }

    /* --- JOYIDA "MARSH" (shuffling): manzilga yetganda oyoqlari
       sekin, yumshoq qadam tashlab turadi, so'ng yana yuguradi --- */
    .robot-figure.shuffling .robot-leg-upper-left {
        animation: robotShuffleStep 1.8s ease-in-out infinite;
    }
    .robot-figure.shuffling .robot-leg-lower-left {
        animation: robotShuffleShin 1.8s ease-in-out infinite;
    }
    .robot-figure.shuffling .robot-foot-left {
        animation: robotShuffleFoot 1.8s ease-in-out infinite;
    }
    .robot-figure.shuffling .robot-leg-upper-right {
        animation: robotShuffleStep 1.8s ease-in-out infinite;
        animation-delay: 0.9s;
    }
    .robot-figure.shuffling .robot-leg-lower-right {
        animation: robotShuffleShin 1.8s ease-in-out infinite;
        animation-delay: 0.9s;
    }
    .robot-figure.shuffling .robot-foot-right {
        animation: robotShuffleFoot 1.8s ease-in-out infinite;
        animation-delay: 0.9s;
    }
    .robot-figure.shuffling .robot-head,
    .robot-figure.shuffling .robot-torso,
    .robot-figure.shuffling .robot-waist {
        animation: robotShuffleSway 1.8s ease-in-out infinite;
    }
    .robot-figure.shuffling .robot-arm-upper-left  { transform: rotate(-6deg); }
    .robot-figure.shuffling .robot-arm-lower-left  { transform: rotate(4deg); }
    .robot-figure.shuffling .robot-arm-upper-right { transform: rotate(-6deg); }
    .robot-figure.shuffling .robot-arm-lower-right { transform: rotate(-4deg); }

    @keyframes robotShuffleStep {
        0%, 20% { transform: rotate(0deg); }
        40% { transform: rotate(-12deg); }
        60%, 100% { transform: rotate(0deg); }
    }
    @keyframes robotShuffleShin {
        0%, 20% { transform: rotate(0deg); }
        40% { transform: rotate(14deg); }
        60%, 100% { transform: rotate(0deg); }
    }
    @keyframes robotShuffleFoot {
        0%, 20% { transform: rotate(0deg); }
        40% { transform: rotate(-8deg); }
        60%, 100% { transform: rotate(0deg); }
    }
    @keyframes robotShuffleSway {
        0%, 100% { transform: translateX(-50%) translateY(0) rotate(0deg); }
        40% { transform: translateX(-50%) translateY(-1px) rotate(-2deg); }
        80% { transform: translateX(-50%) translateY(-1px) rotate(2deg); }
    }

    /* --- TIK TURISH holati (joylashib, karta ochilganda) — sekin nafas olish --- */
    .robot-figure:not(.walking):not(.shuffling) .robot-head,
    .robot-figure:not(.walking):not(.shuffling) .robot-torso,
    .robot-figure:not(.walking):not(.shuffling) .robot-waist {
        animation: robotIdleBreath 2.6s ease-in-out infinite;
    }
    .robot-figure:not(.walking):not(.shuffling) .robot-leg-upper-left,
    .robot-figure:not(.walking):not(.shuffling) .robot-leg-upper-right,
    .robot-figure:not(.walking):not(.shuffling) .robot-leg-lower-left,
    .robot-figure:not(.walking):not(.shuffling) .robot-leg-lower-right,
    .robot-figure:not(.walking):not(.shuffling) .robot-foot-left,
    .robot-figure:not(.walking):not(.shuffling) .robot-foot-right {
        transform: rotate(0deg);
    }
    .robot-figure:not(.walking):not(.shuffling) .robot-arm-upper-left  { transform: rotate(4deg); }
    .robot-figure:not(.walking):not(.shuffling) .robot-arm-lower-left  { transform: rotate(2deg); }
    .robot-figure:not(.walking):not(.shuffling) .robot-arm-upper-right { transform: rotate(-4deg); }
    .robot-figure:not(.walking):not(.shuffling) .robot-arm-lower-right { transform: rotate(-2deg); }
    @keyframes robotIdleBreath {
        0%, 100% { transform: translateX(-50%) translateY(0); }
        50% { transform: translateX(-50%) translateY(-1.5px); }
    }

    /* ==== Yordamchi kartasi ==== */
    #siteRobotCard {
        position: fixed;
        right: 16px;
        bottom: 116px;
        width: min(300px, calc(100vw - 32px));
        background: #111827;
        border: 1px solid rgba(47, 111, 237, 0.25);
        border-radius: 16px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
        padding: 16px;
        z-index: 1899;
        transform: translateY(16px) scale(0.95);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }
    #siteRobotCard.show {
        transform: translateY(0) scale(1);
        opacity: 1;
        pointer-events: auto;
    }

    .site-robot-card-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .site-robot-card-avatar {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #64748b, #1e293b);
        color: #6fa4ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .site-robot-card-head strong {
        display: block;
        color: #fff;
        font-size: 14px;
    }
    .site-robot-card-head small {
        color: #9ca3af;
        font-size: 11.5px;
    }

    .site-robot-card-body p {
        color: #9ca3af;
        font-size: 12.5px;
        margin: 0 0 8px 0;
        line-height: 1.4;
    }
    .site-robot-link {
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(47, 111, 237, 0.12);
        border: 1px solid rgba(47, 111, 237, 0.25);
        color: #93b8fd;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
        padding: 9px 12px;
        border-radius: 10px;
        margin-bottom: 14px;
        transition: all 0.2s ease;
    }
    .site-robot-link:last-child { margin-bottom: 0; }
    .site-robot-link:hover {
        background: rgba(47, 111, 237, 0.22);
        color: #fff;
        transform: translateY(-2px);
    }
    .site-robot-link-tg {
        background: rgba(34, 158, 217, 0.12);
        border-color: rgba(34, 158, 217, 0.3);
        color: #7dd3fc;
    }
    .site-robot-link-tg:hover {
        background: rgba(34, 158, 217, 0.22);
    }

    .site-robot-qr {
        margin-top: 2px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .site-robot-qr img {
        width: 118px;
        height: 118px;
        border-radius: 12px;
        background: #000;
        border: 1px solid rgba(47, 111, 237, 0.25);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        object-fit: contain;
    }
    .site-robot-qr span {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #9ca3af;
        font-size: 11.5px;
        text-align: center;
    }
    .site-robot-qr span i {
        color: #6fa4ff;
    }

    #siteRobotCardClose {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.06);
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 11px;
        transition: all 0.2s ease;
    }
    #siteRobotCardClose:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    /* ==== Mobil moslashuv ==== */
    @media (max-width: 480px) {
        #siteRobotCard { right: 12px; bottom: 112px; }
        #siteRobotBtn { right: 12px; bottom: 12px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ============================================================
       SOZLAMALAR — kerak bo'lsa shu raqamlarni o'zgartirishingiz mumkin
    ============================================================ */
    var ROBOT_WIDTH = 54;                    // robot figurasining kengligi (px)
    var ROBOT_HEIGHT = 92;                   // robot figurasining balandligi (px)
    var MARGIN = 16;                         // ekran chetidan masofa (px)
    var WANDER_INTERVAL_MS = 4200;           // necha millisekundda bir joy almashtiradi (yuguradi)
    var TRAVEL_DURATION_MS = 1600;           // joy almashtirish (yugurish) necha millisekund davom etadi — CSS transitiondagi bilan bir xil bo'lsin
    var WANDER_PHASE_DURATION_MS = 4 * 60 * 1000; // robot necha millisekund yugurib yurgandan keyin "joylashib" karta ochadi (4 daqiqa)
    var CARD_OPEN_DURATION_MS = 2 * 60 * 1000; // karta necha millisekund ochiq turadi (2 daqiqa)
    var NAVBAR_SAFE_TOP = 90;                // yuqoridagi navbar tagidan yursin

    var robotBtn = document.getElementById('siteRobotBtn');
    var robotFigure = document.getElementById('robotFigure');
    var card = document.getElementById('siteRobotCard');
    var cardCloseBtn = document.getElementById('siteRobotCardClose');

    if (!robotBtn || !card || !robotFigure) return;

    var wanderTimerId = null;
    var dockTimerId = null;
    var closeTimerId = null;
    var shuffleTimerId = null;
    var isDocked = false;
    var lastLeft = null;

    function getSafeBounds() {
        var maxLeft = Math.max(MARGIN, window.innerWidth - ROBOT_WIDTH - MARGIN);
        var maxTop = Math.max(NAVBAR_SAFE_TOP, window.innerHeight - ROBOT_HEIGHT - MARGIN);
        return { minLeft: MARGIN, maxLeft: maxLeft, minTop: NAVBAR_SAFE_TOP, maxTop: maxTop };
    }

    function moveToRandomSpot() {
        if (isDocked) return;
        clearTimeout(shuffleTimerId);

        var b = getSafeBounds();
        var left = Math.round(b.minLeft + Math.random() * (b.maxLeft - b.minLeft));
        var top = Math.round(b.minTop + Math.random() * (b.maxTop - b.minTop));

        // Qaysi tomonga "qarab" yugurayotganini aniqlash (chapga/o'ngga)
        if (lastLeft !== null) {
            if (left < lastLeft) {
                robotFigure.classList.add('face-left');
            } else if (left > lastLeft) {
                robotFigure.classList.remove('face-left');
            }
        }
        lastLeft = left;

        robotBtn.style.left = left + 'px';
        robotBtn.style.top = top + 'px';
        robotBtn.style.right = 'auto';
        robotBtn.style.bottom = 'auto';
        robotBtn.style.opacity = '1';
        robotFigure.classList.remove('shuffling');
        robotFigure.classList.add('walking');

        // Manzilga yetib borgach — yugurishni to'xtatib, joyida sekin
        // qadam tashlab turadi, keyin yana yuguradi
        shuffleTimerId = setTimeout(function () {
            if (isDocked) return;
            robotFigure.classList.remove('walking');
            robotFigure.classList.add('shuffling');
        }, TRAVEL_DURATION_MS);
    }

    function dockRobot() {
        isDocked = true;
        clearTimeout(shuffleTimerId);
        robotFigure.classList.remove('walking');
        robotFigure.classList.remove('shuffling');
        robotFigure.classList.remove('face-left');
        robotBtn.style.left = 'auto';
        robotBtn.style.top = 'auto';
        robotBtn.style.right = MARGIN + 'px';
        robotBtn.style.bottom = MARGIN + 'px';
        robotBtn.style.opacity = '1';
    }

    function openCard() {
        clearInterval(wanderTimerId);
        clearTimeout(dockTimerId);
        dockRobot();
        card.classList.add('show');
        clearTimeout(closeTimerId);
        closeTimerId = setTimeout(closeCardAndResume, CARD_OPEN_DURATION_MS);
    }

    function closeCardAndResume() {
        card.classList.remove('show');
        isDocked = false;
        startWandering();
    }

    function wanderStep() {
        if (isDocked) return;
        moveToRandomSpot();
    }

    function startWandering() {
        clearInterval(wanderTimerId);
        clearTimeout(dockTimerId);
        moveToRandomSpot();
        wanderTimerId = setInterval(wanderStep, WANDER_INTERVAL_MS);
        // 4 daqiqa yugurib yurgandan keyin joyiga "joylashib" kartani ochadi
        dockTimerId = setTimeout(openCard, WANDER_PHASE_DURATION_MS);
    }

    // Robotni bosganda — istalgan vaqtda kartani ochish/yopish
    robotBtn.addEventListener('click', function () {
        clearInterval(wanderTimerId);
        clearTimeout(dockTimerId);
        clearTimeout(closeTimerId);
        if (card.classList.contains('show')) {
            closeCardAndResume();
        } else {
            openCard();
        }
    });

    // Kartadagi "X" tugmasi
    cardCloseBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        clearTimeout(closeTimerId);
        closeCardAndResume();
    });

    // Ekran o'lchami o'zgarganda robot chegaradan chiqib ketmasin
    window.addEventListener('resize', function () {
        if (!isDocked) moveToRandomSpot();
    });

    // Sahifa ochilgandan 2 soniya keyin yugurib yurishni boshlaydi
    setTimeout(startWandering, 2000);
});
</script>