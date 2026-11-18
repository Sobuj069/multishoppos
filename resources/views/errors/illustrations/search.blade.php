<svg viewBox="0 0 460 240" style="width:100%; height:100%; overflow:visible;">
    <defs>
        <radialGradient id="greenMonsterGrad404" cx="40%" cy="35%" r="65%">
            <stop offset="0%" stop-color="#82db4d"/>
            <stop offset="60%" stop-color="#55a828"/>
            <stop offset="100%" stop-color="#347514"/>
        </radialGradient>
        <radialGradient id="blueBuddyGrad404" cx="35%" cy="30%" r="70%">
            <stop offset="0%" stop-color="#67c5ff"/>
            <stop offset="65%" stop-color="#2a91f5"/>
            <stop offset="100%" stop-color="#0e60bf"/>
        </radialGradient>
        <linearGradient id="cloudGrad404" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#ffffff"/>
            <stop offset="100%" stop-color="#d4e9fc"/>
        </linearGradient>
        <linearGradient id="brassGrad" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#ffeaa7"/>
            <stop offset="50%" stop-color="#fdcb6e"/>
            <stop offset="100%" stop-color="#d63031"/>
        </linearGradient>
        <filter id="charShadow404" x="-20%" y="-20%" width="140%" height="140%">
            <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="#0c1a38" flood-opacity="0.25"/>
        </filter>
    </defs>

    <!-- Floor / Cloud Shadows -->
    <ellipse cx="230" cy="225" rx="85" ry="12" fill="rgba(12, 26, 56, 0.16)"/>

    <!-- Paper Airplane Floating -->
    <g class="char-sparkle" style="transform-origin: 390px 40px;">
        <polygon points="380,50 415,35 405,60 395,50" fill="#ffffff" opacity="0.95"/>
        <path d="M370 65 Q375 58 385 55" stroke="rgba(255,255,255,0.7)" stroke-dasharray="3,3" stroke-width="2" fill="none"/>
    </g>

    <!-- GREEN MONSTER (Left, peeking behind 404 with hand visor) -->
    <g class="char-monster-green" style="transform-origin: 150px 180px;" filter="url(#charShadow404)">
        <ellipse cx="160" cy="148" rx="60" ry="62" fill="url(#greenMonsterGrad404)"/>
        <!-- Horns -->
        <path d="M125 102 Q110 80 98 88 Q115 95 122 108 Z" fill="#e8c792"/>
        <path d="M185 96 Q200 72 215 82 Q200 90 190 102 Z" fill="#e8c792"/>

        <!-- Eyes searching -->
        <circle cx="145" cy="120" r="11" fill="#ffffff"/>
        <circle cx="172" cy="120" r="11" fill="#ffffff"/>
        <circle cx="148" cy="120" r="5.5" fill="#3b220c"/>
        <circle cx="175" cy="120" r="5.5" fill="#3b220c"/>
        <circle cx="150" cy="118" r="2" fill="#ffffff"/>
        <circle cx="177" cy="118" r="2" fill="#ffffff"/>

        <!-- Hand making visor above eyes -->
        <path d="M120 135 Q135 105 165 106" stroke="#4ea124" stroke-width="12" stroke-linecap="round" fill="none"/>
        <circle cx="165" cy="106" r="6" fill="#ffd13b"/>

        <!-- Cute Questioning Mouth -->
        <path d="M148 140 Q158 148 168 140" stroke="#25550e" stroke-width="3.5" stroke-linecap="round" fill="none"/>
    </g>

    <!-- FLUFFY CLOUD PLATFORM -->
    <g style="filter: drop-shadow(0 8px 16px rgba(12,26,56,0.15));">
        <path d="M210 195 C200 195 190 185 195 175 C190 162 205 150 220 155 C230 142 255 140 268 152 C280 145 298 155 295 170 C308 178 304 195 290 195 Z" fill="url(#cloudGrad404)"/>
    </g>

    <!-- BLUE BUDDY MONSTER (Right, sitting on cloud with magnifying glass) -->
    <g class="char-buddy-blue" filter="url(#charShadow404)">
        <!-- Antenna Stalks -->
        <path d="M245 92 Q235 68 228 72" stroke="#1d78d6" stroke-width="5" stroke-linecap="round" fill="none"/>
        <circle cx="228" cy="72" r="7" fill="#1d78d6"/>
        <circle cx="228" cy="72" r="4.5" fill="#ffffff"/>
        <circle cx="228" cy="72" r="2" fill="#0c1a38"/>

        <path d="M265 88 Q265 60 265 65" stroke="#1d78d6" stroke-width="5" stroke-linecap="round" fill="none"/>
        <circle cx="265" cy="62" r="8" fill="#1d78d6"/>
        <circle cx="265" cy="62" r="5" fill="#ffffff"/>
        <circle cx="265" cy="62" r="2.5" fill="#0c1a38"/>

        <path d="M285 92 Q295 68 302 72" stroke="#1d78d6" stroke-width="5" stroke-linecap="round" fill="none"/>
        <circle cx="302" cy="72" r="7" fill="#1d78d6"/>
        <circle cx="302" cy="72" r="4.5" fill="#ffffff"/>
        <circle cx="302" cy="72" r="2" fill="#0c1a38"/>

        <!-- Blue Body -->
        <ellipse cx="265" cy="132" rx="42" ry="44" fill="url(#blueBuddyGrad404)"/>

        <!-- Eyes looking through glass -->
        <circle cx="254" cy="124" r="9" fill="#ffffff"/>
        <circle cx="276" cy="124" r="9" fill="#ffffff"/>
        <circle cx="257" cy="124" r="5" fill="#0c1a38"/>
        <circle cx="279" cy="124" r="5" fill="#0c1a38"/>
        <circle cx="259" cy="122" r="2" fill="#ffffff"/>
        <circle cx="281" cy="122" r="2" fill="#ffffff"/>

        <!-- Smiling Curious Mouth -->
        <path d="M260 142 Q266 148 272 142" stroke="#0c1a38" stroke-width="3" stroke-linecap="round" fill="none"/>

        <!-- MAGNIFYING GLASS in Hand -->
        <g style="transform: rotate(-25deg); transform-origin: 300px 140px;">
            <circle cx="300" cy="120" r="18" fill="rgba(255,255,255,0.4)" stroke="#e2a03f" stroke-width="4"/>
            <circle cx="300" cy="120" r="16" fill="none" stroke="#ffffff" stroke-width="1.5" opacity="0.6"/>
            <rect x="297" y="138" width="6" height="24" rx="3" fill="#8d5b28"/>
        </g>
    </g>
</svg>
