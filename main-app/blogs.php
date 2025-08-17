<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BookNook — Blog</title>
  <meta name="description" content="Read book reviews, author interviews, study tips, and publishing news on the BookNook online bookstore blog." />
  <style>
    :root{
      --bg:#f8fafc; --card:#ffffff; --ink:#0f172a; --muted:#64748b; --brand:#2563eb; --brand-2:#0ea5e9; --ring:rgba(37,99,235,.25);
      --shadow:0 10px 25px rgba(2,6,23,.06); --border:#e2e8f0; --chip:#f1f5f9;
    }
    *{box-sizing:border-box}
    html,body{margin:0;padding:0;background:var(--bg);color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",Roboto,Ubuntu,Cantarell,"Helvetica Neue",Arial}
    a{color:var(--brand);text-decoration:none}
    img{max-width:100%;display:block}

    .container{max-width:1200px;margin:0 auto;padding:24px}
    header{display:flex;align-items:center;gap:16px;justify-content:space-between;flex-wrap:wrap;margin-bottom:18px}
    .brand{font-weight:800;font-size:24px}
    nav{display:flex;gap:14px;flex-wrap:wrap}
    nav a{padding:8px 12px;border-radius:10px}
    nav a.active,nav a:hover{background:var(--card);box-shadow:var(--shadow);border:1px solid var(--border)}

    .hero{background:linear-gradient(135deg,#fff,#f0f7ff);border:1px solid var(--border);border-radius:20px;box-shadow:var(--shadow);padding:28px;margin-bottom:20px;display:grid;grid-template-columns:1.4fr 1fr;gap:18px;align-items:center}
    .hero h1{margin:0 0 10px;font-size:34px}
    .hero p{margin:0;color:var(--muted)}
    @media (max-width:900px){.hero{grid-template-columns:1fr}}

    .layout{display:grid;grid-template-columns:1.9fr 1fr;gap:20px}
    @media (max-width:1000px){.layout{grid-template-columns:1fr}}

    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow)}

    /* toolbar */
    .toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding:12px;border-bottom:1px solid var(--border)}
    .control{display:flex;align-items:center;gap:8px;background:var(--card);border:1px solid var(--border);border-radius:12px;padding:8px 12px;box-shadow:var(--shadow)}
    .control input[type="search"], .control select{border:none;outline:none;background:transparent}

    /* grid of posts */
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;padding:16px}
    @media (max-width:1000px){.grid{grid-template-columns:repeat(2,1fr)}}
    @media (max-width:640px){.grid{grid-template-columns:1fr}}
    .post{display:flex;flex-direction:column;overflow:hidden}
    .thumb{aspect-ratio:16/9;background:#e2e8f0;overflow:hidden}
    .content{padding:14px}
    .title{font-weight:800;margin:6px 0 8px}
    .meta{color:var(--muted);font-size:12px;display:flex;gap:10px;align-items:center}
    .chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px}
    .chip{font-size:12px;padding:4px 8px;border-radius:999px;background:var(--chip);border:1px solid var(--border);color:#0f172a}
    .actions{display:flex;justify-content:space-between;align-items:center;margin-top:10px}
    .btn{display:inline-flex;align-items:center;gap:8px;border:none;border-radius:12px;padding:10px 12px;font-weight:700;cursor:pointer}
    .btn-primary{background:var(--brand);color:#fff}
    .btn-ghost{background:#eef2ff}

    /* sidebar */
    .side{display:grid;gap:16px;height:fit-content}
    .side .section{padding:14px}
    .side h3{margin:0 0 10px}
    .list{display:grid;gap:10px}
    .list a{display:grid;grid-template-columns:56px 1fr;gap:10px;align-items:center;color:inherit}
    .list .small{font-size:12px;color:var(--muted)}

    /* single post view */
    .postview{padding:18px;display:none}
    .postview h1{margin:4px 0 6px}
    .postview .pv-meta{color:var(--muted);font-size:13px}
    .postview .pv-body{line-height:1.7;margin-top:14px}
    .postview .pv-tags{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
    .back{display:inline-flex;align-items:center;gap:6px;margin-bottom:8px}

    .pagination{display:flex;gap:8px;justify-content:center;padding:12px;border-top:1px solid var(--border)}
    .page-btn{border:1px solid var(--border);background:var(--card);border-radius:10px;padding:8px 12px;cursor:pointer}
    .page-btn[disabled]{opacity:.5;cursor:not-allowed}

    footer{text-align:center;color:var(--muted);font-size:13px;padding:22px}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="brand"> BookNook</div>
      <nav aria-label="Primary">
        <a href="#" class="active">Blog</a>
        
      </nav>
    </header>

    <section class="hero">
      <div>
        <h1>BookNook Blog</h1>
        <p>Author interviews, study tips, reading lists, and bookstore updates—curated for curious readers and exam aspirants.</p>
        <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap">
          <a class="btn btn-primary" href="#" onclick="document.getElementById('search').focus();return false;">Search posts</a>
          <a class="btn btn-ghost" href="#" onclick="subscribe();return false;">Subscribe</a>
        </div>
      </div>
      <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=1280&auto=format&fit=crop" alt="Open book with coffee on desk" style="border-radius:16px;border:1px solid var(--border)"/>
    </section>

    <section class="layout">
      <!-- Main list -->
      <article class="card" id="listCard" aria-label="Blog posts">
        <div class="toolbar">
          <div class="control"><input id="search" type="search" placeholder="Search posts, authors, tags…" aria-label="Search posts"></div>
          <div class="control">
            <label for="category" class="sr-only">Category</label>
            <select id="category">
              <option value="all">All categories</option>
              <option value="Reviews">Reviews</option>
              <option value="Study Tips">Study Tips</option>
              <option value="Author Talk">Author Talk</option>
              <option value="Booklists">Booklists</option>
              <option value="News">News</option>
            </select>
          </div>
          <div class="control">
            <label for="sort" class="sr-only">Sort</label>
            <select id="sort">
              <option value="newest">Newest</option>
              <option value="popular">Most liked</option>
              <option value="az">Title A–Z</option>
            </select>
          </div>
        </div>
        <div class="grid" id="grid"></div>
        <div class="pagination">
          <button class="page-btn" id="prevBtn">Prev</button>
          <span id="pageInfo" class="page-btn" aria-hidden="true"></span>
          <button class="page-btn" id="nextBtn">Next</button>
        </div>
      </article>

      <!-- Sidebar -->
      <aside class="side">
        <section class="card section" aria-label="Newsletter">
          <h3> Join our newsletter</h3>
          <p class="small">Monthly digest of reading lists, discounts, and study hacks.</p>
          <form id="newsForm" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px" onsubmit="signup(event)">
            <input type="email" id="newsEmail" placeholder="you@example.com" required style="flex:1; padding:10px;border:1px solid var(--border);border-radius:10px;outline:none">
            <button class="btn btn-primary" type="submit">Subscribe</button>
          </form>
          <div id="newsMsg" class="small" style="margin-top:6px;color:var(--muted)"></div>
        </section>

        <section class="card section" aria-label="Recent posts">
          <h3>Recent posts</h3>
          <div class="list" id="recent"></div>
        </section>

        <section class="card section" aria-label="Popular tags">
          <h3># Popular tags</h3>
          <div class="chips" id="tags"></div>
        </section>

        <section class="card section" aria-label="About the blog">
          <h3>About</h3>
          <p class="small">We share honest reviews, exam-prep tactics, and curated reads to help you pick the right books—whether you’re studying for UPSC/CGPSC or reading for joy.</p>
        </section>
      </aside>
    </section>

    <!-- Single Post View -->
    <article class="card postview" id="postView" aria-label="Post">
      <a class="back" href="#" onclick="showList();return false;">← Back to all posts</a>
      <img id="pvImg" alt="Post cover" style="border-bottom:1px solid var(--border);max-height:440px;object-fit:cover">
      <div style="padding:16px">
        <div class="pv-meta" id="pvMeta"></div>
        <h1 id="pvTitle"></h1>
        <div class="pv-tags" id="pvTags"></div>
        <div class="pv-body" id="pvBody"></div>
        <div class="actions" style="margin-top:16px">
          <button class="btn btn-primary" id="likeBtn">❤ Like</button>
          <span class="meta" id="likeCount"></span>
        </div>
      </div>
    </article>

    <footer>
      © <span id="year"></span> BookNook Blog. All rights reserved.
    </footer>
  </div>

  <script>
    // Simple client-side blog engine
    const $ = (s, r=document)=>r.querySelector(s);
    const $$ = (s, r=document)=>Array.from(r.querySelectorAll(s));

    const POSTS = [
      {id:'upsc-answers-2025', title:'UPSC Mains: Answer Writing That Stands Out', category:'Study Tips', author:'Kavita Iyer', date:'2025-07-12', cover:'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop', body:`<p>Scoring in UPSC mains depends on clarity, structure, and speed. Use a crisp intro, <em>3-4</em> strong points with sub-headings, and a balanced conclusion. Practice with timer-based drills and peer review at least twice a week.</p><h3>Quick checklist</h3><ul><li>Underline only keywords</li><li>Use diagrams in Geo/Economy</li><li>Keep <strong>intro ≤ 2 lines</strong></li></ul>`, tags:['UPSC','Mains','Answer Writing'], likes: 42 },
      {id:'cgpsc-prelims-essentials', title:'CGPSC Prelims: 30-Day Crash Plan', category:'Study Tips', author:'Ritesh Pandey', date:'2025-06-20', cover:'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?q=80&w=1200&auto=format&fit=crop', body:`<p>Focus on State GK + PYQs. Split days into <strong>AM: theory</strong> and <strong>PM: tests</strong>. Revise notes every third day. Use elimination aggressively in MCQs.</p>`, tags:['CGPSC','Prelims','Timetable'], likes: 35 },
      {id:'monsoon-reads-2025', title:'Monsoon Reads: 10 Cozy Books', category:'Booklists', author:'Neelam Sahu', date:'2025-07-05', cover:'https://images.unsplash.com/photo-1514890547357-a9ee288728e0?q=80&w=1200&auto=format&fit=crop', body:`<p>From classics to contemporary Indian fiction—here’s a snuggly list for rainy weekends. Pair with chai ☕.</p>`, tags:['Fiction','Recommendations'], likes: 18 },
      {id:'author-chat-sharma', title:'In Conversation with Arvind Sharma', category:'Author Talk', author:'Team BookNook', date:'2025-05-28', cover:'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=1200&auto=format&fit=crop', body:`<p>We talk craft, research, and persistence with the author of <em>Paths of Courage</em>. Sharma shares his routine and why he drafts longhand.</p>`, tags:['Interview','Authors'], likes: 22 },
      {id:'budget-textbooks', title:'Affordable Textbooks: Save More This Semester', category:'News', author:'Editorial', date:'2025-08-01', cover:'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=1200&auto=format&fit=crop', body:`<p>We are partnering with publishers to offer student bundles at discounted rates. Watch this space for codes.</p>`, tags:['Deals','Campus'], likes: 11 },
      {id:'review-polity', title:'Book Review: Indian Polity (6th ed.)', category:'Reviews', author:'Aarav N.', date:'2025-07-22', cover:'https://images.unsplash.com/photo-1519682337058-a94d519337bc?q=80&w=1200&auto=format&fit=crop', body:`<p>Still the go-to for basics. The new chapter on local bodies is concise but impactful. Pair with PYQ compendium for practice.</p>`, tags:['UPSC','Polity','Review'], likes: 29 },
    ];

    const PAGE_SIZE = 6;
    let state = { q:'', cat:'all', sort:'newest', page:1 };

    // Local like storage
    const LIKE_KEY = 'booknook-blog-likes';
    const LIKES = JSON.parse(localStorage.getItem(LIKE_KEY) || '{}');
    function setLike(id, val){ LIKES[id] = val; localStorage.setItem(LIKE_KEY, JSON.stringify(LIKES)); }

    function fmtDate(d){ return new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'numeric'}).format(new Date(d)); }

    function filterSortPosts(){
      let arr = POSTS.map(p=> ({...p, liked: !!LIKES[p.id]}));
      const q = state.q.toLowerCase();
      if(q){ arr = arr.filter(p=> (p.title+" "+p.author+" "+p.category+" "+p.tags.join(' ')).toLowerCase().includes(q)); }
      if(state.cat !== 'all'){ arr = arr.filter(p=> p.category === state.cat); }
      if(state.sort==='newest'){ arr.sort((a,b)=> new Date(b.date)-new Date(a.date)); }
      if(state.sort==='popular'){ arr.sort((a,b)=> (b.likes + (b.liked?1:0)) - (a.likes + (a.liked?1:0))); }
      if(state.sort==='az'){ arr.sort((a,b)=> a.title.localeCompare(b.title)); }
      return arr;
    }

    function paginate(arr){
      const total = Math.max(1, Math.ceil(arr.length / PAGE_SIZE));
      if(state.page>total) state.page = total;
      const start = (state.page-1)*PAGE_SIZE;
      return { slice: arr.slice(start, start+PAGE_SIZE), total };
    }

    function renderList(){
      const grid = $('#grid');
      const arr = filterSortPosts();
      const { slice, total } = paginate(arr);
      grid.innerHTML = '';
      for(const p of slice){
        const card = document.createElement('article');
        card.className = 'card post';
        card.innerHTML = `
          <div class="thumb"><img src="${p.cover}" alt="Cover for ${escapeHtml(p.title)}"></div>
          <div class="content">
            <div class="meta">${escapeHtml(p.category)} • ${fmtDate(p.date)} • by ${escapeHtml(p.author)}</div>
            <h2 class="title">${escapeHtml(p.title)}</h2>
            <div class="chips">${p.tags.map(t=>`<span class='chip'>#${escapeHtml(t)}</span>`).join('')}</div>
            <div class="actions">
              <button class="btn btn-primary" onclick="openPost('${p.id}')">Read</button>
              <button class="btn btn-ghost" onclick="toggleLike('${p.id}')">${p.liked?'♥ Liked':'❤ Like'} (${p.likes + (p.liked?1:0)})</button>
            </div>
          </div>`;
        grid.appendChild(card);
      }
      $('#pageInfo').textContent = `Page ${state.page} / ${total}`;
      $('#prevBtn').disabled = state.page<=1; $('#nextBtn').disabled = state.page>=total;
      renderRecent();
      renderTags();
    }

    function renderRecent(){
      const list = $('#recent');
      const recent = [...POSTS].sort((a,b)=> new Date(b.date)-new Date(a.date)).slice(0,4);
      list.innerHTML = '';
      for(const p of recent){
        const a = document.createElement('a');
        a.href = '#'; a.onclick = ()=>{ openPost(p.id); return false; };
        a.innerHTML = `
          <img src="${p.cover}" alt="${escapeHtml(p.title)}" style="border-radius:10px;border:1px solid var(--border);height:56px;object-fit:cover">
          <div>
            <div style="font-weight:600;">${escapeHtml(p.title)}</div>
            <div class="small">${fmtDate(p.date)}</div>
          </div>`;
        list.appendChild(a);
      }
    }

    function renderTags(){
      const tset = new Set(POSTS.flatMap(p=>p.tags));
      const wrap = $('#tags'); wrap.innerHTML = '';
      for(const t of [...tset].slice(0,12)){
        const chip = document.createElement('span');
        chip.className = 'chip'; chip.textContent = '#'+t; chip.style.cursor='pointer';
        chip.onclick = ()=>{ $('#search').value = t; state.q = t; state.page=1; renderList(); };
        wrap.appendChild(chip);
      }
    }

    function openPost(id){
      const p = POSTS.find(x=>x.id===id);
      if(!p) return;
      $('#listCard').style.display = 'none';
      const pv = $('#postView'); pv.style.display = 'block';
      $('#pvImg').src = p.cover;
      $('#pvMeta').textContent = `${p.category} • ${fmtDate(p.date)} • by ${p.author}`;
      $('#pvTitle').textContent = p.title;
      $('#pvBody').innerHTML = p.body;
      const tags = $('#pvTags'); tags.innerHTML='';
      p.tags.forEach(t=>{ const s = document.createElement('span'); s.className='chip'; s.textContent = '#'+t; s.onclick=()=>{ showList(); $('#search').value=t; state.q=t; renderList(); }; tags.appendChild(s); });

      const liked = !!LIKES[p.id];
      const likeBtn = $('#likeBtn');
      const likeCount = $('#likeCount');
      likeBtn.textContent = liked ? '♥ Liked' : '❤ Like';
      likeCount.textContent = `${p.likes + (liked?1:0)} likes`;
      likeBtn.onclick = ()=>{ toggleLike(p.id); openPost(p.id); };

      // SEO structured data for BlogPosting
      injectLD({
        '@context':'https://schema.org', '@type':'BlogPosting',
        headline:p.title, datePublished:p.date, author:{'@type':'Person',name:p.author},
        image:p.cover, articleSection:p.category, keywords:p.tags.join(',')
      });
      scrollTo({top:0,behavior:'smooth'});
    }

    function showList(){ $('#postView').style.display='none'; $('#listCard').style.display='block'; injectLD(null); }

    function toggleLike(id){ const val = !LIKES[id]; setLike(id, val); renderList(); }

    function signup(e){ e.preventDefault(); const email = $('#newsEmail').value.trim(); if(!email) return; localStorage.setItem('booknook-subs', email); $('#newsMsg').textContent='Thanks! A confirmation email is on its way.'; e.target.reset(); }
    function subscribe(){ const f=$('#newsForm'); f.scrollIntoView({behavior:'smooth', block:'center'}); $('#newsEmail').focus(); }

    function injectLD(obj){
      const old = document.getElementById('ldjson'); if(old) old.remove();
      if(!obj) return;
      const s = document.createElement('script'); s.type='application/ld+json'; s.id='ldjson'; s.textContent = JSON.stringify(obj); document.head.appendChild(s);
    }

    function escapeHtml(str){ return String(str).replace(/[&<>\"]/g, s=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[s])); }

    // events
    $('#search').addEventListener('input', e=>{ state.q=e.target.value; state.page=1; renderList(); });
    $('#category').addEventListener('change', e=>{ state.cat=e.target.value; state.page=1; renderList(); });
    $('#sort').addEventListener('change', e=>{ state.sort=e.target.value; renderList(); });
    $('#prevBtn').addEventListener('click', ()=>{ state.page=Math.max(1,state.page-1); renderList(); });
    $('#nextBtn').addEventListener('click', ()=>{ state.page=state.page+1; renderList(); });

    // init
    (function(){
      document.title = 'Online Bookstore — Blog';
      document.getElementById('year').textContent = new Date().getFullYear();
      renderList();
    })();
  </script>
</body>
</html>
