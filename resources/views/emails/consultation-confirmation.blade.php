<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Consultation Confirmed — El Royalithos</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:#F5F0E8; font-family:'Georgia', serif; color:#1a1a1a; }
  .wrap { max-width:600px; margin:40px auto; background:#fff; }
  .header {
    background:linear-gradient(to right,#a22a72,#e31f21);
    padding:48px 40px 40px; text-align:center;
  }
  .header-logo { font-family:Georgia,serif; font-size:28px; font-weight:700; color:#fff; letter-spacing:.05em; }
  .header-logo span { font-weight:300; }
  .header-tagline { font-family:Arial,sans-serif; font-size:12px; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.75); margin-top:6px; }
  .body { padding:48px 40px; }
  .greeting { font-size:24px; font-weight:700; color:#a22a72; margin-bottom:16px; }
  .intro { font-family:Arial,sans-serif; font-size:15px; line-height:1.75; color:#4b4b4b; margin-bottom:32px; }
  .booking-card {
    background:#F5F0E8; border-left:3px solid #a22a72;
    padding:28px 28px; margin-bottom:32px;
  }
  .booking-card-title {
    font-family:Arial,sans-serif; font-size:11px; font-weight:700;
    letter-spacing:.2em; text-transform:uppercase; color:#a22a72; margin-bottom:20px;
  }
  .booking-row {
    display:flex; justify-content:space-between; align-items:flex-start;
    padding:10px 0; border-bottom:1px solid rgba(162,42,114,.1);
    font-family:Arial,sans-serif; font-size:14px;
  }
  .booking-row:last-child { border-bottom:none; }
  .booking-label { color:#7a6e69; width:130px; flex-shrink:0; }
  .booking-val { font-weight:600; color:#1a1a1a; text-align:right; }
  .what-to-expect { margin-bottom:32px; }
  .what-title { font-size:18px; font-weight:700; color:#1a1a1a; margin-bottom:14px; }
  .expect-item { display:flex; align-items:flex-start; gap:12px; margin-bottom:12px; font-family:Arial,sans-serif; font-size:14px; line-height:1.65; color:#4b4b4b; }
  .expect-dot { width:22px; height:22px; border-radius:50%; background:linear-gradient(to right,#a22a72,#e31f21); color:#fff; font-size:11px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px; }
  .cta-block { text-align:center; margin:36px 0; }
  .cta-btn {
    display:inline-block; background:linear-gradient(to right,#a22a72,#e31f21);
    color:#fff; font-family:Arial,sans-serif; font-size:13px; font-weight:700;
    letter-spacing:.15em; text-transform:uppercase;
    padding:16px 40px; text-decoration:none;
  }
  .closing { font-family:Arial,sans-serif; font-size:14px; line-height:1.75; color:#4b4b4b; margin-bottom:28px; }
  .signature { font-size:18px; font-weight:700; color:#a22a72; }
  .signature-sub { font-family:Arial,sans-serif; font-size:12px; color:#7a6e69; margin-top:2px; }
  .footer {
    background:#1a1a1a; padding:28px 40px; text-align:center;
    font-family:Arial,sans-serif; font-size:12px; color:#7a6e69; line-height:1.7;
  }
  .footer a { color:#a22a72; text-decoration:none; }
  .divider { width:40px; height:2px; background:linear-gradient(to right,#a22a72,#e31f21); margin:0 auto 24px; }
</style>
</head>
<body>
<div class="wrap">

  {{-- Header --}}
  <div class="header">
    <div class="header-logo">El <span>Royalithos</span></div>
    <div class="header-tagline">Catering Institute · Lagos</div>
  </div>

  {{-- Body --}}
  <div class="body">
    <div class="divider"></div>

    <p class="greeting">You're all set, {{ $consultation->full_name }}!</p>

    <p class="intro">
      Thank you for booking a free consultation with El Royalithos. We're excited to speak with you about your culinary journey.
      One of our expert advisors will be in touch to confirm the session details before your appointment.
    </p>

    {{-- Booking Summary Card --}}
    <div class="booking-card">
      <div class="booking-card-title">Your Booking Summary</div>
      <div class="booking-row">
        <span class="booking-label">Name</span>
        <span class="booking-val">{{ $consultation->full_name }}</span>
      </div>
      <div class="booking-row">
        <span class="booking-label">Date</span>
        <span class="booking-val">{{ $consultation->formatted_date }}</span>
      </div>
      <div class="booking-row">
        <span class="booking-label">Time</span>
        <span class="booking-val">{{ $consultation->formatted_time }}</span>
      </div>
      <div class="booking-row">
        <span class="booking-label">Interest</span>
        <span class="booking-val">{{ $consultation->interest_label }}</span>
      </div>
      <div class="booking-row">
        <span class="booking-label">Status</span>
        <span class="booking-val" style="color:#a22a72;">Pending Confirmation</span>
      </div>
    </div>

    {{-- What to Expect --}}
    <div class="what-to-expect">
      <p class="what-title">What to Expect</p>
      <div class="expect-item">
        <span class="expect-dot">1</span>
        <span>We'll call or message you before your appointment to confirm the session.</span>
      </div>
      <div class="expect-item">
        <span class="expect-dot">2</span>
        <span>Our advisor will walk you through the best course options for your goals and experience level.</span>
      </div>
      <div class="expect-item">
        <span class="expect-dot">3</span>
        <span>You'll get a clear breakdown of fees, schedules, and payment plans — no pressure, just honest guidance.</span>
      </div>
      <div class="expect-item">
        <span class="expect-dot">4</span>
        <span>If you're ready to enrol, we'll guide you through the next steps right away.</span>
      </div>
    </div>

    <div class="cta-block">
      <a href="{{ url('/academy') }}" class="cta-btn">Browse Our Courses</a>
    </div>

    <p class="closing">
      If you need to reschedule or have any questions before your consultation, don't hesitate to reach us at
      <strong style="color:#a22a72;">royalithos@gmail.com</strong> or call us on
      <strong style="color:#a22a72;">0802 334 3712</strong>.
    </p>

    <p class="signature">El Royalithos Team</p>
    <p class="signature-sub">Premier Culinary School · Lagos, Nigeria</p>
  </div>

  {{-- Footer --}}
  <div class="footer">
    <p>64, Ire-Akari Estate Road, Oludegun Bus Stop, Isolo, Lagos</p>
    <p style="margin-top:6px;">
      <a href="{{ url('/') }}">elroyalithos.com</a> &nbsp;·&nbsp;
      0802 334 3712 &nbsp;·&nbsp; royalithos@gmail.com
    </p>
    <p style="margin-top:12px; font-size:11px; color:#4b4b4b;">
      You received this email because you booked a consultation on our website.
    </p>
  </div>

</div>
</body>
</html>