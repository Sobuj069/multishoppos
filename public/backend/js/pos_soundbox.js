/**
 * @fileoverview Bangla POS Soundbox & Voice Notification Engine
 * Authentic Soundbox Chime + Natural Bengali Speech Synthesis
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
            
            // Warm up audio context on first user interaction
            var self = this;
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
                this.audioCtx.resume();
            }
            return this.audioCtx;
        },

        // Play the characteristic dual-tone Soundbox chime (like bKash / Paytm soundboxes)
        playChime: function (callback) {
            if (!this.enabled) {
                if (typeof callback === 'function') callback();
                return;
            }

            var ctx = this.getAudioContext();
            if (!ctx) {
                if (typeof callback === 'function') callback();
                return;
            }

            try {
                var now = ctx.currentTime;

                // Tone 1: 587.33 Hz (D5)
                var osc1 = ctx.createOscillator();
                var gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(587.33, now);
                gain1.gain.setValueAtTime(0, now);
                gain1.gain.linearRampToValueAtTime(0.35 * self.volume, now + 0.02);
                gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.18);
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.18);

                // Tone 2: 880.00 Hz (A5)
                var osc2 = ctx.createOscillator();
                var gain2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(880.00, now + 0.12);
                gain2.gain.setValueAtTime(0, now + 0.12);
                gain2.gain.linearRampToValueAtTime(0.4 * self.volume, now + 0.14);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.45);
                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.12);
                osc2.stop(now + 0.45);

                setTimeout(function () {
                    if (typeof callback === 'function') callback();
                }, 350);
            } catch (err) {
                console.warn('Audio chime error:', err);
                if (typeof callback === 'function') callback();
            }
        },

        // Search for Bengali Voice
        getBengaliVoice: function () {
            if (!('speechSynthesis' in window)) return null;
            var voices = window.speechSynthesis.getVoices();
            // 1. Try exact bn-BD / bn-IN
            for (var i = 0; i < voices.length; i++) {
                var lang = (voices[i].lang || '').toLowerCase();
                if (lang.indexOf('bn-bd') !== -1 || lang.indexOf('bn-in') !== -1 || lang === 'bn' || lang.indexOf('bengali') !== -1) {
                    return voices[i];
                }
            }
            // 2. Fallback to any voice with Bangla in name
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
                'আশি', 'একাশি', 'বিরাশি', 'তিরাশি', 'চুরাশি', 'পঁচাশি', 'ছিয়াশি', 'সাতাশি', 'আটাশি', 'ঊননব্বই',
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

        // Speak Bangla phrase
        speak: function (text) {
            if (!this.enabled) return;
            if (!('speechSynthesis' in window)) return;

            window.speechSynthesis.cancel(); // Stop any pending speech

            var utterance = new SpeechSynthesisUtterance(text);
            utterance.rate = 0.95; // Slightly slower for crisp clarity
            utterance.pitch = 1.05;
            utterance.volume = this.volume;

            var voice = this.getBengaliVoice();
            if (voice) {
                utterance.voice = voice;
                utterance.lang = voice.lang || 'bn-BD';
            } else {
                utterance.lang = 'bn-BD';
            }

            window.speechSynthesis.speak(utterance);
        },

        /**
         * Announce payment completion
         * @param {Object} opts { amount: Number, method: String }
         */
        announcePayment: function (opts) {
            if (!this.enabled) return;
            opts = opts || {};
            var amount = parseFloat(opts.amount) || 0;
            var method = (opts.method || '').toLowerCase();
            var self = this;

            var amountWords = amount > 0 ? this.numberToBanglaWords(amount) : '';

            var message = '';
            if (method.indexOf('bkash') !== -1 || method.indexOf('বিকাশ') !== -1) {
                message = 'বিকাশে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
            } else if (method.indexOf('nagad') !== -1 || method.indexOf('নগদ') !== -1) {
                message = 'নগদে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
            } else if (method.indexOf('rocket') !== -1 || method.indexOf('রকেট') !== -1) {
                message = 'রকেটে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
            } else if (method.indexOf('card') !== -1 || method.indexOf('কার্ড') !== -1) {
                message = 'কার্ডে ' + (amountWords ? amountWords + ' ' : '') + 'গ্রহণ করা হয়েছে। ধন্যবাদ!';
            } else if (method.indexOf('due') !== -1 || method.indexOf('বাকি') !== -1) {
                message = 'বাকিতে বিল সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!';
            } else {
                if (amount > 0) {
                    message = 'বিল সফলভাবে সম্পন্ন হয়েছে, ' + amountWords + ' গ্রহণ করা হয়েছে। ধন্যবাদ!';
                } else {
                    message = 'বিল সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!';
                }
            }

            // Play the electronic soundbox chime, then speak
            this.playChime(function () {
                self.speak(message);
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
