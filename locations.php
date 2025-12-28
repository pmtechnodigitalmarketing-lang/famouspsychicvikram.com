	
<section class="faq-section">
    <div class="faq-header">
        <h2 style="color: gold;">Frequently Asked Questions</h2>
    </div>
    <div class="faq-container">
        
        <div class="faq-item open">
            <input type="checkbox" id="faq1" checked>
            <label for="faq1" class="faq-title">✨ How do astrologers help?</label>
            <div class="faq-content">
            Astrologers analyze celestial movements to offer deep insights into relationships, career choices, and personal growth, helping individuals navigate life’s challenges with clarity, confidence, and spiritual guidance for a brighter future.
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq2">
            <label for="faq2" class="faq-title">🔮 How does astrology work?</label>
            <div class="faq-content">
            Astrology connects planetary movements to human experiences, influencing emotions, destiny, and life events. It offers deep insights into relationships, career, and personal growth, guiding life’s path.
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq3">
            <label for="faq3" class="faq-title">💍 Can astrology predict marriage?</label>
            <div class="faq-content">
            Astrologers analyze planetary alignments to predict marriage timing, compatibility, and relationship dynamics. Their guidance helps individuals build strong connections, resolve conflicts, and create a harmonious, lasting union.
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq4">
            <label for="faq4" class="faq-title">🌙 What is a birth chart?</label>
            <div class="faq-content">
            A birth chart is a celestial blueprint mapping planetary positions at the exact moment of birth. It reveals personality traits, strengths, challenges, and life path, offering deep insight into destiny and future possibilities.
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq5">
            <label for="faq5" class="faq-title">🌟 Can astrology help with career decisions?</label>
            <div class="faq-content">
            Astrology provides career guidance by analyzing planetary influences on skills, ambitions, and opportunities. It helps identify strengths, navigate challenges, and determine favorable timings for professional success and growth.
            </div>
        </div>

    </div>
</section>

<style>
/* 🌌 Cosmic Galaxy Background */
.faq-section {
    background: radial-gradient(circle at top, #11002b, #000000);
    padding: 80px 20px;
    color: white;
    position: relative;
    overflow: hidden;
}

/* ✨ Floating Stars Animation */
.faq-section::before {
    content: "";
    position: absolute;
    width: 200%;
    height: 200%;
    background: url('https://www.transparenttextures.com/patterns/stardust.png');
    animation: moveStars 20s linear infinite;
    z-index: 0;
}

@keyframes moveStars {
    from { transform: translateY(0); }
    to { transform: translateY(-50px); }
}

/* 🔮 FAQ Header */
.faq-header {
    text-align: center;
    font-size: 34px;
    font-weight: bold;
    text-transform: uppercase;
    margin-bottom: 30px;
    animation: fadeIn 1s ease-in-out;
}

/* 📜 FAQ Container */
.faq-container {
    max-width: 700px;
    margin: 0 auto;
}

/* 🌟 FAQ Items */
.faq-item {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.5);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 10px;
    position: relative;
    transition: 0.4s;
}

/* 🌟 Neon Glow on Hover */
.faq-item:hover {
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.7);
}

/* 📖 FAQ Titles */
.faq-title {
    display: block;
    padding: 15px;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    position: relative;
    color: white;
}

.faq-title::after {
    content: '+';
    position: absolute;
    right: 20px;
    font-size: 24px;
    transition: transform 0.3s;
}

/* 📜 FAQ Content */
.faq-content {
    padding: 0px 20px;
    height: 0;
    overflow: hidden;
    opacity: 0;
    transition: height 0.6s ease-in-out, opacity 0.6s ease-in-out;
    background-color: gold;
    color: #000000;
}

/* 🔓 First Question Always Open */
.faq-item input {
    display: none;
}

.faq-item.open .faq-content {
    height: auto;
    opacity: 1;
    padding: 20px;
}

.faq-item.open .faq-title::after {
    transform: rotate(45deg);
}

/* 🔄 Expandable Checkbox Trick */
.faq-item input:checked + .faq-title + .faq-content {
    height: auto;
    opacity: 1;
    padding: 20px;
}

.faq-item input:checked + .faq-title::after {
    transform: rotate(45deg);
}

/* 🌠 Fade-in Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>