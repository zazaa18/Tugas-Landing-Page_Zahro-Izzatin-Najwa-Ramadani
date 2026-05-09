<?php
$menu = $menu ?? [];
?>

<!-- HERO -->
<section class="hero">

    <!-- dekorasi -->
    <div class="hero-decoration deco1"></div>
    <div class="hero-decoration deco2"></div>

    <div class="hero-text">

        <span class="hero-label">
             Fresh & Sweet Everyday
        </span>

        <h1>
            Sweet Bites Bakery
        </h1>

        <p>
            Manjakan harimu dengan dessert manis dan tampilan aesthetic 

        </p>

        <div class="hero-button">
            <a href="#menu" class="btn">
                View Menu
            </a>
        </div>

        <!-- mini info -->
        <div class="hero-info">

            <div class="info-card">
                <h3>100+</h3>
                <p>Happy Customers</p>
            </div>

            <div class="info-card">
                <h3>Fresh</h3>
                <p>Baked Everyday</p>
            </div>

            <div class="info-card">
                <h3>Premium</h3>
                <p>Sweet Ingredients</p>
            </div>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="about">

    <h2>About Us </h2>

    <p>
        Welcome to Sweet Bites Bakery!
        Kami menyajikan dessert fresh dengan tampilan cantik,
        rasa manis, dan vibes aesthetic yang hangat
        untuk menemani setiap momen spesialmu 
    </p>

</section>

<!-- MENU -->
<section class="menu" id="menu">

    <h2>Popular Desserts 🍓</h2>

    <div class="grid">

        <?php foreach($menu as $m): ?>

            <div class="card">

                <div class="card-top"></div>

                <img src="assets/images/<?php echo $m['gambar']; ?>" alt="Dessert">

                <h3>
                    <?php echo $m['nama']; ?>
                </h3>

                <p>
                    <?php echo $m['harga']; ?>
                </p>

                <button>
                    Order Now
                </button>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<!-- BOOKING -->
<section class="booking">

    <div class="booking-box">

        <h2>
            Reserve Your Sweet Moment 🍰
        </h2>

        <p class="booking-subtext">
            Pesan dessert favoritmu sekarang dan buat harimu lebih manis 
        </p>

        <form>

            <input type="text" placeholder="Your Name">

            <input type="email" placeholder="Your Email">

            <input type="date">

            <input type="time">

            <select>
                <option>Pilih Dessert</option>
                <option>Strawberry Cake</option>
                <option>Pink Donut</option>
                <option>Macaron</option>
                <option>Cupcake</option>
                <option>Sweet Waffle</option>
                <option>Strawberry Sandwich</option>
            </select>

            <input type="number" placeholder="Jumlah Pesanan">

            <textarea placeholder="Catatan Tambahan"></textarea>

            <button type="submit">
                Book Now
            </button>

        </form>

    </div>

</section>
