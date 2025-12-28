
<br>
<!-- testimonials start -->

<section class="testimonial-section">
    <div class="testimonial-container">
        <h2 class="testimonial-title">Client Experiences with Astrology</h2>
        <div class="testimonial-slider-wrapper">
            <div class="testimonial-slider">
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-img-wrapper">
                            <img src="./images/pvt1.jpg" class="testimonial-img" alt="Emily">
                        </div>
                        <p class="testimonial-text">Psychic Vikram Ji’s extraordinary astrological guidance has transformed my life in ways I never imagined. His deep insights helped me overcome challenges, find success in love, career, and wealth, and restore balance. With his wisdom, I now feel more confident, positive, and ready to embrace a brighter, more fulfilling future.</p>
                        <h3 class="testimonial-name">Emily<span class="location"> - Texas</span></h3>
                        <img src="images/google_review.jpg" class="google-review" alt="Google Review">
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-img-wrapper">
                            <img src="./images/pvt2.jpg" class="testimonial-img" alt="Jessica">
                        </div>
                        <p class="testimonial-text">Psychic Vikram Ji’s astrological guidance helped me navigate my love life with clarity and confidence. His deep insights resolved misunderstandings, strengthened my relationship, and brought love and harmony back into my life. I highly recommend him to anyone facing relationship challenges or seeking true love.</p>
                        <h3 class="testimonial-name">Jessica<span class="location"> - California</span></h3>
                        <img src="images/google_review.jpg" class="google-review" alt="Google Review">
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-img-wrapper">
                            <img src="./images/pvt3.jpg" class="testimonial-img" alt="James">
                        </div>
                        <p class="testimonial-text">Psychic Vikram Ji’s astrological guidance transformed my business. His deep insights helped me overcome obstacles, make smart decisions, and attract success. With his powerful remedies and predictions, I achieved financial stability and growth. I highly recommend him to anyone facing business struggles or seeking prosperity.</p>
                        <h3 class="testimonial-name">James<span class="location"> - USA</span></h3>
                        <img src="images/google_review.jpg" class="google-review" alt="Google Review">
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-img-wrapper">
                            <img src="./images/pvt4.jpg" class="testimonial-img" alt="David">
                        </div>
                        <p class="testimonial-text">Psychic Vikram Ji’s astrological guidance helped me overcome challenges in my marriage. His deep insights resolved conflicts, strengthened our bond, and restored love and harmony. With his powerful remedies, my relationship is now filled with happiness and understanding. I highly recommend him to anyone facing marital struggles or seeking lasting peace.</p>
                        <h3 class="testimonial-name">David<span class="location"> - New York</span></h3>
                        <img src="images/google_review.jpg" class="google-review" alt="Google Review">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.testimonial-section {
    background: url('images/astrology-stars.jpg') no-repeat center center/cover;
    padding: 60px 0;
    text-align: center;
    position: relative;
    color: #f8f8f8;
}
.testimonial-container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
    background: rgba(25, 25, 112, 0.8);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
}
.testimonial-title {
    font-size: 2.2em;
    font-weight: bold;
    color: gold;
    margin-bottom: 30px;
    text-shadow: 3px 3px 15px rgba(255, 215, 0, 1);
}
.testimonial-slider-wrapper {
    overflow: hidden;
    position: relative;
    width: 100%;
}
.testimonial-slider {
    display: flex;
    gap: 25px;
    width: max-content;
    animation: scrollAnimation 15s linear infinite alternate;
}
@keyframes scrollAnimation {
    0% { transform: translateX(0); }
    50% { transform: translateX(-50%); }
    100% { transform: translateX(0); }
}
.testimonial-item {
    width: 90%;
    max-width: 320px;
    background: rgba(0, 0, 0, 0.6);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
    text-align: center;
}
.testimonial-content {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.testimonial-img-wrapper {
    background: radial-gradient(circle, rgba(255, 215, 0, 0.6), transparent);
    padding: 10px;
    border-radius: 50%;
}
.testimonial-img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid gold;
}
.google-review {
    width: 80px;
    margin-top: 10px;
}
.testimonial-text {
    font-size: 1em;
    color: #f8f8f8;
    margin-bottom: 15px;
    font-style: italic;
}
.testimonial-name {
    font-size: 1.2em;
    font-weight: bold;
    color: gold;
}
.location {
    font-size: 1em;
    color: #ddd;
}

@media (max-width: 768px) {
    .testimonial-slider {
        display: flex;
        flex-wrap: nowrap;
        animation: scrollAnimation 20s linear infinite alternate;
    }
    .testimonial-item {
        width: 100%;
        max-width: 280px;
        padding: 15px;
    }
    .testimonial-img {
        width: 60px;
        height: 60px;
    }
    .testimonial-title {
        font-size: 1.8em;
    }
}
</style>

