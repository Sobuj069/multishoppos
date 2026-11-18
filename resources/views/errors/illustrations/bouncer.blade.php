<svg viewBox="0 0 460 240" style="width:100%; height:100%; overflow:visible;">
    <defs>
        <radialGradient id="greenMonsterGradBouncer" cx="40%" cy="35%" r="65%">
            <stop offset="0%" stop-color="#82db4d"/>
            <stop offset="60%" stop-color="#55a828"/>
            <stop offset="100%" stop-color="#347514"/>
        </radialGradient>
        <radialGradient id="greenBellyGradBouncer" cx="50%" cy="40%" r="60%">
            <stop offset="0%" stop-color="#b8f28d"/>
            <stop offset="70%" stop-color="#93de5b"/>
            <stop offset="100%" stop-color="#72c43a"/>
        </radialGradient>
        <radialGradient id="blueBuddyGradBouncer" cx="35%" cy="30%" r="70%">
            <stop offset="0%" stop-color="#67c5ff"/>
            <stop offset="65%" stop-color="#2a91f5"/>
            <stop offset="100%" stop-color="#0e60bf"/>
        </radialGradient>
        <linearGradient id="hornGradBouncer" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#fdf4db"/>
            <stop offset="60%" stop-color="#c29864"/>
            <stop offset="100%" stop-color="#7d5225"/>
        </linearGradient>
        <filter id="charShadowBouncer" x="-20%" y="-20%" width="140%" height="140%">
            <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="#0c1a38" flood-opacity="0.25"/>
        </filter>
    </defs>

    <!-- Floor Shadows -->
    <ellipse cx="280" cy="225" rx="65" ry="12" fill="rgba(12, 26, 56, 0.16)"/>
    <ellipse cx="140" cy="220" rx="42" ry="9" fill="rgba(12, 26, 56, 0.14)"/>

    <!-- BLUE BUDDY MONSTER (Flying in surprise from the kick) -->
    <g class="char-buddy-blue" filter="url(#charShadowBouncer)">
        <!-- Antenna Stalks -->
        <path d="M120 95 Q110 70 100 75" stroke="#1d78d6" stroke-width="6" stroke-linecap="round" fill="none"/>
        <circle cx="100" cy="74" r="8" fill="#1d78d6"/>
        <circle cx="100" cy="74" r="5" fill="#ffffff"/>
        <circle cx="100" cy="74" r="2.5" fill="#0c1a38"/>

        <path d="M140 90 Q140 60 140 65" stroke="#1d78d6" stroke-width="6" stroke-linecap="round" fill="none"/>
        <circle cx="140" cy="62" r="9" fill="#1d78d6"/>
        <circle cx="140" cy="62" r="6" fill="#ffffff"/>
        <circle cx="140" cy="62" r="3" fill="#0c1a38"/>

        <path d="M160 95 Q170 70 180 75" stroke="#1d78d6" stroke-width="6" stroke-linecap="round" fill="none"/>
        <circle cx="180" cy="74" r="8" fill="#1d78d6"/>
        <circle cx="180" cy="74" r="5" fill="#ffffff"/>
        <circle cx="180" cy="74" r="2.5" fill="#0c1a38"/>

        <!-- Blue Body -->
        <ellipse cx="140" cy="140" rx="46" ry="48" fill="url(#blueBuddyGradBouncer)"/>

        <!-- Face / Eyes in shock -->
        <ellipse cx="128" cy="130" rx="10" ry="11" fill="#ffffff"/>
        <ellipse cx="154" cy="130" rx="10" ry="11" fill="#ffffff"/>
        <circle cx="129" cy="130" r="5.5" fill="#0c1a38"/>
        <circle cx="152" cy="130" r="5.5" fill="#0c1a38"/>
        <circle cx="131" cy="128" r="2" fill="#ffffff"/>
        <circle cx="154" cy="128" r="2" fill="#ffffff"/>

        <!-- Wide Open Shocked Mouth -->
        <ellipse cx="140" cy="154" rx="12" ry="10" fill="#0c1a38"/>
        <polygon points="135,145 140,150 145,145" fill="#ffffff"/>

        <!-- Arms waving backwards -->
        <path d="M96 148 Q78 135 85 115" stroke="#2a91f5" stroke-width="9" stroke-linecap="round" fill="none"/>
        <path d="M184 148 Q200 135 195 115" stroke="#2a91f5" stroke-width="9" stroke-linecap="round" fill="none"/>

        <!-- Legs curled back -->
        <ellipse cx="126" cy="188" rx="12" ry="7" fill="#1b6ec2"/>
        <ellipse cx="156" cy="188" rx="12" ry="7" fill="#1b6ec2"/>
    </g>

    <!-- BIG GREEN MONSTER BOUNCER -->
    <g class="char-monster-green" filter="url(#charShadowBouncer)">
        <path d="M340 160 Q385 150 405 120 Q375 165 330 175 Z" fill="#448d1e"/>
        <polygon points="370,132 380,122 382,135" fill="#ffd13b"/>

        <ellipse cx="285" cy="138" rx="66" ry="68" fill="url(#greenMonsterGradBouncer)"/>
        <ellipse cx="275" cy="150" rx="46" ry="46" fill="url(#greenBellyGradBouncer)"/>
        <path d="M260 152 Q275 158 290 152" stroke="#7ac444" stroke-width="3" stroke-linecap="round" fill="none"/>

        <!-- Horns -->
        <path d="M245 88 Q230 60 215 68 Q232 78 242 92 Z" fill="url(#hornGradBouncer)"/>
        <path d="M310 82 Q330 54 345 64 Q328 74 315 86 Z" fill="url(#hornGradBouncer)"/>

        <!-- Eyes -->
        <path d="M250 96 Q262 102 272 98" stroke="#25550e" stroke-width="5" stroke-linecap="round" fill="none"/>
        <path d="M285 99 Q294 103 306 97" stroke="#25550e" stroke-width="5" stroke-linecap="round" fill="none"/>

        <circle cx="262" cy="110" r="12" fill="#ffffff"/>
        <circle cx="295" cy="111" r="12" fill="#ffffff"/>
        <circle cx="264" cy="110" r="6.5" fill="#40230c"/>
        <circle cx="293" cy="111" r="6.5" fill="#40230c"/>
        <circle cx="266" cy="108" r="2.5" fill="#ffffff"/>
        <circle cx="295" cy="109" r="2.5" fill="#ffffff"/>

        <ellipse cx="274" cy="122" rx="3.5" ry="2" fill="#25550e"/>
        <ellipse cx="284" cy="122" rx="3.5" ry="2" fill="#25550e"/>

        <path d="M255 130 Q278 142 300 130" stroke="#25550e" stroke-width="4" stroke-linecap="round" fill="none"/>
        <polygon points="264,133 268,142 272,134" fill="#ffffff"/>
        <polygon points="284,134 288,143 292,135" fill="#ffffff"/>

        <!-- Planted Left Leg -->
        <path d="M245 180 Q240 210 235 218 Q255 222 265 216 Q262 192 258 180 Z" fill="#3c8218"/>
        <circle cx="236" cy="218" r="3.5" fill="#ffd13b"/>
        <circle cx="246" cy="219" r="3.5" fill="#ffd13b"/>
        <circle cx="256" cy="218" r="3.5" fill="#ffd13b"/>

        <!-- Kicking Leg -->
        <path d="M255 160 Q215 145 190 148 Q195 165 220 172 Q245 178 260 170 Z" fill="#3c8218"/>
        <circle cx="190" cy="150" r="4.5" fill="#ffd13b"/>
        <circle cx="193" cy="158" r="4.5" fill="#ffd13b"/>
        <circle cx="198" cy="166" r="4.5" fill="#ffd13b"/>

        <!-- Arms -->
        <path d="M230 140 Q205 130 200 115" stroke="#4ea124" stroke-width="12" stroke-linecap="round" fill="none"/>
        <circle cx="200" cy="115" r="7" fill="#ffd13b"/>
        <path d="M335 138 Q360 140 375 125" stroke="#4ea124" stroke-width="12" stroke-linecap="round" fill="none"/>
        <circle cx="375" cy="125" r="7" fill="#ffd13b"/>
    </g>
</svg>
