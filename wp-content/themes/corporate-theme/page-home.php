<?php
/*
Template Name: Homepage
*/
get_header();
?>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-eyebrow">Strategic Excellence</div>
      <h1>
        Where <em>Vision</em><br>
        Meets Execution
      </h1>
      <p class="hero-desc">
        15 years of transforming Georgian and regional businesses through strategy, technology, and financial advisory excellence.
      </p>
      <div class="hero-ctas">
        <a href="/contact/" class="btn btn-primary">Let's Work Together</a>
        <a href="/case-studies/" class="btn btn-secondary">Our Case Studies</a>
      </div>
      <div class="hero-stats">
        <div>
          <span class="hero-stat-num" data-target="200" data-suffix="+">0+</span>
          <p class="hero-stat-label">Projects Delivered</p>
        </div>
        <div>
          <span class="hero-stat-num" data-target="15" data-suffix=" yrs">0</span>
          <p class="hero-stat-label">Industry Experience</p>
        </div>
        <div>
          <span class="hero-stat-num" data-target="98" data-suffix="%">0</span>
          <p class="hero-stat-label">Client Retention</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="services-section section-pad" id="services">
  <div class="container">
    <div class="section-header">
      <span class="section-label">What We Do</span>
      <h2>Our Core Services</h2>
      <p style="max-width:500px;margin:0 auto;">Comprehensive consulting solutions tailored for the Georgian and regional market.</p>
    </div>
    <div class="services-grid">
      <?php
      $services = [
        ['⚡', 'Strategy Consulting', 'Market entry, competitive analysis, and growth roadmaps for mid-market and enterprise clients.'],
        ['💻', 'Technology Solutions', 'Digital transformation, system integration, and custom software for modern businesses.'],
        ['📊', 'Financial Advisory', 'M&A support, financial modeling, due diligence, and investment structuring.'],
        ['👥', 'HR & Talent', 'Executive search, organizational design, and performance management frameworks.'],
        ['🌐', 'Market Expansion', 'Entry strategy and local partnerships for international companies entering the Caucasus.'],
        ['🔒', 'Risk & Compliance', 'Regulatory compliance, risk assessment, and governance frameworks.'],
      ];
      foreach ($services as $s) : ?>
        <div class="service-card reveal">
          <div class="service-icon"><?php echo esc_html($s[0]); ?></div>
          <h3><?php echo esc_html($s[1]); ?></h3>
          <p><?php echo esc_html($s[2]); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CASE STUDIES -->
<section class="cases-section section-pad" id="case-studies">
  <div class="container">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:flex-end;text-align:left;margin-bottom:2rem;">
      <div>
        <span class="section-label">Proven Results</span>
        <h2>Recent Case Studies</h2>
      </div>
      <a href="/case-studies/" class="section-link">All Cases →</a>
    </div>
    <div class="cases-grid">
      <?php
      $cases = [
        ['Finance', 'National Bank Digital Transformation', '+40% operational efficiency achieved in 6 months', '#1E3A8A'],
        ['Retail', 'Georgian Supermarket Chain Expansion', '12 new locations opened across Caucasus region', '#1E4038'],
        ['Tech', 'Government E-Services Platform', '2M+ citizens using the new digital portal', '#3B1F5E'],
      ];
      foreach ($cases as $c) : ?>
        <div class="case-card reveal">
          <div class="case-card-bg" style="background:linear-gradient(135deg, <?php echo esc_attr($c[3]); ?>, <?php echo esc_attr($c[3]); ?>aa);width:100%;height:100%;position:absolute;top:0;left:0;"></div>
          <div class="case-overlay">
            <span class="case-tag"><?php echo esc_html($c[0]); ?></span>
            <div class="case-title"><?php echo esc_html($c[1]); ?></div>
            <div class="case-result">📈 <?php echo esc_html($c[2]); ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="team-section section-pad" id="team">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Our People</span>
      <h2>Leadership Team</h2>
    </div>
    <div class="team-grid">
      <?php
      $team = [
        ['GK', 'Giorgi Kvinikadze', 'Managing Partner', '#1E3A8A'],
        ['NT', 'Nino Tskhovrebadze', 'Strategy Director', '#1E4038'],
        ['AL', 'Aleksandre Lortkipanidze', 'Head of Technology', '#3B1F5E'],
        ['MJ', 'Marina Javakhishvili', 'Finance Partner', '#7C1D1D'],
      ];
      foreach ($team as $t) : ?>
        <div class="team-card reveal">
          <div class="team-avatar" style="background:linear-gradient(135deg,<?php echo esc_attr($t[3]); ?>,<?php echo esc_attr($t[3]); ?>99)">
            <?php echo esc_html($t[0]); ?>
          </div>
          <div class="team-name"><?php echo esc_html($t[1]); ?></div>
          <div class="team-role"><?php echo esc_html($t[2]); ?></div>
          <a href="#" class="team-linkedin">LinkedIn →</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CAREERS -->
<section class="careers-section section-pad" id="careers">
  <div class="container">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:flex-end;text-align:left;margin-bottom:2rem;">
      <div>
        <span class="section-label">Join Us</span>
        <h2>Open Positions</h2>
      </div>
    </div>
    <div class="accordion-list" id="accordion">
      <?php
      $jobs = [
        ['Senior Strategy Consultant', ['Tbilisi', 'Full-time', 'Strategy']],
        ['Digital Transformation Lead', ['Tbilisi / Remote', 'Full-time', 'Technology']],
        ['Financial Analyst', ['Tbilisi', 'Full-time', 'Finance']],
        ['Business Development Manager', ['Tbilisi', 'Full-time', 'Sales']],
      ];
      foreach ($jobs as $i => $j) : ?>
        <div class="accordion-item">
          <button class="accordion-trigger" aria-expanded="false" data-index="<?php echo $i; ?>">
            <?php echo esc_html($j[0]); ?>
            <span class="accordion-chevron">▼</span>
          </button>
          <div class="accordion-body" id="acc-body-<?php echo $i; ?>">
            <div class="job-meta">
              <?php foreach ($j[1] as $tag) : ?>
                <span class="job-tag"><?php echo esc_html($tag); ?></span>
              <?php endforeach; ?>
            </div>
            <a href="/careers/" class="btn btn-primary" style="padding:10px 22px;font-size:.875rem;">Apply Now</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<section class="cta-band">
  <div class="cta-band-content">
    <h2>Ready to Transform<br>Your Business?</h2>
    <p>Schedule a free 30-minute consultation with our senior consultants.</p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
      <a href="/contact/" class="btn btn-primary" style="font-size:1rem;padding:14px 32px;">Let's Work Together</a>
      <a href="/services/" class="btn btn-ghost" style="font-size:1rem;padding:14px 32px;">Explore Services</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
