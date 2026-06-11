<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Become a Rider — DeliveryDesk</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--ink:#0A0A0B;--ink2:#141416;--ink3:#1C1C1F;--orange:#F5531D;--muted:rgba(255,255,255,0.45);--border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--ink);color:#fff;overflow-x:hidden;}
h1,h2,h3,h4,h5,h6{font-family:'Barlow',sans-serif;font-weight:700;}
 

.top-nav{background:rgba(10,10,11,0.95);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:16px 0;position:sticky;top:0;z-index:100;}
.nav-brand{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:0.08em;color:#fff;text-decoration:none;}
.nav-brand span{color:var(--orange);}
.btn-back{display:inline-flex;align-items:center;gap:6px;color:rgba(255,255,255,0.5);text-decoration:none;font-size:0.875rem;font-family:'Barlow',sans-serif;font-weight:500;transition:color 0.2s;}
.btn-back:hover{color:#fff;}
.label-chip{display:inline-block;font-family:'Barlow',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--orange);padding:4px 12px;border:1px solid rgba(245,83,29,0.3);border-radius:4px;margin-bottom:16px;}
 

.rider-hero{min-height:65vh;display:flex;align-items:center;padding:80px 0;position:relative;overflow:hidden;}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(245,83,29,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(245,83,29,0.04) 1px,transparent 1px);background-size:72px 72px;}
.hero-glow{position:absolute;top:-20%;right:-10%;width:60vw;height:60vw;max-width:700px;background:radial-gradient(ellipse,rgba(245,83,29,0.1) 0%,transparent 65%);pointer-events:none;}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(3.5rem,8vw,7rem);line-height:0.9;letter-spacing:0.02em;margin-bottom:24px;}
.page-title .orange{color:var(--orange);}
 
.earn-strip{background:var(--orange);padding:32px 0;}
.earn-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:0;}
.earn-item{padding:20px 28px;text-align:center;border-right:1px solid rgba(255,255,255,0.15);}
.earn-item:last-child{border-right:none;}
.earn-n{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:#fff;}
.earn-l{font-size:0.78rem;color:rgba(255,255,255,0.8);letter-spacing:0.04em;}
 

.perks-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2px;}
.perk-card{background:var(--ink2);padding:36px 32px;transition:background 0.25s;}
.perk-card:hover{background:var(--ink3);}
.perk-icon{width:52px;height:52px;background:rgba(245,83,29,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--orange);font-size:1.3rem;margin-bottom:18px;}
.perk-card h5{font-size:1rem;margin-bottom:8px;}
.perk-card p{font-size:0.875rem;color:var(--muted);line-height:1.65;}
 

.join-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.join-step{text-align:center;padding:28px 20px;background:var(--ink2);border:1px solid var(--border);border-radius:16px;}
.join-num{font-family:'Bebas Neue',sans-serif;font-size:3rem;color:var(--orange);opacity:0.4;line-height:1;margin-bottom:12px;}
.join-step h5{font-size:0.95rem;margin-bottom:8px;}
.join-step p{font-size:0.82rem;color:var(--muted);line-height:1.6;}
 
.req-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.req-item{display:flex;align-items:flex-start;gap:14px;background:var(--ink2);border:1px solid var(--border);border-radius:12px;padding:20px;}
.req-icon{width:40px;height:40px;min-width:40px;background:rgba(245,83,29,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--orange);}
.req-item h6{font-size:0.9rem;margin-bottom:3px;}
.req-item p{font-size:0.82rem;color:var(--muted);margin:0;}
 

.apply-form-wrap{background:var(--ink2);border:1px solid var(--border2);border-radius:24px;padding:48px;}
.section-heading{font-family:'Bebas Neue',sans-serif;font-size:clamp(2rem,4vw,3.5rem);line-height:0.95;letter-spacing:0.02em;margin-bottom:16px;}
.form-label-dd{font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);margin-bottom:8px;display:block;font-family:'Barlow',sans-serif;}
.form-ctrl{width:100%;background:var(--ink3);border:1px solid var(--border);color:#fff;border-radius:10px;padding:12px 16px;font-size:0.9rem;font-family:'DM Sans',sans-serif;transition:border-color 0.2s;}
.form-ctrl:focus{outline:none;border-color:var(--orange);}
.form-ctrl::placeholder{color:rgba(255,255,255,0.2);}
select.form-ctrl option{background:var(--ink3);}
.form-group{margin-bottom:18px;}
.btn-apply{width:100%;background:var(--orange);color:#fff;border:none;border-radius:12px;padding:16px;font-family:'Barlow',sans-serif;font-weight:700;font-size:1.05rem;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;justify-content:center;gap:10px;}
.btn-apply:hover{background:#e04516;transform:translateY(-1px);}
.btn-apply:disabled{opacity:0.6;cursor:not-allowed;transform:none;}
.alert-success-dd{background:rgba(74,222,128,0.08);border:1px solid rgba(74,222,128,0.2);color:#86efac;border-radius:12px;padding:18px 22px;font-size:0.9rem;display:flex;align-items:flex-start;gap:12px;margin-top:16px;}
 
.page-footer{border-top:1px solid var(--border);padding:28px 0;margin-top:80px;}
 
@media(max-width:992px){.perks-grid{grid-template-columns:1fr 1fr;}.join-steps{grid-template-columns:1fr 1fr;}.earn-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){.perks-grid{grid-template-columns:1fr;}.join-steps{grid-template-columns:1fr;}.req-grid{grid-template-columns:1fr;}.apply-form-wrap{padding:28px 20px;}.earn-grid{grid-template-columns:1fr 1fr;}}
</style>
</head>
<body>
 

<nav class="top-nav">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="/" class="nav-brand">Delivery<span>Desk</span></a>
    <a href="/" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Home</a>
  </div>
</nav>
 
<section class="rider-hero">
  <div class="hero-grid"></div>
  <div class="hero-glow"></div>
  <div class="container position-relative">
    <div class="row align-items-center gy-5">
      <div class="col-lg-7">
        <span class="label-chip">Join Our Fleet</span>
        <h1 class="page-title">RIDE WITH<br><span class="orange">DELIVERYDESK.</span><br>EARN MORE.</h1>
        <p style="color:var(--muted);font-size:1.05rem;line-height:1.75;max-width:480px;margin-bottom:36px;">
          Turn your bike or car into a source of reliable income. Set your own hours, deliver on your schedule, and get paid weekly.
        </p>
        <a href="#apply" class="d-inline-flex align-items-center gap-2 text-decoration-none"
           style="background:var(--orange);color:#fff;padding:14px 30px;border-radius:10px;font-family:'Barlow',sans-serif;font-weight:700;font-size:0.95rem;">
          Apply Now <i class="bi bi-arrow-right"></i>
        </a>
      </div>
      <div class="col-lg-5">
        <div style="background:var(--ink2);border:1px solid var(--border2);border-radius:20px;padding:32px;">
          <div style="font-family:'Bebas Neue',sans-serif;font-size:1rem;letter-spacing:0.1em;color:var(--muted);margin-bottom:20px;">AVERAGE RIDER EARNINGS</div>
          <div style="font-family:'Bebas Neue',sans-serif;font-size:4rem;color:var(--orange);line-height:1;margin-bottom:4px;">Rs. 45,000</div>
          <div style="font-size:0.85rem;color:var(--muted);margin-bottom:24px;">Per month (working 6 hrs/day)</div>
          <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;">
              <span style="color:var(--muted);">Base per delivery</span>
              <span style="font-weight:600;">Rs. 80 – 150</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;">
              <span style="color:var(--muted);">Incentive bonus</span>
              <span style="font-weight:600;">Up to Rs. 5,000/week</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;">
              <span style="color:var(--muted);">Payment cycle</span>
              <span style="font-weight:600;">Weekly</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;">
              <span style="color:var(--muted);">Fuel allowance</span>
              <span style="font-weight:600;">Included</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
 
<div class="earn-strip">
  <div class="container">
    <div class="earn-grid">
      <div class="earn-item"><div class="earn-n">5,000+</div><div class="earn-l">Active Riders</div></div>
      <div class="earn-item"><div class="earn-n">Weekly</div><div class="earn-l">Payment Cycle</div></div>
      <div class="earn-item"><div class="earn-n">Zero</div><div class="earn-l">Hidden Deductions</div></div>
      <div class="earn-item"><div class="earn-n">24/7</div><div class="earn-l">Rider Support</div></div>
    </div>
  </div>
</div>
 <section style="padding:80px 0;background:var(--ink2);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">Benefits</span>
      <h2 class="section-heading">WHY RIDE WITH US</h2>
    </div>
    <div class="perks-grid">
      <div class="perk-card">
        <div class="perk-icon"><i class="bi bi-calendar3"></i></div>
        <h5>Flexible Hours</h5>
        <p>Work whenever you want. Morning, afternoon, or night — you choose your own schedule with no fixed shifts.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon"><i class="bi bi-cash-coin"></i></div>
        <h5>Weekly Payments</h5>
        <p>Get paid every week directly to your bank account. No waiting, no delays, transparent earnings breakdown.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon"><i class="bi bi-shield-check"></i></div>
        <h5>Insurance Coverage</h5>
        <p>Accidental insurance during active delivery hours. Your safety is our priority, always.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon"><i class="bi bi-phone"></i></div>
        <h5>Rider App</h5>
        <p>A dedicated app with turn-by-turn navigation, delivery management, and real-time earnings tracking.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon"><i class="bi bi-stars"></i></div>
        <h5>Performance Bonuses</h5>
        <p>Top-rated riders earn additional weekly bonuses. The better your performance, the more you earn.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon"><i class="bi bi-headset"></i></div>
        <h5>24/7 Support</h5>
        <p>Our rider support team is available around the clock. Call, WhatsApp, or use the in-app chat anytime.</p>
      </div>
    </div>
  </div>
</section>
 
<section style="padding:80px 0;">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">Simple Process</span>
      <h2 class="section-heading">HOW TO GET STARTED</h2>
    </div>
    <div class="join-steps">
      <div class="join-step"><div class="join-num">01</div><h5>Apply Online</h5><p>Fill out the application form below. Takes less than 5 minutes.</p></div>
      <div class="join-step"><div class="join-num">02</div><h5>Document Verification</h5><p>Our team verifies your CNIC, driving license, and vehicle registration within 24 hours.</p></div>
      <div class="join-step"><div class="join-num">03</div><h5>Brief Training</h5><p>Attend a short orientation session at your nearest branch. Learn the app and delivery process.</p></div>
      <div class="join-step"><div class="join-num">04</div><h5>Start Earning</h5><p>Activate your rider account, start accepting orders, and earn from your very first delivery.</p></div>
    </div>
  </div>
</section>
 
<section style="padding:80px 0;background:var(--ink2);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">Requirements</span>
      <h2 class="section-heading">WHAT YOU NEED</h2>
    </div>
    <div class="req-grid">
      <div class="req-item">
        <div class="req-icon"><i class="bi bi-person-badge"></i></div>
        <div><h6>Valid CNIC</h6><p>Pakistani national identity card, must be 18 years or older to apply.</p></div>
      </div>
      <div class="req-item">
        <div class="req-icon"><i class="bi bi-bicycle"></i></div>
        <div><h6>Own Vehicle</h6><p>Motorcycle or car in good working condition. Bicycle accepted in select city zones.</p></div>
      </div>
      <div class="req-item">
        <div class="req-icon"><i class="bi bi-card-list"></i></div>
        <div><h6>Driving License</h6><p>Valid motorcycle or car driving license. New license holders are accepted.</p></div>
      </div>
      <div class="req-item">
        <div class="req-icon"><i class="bi bi-phone-fill"></i></div>
        <div><h6>Android Smartphone</h6><p>Android 8.0 or higher with an active internet connection to run the Rider App.</p></div>
      </div>
      <div class="req-item">
        <div class="req-icon"><i class="bi bi-bank"></i></div>
        <div><h6>Bank Account</h6><p>Active bank account for weekly earnings deposit. JazzCash or EasyPaisa also accepted.</p></div>
      </div>
      <div class="req-item">
        <div class="req-icon"><i class="bi bi-geo-alt"></i></div>
        <div><h6>City Coverage</h6><p>Must reside in or near one of our 120+ operational cities across Pakistan.</p></div>
      </div>
    </div>
  </div>
</section>
 
<section id="apply" style="padding:80px 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="apply-form-wrap">
          <div class="text-center mb-4">
            <span class="label-chip">Apply Now</span>
            <h2 class="section-heading">JOIN OUR RIDER FLEET</h2>
            <p style="color:var(--muted);font-size:0.95rem;">Fill in the form below and our team will contact you within 24 hours.</p>
          </div>
          <form id="riderForm">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">Full Name</label>
                  <input type="text" name="name" class="form-ctrl" placeholder="Muhammad Ali" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">Phone Number</label>
                  <input type="tel" name="phone" class="form-ctrl" placeholder="+92 300 0000000" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">Email Address</label>
                  <input type="email" name="email" class="form-ctrl" placeholder="ali@example.com">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">CNIC Number</label>
                  <input type="text" name="cnic" class="form-ctrl" placeholder="3XXXX-XXXXXXX-X" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">City</label>
                  <select name="city" class="form-ctrl" required>
                    <option value="">Select your city</option>
                    @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Faisalabad','Multan','Peshawar','Quetta','Hyderabad','Sialkot','Gujranwala','Abbottabad'] as $city)
                    <option>{{ $city }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">Vehicle Type</label>
                  <select name="vehicle_type" class="form-ctrl" required>
                    <option value="">Select vehicle</option>
                    <option>Motorcycle</option>
                    <option>Car</option>
                    <option>Bicycle</option>
                    <option>Van</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">Vehicle Registration Number</label>
                  <input type="text" name="vehicle_reg" class="form-ctrl" placeholder="ABC-123" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label-dd">Experience</label>
                  <select name="experience" class="form-ctrl">
                    <option value="">Select experience</option>
                    <option>No experience (new to delivery)</option>
                    <option>Less than 1 year</option>
                    <option>1–3 years</option>
                    <option>3+ years</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label class="form-label-dd">Preferred Working Hours</label>
                  <select name="hours" class="form-ctrl">
                    <option value="">Select preference</option>
                    <option>Morning (6AM–2PM)</option>
                    <option>Afternoon (12PM–8PM)</option>
                    <option>Evening (4PM–12AM)</option>
                    <option>Flexible / Any time</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-apply" id="applyBtn">
                  <span id="applyText">Submit Application</span>
                  <i class="bi bi-arrow-right" id="applyIcon"></i>
                  <span id="applySpinner" style="display:none;" class="spinner-border spinner-border-sm"></span>
                </button>
                <div id="applyAlert" style="display:none;"></div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
 
<div class="page-footer">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <p style="font-size:0.8rem;color:rgba(255,255,255,0.2);margin:0;">© 2026 DeliveryDesk. All Rights Reserved.</p>
    <a href="/" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Home</a>
  </div>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('riderForm')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('applyBtn');
  const txt = document.getElementById('applyText');
  const ico = document.getElementById('applyIcon');
  const spin = document.getElementById('applySpinner');
  const alert = document.getElementById('applyAlert');
 
  btn.disabled = true;
  txt.textContent = 'Submitting...';
  ico.style.display = 'none';
  spin.style.display = 'inline-block';
 
  const formData = new FormData(this);
 
  try {
    const res = await fetch('{{ route("rider.store") }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: formData
    });
    const data = await res.json();
 
    if (data.success) {
      alert.innerHTML = `
        <div class="alert-success-dd">
          <i class="bi bi-check-circle-fill" style="font-size:1.3rem;margin-top:2px;flex-shrink:0;"></i>
          <div>
            <strong style="display:block;margin-bottom:4px;">Application Submitted Successfully!</strong>
            Thank you, <strong>${formData.get('name')}</strong>. Our recruitment team will contact you on <strong>${formData.get('phone')}</strong> within 24 business hours to schedule your verification and orientation.
          </div>
        </div>`;
      alert.style.display = 'block';
      this.reset();
      alert.scrollIntoView({ behavior:'smooth', block:'center' });
    } else {
      alert.innerHTML = `<div style="background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.2);color:#fca5a5;border-radius:12px;padding:16px 20px;font-size:0.875rem;margin-top:16px;">Something went wrong. Please try again.</div>`;
      alert.style.display = 'block';
    }
  } catch {
    alert.innerHTML = `<div style="background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.2);color:#fca5a5;border-radius:12px;padding:16px 20px;font-size:0.875rem;margin-top:16px;">Unable to submit. Please check your connection and try again.</div>`;
    alert.style.display = 'block';
  }
 
  btn.disabled = false;
  txt.textContent = 'Submit Application';
  ico.style.display = '';
  spin.style.display = 'none';
});
</script>
</body>
</html>
 