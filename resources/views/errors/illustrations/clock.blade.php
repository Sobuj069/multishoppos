<svg viewBox="0 0 460 240" style="width:100%; height:100%; overflow:visible;">
    <defs>
        <radialGradient id="greenMonsterGrad419" cx="40%" cy="35%" r="65%">
            <stop offset="0%" stop-color="#82db4d"/>
            <stop offset="60%" stop-color="#55a828"/>
            <stop offset="100%" stop-color="#347514"/>
        </radialGradient>
        <radialGradient id="blueBuddyGrad419" cx="35%" cy="30%" r="70%">
            <stop offset="0%" stop-color="#67c5ff"/>
            <stop offset="65%" stop-color="#2a91f5"/>
            <stop offset="100%" stop-color="#0e60bf"/>
        </radialGradient>
        <filter id="charShadow419" x="-20%" y="-20%" width="140%" height="140%">
            <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="#0c1a38" flood-opacity="0.25"/>
        </filter>
    </defs>

    <!-- Floor Shadow -->
    <ellipse cx="230" cy="225" rx="80" ry="12" fill="rgba(12, 26, 56, 0.16)"/>

    <!-- Sleepy Zzz -->
    <g class="char-sparkle" style="transform-origin: 320px 60px;">
        <text x="320" y="70" font-family="'Plus Jakarta Sans', sans-serif" font-size="20" font-weight="900" fill="#ffffff" opacity="0.9">Z</text>
        <text x="338" y="52" font-family="'Plus Jakarta Sans', sans-serif" font-size="15" font-weight="900" fill="#ffffff" opacity="0.75">z</text>
        <text x="350" y="38" font-family="'Plus Jakarta Sans', sans-serif" font-size="11" font-weight="900" fill="#ffffff" opacity="0.6">z</text>
    </g>

    <!-- GREEN MONSTER (Sleepy, cozy) -->
    <g class="char-monster-green" style="transform-origin: 270px 180px;" filter="url(#charShadow419)">
        <ellipse cx="270" cy="148" rx="62" ry="64" fill="url(#greenMonsterGrad419)"/>
        <!-- Horns -->
        <path d="M235 98 Q220 72 208 80 Q225 88 232 102 Z" fill="#e8c792"/>
        <path d="M295 92 Q310 68 325 78 Q310 86 300 98 Z" fill="#e8c792"/>

        <!-- Sleepy Closed Curved Eyes ^_^ -->
        <path d="M242 122 Q252 114 262 122" stroke="#25550e" stroke-width="4" stroke-linecap="round" fill="none"/>
        <path d="M278 122 Q288 114 298 122" stroke="#25550e" stroke-width="4" stroke-linecap="round" fill="none"/>

        <!-- Yawning Mouth -->
        <ellipse cx="270" cy="138" rx="10" ry="12" fill="#0c1a38"/>
        <path d="M266 144 Q270 148 274 144" stroke="#ff7675" stroke-width="2" fill="none"/>

        <!-- Arm Resting -->
        <path d="M218 152 Q200 170 215 185" stroke="#4ea124" stroke-width="11" stroke-linecap="round" fill="none"/>
    </g>

    <!-- RETRO ALARM CLOCK (Ringing) -->
    <g class="char-wrench" style="transform-origin: 160px 165px; filter: drop-shadow(0 8px 16px rgba(12,26,56,0.25));">
        <!-- Bells on top -->
        <ellipse cx="140" cy="132" rx="10" ry="6" fill="#e17055" transform="rotate(-30 140 132)"/>
        <ellipse cx="180" cy="132" rx="10" ry="6" fill="#e17055" transform="rotate(30 180 132)"/>
        <rect x="157" y="125" width="6" height="12" rx="3" fill="#636e72"/>

        <!-- Clock Face -->
        <circle cx="160" cy="165" r="32" fill="#d63031"/>
        <circle cx="160" cy="165" r="26" fill="#ffffff"/>
        <!-- Hour/Minute markers -->
        <circle cx="160" cy="144" r="2" fill="#2d3436"/>
        <circle cx="160" cy="186" r="2" fill="#2d3436"/>
        <circle cx="139" cy="165" r="2" fill="#2d3436"/>
        <circle cx="181" cy="165" r="2" fill="#2d3436"/>
        <!-- Clock Hands -->
        <line x1="160" y1="165" x2="160" y2="150" stroke="#2d3436" stroke-width="3" stroke-linecap="round"/>
        <line x1="160" y1="165" x2="174" y2="165" stroke="#e17055" stroke-width="2.5" stroke-linecap="round"/>
        <circle cx="160" cy="165" r="3" fill="#e17055"/>

        <!-- Clock Legs -->
        <line x1="142" y1="192" x2="135" y2="204" stroke="#636e72" stroke-width="4" stroke-linecap="round"/>
        <line x1="178" y1="192" x2="185" y2="204" stroke="#636e72" stroke-width="4" stroke-linecap="round"/>
    </g>
</svg>
