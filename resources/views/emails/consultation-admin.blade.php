<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Consultation Request</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:#f3f4f6; font-family:Arial,sans-serif; color:#1a1a1a; }
  .wrap { max-width:600px; margin:32px auto; background:#fff; }
  .header { background:linear-gradient(to right,#a22a72,#e31f21); padding:28px 36px; }
  .header-label { font-size:11px; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.7); margin-bottom:6px; }
  .header-title { font-family:Georgia,serif; font-size:22px; color:#fff; font-weight:700; }
  .body { padding:36px; }
  .alert-badge {
    display:inline-block; background:rgba(162,42,114,.1);
    border:1px solid rgba(162,42,114,.25); color:#a22a72;
    font-size:11px; font-weight:700; letter-spacing:.15em; text-transform:uppercase;
    padding:6px 16px; margin-bottom:24px;
  }
  .field-group { margin-bottom:8px; }
  .field-label { font-size:11px; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:#7a6e69; margin-bottom:4px; }
  .field-val { font-size:15px; font-weight:600; color:#1a1a1a; padding:10px 14px; background:#F5F0E8; border-left:2px solid #a22a72; }
  .grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px; }
  .message-block { margin-top:16px; }
  .message-val { font-size:14px; line-height:1.7; color:#4b4b4b; padding:14px 16px; background:#f9fafb; border-left:2px solid #e5e7eb; }
  .action-bar { margin-top:28px; padding-top:20px; border-top:1px solid #f0e8ec; display:flex; gap:12px; }
  .action-btn {
    display:inline-block; font-size:12px; font-weight:700;
    letter-spacing:.12em; text-transform:uppercase;
    padding:12px 24px; text-decoration:none;
  }
  .action-btn.primary { background:linear-gradient(to right,#a22a72,#e31f21); color:#fff; }
  .action-btn.secondary { background:#f3f4f6; color:#1a1a1a; border:1px solid #e5e7eb; }
  .footer { background:#f9fafb; border-top:1px solid #f0e8ec; padding:20px 36px; font-size:12px; color:#9ca3af; }
</style>
</head>
<body>
<div class="wrap">

  <div class="header">
    <div class="header-label">El Royalithos Admin</div>
    <div class="header-title">New Consultation Request</div>
  </div>

  <div class="body">
    <div class="alert-badge">Action Required — New Booking</div>

    <div class="grid">
      <div class="field-group">
        <div class="field-label">Full Name</div>
        <div class="field-val">{{ $consultation->full_name }}</div>
      </div>
      <div class="field-group">
        <div class="field-label">Phone</div>
        <div class="field-val">{{ $consultation->phone }}</div>
      </div>
    </div>

    <div class="field-group" style="margin-bottom:8px;">
      <div class="field-label">Email</div>
      <div class="field-val">{{ $consultation->email }}</div>
    </div>

    <div class="grid">
      <div class="field-group">
        <div class="field-label">Consultation Date</div>
        <div class="field-val">{{ $consultation->formatted_date }}</div>
      </div>
      <div class="field-group">
        <div class="field-label">Consultation Time</div>
        <div class="field-val">{{ $consultation->formatted_time }}</div>
      </div>
    </div>

    <div class="grid">
      <div class="field-group">
        <div class="field-label">Area of Interest</div>
        <div class="field-val">{{ $consultation->interest_label }}</div>
      </div>
      <div class="field-group">
        <div class="field-label">How They Found Us</div>
        <div class="field-val">{{ $consultation->referral_source ?: 'Not specified' }}</div>
      </div>
    </div>

    @if($consultation->message)
    <div class="message-block">
      <div class="field-label" style="margin-bottom:6px;">Message</div>
      <div class="message-val">{{ $consultation->message }}</div>
    </div>
    @endif

    <div class="action-bar">
      <a href="{{ url('/admin/consultations/' . $consultation->id) }}" class="action-btn primary">
        View in Filament
      </a>
      <a href="mailto:{{ $consultation->email }}" class="action-btn secondary">
        Reply to {{ $consultation->full_name }}
      </a>
    </div>
  </div>

  <div class="footer">
    Submitted on {{ $consultation->created_at->format('l, d F Y \a\t g:i A') }} &nbsp;·&nbsp; El Royalithos Admin Notification
  </div>

</div>
</body>
</html>