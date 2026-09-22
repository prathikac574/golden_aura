<?php include 'includes/header.php'; ?>

<section class="hero-linde" style="--hero-img: url('https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="hero-overlay"></div>
  <div class="container hero-shell">
    <div class="hero-panel">
      <p class="eyebrow">Golden Aura Lakeside Retreat</p>
      <h1 class="hero-title">Arrive by the water and exhale into stillness.</h1>
      <p class="hero-text">A refined resort experience with private terraces, shimmering lake views, elegant dining, and a slower rhythm inspired by Europe's most beautiful waterfront stays.</p>
      <div class="hero-actions">
        <a href="rooms.php" class="btn-primary-ga">View Rooms</a>
        <a href="#retreat" class="btn-secondary-ga">Discover the Hotel</a>
      </div>
    </div>
  </div>
</section>

<section class="floating-booker-wrap">
  <div class="container">
    <div class="floating-booker">
      <form action="rooms.php" method="get" class="row g-3 g-lg-0 align-items-end">
        <div class="col-lg-3 col-md-6">
          <label class="booker-label" for="bar-checkin">Arrival</label>
          <input type="date" id="bar-checkin" name="checkin" class="booker-input">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="booker-label" for="bar-checkout">Departure</label>
          <input type="date" id="bar-checkout" name="checkout" class="booker-input">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="booker-label" for="bar-guests">Guests</label>
          <select id="bar-guests" name="guests" class="booker-input">
            <option>2 Guests</option>
            <option>3 Guests</option>
            <option>4 Guests</option>
          </select>
        </div>
        <div class="col-lg-3 col-md-6">
          <button type="submit" class="booker-submit w-100">Check Availability</button>
        </div>
      </form>
    </div>
  </div>
</section>

<section class="intro-split" id="retreat">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="image-stack">
          <img src="https://images.pexels.com/photos/338504/pexels-photo-338504.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Golden Aura exterior by the lake" class="image-stack-main">
          <div class="image-stack-card">
            <p class="eyebrow mb-2">By the Lakeshore</p>
            <p class="image-stack-copy">Private decks, early-morning swims, and quiet views across the water create the same tranquil mood that inspired your reference hotel.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-5 offset-lg-1">
        <p class="eyebrow">A House With Character</p>
        <h2 class="section-title">Warm hospitality in a setting shaped by light, water, and timeless calm.</h2>
        <p class="section-copy">Golden Aura is designed around long lake views, natural textures, and elegant rooms that feel both polished and deeply restful. Every space is meant to breathe.</p>
        <a href="rooms.php" class="text-link-ga">Explore Rooms</a>
      </div>
    </div>
  </div>
</section>

<section class="editorial-band">
  <div class="container">
    <div class="editorial-band-inner">
      <p class="eyebrow text-center">Quiet Luxury</p>
      <h2 class="section-title text-center mx-auto">The spirit of a European lakeside retreat, reimagined for your hotel website.</h2>
    </div>
  </div>
</section>

<section class="experience-grid">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <article class="experience-card">
          <img src="https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Elegant suite interior" class="experience-card-image">
          <div class="experience-card-body">
            <p class="eyebrow">Rooms &amp; Suites</p>
            <h3>Stay in serene spaces with soft colors and generous views.</h3>
            <p>Each room balances crisp detailing with the feeling of an intimate private residence.</p>
            <a href="rooms.php" class="text-link-ga">See Accommodation</a>
          </div>
        </article>
      </div>
      <div class="col-lg-4" id="culinary">
        <article class="experience-card">
          <img src="https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Elegant restaurant with lake atmosphere" class="experience-card-image">
          <div class="experience-card-body">
            <p class="eyebrow">Cuisine</p>
            <h3>Sunlit breakfasts, refined dinners, and terrace moments by the water.</h3>
            <p>A restaurant experience centered on seasonal menus, thoughtful service, and an atmosphere that lingers.</p>
            <a href="rooms.php" class="text-link-ga">Plan Your Stay</a>
          </div>
        </article>
      </div>
      <div class="col-lg-4" id="wellbeing">
        <article class="experience-card">
          <img src="https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Outdoor relaxation and spa setting" class="experience-card-image">
          <div class="experience-card-body">
            <p class="eyebrow">Wellbeing</p>
            <h3>Slow mornings, spa rituals, lakeside walks, and restorative quiet.</h3>
            <p>The overall mood is calm and restorative, with spaces that invite rest rather than rush.</p>
            <a href="rooms.php" class="text-link-ga">Reserve a Retreat</a>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<section class="panorama-section" style="--panorama-img: url('https://images.pexels.com/photos/189296/pexels-photo-189296.jpeg?auto=compress&cs=tinysrgb&w=1920');">
  <div class="container">
    <div class="panorama-card">
      <p class="eyebrow">Lakeside Perspective</p>
      <h2 class="section-title">Designed for guests who want a sense of place, not just a room key.</h2>
      <p class="section-copy">The visual language now leans toward the same spacious, upscale hospitality style as the reference site: understated, scenic, and editorial.</p>
    </div>
  </div>
</section>

<section class="pool-showcase" id="pool">
  <div class="container">
    <div class="row g-0 align-items-stretch pool-showcase-shell">
      <div class="col-lg-6">
        <div class="pool-showcase-image">
          <img src="https://images.pexels.com/photos/261327/pexels-photo-261327.jpeg?auto=compress&cs=tinysrgb&w=1400" alt="Outdoor swimming pool with loungers and resort atmosphere">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="pool-showcase-copy">
          <p class="eyebrow">Swimming Pool</p>
          <h2 class="section-title">A calm water lounge for morning laps, afternoon sun, and quiet evening dips.</h2>
          <p class="section-copy">The pool terrace extends the lakeside mood with clear blue water, relaxed deck seating, and a resort atmosphere that feels polished without losing warmth.</p>
          <div class="pool-highlights">
            <div>
              <span class="pool-highlight-value">24 m</span>
              <span class="pool-highlight-label">Outdoor pool</span>
            </div>
            <div>
              <span class="pool-highlight-value">Sunset</span>
              <span class="pool-highlight-label">Open-air deck</span>
            </div>
            <div>
              <span class="pool-highlight-value">Daily</span>
              <span class="pool-highlight-label">Towel service</span>
            </div>
          </div>
          <a href="rooms.php" class="text-link-ga">Plan a Poolside Stay</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="dual-story">
  <div class="container">
    <div class="row g-0 align-items-stretch">
      <div class="col-lg-6">
        <div class="story-block story-block-text">
          <p class="eyebrow">Terrace Living</p>
          <h2 class="section-title">Breakfast by the lake. Aperitifs at golden hour. A stay built around the view.</h2>
          <p class="section-copy">This new layout uses broad image sections, tall typography, and elegant negative space to get closer to that luxury Austrian hotel mood you shared.</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="story-block story-block-image">
          <img src="https://images.pexels.com/photos/1838554/pexels-photo-1838554.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Lakeside terrace seating">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="final-cta">
  <div class="container">
    <div class="final-cta-card">
      <p class="eyebrow">Book The Experience</p>
      <h2 class="section-title">Ready for a homepage that feels like a proper luxury hotel?</h2>
      <p class="section-copy mx-auto">Your project now leans toward the same atmosphere as the Hotel Linde reference: calm, premium, scenic, and welcoming.</p>
      <a href="rooms.php" class="btn-primary-ga">Choose Your Room</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
