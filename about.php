<section id="about" class="about-section" style="background: linear-gradient(120deg, #f7f4f9 60%, #a78bd8 100%); border-radius: 18px; box-shadow: 0 2px 16px rgba(106,76,156,0.13); padding: 60px 0 40px 0; position:relative; overflow:hidden;">
    <!-- Decorative floating icon -->
    <i class="fas fa-motorcycle" style="position:absolute; top:30px; right:40px; font-size:5rem; color:#e5d6fa; opacity:0.25; z-index:0; animation: floatMoto 4s ease-in-out infinite;"></i>
    <style>
        @keyframes floatMoto {
            0%,100% { transform: translateY(0);}
            50% { transform: translateY(-18px);}
        }
        .about-feature:hover {
            background: #f3eaff;
            transform: scale(1.04);
            box-shadow: 0 4px 18px rgba(106,76,156,0.12);
        }
        .about-feature i {
            transition: color 0.2s, transform 0.2s;
        }
        .about-feature:hover i {
            color: #6a4c9c;
            transform: scale(1.2) rotate(-8deg);
        }
        .about-cta {
            background: linear-gradient(90deg, #a78bd8 60%, #6a4c9c 100%);
            color: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(106,76,156,0.13);
            padding: 28px 30px;
            margin: 40px auto 0 auto;
            max-width: 500px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .about-cta .btn-main {
            margin-top: 18px;
            background: #fff;
            color: #6a4c9c;
            border: none;
            padding: 12px 32px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(106,76,156,0.09);
        }
        .about-cta .btn-main:hover {
            background: #6a4c9c;
            color: #fff;
        }
        @media (max-width: 900px) {
            .about-content { flex-direction: column; text-align: center; }
            .about-section i.fas.fa-motorcycle { right: 10px; font-size: 3.5rem;}
        }
    </style>
    <h2 style="color:#6a4c9c; font-size:2.3rem; text-align:center; margin-bottom:32px; letter-spacing:1px; z-index:1; position:relative;">
        <i class="fas fa-users"></i> About <span style="color:#a78bd8;">F.A.C MotorShop</span>
    </h2>
    <div class="about-content" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:center; gap:48px; max-width:1100px; margin:0 auto; z-index:1; position:relative;">
        <div style="flex:1; min-width:260px;">
            <img src="https://i.imgur.com/otyoser.jpeg" alt="About FAC MotorShop" style="max-width:100%; border-radius:18px; box-shadow:0 4px 24px rgba(106,76,156,0.13); margin-bottom:18px;">
        </div>
        <div style="flex:2; min-width:300px;">
            <p style="font-size:1.18rem; color:#333; margin-bottom:26px; line-height:1.6;">
                <strong style="color:#6a4c9c;">F.A.C MotorShop</strong> is your trusted partner for all motorcycle needs.<br>
                <span style="color:#a78bd8; font-weight:bold;">Established in 2022</span>, we provide high-quality parts, accessories, and professional services for all riders.<br>
                Our mission is to deliver the best products and customer experience, both online and in-store.
            </p>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                <div class="about-feature" style="background:#fff; border-radius:10px; padding:18px 14px; box-shadow:0 2px 8px rgba(106,76,156,0.07); display:flex; align-items:center; gap:14px; transition:all 0.2s;">
                    <i class="fas fa-motorcycle" style="color:#a78bd8; font-size:1.5rem;"></i>
                    <span>Wide selection of motorcycle brands</span>
                </div>
                <div class="about-feature" style="background:#fff; border-radius:10px; padding:18px 14px; box-shadow:0 2px 8px rgba(106,76,156,0.07); display:flex; align-items:center; gap:14px; transition:all 0.2s;">
                    <i class="fas fa-user-cog" style="color:#a78bd8; font-size:1.5rem;"></i>
                    <span>Expert staff & certified mechanics</span>
                </div>
                <div class="about-feature" style="background:#fff; border-radius:10px; padding:18px 14px; box-shadow:0 2px 8px rgba(106,76,156,0.07); display:flex; align-items:center; gap:14px; transition:all 0.2s;">
                    <i class="fas fa-tags" style="color:#a78bd8; font-size:1.5rem;"></i>
                    <span>Affordable prices & exclusive deals</span>
                </div>
                <div class="about-feature" style="background:#fff; border-radius:10px; padding:18px 14px; box-shadow:0 2px 8px rgba(106,76,156,0.07); display:flex; align-items:center; gap:14px; transition:all 0.2s;">
                    <i class="fas fa-heart" style="color:#a78bd8; font-size:1.5rem;"></i>
                    <span>Community-focused & rider approved</span>
                </div>
                <div class="about-feature" style="background:#fff; border-radius:10px; padding:18px 14px; box-shadow:0 2px 8px rgba(106,76,156,0.07); display:flex; align-items:center; gap:14px; transition:all 0.2s;">
                    <i class="fas fa-award" style="color:#a78bd8; font-size:1.5rem;"></i>
                    <span>100% Satisfaction Guarantee</span>
                </div>
                <div class="about-feature" style="background:#fff; border-radius:10px; padding:18px 14px; box-shadow:0 2px 8px rgba(106,76,156,0.07); display:flex; align-items:center; gap:14px; transition:all 0.2s;">
                    <i class="fas fa-shipping-fast" style="color:#a78bd8; font-size:1.5rem;"></i>
                    <span>Fast shipping nationwide</span>
                </div>
            </div>
        </div>
    </div>
    <div class="about-cta">
        <h3 style="margin-bottom:10px; font-size:1.3rem;">
            <i class="fas fa-star" style="color:#ffe066;"></i> Join the F.A.C MotorShop Family!
        </h3>
        <p style="margin-bottom:12px;">Experience the difference. Shop with us today and enjoy exclusive member perks!</p>
        <a href="index.php?page=shop" class="btn-main"><i class="fas fa-store"></i> Start Shopping</a>
    </div>
</section>