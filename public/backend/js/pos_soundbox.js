/**
 * @fileoverview Bangla POS Soundbox & Voice Notification Engine
 * High-fidelity Electronic Soundbox Chime + Natural Bengali Speech Synthesis
 */
(function (window) {
    'use strict';

    var PosSoundbox = {
        enabled: true,
        volume: 1.0,
        audioCtx: null,

        // Initialize state
        init: function () {
            var stored = localStorage.getItem('pos_soundbox_enabled');
            this.enabled = (stored === null || stored === '1' || stored === 'true');

            var self = this;
            // Unlock Web Audio context on user interaction
            ['click', 'keydown', 'touchstart'].forEach(function (eType) {
                window.addEventListener(eType, function unlock() {
                    self.getAudioContext();
                    window.removeEventListener(eType, unlock);
                }, { once: true });
            });

            // Preload voices
            if ('speechSynthesis' in window) {
                window.speechSynthesis.onvoiceschanged = function () {
                    self.getBengaliVoice();
                };
            }
        },

        getAudioContext: function () {
            if (!this.audioCtx) {
                var AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (AudioContextClass) {
                    this.audioCtx = new AudioContextClass();
                }
            }
            if (this.audioCtx && this.audioCtx.state === 'suspended') {
                this.audioCtx.resume().catch(function () {});
            }
            return this.audioCtx;
        },

        // Play authentic electronic soundbox payment chime (Loud, crisp and crystal-clear)
        playChime: function (callback) {
            if (!this.enabled) {
                if (typeof callback === 'function') callback();
                return;
            }

            var self = this;
            var ctx = this.getAudioContext();
            if (!ctx) {
                if (typeof callback === 'function') callback();
                return;
            }

            // Always ensure audio context is running
            if (ctx.state === 'suspended') {
                var resumed = false;
                var fallbackTimer = setTimeout(function() {
                    if (!resumed) {
                        resumed = true;
                        self._generateChimeTones(ctx, callback);
                    }
                }, 350);

                ctx.resume().then(function () {
                    if (!resumed) {
                        resumed = true;
                        clearTimeout(fallbackTimer);
                        self._generateChimeTones(ctx, callback);
                    }
                }).catch(function () {
                    if (!resumed) {
                        resumed = true;
                        clearTimeout(fallbackTimer);
                        if (typeof callback === 'function') callback();
                    }
                });
            } else {
                self._generateChimeTones(ctx, callback);
            }
        },

        _generateChimeTones: function (ctx, callback) {
            try {
                var now = ctx.currentTime;
                var vol = Math.max(0.1, Math.min(1.0, this.volume || 1.0));

                // Soundbox Arpeggio Chime: 587.33Hz (D5) -> 739.99Hz (F#5) -> 880Hz (A5) -> 1174.66Hz (D6)
                var notes = [
                    { f: 587.33, start: 0.00, dur: 0.16, gain: 0.35 * vol },
                    { f: 739.99, start: 0.08, dur: 0.16, gain: 0.40 * vol },
                    { f: 880.00, start: 0.16, dur: 0.22, gain: 0.45 * vol },
                    { f: 1174.66, start: 0.24, dur: 0.40, gain: 0.50 * vol }
                ];

                notes.forEach(function (n) {
                    var osc = ctx.createOscillator();
                    var gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(n.f, now + n.start);

                    gain.gain.setValueAtTime(0.0001, now + n.start);
                    gain.gain.linearRampToValueAtTime(n.gain, now + n.start + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + n.start + n.dur);

                    osc.connect(gain);
                    gain.connect(ctx.destination);

                    osc.start(now + n.start);
                    osc.stop(now + n.start + n.dur);
                });

                setTimeout(function () {
                    if (typeof callback === 'function') callback();
                }, 480);
            } catch (err) {
                console.warn('Audio chime error:', err);
                if (typeof callback === 'function') callback();
            }
        },

        // Search for Bengali Voice
        getBengaliVoice: function () {
            if (!('speechSynthesis' in window)) return null;
            var voices = window.speechSynthesis.getVoices() || [];
            // 1. Try exact match for bn-BD / bn-IN
            for (var i = 0; i < voices.length; i++) {
                var lang = (voices[i].lang || '').toLowerCase();
                if (lang.indexOf('bn-bd') !== -1 || lang.indexOf('bn-in') !== -1 || lang === 'bn') {
                    return voices[i];
                }
            }
            // 2. Try match for voice name
            for (var j = 0; j < voices.length; j++) {
                var name = (voices[j].name || '').toLowerCase();
                if (name.indexOf('bangla') !== -1 || name.indexOf('bengali') !== -1 || name.indexOf('bashkar') !== -1) {
                    return voices[j];
                }
            }
            return null;
        },

        // Convert number to natural Bangla words
        numberToBanglaWords: function (num) {
            var n = Math.floor(Math.abs(parseFloat(num) || 0));
            if (n === 0) return 'শূন্য';

            var ones = [
                '', 'এক', 'দুই', 'তিন', 'চার', 'পাঁচ', 'ছয়', 'সাত', 'আট', 'নয়',
                'দশ', 'এগারো', 'বারো', 'তেরো', 'চৌদ্দ', 'পনেরো', 'ষোলো', 'সতেরো', 'আঠারো', 'উনিশ',
                'বিশ', 'একুশ', 'বাইশ', 'তেইশ', 'চব্বিশ', 'পঁচিশ', 'ছাব্বিশ', 'সাতাশ', 'আঠাশ', 'ঊনত্রিশ',
                'ত্রিশ', 'একত্রিশ', 'বত্রিশ', 'তেত্রিশ', 'চৌত্রিশ', 'পঁয়ত্রিশ', 'ছত্রিশ', 'সাঁইত্রিশ', 'আটত্রিশ', 'ঊনচল্লিশ',
                'চল্লিশ', 'একচল্লিশ', 'বিয়াল্লিশ', 'তেতাল্লিশ', 'চুয়াল্লিশ', 'পঁয়তাল্লিশ', 'ছেচল্লিশ', 'সাতচল্লিশ', 'আটচল্লিশ', 'ঊনপঞ্চাশ',
                'পঞ্চাশ', 'একান্ন', 'বায়ান্ন', 'তিপ্পান্ন', 'চুয়ান্ন', 'পঞ্চান্ন', 'ছাপ্পান্ন', 'সাতান্ন', 'আটান্ন', 'ঊনষাট',
                'ষাট', 'একষট্টি', 'বাষট্টি', 'তেষট্টি', 'চৌষট্টি', 'পঁয়ষট্টি', 'ছেষট্টি', 'সাতষট্টি', 'আটষট্টি', 'ঊনসত্তর',
                'সত্তর', 'একাত্তর', 'বাহাত্তর', 'তিয়াত্তর', 'চুয়াত্তর', 'পঁচাত্তর', 'ছিয়াত্তর', 'সাতাত্তর', 'আটাত্তর', 'ঊনআশি',
                'আশি', 'একাশি', 'বিরাশি', 'তিরাশি', 'চুরাশি', 'পঁচাশি', 'ছিয়াশি', 'সাতাসি', 'আটাশি', 'ঊননব্বই',
                'নব্বই', 'একানব্বই', 'বিরানব্বই', 'তিরানব্বই', 'চুরানব্বই', 'পঁচানব্বই', 'ছিয়ানব্বই', 'সাতানব্বই', 'আটানব্বই', 'নিরানব্বই'
            ];

            function convertBelowThousand(val) {
                var str = '';
                var h = Math.floor(val / 100);
                var rem = val % 100;
                if (h > 0) {
                    str += ones[h] + ' শত ';
                }
                if (rem > 0) {
                    str += ones[rem] + ' ';
                }
                return str.trim();
            }

            var words = '';
            var crore = Math.floor(n / 10000000);
            n %= 10000000;
            var lakh = Math.floor(n / 100000);
            n %= 100000;
            var thousand = Math.floor(n / 1000);
            n %= 1000;

            if (crore > 0) {
                words += convertBelowThousand(crore) + ' কোটি ';
            }
            if (lakh > 0) {
                words += convertBelowThousand(lakh) + ' লক্ষ ';
            }
            if (thousand > 0) {
                words += convertBelowThousand(thousand) + ' হাজার ';
            }
            if (n > 0) {
                words += convertBelowThousand(n) + ' ';
            }

            return words.trim() + ' টাকা';
        },

        // Speak phrase with smart language fallback
        speak: function (banglaText, englishFallback) {
            if (!this.enabled) return;
            if (!('speechSynthesis' in window)) return;

            try {
                window.speechSynthesis.cancel();
            } catch (e) {}

            var voice = this.getBengaliVoice();
            var textToSpeak = banglaText;
            var langCode = 'bn-BD';

            // If no Bengali voice installed in Windows/browser, speak clear English phonetic
            if (!voice && englishFallback) {
                textToSpeak = englishFallback;
                langCode = 'en-US';
            }

            var utterance = new SpeechSynthesisUtterance(textToSpeak);
            utterance.rate = 0.95;
            utterance.pitch = 1.05;
            utterance.volume = Math.max(0.1, Math.min(1.0, this.volume || 1.0));
            utterance.lang = langCode;

            if (voice) {
                utterance.voice = voice;
            }

            setTimeout(function () {
                try {
                    window.speechSynthesis.speak(utterance);
                } catch (err) {
                    console.warn('Speech synthesis error:', err);
                }
            }, 60);
        },

        /**
         * Announce payment completion
         * @param {Object} opts { amount: Number, method: String }
         */
        announcePayment: function (opts) {
            if (!this.enabled) return;
            opts = opts || {};
            var amount = parseFloat(opts.amount || opts.paid || opts.total_paid || 0);
            var method = (opts.method || '').toLowerCase();
            var self = this;

            var amountWords = amount > 0 ? this.numberToBanglaWords(amount) : '';
            var roundedAmount = Math.round(amount);

            var banglaMessage = '';
            var englishFallback = '';

            if (method.indexOf('bkash') !== -1 || method.indexOf('বিকাশ') !== -1) {
                banglaMessage = 'বিকাশে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
                englishFallback = 'bKash payment ' + (roundedAmount > 0 ? roundedAmount + ' Taka ' : '') + 'received. Thank you!';
            } else if (method.indexOf('nagad') !== -1 || method.indexOf('নগদ') !== -1) {
                banglaMessage = 'নগদে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
                englishFallback = 'Nagad payment ' + (roundedAmount > 0 ? roundedAmount + ' Taka ' : '') + 'received. Thank you!';
            } else if (method.indexOf('rocket') !== -1 || method.indexOf('রকেট') !== -1) {
                banglaMessage = 'রকেটে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
                englishFallback = 'Rocket payment ' + (roundedAmount > 0 ? roundedAmount + ' Taka ' : '') + 'received. Thank you!';
            } else if (method.indexOf('card') !== -1 || method.indexOf('কার্ড') !== -1 || method.indexOf('visa') !== -1 || method.indexOf('master') !== -1) {
                banglaMessage = 'কার্ডে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
                englishFallback = 'Card payment ' + (roundedAmount > 0 ? roundedAmount + ' Taka ' : '') + 'received. Thank you!';
            } else if (method.indexOf('bangla') !== -1 || method.indexOf('qr') !== -1) {
                banglaMessage = 'বাংলা কিউআরে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
                englishFallback = 'Bangla QR payment ' + (roundedAmount > 0 ? roundedAmount + ' Taka ' : '') + 'received. Thank you!';
            } else if (method.indexOf('cash') !== -1 || method.indexOf('ক্যাশ') !== -1) {
                banglaMessage = 'ক্যাশে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
                englishFallback = 'Cash payment ' + (roundedAmount > 0 ? roundedAmount + ' Taka ' : '') + 'received. Thank you!';
            } else if (method.indexOf('due') !== -1 || method.indexOf('বাকি') !== -1) {
                banglaMessage = 'বাকিতে বিল সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!';
                englishFallback = 'Credit bill completed successfully. Thank you!';
            } else {
                if (amount > 0) {
                    banglaMessage = amountWords + ' গ্রহণ করা হয়েছে। ধন্যবাদ!';
                    englishFallback = roundedAmount + ' Taka received. Thank you!';
                } else {
                    banglaMessage = 'বিল সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!';
                    englishFallback = 'Bill completed successfully. Thank you!';
                }
            }

            // 1. Play crystal-clear Soundbox chime
            this.playChime(function () {
                // 2. Speak the voice notification
                self.speak(banglaMessage, englishFallback);
            });
        },

        // Test the soundbox
        testSoundbox: function (method, amount) {
            this.announcePayment({
                method: method || 'bkash',
                amount: amount || 1500
            });
        },

        // Toggle soundbox on/off
        toggle: function () {
            this.enabled = !this.enabled;
            localStorage.setItem('pos_soundbox_enabled', this.enabled ? '1' : '0');
            return this.enabled;
        }
    };

    // Auto-init
    PosSoundbox.init();

    window.PosSoundbox = PosSoundbox;
})(window);
