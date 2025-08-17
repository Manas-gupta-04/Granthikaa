<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BookNook — Reviews</title>
  <style>
    :root {
      --bg: #f7f7fb;
      --card: #ffffff;
      --ink: #1f2937;
      --muted: #6b7280;
      --brand: #2563eb;
      --brand-2: #10b981;
      --star: #fbbf24;
      --danger: #ef4444;
      --ring: rgba(37, 99, 235, 0.25);
      --shadow: 0 10px 25px rgba(0,0,0,0.06);
    }
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; background: var(--bg); color: var(--ink); font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, "Helvetica Neue", Arial, "Apple Color Emoji", "Segoe UI Emoji"; }
    a { color: var(--brand); text-decoration: none; }

    .container { max-width: 1100px; margin: 0 auto; padding: 24px; }

    header {
      display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px;
    }
    .brand { font-weight: 800; font-size: 24px; letter-spacing: .4px; }
    .crumbs { color: var(--muted); font-size: 14px; }

    .summary {
      background: linear-gradient(135deg, #ffffff, #f2f7ff);
      border: 1px solid #e5e7eb; border-radius: 18px; box-shadow: var(--shadow);
      padding: 22px; display: grid; grid-template-columns: 1fr 2fr; gap: 22px; align-items: center; margin-bottom: 20px;
    }
    @media (max-width: 800px){ .summary { grid-template-columns: 1fr; } }

    .avg { display: flex; align-items: center; gap: 16px; }
    .avg-score { font-size: 44px; font-weight: 800; }
    .stars { display: inline-flex; gap: 2px; }
    .star { width: 22px; height: 22px; display: inline-block; }
    .star svg { width: 100%; height: 100%; fill: #e5e7eb; }
    .star.filled svg { fill: var(--star); }
    .count { color: var(--muted); font-size: 14px; }

    .controls { display: flex; flex-wrap: wrap; gap: 12px; justify-content: flex-end; }
    .control { background: var(--card); border: 1px solid #e5e7eb; border-radius: 12px; padding: 10px 12px; box-shadow: var(--shadow); }
    select, input[type="search"] { border: none; background: transparent; outline: none; font-size: 14px; color: var(--ink); }

    .grid { display: grid; grid-template-columns: 1.55fr .95fr; gap: 22px; }
    @media (max-width: 1000px){ .grid { grid-template-columns: 1fr; } }

    .card { background: var(--card); border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: var(--shadow); }

    /* Reviews list */
    .reviews { padding: 8px 8px 8px 8px; }
    .review { border-bottom: 1px solid #eef2f7; padding: 16px; display: grid; grid-template-columns: auto 1fr; gap: 16px; }
    .review:last-child { border-bottom: none; }
    .avatar { width: 44px; height: 44px; border-radius: 50%; background: #e5e7eb; display: grid; place-items: center; font-weight: 700; color: #374151; }
    .rev-head { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .rev-name { font-weight: 700; }
    .rev-date { color: var(--muted); font-size: 12px; }
    .rev-title { margin: 6px 0 4px; font-weight: 700; }
    .rev-body { color: #374151; line-height: 1.5; }
    .rev-tags { display: flex; gap: 8px; margin-top: 8px; }
    .tag { font-size: 12px; padding: 4px 8px; border-radius: 999px; background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
    .verified { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }

    /* Form */
    .form { padding: 16px; }
    .form h3 { margin: 0 0 12px; }
    .field { margin-bottom: 12px; }
    .label { display: block; font-size: 14px; margin-bottom: 6px; color: #374151; }
    .input, .textarea, .select { width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; font-size: 14px; outline: none; }
    .input:focus, .textarea:focus, .select:focus { border-color: var(--brand); box-shadow: 0 0 0 4px var(--ring); }
    .textarea { min-height: 120px; resize: vertical; }

    .rating-input { display: inline-flex; direction: rtl; }
    .rating-input input { position: absolute; opacity: 0; }
    .rating-input label { font-size: 26px; cursor: pointer; padding: 0 2px; color: #e5e7eb; transition: .15s transform; }
    .rating-input label:hover, .rating-input label:hover ~ label { color: var(--star); transform: translateY(-1px); }
    .rating-input input:checked ~ label { color: var(--star); }

    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    @media (max-width: 600px){ .row { grid-template-columns: 1fr; } }

    .btn { display: inline-flex; align-items: center; gap: 8px; border: none; padding: 12px 16px; border-radius: 12px; cursor: pointer; font-weight: 700; }
    .btn-primary { background: var(--brand); color: #fff; }
    .btn-primary:focus { outline: 4px solid var(--ring); }
    .btn-muted { background: #eef2ff; color: #3730a3; }
    .helper { font-size: 12px; color: var(--muted); }
    .error { color: var(--danger); font-size: 12px; margin-top: 4px; }

    .empty { padding: 26px; text-align: center; color: var(--muted); }
    footer { text-align: center; color: var(--muted); font-size: 13px; padding: 22px; }
    body{
 background: linear-gradient(90deg, #fbfbfbff, #e8e4d4ff);
 
}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">BookNook</div>
      <div class="crumbs">Home / Books / <strong>Reviews</strong></div>
    </header>

    <!-- Summary -->
    <section class="summary card" aria-label="Ratings summary">
      <div class="avg">
        <div>
          <div class="avg-score" id="avgScore">0.0</div>
          <div class="stars" aria-hidden="true" id="avgStars"></div>
          <div class="count"><span id="reviewCount">0</span> reviews</div>
        </div>
      </div>
      <div class="controls" role="region" aria-label="Filters and sorters">
        <div class="control">
          <label for="search" class="sr-only">Search reviews</label>
          <input id="search" type="search" placeholder="Search reviews…" />
        </div>
        <div class="control">
          <label for="filter" class="sr-only">Filter by rating</label>
          <select id="filter">
            <option value="all">All ratings</option>
            <option value="5">5 stars</option>
            <option value="4">4 stars & up</option>
            <option value="3">3 stars & up</option>
            <option value="2">2 stars & up</option>
            <option value="1">1 star & up</option>
          </select>
        </div>
        <div class="control">
          <label for="sort" class="sr-only">Sort reviews</label>
          <select id="sort">
            <option value="newest">Newest first</option>
            <option value="highest">Highest rating</option>
            <option value="lowest">Lowest rating</option>
          </select>
        </div>
      </div>
    </section>

    <section class="grid">
      <!-- Reviews List -->
      <div class="card">
        <div class="reviews" id="reviewsList">
          <div class="empty" id="emptyState">No reviews yet. Be the first to share your thoughts!</div>
        </div>
      </div>

      <!-- Review Form -->
      <aside class="card form" aria-label="Write a review">
        <h3>Write a review</h3>
        <form id="reviewForm" novalidate>
          <div class="field">
            <span class="label">Your rating</span>
            <div class="rating-input" aria-label="Rating out of 5">
              <input type="radio" id="star5" name="rating" value="5" />
              <label for="star5" title="5 stars">★</label>
              <input type="radio" id="star4" name="rating" value="4" />
              <label for="star4" title="4 stars">★</label>
              <input type="radio" id="star3" name="rating" value="3" />
              <label for="star3" title="3 stars">★</label>
              <input type="radio" id="star2" name="rating" value="2" />
              <label for="star2" title="2 stars">★</label>
              <input type="radio" id="star1" name="rating" value="1" />
              <label for="star1" title="1 star">★</label>
            </div>
            <div class="error" id="ratingErr" hidden>Please choose a rating.</div>
          </div>

          <div class="row">
            <div class="field">
              <label class="label" for="name">Name</label>
              <input class="input" id="name" name="name" placeholder="Your name" />
              <div class="error" id="nameErr" hidden>Please enter your name.</div>
            </div>
            <div class="field">
              <label class="label" for="title">Title</label>
              <input class="input" id="title" name="title" placeholder="e.g., Great for exam prep" />
            </div>
          </div>

          <div class="field">
            <label class="label" for="text">Your review</label>
            <textarea class="textarea" id="text" name="text" placeholder="Share details about the book, quality, delivery, etc."></textarea>
            <div class="error" id="textErr" hidden>Please write a few words about your experience.</div>
          </div>

          <div class="row">
            <div class="field">
              <label class="label" for="image">Image URL (optional)</label>
              <input class="input" id="image" name="image" placeholder="https://…" />
              <div class="helper">Add a product photo or screenshot of notes, if any.</div>
            </div>
            <div class="field">
              <label class="label" for="purchase">Purchase status</label>
              <select class="select" id="purchase" name="purchase">
                <option value="verified">Verified purchase</option>
                <option value="unverified">Not verified</option>
              </select>
            </div>
          </div>

          <div class="field">
            <label style="display:flex; align-items:center; gap:8px;">
              <input type="checkbox" id="recommend" />
              <span>I recommend this book</span>
            </label>
          </div>

          <div style="display:flex; gap:10px; align-items:center;">
            <button class="btn btn-primary" type="submit">Submit review</button>
            <button class="btn btn-muted" type="button" id="resetBtn">Reset</button>
          </div>
        </form>
        <p class="helper" style="margin-top:12px;">Your review is stored in your browser only (localStorage) for demo purposes.</p>
      </aside>
    </section>

    <footer>
      © <span id="year"></span> BookNook Reviews. All rights reserved.
    </footer>
  </div>

  <script>
    // --- Utilities ---
    const $ = (sel, root=document) => root.querySelector(sel);
    const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));

    const STAR_SVG = `<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.2 3.7a1 1 0 00.95.69h3.888c.968 0 1.371 1.24.588 1.81l-3.146 2.287a1 1 0 00-.364 1.118l1.2 3.7c.3.921-.755 1.688-1.54 1.118l-3.146-2.287a1 1 0 00-1.176 0l-3.146 2.287c-.784.57-1.838-.197-1.539-1.118l1.2-3.7a1 1 0 00-.364-1.118L2.423 9.127c-.783-.57-.38-1.81.588-1.81H6.9a1 1 0 00.95-.69l1.2-3.7z"/></svg>`;

    function starRow(rating){
      const wrap = document.createElement('div');
      wrap.className = 'stars';
      for(let i=1;i<=5;i++){
        const s = document.createElement('span');
        s.className = 'star' + (i <= rating ? ' filled' : '');
        s.innerHTML = STAR_SVG;
        wrap.appendChild(s);
      }
      return wrap;
    }

    function fmtDate(d){
      return new Intl.DateTimeFormat(undefined, { year: 'numeric', month: 'short', day: 'numeric' }).format(new Date(d));
    }

    // --- Data layer (localStorage) ---
    const KEY = 'booknook-reviews-v1';
    function loadReviews(){
      const raw = localStorage.getItem(KEY);
      if(raw){
        try { return JSON.parse(raw); } catch(e){ return []; }
      }
      // Seed with a few demo reviews
      return [
        { id: crypto.randomUUID(), name: 'Aarav', title: 'Perfect for UPSC GS', text: 'Concise theory + previous year mapping. Loved the practice sets!', rating: 5, date: Date.now()-1000*60*60*24*5, verified: true, recommend: true },
        { id: crypto.randomUUID(), name: 'Meera', title: 'Helpful but needs edits', text: 'Great coverage, a few typos in Polity section.', rating: 4, date: Date.now()-1000*60*60*24*20, verified: true, recommend: true },
        { id: crypto.randomUUID(), name: 'Rohit', title: 'Average', text: 'Delivery was late. Content okay for CGPSC prelims.', rating: 3, date: Date.now()-1000*60*60*24*50, verified: false, recommend: false },
      ];
    }
    let REVIEWS = loadReviews();

    function saveReviews(){ localStorage.setItem(KEY, JSON.stringify(REVIEWS)); }

    // --- Rendering ---
    const listEl = $('#reviewsList');
    const emptyEl = $('#emptyState');

    function renderSummary(){
      const count = REVIEWS.length;
      $('#reviewCount').textContent = count;
      const avg = count ? (REVIEWS.reduce((a,r)=>a+r.rating,0)/count) : 0;
      $('#avgScore').textContent = avg.toFixed(1);
      const host = $('#avgStars'); host.innerHTML = '';
      host.appendChild(starRow(Math.round(avg)));

      // JSON-LD for SEO (AggregateRating)
      const ld = document.createElement('script');
      ld.type = 'application/ld+json';
      ld.textContent = JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'Product',
        name: 'Generic Book',
        aggregateRating: {
          '@type': 'AggregateRating',
          ratingValue: Number(avg.toFixed(1)),
          reviewCount: count
        }
      });
      // Replace if exists
      const old = document.querySelector('script[type="application/ld+json"]');
      if(old) old.remove();
      document.head.appendChild(ld);
    }

    function filteredAndSorted(){
      const q = $('#search').value.trim().toLowerCase();
      const f = $('#filter').value; // all | 5 | 4 | ...
      const s = $('#sort').value; // newest | highest | lowest
      let arr = REVIEWS.filter(r => {
        const text = (r.text + ' ' + (r.title||'') + ' ' + r.name).toLowerCase();
        if(q && !text.includes(q)) return false;
        if(f !== 'all' && r.rating < Number(f)) return false;
        return true;
      });
      arr.sort((a,b)=>{
        if(s==='newest') return b.date - a.date;
        if(s==='highest') return b.rating - a.rating || b.date - a.date;
        if(s==='lowest') return a.rating - b.rating || b.date - a.date;
        return 0;
      });
      return arr;
    }

    function renderList(){
      const data = filteredAndSorted();
      listEl.innerHTML = '';
      if(!data.length){ emptyEl.style.display = 'block'; return; }
      emptyEl.style.display = 'none';
      for(const r of data){
        const row = document.createElement('div');
        row.className = 'review';
        row.innerHTML = `
          <div class="avatar" aria-hidden="true">${(r.name||'?').slice(0,1).toUpperCase()}</div>
          <div>
            <div class="rev-head">
              <span class="rev-name">${r.name || 'Anonymous'}</span>
              <span class="rev-date">• ${fmtDate(r.date)}</span>
            </div>
            <div class="stars" aria-label="${r.rating} out of 5">${starRow(r.rating).innerHTML}</div>
            ${r.title ? `<div class="rev-title">${escapeHtml(r.title)}</div>` : ''}
            <div class="rev-body">${escapeHtml(r.text)}</div>
            ${r.image ? `<div style="margin-top:8px;"><img src="${escapeAttr(r.image)}" alt="User submitted image" style="max-width:100%; border-radius:12px; border:1px solid #e5e7eb;" onerror="this.style.display='none'"/></div>` : ''}
            <div class="rev-tags">
              ${r.verified ? '<span class="tag verified">Verified purchase</span>' : ''}
              ${r.recommend ? '<span class="tag">Recommended</span>' : ''}
            </div>
          </div>`;
        listEl.appendChild(row);
      }
    }

    function escapeHtml(str){
      return String(str).replace(/[&<>"]+/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[s]));
    }
    function escapeAttr(str){ return String(str).replace(/["'<>]/g,''); }

    // --- Form handling ---
    $('#reviewForm').addEventListener('submit', (e)=>{
      e.preventDefault();
      // gather
      const rating = Number(($$('[name="rating"]:checked')[0]||{}).value || 0);
      const name = $('#name').value.trim();
      const title = $('#title').value.trim();
      const text = $('#text').value.trim();
      const image = $('#image').value.trim();
      const verified = $('#purchase').value === 'verified';
      const recommend = $('#recommend').checked;

      // validate
      let ok = true;
      $('#ratingErr').hidden = !!rating; ok = ok && !!rating;
      $('#nameErr').hidden = !!name; ok = ok && !!name;
      $('#textErr').hidden = text.length >= 8; ok = ok && text.length >= 8;
      if(!ok) return;

      // save
      REVIEWS.unshift({ id: crypto.randomUUID(), name, title, text, rating, date: Date.now(), verified, recommend, image });
      saveReviews();
      renderSummary();
      renderList();
      e.target.reset();
      // Re-focus for accessibility
      $('#name').focus();
    });

    $('#resetBtn').addEventListener('click', ()=>{
      $('#reviewForm').reset();
      $$('#reviewForm .error').forEach(el=> el.hidden = true);
    });

    // Controls
    ['search','filter','sort'].forEach(id=>{
      $('#'+id).addEventListener('input', ()=> renderList());
      $('#'+id).addEventListener('change', ()=> renderList());
    });

    // Init
    (function init(){
      document.title = 'Online Bookstore — Reviews';
      $('#year').textContent = new Date().getFullYear();
      renderSummary();
      renderList();
    })();
  </script>
</body>
</html>