<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Resto - Fine Dining Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #c19a6b;
            --dark: #0f0f0f;
            --dark-accent: #1a1a1a;
            --light: #f8f8f8;
            --gold: #d4af37;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background-color: var(--dark); color: var(--light); overflow-x: hidden; }

        h1, h2, h3 { font-family: 'Playfair Display', serif; }

        .navbar {
            position: fixed; top: 0; width: 100%; padding: 20px 50px;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(15, 15, 15, 0.8); backdrop-filter: blur(10px);
            z-index: 1000; transition: 0.3s;
        }
        .logo { font-size: 24px; font-weight: 700; color: var(--primary); text-decoration: none; letter-spacing: 2px; }
        .nav-links a { color: var(--light); text-decoration: none; margin-left: 30px; font-size: 14px; font-weight: 400; text-transform: uppercase; letter-spacing: 1px; }
        .nav-links a:hover { color: var(--primary); }

        .hero {
            height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover; background-position: center; text-align: center;
        }
        .hero h1 { font-size: 80px; margin-bottom: 20px; letter-spacing: 5px; animation: fadeInUp 1s ease; }
        .hero p { font-size: 18px; margin-bottom: 40px; font-weight: 300; color: #ccc; letter-spacing: 2px; }
        .btn-primary { 
            padding: 15px 40px; background: var(--primary); color: var(--dark); 
            text-decoration: none; font-weight: 600; border-radius: 5px; 
            transition: 0.3s; border: 1px solid var(--primary);
        }
        .btn-primary:hover { background: transparent; color: var(--primary); }

        .section { padding: 100px 50px; }
        .section-title { text-align: center; margin-bottom: 60px; }
        .section-title h2 { font-size: 45px; color: var(--primary); margin-bottom: 15px; }
        .section-title p { color: #888; font-weight: 300; }

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; }
        .category-box { background: var(--dark-accent); padding: 30px; border-radius: 15px; border: 1px solid #333; }
        .category-box h3 { font-size: 28px; margin-bottom: 20px; border-bottom: 1px solid var(--primary); padding-bottom: 10px; color: var(--primary); }
        .menu-item { display: flex; justify-content: space-between; margin-bottom: 25px; border-bottom: 1px dashed #444; padding-bottom: 15px; }
        .item-info { flex: 1; padding-right: 20px; }
        .item-name { font-weight: 600; font-size: 18px; color: var(--light); margin-bottom: 5px; }
        .item-desc { font-size: 13px; color: #888; font-weight: 300; }
        .item-price { color: var(--primary); font-weight: 700; font-size: 18px; }

        .booking-card {
            background: var(--dark-accent); padding: 50px; border-radius: 20px; 
            max-width: 900px; margin: 0 auto; border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        input, select, textarea { 
            width: 100%; background: #121212; border: 1px solid #333; 
            padding: 15px; color: white; border-radius: 5px; outline: none;
        }
        input:focus { border-color: var(--primary); }
        .submit-btn { 
            width: 100%; padding: 20px; background: var(--primary); color: white; 
            border: none; border-radius: 5px; font-size: 16px; font-weight: 700; 
            cursor: pointer; transition: 0.3s;
        }
        .submit-btn:hover { background: #d4ae83; }

        footer { background: #080808; padding: 50px; text-align: center; border-top: 1px solid #222; }
        .footer-logo { font-size: 30px; font-family: 'Playfair Display'; color: var(--primary); margin-bottom: 20px; display: block; }
        .footer-links a { color: #555; text-decoration: none; margin: 0 15px; font-size: 14px; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="#" class="logo">GOURMET RESTO</a>
        <div class="nav-links">
            <a href="#menu">Menu</a>
            <a href="#booking">Reservations</a>
            <a href="{{ route('login') }}">Admin Login</a>
        </div>
    </nav>

    <header class="hero">
        <h1>UNFORGETTABLE TASTE</h1>
        <p>A SYMPHONY OF FLAVORS IN EVERY BITE</p>
        <a href="#booking" class="btn-primary">BOOK YOUR TABLE</a>
    </header>

    <section id="menu" class="section">
        <div class="section-title">
            <h2>Our Menu</h2>
            <p>Carefully curated dishes by our master chefs</p>
        </div>

        <div class="menu-grid">
            @foreach($categories as $category)
            <div class="category-box">
                <h3>{{ $category->name }}</h3>
                @foreach($category->menuItems as $item)
                <div class="menu-item">
                    <div class="item-info">
                        <div class="item-name">{{ $item->name }}</div>
                        <div class="item-desc">{{ $item->description }}</div>
                    </div>
                    <div class="item-price">${{ number_format($item->price, 2) }}</div>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </section>

    <section id="booking" class="section" style="background: #0d0d0d;">
        <div class="section-title">
            <h2>Make a Reservation</h2>
            <p>Reserve your spot for an exquisite dining experience</p>
        </div>

        <div class="booking-card">
            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div>
                        <label>Your Name</label>
                        <input type="text" name="name" required placeholder="John Doe">
                    </div>
                    <div>
                        <label>Email Address</label>
                        <input type="email" name="email" required placeholder="john@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label>Phone Number</label>
                        <input type="text" name="phone" required placeholder="+1 234 567 890">
                    </div>
                    <div>
                        <label>Number of Guests</label>
                        <select name="guests" required>
                            @for($i=1; $i<=10; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label>Date</label>
                        <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div>
                        <label>Time</label>
                        <input type="time" name="booking_time" required>
                    </div>
                </div>
                <div style="margin-bottom: 30px;">
                    <label>Special Requests</label>
                    <textarea name="message" rows="3" placeholder="Allergies, celebrations, or preferences?"></textarea>
                </div>
                <button type="submit" class="submit-btn" style="color: #0f0f0f">RESERVE TABLE</button>
            </form>
        </div>
    </section>

    <footer>
        <span class="footer-logo">Gourmet Resto</span>
        <div class="footer-links">
            <a href="#">Instagram</a>
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
        </div>
        <p style="margin-top: 30px; font-size: 12px; color: #444;">&copy; 2026 Gourmet Resto. All rights reserved.</p>
    </footer>
</body>
</html>
