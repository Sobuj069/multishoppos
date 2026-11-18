<svg viewBox="0 0 460 240" style="width:100%; height:100%; overflow:visible;">
    <defs>
        <radialGradient id="greenMonsterGrad500" cx="40%" cy="35%" r="65%">
            <stop offset="0%" stop-color="#82db4d"/>
            <stop offset="60%" stop-color="#55a828"/>
            <stop offset="100%" stop-color="#347514"/>
        </radialGradient>
        <radialGradient id="greenBellyGrad500" cx="50%" cy="40%" r="60%">
            <stop offset="0%" stop-color="#b8f28d"/>
            <stop offset="70%" stop-color="#93de5b"/>
            <stop offset="100%" stop-color="#72c43a"/>
        </radialGradient>
        <radialGradient id="blueBuddyGrad500" cx="35%" cy="30%" r="70%">
            <stop offset="0%" stop-color="#67c5ff"/>
            <stop offset="65%" stop-color="#2a91f5"/>
            <stop offset="100%" stop-color="#0e60bf"/>
        </radialGradient>
        <linearGradient id="hornGrad500" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#fdf4db"/>
            <stop offset="60%" stop-color="#c29864"/>
            <stop offset="100%" stop-color="#7d5225"/>
        </linearGradient>
        <linearGradient id="wrenchGrad500" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#ffffff"/>
            <stop offset="40%" stop-color="#cbd5e1"/>
            <stop offset="100%" stop-color="#64748b"/>
        </linearGradient>
        <filter id="charShadow500" x="-20%" y="-20%" width="140%" height="140%">
            <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="#0c1a38" flood-opacity="0.25"/>
        </filter>
    </defs>

    <!-- Floor Shadows -->
    <ellipse cx="280" cy="225" rx="65" ry="12" fill="rgba(12, 26, 56, 0.16)"/>
    <ellipse cx="145" cy="222" rx="45" ry="9" fill="rgba(12, 26, 56, 0.14)"/>

    <!-- Sparkles -->
    <g class="char-sparkle" style="transform-origin: 215px 50px;">
        <path d="M215 35 L218 47 L230 50 L218 53 L215 65 L212 53 L200 50 L212 47 Z" fill="#ffd13b"/>
    </g>
    <g class="char-sparkle" style="animation-delay: 0.9s; transform-origin: 390px 80px;">
        <path d="M390 70 L392 78 L400 80 L392 82 L390 90 L388 82 L380 80 L388 78 Z" fill="#ffffff" opacity="0.8"/>
    </g>

    <!-- BLUE BUDDY MONSTER -->
    <g class="char-buddy-blue" filter="url(#charShadow500)">
        <path d="M125 95 Q115 70 105 75" stroke="#1d78d6" stroke-width="6" stroke-linecap="round" fill="none"/>
        <circle cx="105" cy="74" r="8" fill="#1d78d6"/>
        <circle cx="105" cy="74" r="5" fill="#ffffff"/>
        <circle cx="105" cy="74" r="2.5" fill="#0c1a38"/>

        <path d="M145 90 Q145 60 145 65" stroke="#1d78d6" stroke-width="6" stroke-linecap="round" fill="none"/>
        <circle cx="145" cy="62" r="9" fill="#1d78d6"/>
        <circle cx="145" cy="62" r="6" fill="#ffffff"/>
        <circle cx="145" cy="62" r="3" fill="#0c1a38"/>

        <path d="M165 95 Q175 70 185 75" stroke="#1d78d6" stroke-width="6" stroke-linecap="round" fill="none"/>
        <circle cx="185" cy="74" r="8" fill="#1d78d6"/>
        <circle cx="185" cy="74" r="5" fill="#ffffff"/>
        <circle cx="185" cy="74" r="2.5" fill="#0c1a38"/>

        <!-- Blue Body -->
        <ellipse cx="145" cy="140" rx="46" ry="48" fill="url(#blueBuddyGrad500)"/>

        <!-- Eyes -->
        <ellipse cx="132" cy="130" rx="10" ry="11" fill="#ffffff"/>
        <ellipse cx="158" cy="130" rx="10" ry="11" fill="#ffffff"/>
        <circle cx="134" cy="131" r="5.5" fill="#0c1a38"/>
        <circle cx="156" cy="131" r="5.5" fill="#0c1a38"/>
        <circle cx="136" cy="129" r="2" fill="#ffffff"/>
        <circle cx="158" cy="129" r="2" fill="#ffffff"/>

        <!-- Mouth -->
        <path d="M136 150 Q145 162 154 150 Z" fill="#0c1a38"/>
        <path d="M141 150 L145 155 L149 150 Z" fill="#ffffff"/>

        <!-- Arms -->
        <path d="M102 145 Q85 138 90 125" stroke="#2a91f5" stroke-width="8" stroke-linecap="round" fill="none"/>
        <path d="M188 145 Q205 142 202 130" stroke="#2a91f5" stroke-width="8" stroke-linecap="round" fill="none"/>

        <!-- Feet -->
        <ellipse cx="130" cy="188" rx="12" ry="7" fill="#1b6ec2"/>
        <ellipse cx="160" cy="188" rx="12" ry="7" fill="#1b6ec2"/>
    </g>

    <!-- GREEN MONSTER (With wrench) -->
    <g class="char-monster-green" filter="url(#charShadow500)">
        <path d="M340 170 Q385 175 395 145 Q375 185 330 185 Z" fill="#448d1e"/>
        <polygon points="365,152 375,142 378,155" fill="#ffd13b"/>
        <polygon points="383,148 392,138 393,151" fill="#ffd13b"/>

        <ellipse cx="285" cy="142" rx="65" ry="68" fill="url(#greenMonsterGrad500)"/>
        <ellipse cx="275" cy="154" rx="46" ry="46" fill="url(#greenBellyGrad500)"/>

        <!-- Horns -->
        <path d="M245 92 Q230 65 215 72 Q232 82 242 96 Z" fill="url(#hornGrad500)"/>
        <path d="M310 85 Q330 58 345 68 Q328 78 315 90 Z" fill="url(#hornGrad500)"/>

        <!-- Eyes -->
        <path d="M250 102 Q262 96 270 102" stroke="#25550e" stroke-width="4.5" stroke-linecap="round" fill="none"/>
        <path d="M285 104 Q294 98 305 105" stroke="#25550e" stroke-width="4.5" stroke-linecap="round" fill="none"/>

        <circle cx="262" cy="114" r="13" fill="#ffffff"/>
        <circle cx="295" cy="115" r="12" fill="#ffffff"/>
        <circle cx="264" cy="114" r="6.5" fill="#5c3818"/>
        <circle cx="293" cy="115" r="6" fill="#5c3818"/>
        <circle cx="267" cy="111" r="2.5" fill="#ffffff"/>
        <circle cx="296" cy="112" r="2" fill="#ffffff"/>

        <ellipse cx="274" cy="126" rx="3.5" ry="2" fill="#25550e"/>
        <ellipse cx="284" cy="126" rx="3.5" ry="2" fill="#25550e"/>

        <path d="M252 134 Q278 148 302 134" stroke="#25550e" stroke-width="3.5" stroke-linecap="round" fill="none"/>
        <polygon points="262,137 266,145 270,138" fill="#ffffff"/>
        <polygon points="286,138 290,146 294,137" fill="#ffffff"/>

        <!-- Legs -->
        <path d="M245 185 Q240 215 235 220 Q255 224 265 218 Q262 195 258 185 Z" fill="#3c8218"/>
        <circle cx="236" cy="220" r="3.5" fill="#ffd13b"/>
        <circle cx="246" cy="221" r="3.5" fill="#ffd13b"/>
        <circle cx="256" cy="220" r="3.5" fill="#ffd13b"/>

        <path d="M305 180 Q325 195 345 200 Q348 188 335 180 Q320 172 308 178 Z" fill="#3c8218"/>
        <circle cx="346" cy="194" r="3.5" fill="#ffd13b"/>
        <circle cx="347" cy="201" r="3.5" fill="#ffd13b"/>
        <circle cx="341" cy="204" r="3.5" fill="#ffd13b"/>

        <!-- Left Arm Scratching Head -->
        <path d="M228 145 Q212 120 235 98" stroke="#4ea124" stroke-width="12" stroke-linecap="round" fill="none"/>
        <circle cx="235" cy="98" r="8" fill="#4ea124"/>

        <!-- Right Arm with Wrench -->
        <path d="M335 142 Q355 148 370 135" stroke="#4ea124" stroke-width="12" stroke-linecap="round" fill="none"/>
        
        <g class="char-wrench" style="transform-origin: 370px 135px;">
            <path d="M365 140 L405 110 L412 118 L372 148 Z" fill="url(#wrenchGrad500)" stroke="#475569" stroke-width="1.5"/>
            <path d="M405 110 C400 102 404 90 415 88 C424 86 432 94 430 104 C424 100 415 106 414 112 Z" fill="url(#wrenchGrad500)" stroke="#475569" stroke-width="1.5"/>
        </g>
    </g>
</svg>
