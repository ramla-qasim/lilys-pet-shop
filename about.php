
<?php
$page_title = "About Us - Lily's Pet Shop";

include "includes/header.php";
include "includes/menu.php";
?>

<style>
.about-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.about-hero {
    background: #fce8ed;
    padding: 55px 25px;
    text-align: center;
    border-radius: 18px;
}

.about-hero h1 {
    color: #a85f79;
    font-size: 38px;
}

.about-hero p {
    max-width: 650px;
    margin: 15px auto;
    line-height: 1.8;
}

.about-section {
    display: flex;
    align-items: center;
    gap: 35px;
    margin: 50px 0;
    flex-wrap: wrap;
}

.about-section div {
    flex: 1;
    min-width: 250px;
}

.about-section h2 {
    color: #bd7890;
    margin-bottom: 15px;
}

.about-section p {
    line-height: 1.9;
    color: #66534c;
}

.about-image {
    width: 100%;
    max-width: 450px;
    border-radius: 15px;
}

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin: 35px 0;
}

.feature-card {
    background: #fff8f3;
    padding: 25px;
    text-align: center;
    border-radius: 14px;
}

.feature-card h3 {
    color: #bd7890;
    margin-bottom: 10px;
}

.about-contact {
    background: #e9eee3;
    padding: 35px;
    text-align: center;
    border-radius: 15px;
    margin-top: 45px;
}

.about-contact h2 {
    color: #61775b;
}

.about-contact a {
    display: inline-block;
    background: #bd7890;
    color: white;
    padding: 12px 22px;
    margin-top: 15px;
    text-decoration: none;
    border-radius: 7px;
}

@media(max-width: 600px) {
    .about-hero h1 {
        font-size: 28px;
    }

    .about-section {
        text-align: center;
    }
}
</style>

<div class="about-container">

    <section class="about-hero">

        <h1>Welcome to Lily's Pet Shop 🐾</h1>

        <p>
            A happy place for pets and the people who love them!
            We believe every pet deserves love, care, comfort,
            and a little extra happiness.
        </p>

    </section>

    <section class="about-section">

        <div>
            <h2>Who We Are</h2>

            <p>
                Lily's Pet Shop is an online pet store created
                for animal lovers. Our goal is to make shopping
                for pets simple, enjoyable, and convenient.
            </p>

            <p>
                From adorable pets to everyday pet essentials,
                we bring different products together in one place.
            </p>
        </div>

        <div>
            <img
                src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=700"
                alt="Happy pets"
                class="about-image"
            >
        </div>

    </section>

    <section>

        <h2 style="text-align:center; color:#bd7890;">
            What We Offer
        </h2>

        <div class="features">

            <div class="feature-card">
                <h3>🐶 Pets</h3>
                <p>Explore our pet collection.</p>
            </div>

            <div class="feature-card">
                <h3>🍖 Pet Food</h3>
                <p>Find food for your furry friends.</p>
            </div>

            <div class="feature-card">
                <h3>🧸 Toys</h3>
                <p>Discover fun toys for playful pets.</p>
            </div>

            <div class="feature-card">
                <h3>🎀 Accessories</h3>
                <p>Browse useful pet accessories.</p>
            </div>

        </div>

    </section>

    <section class="about-section">

        <div>
            <img
                src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?w=700"
                alt="Dog enjoying time outdoors"
                class="about-image"
            >
        </div>

        <div>
            <h2>Our Mission</h2>

            <p>
                Our mission is to make pet shopping easy and
                enjoyable while encouraging responsible pet care.
                We want every visit to Lily's Pet Shop to be
                a pleasant experience.
            </p>
        </div>

    </section>

    <section class="about-contact">

        <h2>Have Questions? 💗</h2>

        <p>Visit our shop and explore our collection!</p>

        <a href="products.php">Explore Our Shop</a>

    </section>

</div>

<?php include "includes/footer.php"; ?>
