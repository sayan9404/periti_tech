<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Automation Company - Footer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .content h1 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 2.5rem;
        }

        .content p {
            margin-bottom: 1rem;
            font-size: 1.1rem;
            color: #555;
        }

        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 3rem 1rem 1.5rem;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .custom-logo {
            width: 50px;
            height: 50px;
            margin-right: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            object-fit: contain;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, #3498db, #2ecc71);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .footer-logo p {
            margin-top: 10px;
            color: #bdc3c7;
            line-height: 1.6;
        }

        .footer-links h3, .footer-services h3, .footer-contact h3, .footer-newsletter h3, .footer-social h3 {
            font-size: 1.3rem;
            margin-bottom: 1.2rem;
            position: relative;
            padding-bottom: 8px;
        }

        .footer-links h3:after, .footer-services h3:after, .footer-contact h3:after, .footer-newsletter h3:after, .footer-social h3:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(to right, #3498db, #2ecc71);
        }

        .footer-links ul, .footer-services ul {
            list-style: none;
        }

        .footer-links ul li, .footer-services ul li {
            margin-bottom: 10px;
        }

        .footer-links ul li a, .footer-services ul li a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links ul li a:hover, .footer-services ul li a:hover {
            color: #3498db;
            padding-left: 5px;
        }

        .footer-contact p {
            margin-bottom: 10px;
            color: #bdc3c7;
            display: flex;
            align-items: flex-start;
        }

        .footer-contact i {
            margin-right: 10px;
            color: #3498db;
            width: 20px;
        }

        .footer-newsletter p {
            color: #bdc3c7;
            margin-bottom: 15px;
        }

        .newsletter-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .newsletter-form input {
            padding: 12px 15px;
            border: none;
            border-radius: 5px;
            background-color: #34495e;
            color: #ecf0f1;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .newsletter-form input:focus {
            outline: none;
            background-color: #3d566e;
        }

        .newsletter-form button {
            padding: 12px 15px;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .newsletter-form button:hover {
            transform: translateY(-2px);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #34495e;
            border-radius: 50%;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: linear-gradient(135deg, #3498db, #2ecc71);
            transform: translateY(-3px);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 2rem auto 0;
            padding-top: 1.5rem;
            border-top: 1px solid #34495e;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .copyright {
            color: #bdc3c7;
            font-size: 0.9rem;
        }

        .footer-bottom-links {
            display: flex;
            gap: 20px;
        }

        .footer-bottom-links a {
            color: #bdc3c7;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-bottom-links a:hover {
            color: #3498db;
        }

        @media (max-width: 768px) {
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .content h1 {
                font-size: 2rem;
            }
            
            .newsletter-form {
                flex-direction: row;
            }
            
            .newsletter-form input {
                flex: 1;
            }
        }
        
        @media (max-width: 480px) {
            .newsletter-form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    

    <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <div class="logo-container">
                    <!-- Replace "your-logo.png" with the path to your actual logo -->
                    <img src="assets/img/logo/lg.png" alt="Company Logo" class="custom-logo">
                    <div class="logo-text">PeritiTechnica</div>
                </div>
                <p>Leading the future of automation with innovative solutions that transform businesses and drive growth through intelligent technology.</p>
            </div>
            
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Solutions</a></li>
                    <li><a href="#">Case Studies</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-services">
                <h3>Our Services</h3>
                <ul>
                    <li><a href="#">Industrial Automation</a></li>
                    <li><a href="#">Process Optimization</a></li>
                    <li><a href="#">AI Solutions</a></li>
                    <li><a href="#">Robotic Systems</a></li>
                    <li><a href="#">IoT Integration</a></li>
                    <li><a href="#">Smart Maintenance</a></li>
                </ul>
            </div>
            
            <!-- <div class="footer-contact">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Automation Street, Tech City</p>
                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> info@smartauto.com</p>
            </div> -->
            
            <div class="footer-newsletter">
                <h3>Newsletter</h3>
                <p>Subscribe to our newsletter to get updates on our latest projects and industry insights.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
            
            <!-- <div class="footer-social">
                <h3>Follow Us</h3>
                <p>Stay connected with us on social media for the latest updates and news.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div> -->
        </div>
        
        <div class="footer-bottom">
            <div class="copyright">
                &copy; <span id="currentYear"></span> Smart Automation Company. All rights reserved.
            </div>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
            </div>
        </div>
    </footer>

    <script>
        // Automatically update copyright year
        document.getElementById('currentYear').textContent = new Date().getFullYear();
        
        // Newsletter form submission
        document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            alert(`Thank you for subscribing with: ${email}`);
            this.reset();
        });
    </script>
</body>
</html>