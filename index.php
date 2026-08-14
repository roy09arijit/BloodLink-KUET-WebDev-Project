<?php
/* ============================================================
   FILE: index.php
   PURPOSE: Home page — hero, live search, stats, donors, features
   VERSION: 2.0
   ============================================================ */

require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = 'Home';

$total_donors    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donors"))[0];
$avail_donors    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donors WHERE is_available = 1"))[0];
$total_hospitals = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hospitals"))[0];
$total_requests  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM blood_requests WHERE is_resolved = 0"))[0] ?? 0;

$recent_result = mysqli_query($conn, "SELECT * FROM donors WHERE is_available = 1 ORDER BY created_at DESC LIMIT 6");
$areas_res     = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");

require_once 'includes/header.php';
?>

<!-- ══════════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════════ -->
<section class="hero-section text-white" id="hero-section">

  <!-- Floating particles -->
  <div class="hero-particles" aria-hidden="true">
    <span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span>
  </div>

  <div class="container py-5 py-lg-6">
    <div class="row align-items-center g-4">

      <!-- Left: Text + search -->
      <div class="col-lg-7">
        <div class="hero-badge mb-3">
          <img src="assets/images/logo.png" alt="KUET" style="height:16px;object-fit:contain;">
          Khulna University of Engineering &amp; Technology
        </div>

        <h1 class="hero-title text-white mb-3">
          <span class="blood-pulse" aria-hidden="true">🩸</span>
          BloodLink <span style="color:rgba(255,255,255,.6);font-weight:400">KUET</span>
        </h1>

        <p class="lead mb-4" style="color:rgba(255,255,255,.8);font-size:1.05rem;max-width:520px;">
          Find verified blood donors in the KUET community — <strong>instantly, free, and reliably</strong>.
          Every second counts in an emergency.
        </p>

        <!-- Search Card -->
        <div class="hero-search-card">
          <form action="search.php" method="GET" class="row g-2 align-items-end" id="hero-search-form">
            <div class="col-sm-5">
              <label class="form-label text-white-50 small mb-1">Blood Group</label>
              <select name="blood_group" class="form-select" id="hero-blood-group">
                <option value="">Any Blood Group</option>
                <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                  <option value="<?= $g ?>"><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-sm-4">
              <label class="form-label text-white-50 small mb-1">Area</label>
              <select name="area" class="form-select" id="hero-area">
                <option value="">All Areas</option>
                <?php
                $areas_res2 = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
                while ($row = mysqli_fetch_assoc($areas_res2)):
                    $a = htmlspecialchars($row['area_name']);
                ?>
                  <option value="<?= $a ?>"><?= $a ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="col-sm-3">
              <button type="submit" class="btn btn-light text-danger fw-bold w-100" id="btn-search">
                <i class="ti ti-search"></i> Search
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Right: Blood group quick cards -->
      <div class="col-lg-5 d-none d-lg-block">
        <div class="row g-2">
          <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
            <div class="col-3">
              <a href="search.php?blood_group=<?= urlencode($g) ?>"
                 class="d-flex align-items-center justify-content-center text-white fw-bold text-decoration-none py-3 rounded-3"
                 style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);font-family:'Outfit',sans-serif;font-size:1rem;transition:all .2s;backdrop-filter:blur(8px);"
                 onmouseover="this.style.background='rgba(255,255,255,0.25)'"
                 onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                <?= $g ?>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
        <p class="text-white-50 small mt-2 text-center">Click a blood group to find donors instantly</p>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════════════════ -->
<section class="stats-bar py-3 border-bottom">
  <div class="container">
    <div class="row text-center stagger-children">
      <div class="col-4 stat-box reveal">
        <div class="stat-number counter" data-target="<?= $total_donors ?>"><?= $total_donors ?></div>
        <div class="stat-label">Registered Donors</div>
      </div>
      <div class="col-4 stat-box reveal">
        <div class="stat-number counter" data-target="<?= $avail_donors ?>"><?= $avail_donors ?></div>
        <div class="stat-label">Available Now</div>
      </div>
      <div class="col-4 stat-box reveal">
        <div class="stat-number counter" data-target="<?= $total_hospitals ?>"><?= $total_hospitals ?></div>
        <div class="stat-label">Hospitals &amp; Blood Banks</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════════════════════════ -->
<section class="py-5 section-white">
  <div class="container">
    <div class="text-center mb-5">
      <span class="hero-badge" style="background:var(--crimson-soft);border-color:var(--crimson-soft);color:var(--crimson);display:inline-flex;">How It Works</span>
      <h2 class="fw-bold mt-2" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        Find a Donor in <span class="text-gradient-red">3 Simple Steps</span>
      </h2>
    </div>
    <div class="row g-4">
      <?php
      $steps = [
        ['1', '🔍', 'Search Donors', 'Select your required blood group and area from the search form above.'],
        ['2', '📞', 'Contact Directly', 'Call or WhatsApp the donor directly — no middlemen, no delays.'],
        ['3', '🩸', 'Save a Life', 'The donor meets you at the hospital and saves a life in the KUET community.'],
      ];
      foreach ($steps as [$n, $icon, $title, $desc]):
      ?>
        <div class="col-md-4 reveal">
          <div class="step-card h-100">
            <div class="step-number"><?= $n ?></div>
            <div class="step-icon"><?= $icon ?></div>
            <h5 class="fw-bold mb-2" style="font-family:'Outfit',sans-serif;"><?= $title ?></h5>
            <p class="text-muted small mb-0"><?= $desc ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     RECENT DONORS
══════════════════════════════════════════════════════════ -->
<section class="py-5 section-tinted">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold mb-1" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">Recently Added Donors</h2>
        <p class="text-muted small mb-0">Available and ready to donate blood now</p>
      </div>
      <a href="donors.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">View All →</a>
    </div>

    <div class="row g-3">
      <?php if (mysqli_num_rows($recent_result) === 0): ?>
        <div class="empty-state">
          <div class="empty-icon">🩸</div>
          <p>No donors yet. <a href="register.php">Be the first to register!</a></p>
        </div>
      <?php else: ?>
        <?php while ($d = mysqli_fetch_assoc($recent_result)):
          $words    = explode(' ', $d['name']);
          $initials = strtoupper(substr($words[0],0,1) . (isset($words[1]) ? substr($words[1],0,1) : ''));
          $donorData = json_encode([
            'name'        => $d['name'],
            'blood_group' => $d['blood_group'],
            'area'        => $d['area'],
            'phone'       => $d['phone'],
            'last_donated'=> $d['last_donated'],
            'is_available'=> (bool)$d['is_available'],
            'initials'    => $initials,
          ]);
        ?>
          <div class="col-lg-4 col-md-6 reveal">
            <div class="card h-100 donor-card border-0 shadow-sm" data-donor='<?= htmlspecialchars($donorData) ?>'>
              <div class="card-body pb-2">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <div class="donor-avatar"><?= $initials ?></div>
                  <div class="flex-grow-1 overflow-hidden">
                    <h6 class="mb-0 fw-semibold text-truncate"><?= htmlspecialchars($d['name']) ?></h6>
                    <small style="color:var(--text-muted);">📍 <?= htmlspecialchars($d['area']) ?></small>
                  </div>
                  <span class="blood-badge"><?= htmlspecialchars($d['blood_group']) ?></span>
                </div>
                <span class="badge bg-success small">✓ Available</span>
              </div>
              <div class="card-footer bg-transparent pt-2 pb-3 px-3 d-flex gap-2">
                <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn-call flex-grow-1 text-center">
                  <i class="ti ti-phone"></i> <?= htmlspecialchars($d['phone']) ?>
                </a>
                <a href="#" class="btn-whatsapp" data-phone="<?= htmlspecialchars($d['phone']) ?>"
                   data-msg="Hi <?= htmlspecialchars(addslashes($d['name'])) ?>, I found your contact on BloodLink KUET. I urgently need <?= $d['blood_group'] ?> blood. Can you help?" target="_blank">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                </a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     BLOOD COMPATIBILITY CHART
══════════════════════════════════════════════════════════ -->
<section class="py-5 section-white">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="compat-section-title fw-bold" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        Blood <span class="text-gradient-red">Compatibility</span> Guide
      </h2>
      <p class="text-muted small">Click a blood group to highlight which types can donate to it</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="compat-grid reveal-scale" id="compat-chart"></div>
      </div>
      <div class="col-lg-5 offset-lg-1 d-flex align-items-center">
        <div class="reveal">
          <h5 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;">Universal Donors &amp; Recipients</h5>
          <div class="d-flex flex-column gap-3">
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--crimson-soft);border:1px solid var(--crimson-glow);">
              <span class="blood-badge" style="font-size:1rem;">O-</span>
              <div>
                <div class="fw-bold small">Universal Donor</div>
                <div class="text-muted" style="font-size:.78rem;">Can donate to all 8 blood types</div>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--success-soft);border:1px solid rgba(45,106,79,0.2);">
              <span class="badge px-3 py-2" style="background:var(--success);font-size:.9rem;font-family:'Outfit',sans-serif;">AB+</span>
              <div>
                <div class="fw-bold small">Universal Recipient</div>
                <div class="text-muted" style="font-size:.78rem;">Can receive from all 8 blood types</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════════════════════ -->
<section class="py-5 section-tinted">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        Stories from the <span class="text-gradient-red">KUET Community</span>
      </h2>
    </div>
    <div class="row g-4">
      <?php
      $testimonials = [
        ['Rahim', 'CSE 3rd Year', 'I registered on BloodLink and within 2 hours got a call from someone who needed my blood group. Saved a life!', 'A+'],
        ['Fatema', 'EEE 2nd Year', 'During my father\'s surgery, BloodLink helped me find 3 compatible donors in Khalishpur within minutes. Priceless.', 'O+'],
        ['Tanvir', 'ME Final Year', 'The WhatsApp button made it so easy to contact donors directly. No delays, no middlemen. Just pure help.', 'B+'],
      ];
      foreach ($testimonials as [$name, $dept, $quote, $bg]):
      ?>
        <div class="col-md-4 reveal">
          <div class="testimonial-card h-100">
            <p class="mb-3 small" style="color:var(--text-secondary);font-style:italic;position:relative;z-index:1;">
              "<?= $quote ?>"
            </p>
            <div class="d-flex align-items-center gap-2 mt-auto">
              <div class="donor-avatar" style="width:36px;height:36px;font-size:.8rem;">
                <?= strtoupper(substr($name,0,1)) ?>
              </div>
              <div>
                <div class="fw-semibold small"><?= $name ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);"><?= $dept ?></div>
              </div>
              <span class="blood-badge ms-auto" style="font-size:.72rem;"><?= $bg ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     WHY BLOODLINK
══════════════════════════════════════════════════════════ -->
<section class="py-5 section-white">
  <div class="container">
    <h2 class="text-center fw-bold mb-5" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
      Why <span class="text-gradient-red">BloodLink KUET</span>?
    </h2>
    <div class="row g-4 text-center">
      <?php
      $features = [
        ['⚡', 'Instant Connection', 'Contact donors directly via call or WhatsApp — no waiting, no paperwork.'],
        ['✅', 'KUET Verified', 'All donors are from the trusted KUET community — students, faculty, staff.'],
        ['🏥', 'Hospital Directory', 'Find nearby hospitals and blood banks with a single click.'],
        ['🔒', 'Safe &amp; Private', 'Your data is protected. Phone numbers only visible to searchers.'],
        ['📱', 'Mobile Friendly', 'Fully responsive — works perfectly on any device, any browser.'],
        ['🆓', 'Completely Free', 'No fees, no registration required to search for donors.'],
      ];
      foreach ($features as [$icon, $title, $desc]):
      ?>
        <div class="col-md-4 col-sm-6 reveal">
          <div class="p-4 rounded-3 h-100" style="background:var(--bg-section);border:1px solid var(--border);">
            <div class="fs-2 mb-3"><?= $icon ?></div>
            <h6 class="fw-bold mb-2" style="font-family:'Outfit',sans-serif;"><?= $title ?></h6>
            <p class="text-muted small mb-0"><?= $desc ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     REGISTER CTA BANNER
══════════════════════════════════════════════════════════ -->
<section class="py-5" style="background:linear-gradient(135deg,var(--crimson-deep),var(--crimson));">
  <div class="container text-center text-white">
    <h2 class="fw-bold mb-2" style="font-family:'Outfit',sans-serif;">Ready to Save a Life?</h2>
    <p class="mb-4 opacity-75">Register as a donor today and be someone's hero tomorrow.</p>
    <a href="register.php" class="btn btn-light text-danger fw-bold px-5 py-2 rounded-pill fs-6">
      <i class="ti ti-user-plus"></i> Register as Donor — It's Free
    </a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
