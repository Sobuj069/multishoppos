<svg viewBox="0 0 460 240" style="width:100%; height:100%; overflow:visible;">
    <defs>
        <radialGradient id="greenMonsterGrad503" cx="40%" cy="35%" r="65%">
            <stop offset="0%" stop-color="#82db4d"/>
            <stop offset="60%" stop-color="#55a828"/>
            <stop offset="100%" stop-color="#347514"/>
        </radialGradient>
        <radialGradient id="blueBuddyGrad503" cx="35%" cy="30%" r="70%">
            <stop offset="0%" stop-color="#67c5ff"/>
            <stop offset="65%" stop-color="#2a91f5"/>
            <stop offset="100%" stop-color="#0e60bf"/>
        </radialGradient>
        <filter id="charShadow503" x="-20%" y="-20%" width="140%" height="140%">
            <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="#0c1a38" flood-opacity="0.25"/>
        </filter>
    </defs>

    <!-- Floor Shadow -->
    <ellipse cx="230" cy="225" rx="85" ry="12" fill="rgba(12, 26, 56, 0.16)"/>

    <!-- Traffic Cone -->
    <g style="filter: drop-shadow(0 6px 12px rgba(12,26,56,0.2));">
        <polygon points="120,215 170,215 152,145 138,145" fill="#ff7675"/>
        <polygon points="128,198 162,198 158,182 132,182" fill="#ffffff"/>
        <rect x="110" y="213" width="70" height="8" rx="2" fill="#d63031"/>
    </g>

    <!-- GREEN BUILDER MONSTER -->
    <g class="char-monster-green" style="transform-origin: 270px 180px;" filter="url(#charShadow503)">
        <ellipse cx="270" cy="148" rx="64" ry="64" fill="url(#greenMonsterGrad503)"/>

        <!-- Eyes -->
        <circle cx="254" cy="125" r="11" fill="#ffffff"/>
        <circle cx="284" cy="125" r="11" fill="#ffffff"/>
        <circle cx="256" cy="125" r="5.5" fill="#3b220c"/>
        <circle cx="282" cy="125" r="5.5" fill="#3b220c"/>
        <circle cx="258" cy="123" r="2" fill="#ffffff"/>
        <circle cx="284" cy="123" r="2" fill="#ffffff"/>

        <!-- Confident Smile -->
        <path d="M256 142 Q269 152 282 142" stroke="#25550e" stroke-width="3.5" stroke-linecap="round" fill="none"/>

        <!-- YELLOW CONSTRUCTION HARD HAT -->
        <ellipse cx="269" cy="98" rx="42" ry="24" fill="#f1c40f"/>
        <rect x="235" y="98" width="68" height="6" rx="3" fill="#f39c12"/>
        <ellipse cx="269" cy="86" rx="14" ry="6" fill="#f39c12"/>

        <!-- Hands holding blueprint/hammer -->
        <path d="M220 152 Q205 135 220 120" stroke="#4ea124" stroke-width="11" stroke-linecap="round" fill="none"/>
        <rect x="208" y="112" width="22" height="14" rx="2" fill="#3498db" transform="rotate(-15 208 112)"/>
    </g>
</svg>
