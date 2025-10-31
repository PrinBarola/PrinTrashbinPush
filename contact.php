<?php include 'includes/header.php'; ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Contact Us - Smart Trashbin</title>
                <link rel="stylesheet" href="css/index.css">
                <style>
                    :root {
                        --gold-accent: #ff0000ff;
                        --light-gold:   rgba(143, 14, 14, 0.98);
                        --deep-gold: rgba(214, 8, 8,     0.8);
                        --accent-red: #ff2b2b;
                        --accent-red-weak: rgba(255,43,43,0.12);
                        --text-strong: #ffffff;
                        --text-muted: rgba(255,255,255,0.78);
                    }

                body {
                position: relative;
                background: url('images/background.png') no-repeat center center fixed;
                background-size: cover;
                min-height: 100vh;
                color: white;
            }

            body::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5); /* darker overlay */
                z-index: -1;
            }
                    .contact-container {
                        max-width: 100%;
                        padding: 40px;
                        margin: 0;
                    }

                    .team-grid {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 12px;
                        padding: 20px;
                    }

                    .team-card {
                        background: rgba(255, 255, 255, 0.95);
                        border: 1px solid rgba(255, 255, 255, 0.1);
                        border-radius: 20px;
                        padding: 30px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        position: relative;
                        overflow: hidden;
                        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                        box-shadow: 0 6px 18px rgba(18,24,30,0.04);
                    }

                    .team-photo {
                        width: 220px;
                        height: 220px;
                        border-radius: 50%;
                        padding: 3px !important;
                        background: transparent !important;
                        border: 1px solid var(--accent-red) !important;
                        margin-bottom: 25px;
                        position: relative;
                    }

                    .team-photo::after {
                        content: '';
                        position: absolute;
                        inset: -2px;
                        border-radius: 50%;
                        background: linear-gradient(45deg, var(--deep-gold), transparent);
                        z-index: -1;
                        opacity: 0.5;
                    }

                    .team-photo img {
                        width: 100%;
                        height: 100%;
                        border-radius: 50%;
                        object-fit: cover;
                        border: none !important;
                    }

                    @media (max-width: 1400px) {
                        .team-grid { grid-template-columns: repeat(2, 1fr); }
                        .team-photo {
                            width: 200px;
                            height: 200px;
                        }
                    }

                    @media (max-width: 768px) {
                        .team-grid { grid-template-columns: 1fr; }
                        .contact-container { padding: 20px; }
                    }

                    @keyframes glowPulse {
                        0%, 100% { opacity: 0.5; }
                        50% { opacity: 1; }
                    }

                    .team-grid {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 12px;
                        margin-top: 20px;
                        position: relative;
                        z-index: 1;
                    }

                    @media (max-width: 1200px) {
                        .team-grid {
                            grid-template-columns: repeat(2, 1fr);
                        }
                    }

                    @media (max-width: 768px) {
                        .team-grid {
                            grid-template-columns: 1fr;
                        }
                    }

                    .team-card {
                        background: var(--white);
                        backdrop-filter: blur(20px);
                        border: 1px solid rgba(255, 255, 255, 0.1);
                        border-radius: 24px;
                        padding: 30px;
                        position: relative;
                        overflow: hidden;
                        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                        box-shadow: 0 6px 18px rgba(18,24,30,0.04);
                    }

                    .team-card::before {
                        content: '';
                        position: absolute;
                        inset: 0;
                        background: linear-gradient(
                            45deg,
                            var(--matte-green) 0%,  
                            var(--blood-red) 50%,
                            var(--deep-gold) 20%
                        );
                        opacity: 0;
                        transition: opacity 0.4s ease;
                        z-index: -1;
                    }

                    .team-card:hover::before {
                        opacity: 0.1;
                    }

                    .team-card:hover {
                        transform: translateY(-6px);
                        box-shadow: 
                            0 12px 28px rgba(255,43,43,0.06);
                        border-color: rgba(255, 255, 255, 0.2);
                    }

                    .team-photo {
                        width: 240px;
                        height: 240px;
                        margin: 0 auto 25px;
                        border-radius: 50%;
                        overflow: hidden;
                        border: 4px solid #22c55e;
                        position: relative;
                        box-shadow: 
                            0 8px 16px rgba(0, 0, 0, 0.1),
                            0 0 0 8px rgba(34, 197, 94, 0.1);
                    }

                    .team-photo img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        transition: transform 0.5s ease;
                    }

                    .team-card:hover .team-photo img {
                        transform: scale(1.1);
                    }

                    .team-card h3 {
                        color: #15803d;
                        font-size: 1.5rem;
                        margin: 0 0 10px;
                        text-align: center;
                    }

                    .team-card p {
                        color: var(--accent-red);
                        font-size: 0.9rem;
                        text-transform: uppercase;
                        letter-spacing: 1px;
                        text-align: center;
                        margin-bottom: 20px;
                    }

                    .contact-info {
                        margin-top: 20px;
                        border-top: 1px solid rgba(255, 255, 255, 0.1);
                        padding-top: 20px;
                    }

                    .contact-info p {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        color: #334155;
                        font-size: 0.9rem;
                        text-transform: none;
                        margin: 10px 0;
                    }

                    .contact-info i {
                        color: #15803d;
                        font-size: 1.1rem;
                    }

                    .contact-info a {
                        color: #059669;
                        text-decoration: none;
                        transition: color 0.3s ease;
                    }

                    .contact-info a:hover {
                        color: #ffffff;
                    }

                    .contact-form {
                        background: var(--white);
                        backdrop-filter: blur(20px);
                        border: 1px solid rgba(255, 255, 255, 0.1);
                        border-radius: 20px;
                        padding: 40px;
                        margin-top: 60px;
                    }

                    .form-group {
                        margin-bottom: 20px;
                    }

                    .form-group label {
                        color: #000000ff;
                        display: block;
                        margin-bottom: 8px;
                    }

                    .form-group input,
                    .form-group textarea {
                        width: 100%;
                        background: rgba(255, 255, 255, 0.9);
                        border: 1px solid rgba(34, 197, 94, 0.2);
                        border-radius: 10px;
                        padding: 12px;
                        color: #334155;
                        transition: all 0.3s ease;
                    }

                    .form-group input:focus,
                    .form-group textarea:focus {
                        outline: none;
                        border-color: #059669;
                        background: white;
                    }

                    .btn-primary {
                        background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
                        border: none;
                        padding: 12px 30px;
                        border-radius: 10px;
                        color: #ffffff;
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.3s ease;
                    }

                    .btn-primary:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 10px 20px rgba(0, 212, 255, 0.2);
                    }

                    h1, h2 {
                        color: #15803d;
                        text-align: center;
                        margin-bottom: 40px;
                    }

                    /* Small responsive tweak to preserve thin look on smaller screens */
                    @media (max-width: 768px) {
                        .team-photo { width: 120px; height: 120px; padding: 3px; }
                        .team-card { padding: 18px; }
                    }

                    /* Visibility overrides: make text white and slightly larger for readability */
                    h1.text-center, h1.section-title {
  color: var(--text-strong) !important;
  font-size: 34px;
  font-weight: 700;
}

/* Card name and role */
.team-card h3 {
  color: var(--text-strong) !important;
  font-size: 20px !important;
  line-height: 1.1;
}
.team-card p {
  color: #ff2b2b !important; /* keep role accent red (thin) if desired */
  font-size: 13px !important;
  letter-spacing: 1px;
}

/* Contact information lines */
.contact-info p,
.contact-item,
.contact-info a {
  color: var(--text-muted) !important;
  font-size: 14px !important;
}

/* Make the icons slightly lighter */
.contact-info i {
  color: var(--text-strong) !important;
}

/* Form labels and inputs */
.contact-form h2 { color: var(--text-strong) !important; }
.form-group label { color: var(--text-strong) !important; font-weight:600; }
.form-group input,
.form-group textarea {
  color: #111827 !important; /* keep text dark inside white inputs for readability */
}

/* Links inside cards */
.team-card a {
  color: var(--text-muted) !important;
  text-decoration: none;
}

/* Ensure small text like footer/contact subtleties remain visible */
.team-card .subtitle,
.team-card .small {
  color: var(--text-muted) !important;
}

/* Accessibility: increase contrast for small screens slightly */
@media (max-width: 768px) {
  .team-card h3 { font-size: 18px; }
  .contact-info p { font-size: 15px; }
}
        </style>
    </head>
    <body>
        <div class="contact-container">
            <h1 class="text-center mb-5">Meet Our Team</h1>
            
            <div class="team-grid">
                <!-- Team Member 1 -->
                <div class="team-card">
                    <div class="team-photo">
                        <img src="images/barola.jpeg" alt="Prin Barola">
                    </div>
                    <h3>Barola, Prin M.</h3>
                    <p>Lead Developer</p>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> p.barola@smarttrashbin.com</p>
                        <p><i class="fas fa-phone"></i> +63 912 345 6789</p>
                        <p><i class="fab fa-facebook"></i> <a href="https://facebook.com/prin.barola">facebook.com/prin.barola</a></p>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="team-card">
                    <div class="team-photo">
                        <img src="images/espaldon.jpeg" alt="Steven Espaldon">
                    </div>
                    <h3>Espaldon, Steven Lenard E.</h3>
                    <p>Full Stack Developer</p>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> s.espaldon@smarttrashbin.com</p>
                        <p><i class="fas fa-phone"></i> +63 923 456 7890</p>
                        <p><i class="fab fa-facebook"></i> <a href="https://facebook.com/steven.espaldon">facebook.com/steven.espaldon</a></p>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="team-card">
                    <div class="team-photo">
                        <img src="images/fruelda.jpeg" alt="Michael Fruelda">
                    </div>
                    <h3>Fruelda, Michael Frodge F.</h3>
                    <p>Backend Developer</p>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> m.fruelda@smarttrashbin.com</p>
                        <p><i class="fas fa-phone"></i> +63 934 567 8901</p>
                        <p><i class="fab fa-facebook"></i> <a href="https://facebook.com/michael.fruelda">facebook.com/michael.fruelda</a></p>
                    </div>
                </div>

                <!-- Team Member 4 -->
                <div class="team-card">
                    <div class="team-photo">
                        <img src="images/noblefranca picture.jpeg" alt="Joven Noblefranca">
                    </div>
                    <h3>Noblefranca, Joven M.</h3>
                    <p>UI/UX Designer</p>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> j.noblefranca@smarttrashbin.com</p>
                        <p><i class="fas fa-phone"></i> +63 945 678 9012</p>
                        <p><i class="fab fa-facebook"></i> <a href="https://facebook.com/joven.noblefranca">facebook.com/joven.noblefranca</a></p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2>Send us a message</h2>
                <form method="POST" action="send_message.php">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Send Message</button>
                </form>
            </div>
        </div>

        <?php include 'includes/footer.php'; ?>
        </body>
    </html>
