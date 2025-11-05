<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - RP Karongi Library</title>
    <!-- Using local Bootstrap files to match index.php -->
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        /* Additional styling for the contact page */
        .contact-card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        .contact-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        }
        .info-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border: none;
            padding: 10px 25px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0a58ca 0%, #084298 100%);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card contact-card">
                    <div class="card-header contact-header text-white text-center py-3">
                        <h3 class="mb-0">Contact Us</h3>
                        <p class="mb-0 mt-2">We'd love to hear from you</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h5 class="text-primary">Library Information</h5>
                                    <p class="mb-2"><strong>Address:</strong></p>
                                    <p class="mb-3">RP Karongi Library<br>Karongi District<br>Western Province, Rwanda</p>
                                    
                                    <p class="mb-2"><strong>Email:</strong></p>
                                    <p class="mb-3">library@rpkarongi.ac.rw</p>
                                    
                                    <p class="mb-2"><strong>Phone:</strong></p>
                                    <p>+250 788 123 456</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h5 class="text-primary">Operating Hours</h5>
                                    <p class="mb-2"><strong>Monday - Friday:</strong></p>
                                    <p class="mb-3">8:00 AM - 8:00 PM</p>
                                    
                                    <p class="mb-2"><strong>Saturday:</strong></p>
                                    <p class="mb-3">9:00 AM - 5:00 PM</p>
                                    
                                    <p class="mb-2"><strong>Sunday:</strong></p>
                                    <p>Closed</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-4">Send us a Message</h5>
                                <form id="contactForm">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Your Name</label>
                                            <input type="text" class="form-control" id="name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="email" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <input type="text" class="form-control" id="subject" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" rows="5" required></textarea>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="reset" class="btn btn-outline-secondary me-md-2">Clear</button>
                                        <button type="submit" class="btn btn-primary">Send Message</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <!-- Using local Bootstrap files to match index.php -->
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple form validation
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            
            // Simple validation
            if (name && email && subject && message) {
                // In a real application, you would send this data to a server
                alert('Thank you for your message, ' + name + '! We will get back to you soon.');
                this.reset();
            } else {
                alert('Please fill in all fields.');
            }
        });

        // Navbar scroll effect to match index.php
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (navbar && window.scrollY > 50) {
                navbar.style.padding = '0.2rem 0';
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.2)';
            } else if (navbar) {
                navbar.style.padding = '0.3rem 0';
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });
    </script>
</body>
</html>