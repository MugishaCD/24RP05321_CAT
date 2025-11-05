<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <!-- Brand with icon -->
        <a class="navbar-brand" href="index.php">
            <div class="brand-content">
                <span class="brand-icon">📚</span>
                <span class="brand-text">
                    <span class="brand-main">RP Karongi</span>
                    <span class="brand-sub">Library</span>
                </span>
            </div>
        </a>

        <!-- Mobile toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                       href="index.php">
                       <span class="nav-icon">🏠</span>
                       <span class="nav-text">Home</span>
                    </a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Show these when user is logged in -->
                    <li class="nav-item">
                        <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                           href="dashboard.php">
                           <span class="nav-icon">📊</span>
                           <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : ''; ?>" 
                           href="books.php">
                           <span class="nav-icon">📖</span>
                           <span class="nav-text">Books</span>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'admin_books.php' ? 'active' : ''; ?>" 
                               href="admin_books.php">
                               <span class="nav-icon">⚙️</span>
                               <span class="nav-text">Manage Books</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-item-custom dropdown-toggle" href="#" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                           <span class="nav-icon">👤</span>
                           <span class="nav-text"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-custom">
                            <li>
                                <a class="dropdown-item" href="dashboard.php">
                                    <span class="dropdown-icon">📊</span>
                                    My Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <span class="dropdown-icon">🚪</span>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Show these when user is NOT logged in -->
                    <li class="nav-item">
                        <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : ''; ?>" 
                           href="register.php">
                           <span class="nav-icon">📝</span>
                           <span class="nav-text">Register</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" 
                           href="login.php">
                           <span class="nav-icon">🔐</span>
                           <span class="nav-text">Login</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : ''; ?>" 
                           href="books.php">
                           <span class="nav-icon">📖</span>
                           <span class="nav-text">Books</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link nav-item-custom <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" 
                       href="contact.php">
                       <span class="nav-icon">📞</span>
                       <span class="nav-text">Contact</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* Navbar Custom Styles - Compact Version */
.navbar-custom {
    background: linear-gradient(135deg, #66eae3ff 0%, #5b7838ff 100%);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 0.4rem 0; /* Reduced padding */
    position: sticky;
    top: 0;
    z-index: 1000;
    backdrop-filter: blur(10px);
    min-height: 60px; /* Approximately 2cm */
}

/* Brand Styles - Compact */
.navbar-brand {
    padding: 0;
    margin-right: 1.5rem;
}

.brand-content {
    display: flex;
    align-items: center;
    gap: 8px; /* Reduced gap */
    padding: 4px 0; /* Reduced padding */
}

.brand-icon {
    font-size: 1.5rem; /* Smaller icon */
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

.brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.1; /* Tighter line height */
}

.brand-main {
    font-size: 1.1rem; /* Smaller font */
    font-weight: 800;
    color: white;
    letter-spacing: -0.5px;
}

.brand-sub {
    font-size: 0.7rem; /* Smaller font */
    font-weight: 500;
    color: rgba(255,255,255,0.9);
    letter-spacing: 0.5px;
}

/* Navigation Items - Compact */
.navbar-nav {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 3px; /* Reduced gap */
}

.nav-item-custom {
    position: relative;
    margin: 0 1px; /* Reduced margin */
    border-radius: 20px; /* Slightly smaller radius */
    padding: 8px 14px !important; /* Reduced padding */
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    gap: 5px; /* Reduced gap */
    font-weight: 600;
    color: rgba(255,255,255,0.9) !important;
    white-space: nowrap;
    font-size: 0.85rem; /* Smaller font */
}

.nav-item-custom:hover {
    background: rgba(255,255,255,0.15);
    color: white !important;
    transform: translateY(-1px); /* Smaller lift */
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.nav-item-custom.active {
    background: rgba(255,255,255,0.2);
    color: white !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.nav-item-custom.active::before {
    content: '';
    position: absolute;
    bottom: -6px; /* Adjusted position */
    left: 50%;
    transform: translateX(-50%);
    width: 4px; /* Smaller dot */
    height: 4px;
    background: white;
    border-radius: 50%;
}

.nav-icon {
    font-size: 0.9rem; /* Smaller icons */
    transition: transform 0.3s ease;
}

.nav-item-custom:hover .nav-icon {
    transform: scale(1.1); /* Smaller scale */
}

.nav-text {
    font-size: 0.8rem; /* Smaller text */
}

/* Dropdown Styles - Compact */
.dropdown-menu-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px; /* Smaller radius */
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    padding: 8px; /* Reduced padding */
    margin-top: 8px; /* Reduced margin */
}

.dropdown-item {
    color: white !important;
    padding: 8px 14px; /* Reduced padding */
    border-radius: 8px; /* Smaller radius */
    display: flex;
    align-items: center;
    gap: 6px; /* Reduced gap */
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.8rem; /* Smaller font */
}

.dropdown-item:hover {
    background: rgba(255,255,255,0.15) !important;
    transform: translateX(3px); /* Smaller movement */
}

.dropdown-icon {
    font-size: 0.8rem; /* Smaller icons */
}

/* Mobile Responsive - Horizontal Layout - Compact */
@media (max-width: 991.98px) {
    .navbar-collapse {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px; /* Smaller radius */
        margin-top: 10px; /* Reduced margin */
        padding: 12px; /* Reduced padding */
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        overflow-x: auto;
    }
    
    .navbar-nav {
        flex-direction: row !important;
        flex-wrap: nowrap;
        justify-content: flex-start;
        align-items: center;
        gap: 6px; /* Reduced gap */
        padding-bottom: 3px; /* Reduced padding */
    }
    
    .nav-item-custom {
        margin: 0 2px; /* Reduced margin */
        padding: 6px 10px !important; /* Reduced padding */
        flex-shrink: 0;
    }
    
    .nav-text {
        font-size: 0.75rem; /* Even smaller on mobile */
    }
    
    .nav-icon {
        font-size: 0.8rem; /* Smaller on mobile */
    }
    
    /* Hide some text on very small screens */
    @media (max-width: 576px) {
        .nav-text {
            display: none;
        }
        
        .nav-item-custom {
            padding: 8px !important; /* Adjusted padding */
            border-radius: 50%;
        }
        
        .brand-sub {
            display: none;
        }
        
        .brand-main {
            font-size: 1rem; /* Smaller brand */
        }
        
        .brand-icon {
            font-size: 1.3rem; /* Smaller icon */
        }
    }
}

/* Small mobile optimization */
@media (max-width: 400px) {
    .brand-main {
        font-size: 0.9rem;
    }
    
    .brand-icon {
        font-size: 1.1rem;
    }
    
    .navbar-nav {
        gap: 4px;
    }
    
    .nav-item-custom {
        padding: 6px 8px !important;
    }
}

/* Toggle Button - Compact */
.navbar-toggler {
    border: none;
    padding: 6px; /* Reduced padding */
    background: rgba(255,255,255,0.1);
    border-radius: 8px; /* Smaller radius */
    transition: all 0.3s ease;
    width: 36px; /* Fixed width */
    height: 36px; /* Fixed height */
}

.navbar-toggler:hover {
    background: rgba(255,255,255,0.2);
    transform: scale(1.03); /* Smaller scale */
}

.navbar-toggler:focus {
    box-shadow: 0 0 0 2px rgba(255,255,255,0.3); /* Smaller shadow */
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    width: 20px; /* Smaller icon */
    height: 20px;
}

/* Animation for navbar items */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-8px); /* Smaller movement */
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.navbar-nav .nav-item {
    animation: slideIn 0.4s ease forwards; /* Faster animation */
}

.navbar-nav .nav-item:nth-child(1) { animation-delay: 0.1s; }
.navbar-nav .nav-item:nth-child(2) { animation-delay: 0.15s; }
.navbar-nav .nav-item:nth-child(3) { animation-delay: 0.2s; }
.navbar-nav .nav-item:nth-child(4) { animation-delay: 0.25s; }
.navbar-nav .nav-item:nth-child(5) { animation-delay: 0.3s; }

/* Scroll effect */
.navbar-scrolled {
    background: rgba(109, 125, 182, 0.95) !important;
    backdrop-filter: blur(15px); /* Less blur */
    box-shadow: 0 1px 10px rgba(0,0,0,0.1); /* Smaller shadow */
    padding: 0.3rem 0; /* Even more compact when scrolled */
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar-custom');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 30) { // Smaller scroll threshold
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
});
</script>