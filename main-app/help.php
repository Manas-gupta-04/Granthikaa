<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Help & Support — Online Bookstore</title>
  <style>
    :root { --bg:#f7f7fb; --card:#ffffff; --text:#222; --muted:#666; --accent:#2d6cdf; --border:#e6e6ef; }
    * { box-sizing: border-box; }
    body { margin:0; font-family: system-ui, Arial, sans-serif; background: var(--bg); color: var(--text); }
    .wrap { max-width: 900px; margin: 40px auto; padding: 0 16px; }
    h1 { font-size: 28px; margin: 0 0 6px; }
    .sub { color: var(--muted); margin: 0 0 20px; }
    .grid { display: grid; gap: 16px; grid-template-columns: 1fr; }
    @media (min-width: 840px) { .grid { grid-template-columns: 2fr 1fr; } }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 18px; }
    .card h2 { font-size: 18px; margin: 0 0 10px; }
    .card p, .card li, .card label, .card small { color: var(--muted); }
    .row { display: grid; gap: 12px; grid-template-columns: 1fr; }
    @media (min-width: 520px) { .row-2 { grid-template-columns: 1fr 1fr; } }
    input, textarea, select, button {
      width: 100%; padding: 10px 12px; border: 1px solid var(--border);
      border-radius: 10px; background: #fff; font: inherit;
    }
    textarea { min-height: 120px; resize: vertical; }
    button { background: var(--accent); color: #fff; border: none; cursor: pointer; }
    button:hover { opacity: .95; }
    details { border: 1px solid var(--border); border-radius: 10px; padding: 10px 12px; background: #fff; }
    details + details { margin-top: 10px; }
    summary { cursor: pointer; font-weight: 600; }
    .muted { color: var(--muted); }
    .list-plain { margin: 8px 0 0 18px; }
    .success { display:none; background:#e8f3ff; color:#114a9c; border:1px solid #cfe2ff; padding:10px 12px; border-radius:10px; }
    .contact-lines a { color: var(--accent); text-decoration: none; }
    .badge { display:inline-block; padding:4px 8px; border-radius:999px; background:#eef4ff; color:#2d4ea3; font-size:12px; margin-left:8px; }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Help & Support</h1>
    <p class="sub">We’re here to help with orders, payments, downloads, returns, and more.</p>

    <div class="grid">
      <!-- Left: form + FAQs -->
      <div class="col">
        <div class="card">
          <h2>Contact Support <span class="badge">Avg. reply: 24h</span></h2>
          <p class="muted">Fill this form and our team will get back to you by email.</p>

          <div id="success" class="success" role="status" aria-live="polite">
            ✅ Your message has been sent. We’ll reply to your email shortly.
          </div>

          <form id="supportForm" action="#" method="post" novalidate>
            <div class="row row-2">
              <div>
                <label for="name">Full Name *</label>
                <input id="name" name="name" type="text" required placeholder="e.g., Nisha Gautam" />
              </div>
              <div>
                <label for="email">Email *</label>
                <input id="email" name="email" type="email" required placeholder="you@example.com" />
              </div>
            </div>

            <div class="row row-2">
              <div>
                <label for="order">Order ID (optional)</label>
                <input id="order" name="order" type="text" placeholder="e.g., ORD-12897" />
              </div>
              <div>
                <label for="topic">Topic *</label>
                <select id="topic" name="topic" required>
                  <option value="" selected disabled>Select a topic</option>
                  <option>Order Status</option>
                  <option>Payment Issue</option>
                  <option>Return/Refund</option>
                  <option>E-book Download</option>
                  <option>Account/Login</option>
                  <option>Other</option>
                </select>
              </div>
            </div>

            <div class="row">
              <div>
                <label for="message">Describe your issue *</label>
                <textarea id="message" name="message" required placeholder="Please share details so we can help faster."></textarea>
              </div>
            </div>

            <div class="row row-2">
              <div>
                <label for="files">Attach screenshot (optional)</label>
                <input id="files" name="files" type="file" accept="image/*,.pdf" />
              </div>
              <div>
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                  <option>Normal</option>
                  <option>High</option>
                </select>
              </div>
            </div>


      </div>

      <!-- Right: contact info + hours -->
      
  <script>
    // Simple inline handler: show a fake success without leaving the page
    const form = document.getElementById('supportForm');
    const success = document.getElementById('success');

    form.addEventListener('submit', function (e) {
      e.preventDefault(); // remove this when hooking to your backend
      if (!form.checkValidity()) { form.reportValidity(); return; }
      success.style.display = 'block';
      form.reset();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  </script>
</body>
</html>
