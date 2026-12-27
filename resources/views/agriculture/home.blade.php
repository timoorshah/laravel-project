```html
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>د زراعت د مدیریت سیستم</title>

<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
    --green:#15543b;
    --green2:#23794b;
    --lime:#67b52e;
    --ink:#193746;
    --muted:#617783;
    --bg:#f5faf7;
    --white:#fff;
}
body{
    font-family:"Noto Sans Arabic",Tahoma,Arial,sans-serif;
    background:var(--bg);
    color:var(--ink);
    line-height:1.8;
}
a{text-decoration:none;color:inherit}
.navbar{
    min-height:70px;background:var(--green);color:white;
    display:flex;align-items:center;justify-content:space-between;
    padding:12px 5.5%;gap:25px;flex-wrap:wrap;
}
.brand{font-size:20px;font-weight:800;white-space:nowrap}
.brand span{color:#9cdb58}
.nav-links{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.nav-links a{padding:8px 17px;border-radius:11px;font-size:14px}
.nav-links a:hover,.nav-links .active{background:var(--green2)}
.nav-note{font-size:12px;color:#d8eadf}

.hero{
    min-height:375px;position:relative;overflow:hidden;
    display:flex;align-items:center;
    background:
    linear-gradient(270deg,rgba(248,252,249,.98) 0%,
    rgba(248,252,249,.94) 27%,rgba(248,252,249,.35) 58%,
    rgba(10,40,25,.05) 100%),
    url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=2000&q=85")
    center 52%/cover no-repeat;
}
.hero-content{
    width:100%;max-width:1450px;margin:auto;
    padding:45px 5.5%;text-align:right;
}
.eyebrow{
    display:inline-block;color:var(--green2);
    background:#e4f2e7;padding:5px 14px;
    border-radius:30px;font-size:13px;font-weight:700;
}
.hero h1{font-size:clamp(29px,4vw,47px);line-height:1.5;margin:13px 0}
.hero h1 span{color:var(--green2)}
.hero p{max-width:570px;color:#385261;font-size:16px}
.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:25px}
.btn{
    display:inline-flex;align-items:center;justify-content:center;
    gap:9px;padding:12px 23px;border-radius:12px;
    font-weight:700;font-size:14px;transition:.2s;
}
.btn-primary{background:var(--green);color:white}
.btn-outline{border:1px solid var(--green);color:var(--green);background:#ffffffc9}
.btn:hover{transform:translateY(-2px);filter:brightness(1.08)}

.container{max-width:1450px;margin:auto;padding:32px 5.2%}
.section-title{font-size:23px;margin-bottom:5px}
.section-sub{font-size:13px;color:var(--muted);margin-bottom:20px}
.layout{
    display:grid;grid-template-columns:minmax(0,3fr) minmax(250px,1fr);
    gap:24px;align-items:start;
}
.cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}
.card{
    background:white;border:1px solid #e9f0eb;border-radius:17px;
    overflow:hidden;box-shadow:0 8px 24px #183d2910;
    transition:transform .25s,box-shadow .25s;
}
.card:hover{transform:translateY(-5px);box-shadow:0 14px 30px #183d2918}
.card-image{height:125px;background-size:cover;background-position:center}
.farmers{background-image:url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=650&q=80")}
.crops{background-image:url("https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?auto=format&fit=crop&w=650&q=80")}
.fields{background-image:url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=650&q=80")}
.card-body{padding:18px;text-align:center}
.card-icon{
    width:53px;height:53px;border-radius:50%;background:var(--green);
    color:white;border:4px solid white;margin:-45px auto 8px;
    position:relative;display:grid;place-items:center;font-size:23px;
    box-shadow:0 4px 12px #00000014;
}
.card h3{font-size:20px;margin:3px 0 7px}
.card p{font-size:13px;color:var(--muted);min-height:48px}
.card-link{
    display:block;margin-top:12px;padding-top:12px;
    border-top:1px solid #edf2ee;color:var(--green2);
    font-size:13px;font-weight:700;
}
.goal{
    background:linear-gradient(145deg,#edf7f0,#e3f0e7);
    padding:24px;border-radius:18px;border:1px solid #e0eee4;
}
.goal h2{font-size:21px;margin-bottom:12px}
.goal p{font-size:14px;color:#49625a}
.goal-list{list-style:none;margin-top:18px}
.goal-list li{
    display:flex;align-items:center;gap:11px;
    padding:10px 0;border-top:1px solid #d8e8dd;font-size:13px;
}
.goal-list span{
    width:36px;height:36px;flex-shrink:0;border-radius:50%;
    background:white;display:grid;place-items:center;font-size:18px;
}
.stats{
    display:grid;grid-template-columns:repeat(3,1fr);
    margin-top:24px;background:#eaf5ee;border-radius:17px;padding:20px 10px;
}
.stat{text-align:center;padding:5px 10px;border-left:1px solid #c8ddd0}
.stat:last-child{border-left:0}
.stat strong{display:block;font-size:25px;color:var(--green)}
.stat span{font-size:13px;color:var(--muted)}
.footer{
    background:var(--green);color:#e9f5ec;padding:20px 5.5%;
    display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;
    font-size:12px;
}
@media(max-width:900px){
    .layout{grid-template-columns:1fr}
    .cards{grid-template-columns:repeat(3,minmax(0,1fr))}
    .hero{min-height:350px}
}
@media(max-width:650px){
    .navbar{justify-content:center;text-align:center}
    .nav-links{justify-content:center}
    .nav-links a{padding:7px 10px}
    .nav-note{display:none}
    .hero{min-height:390px;background-position:40% center}
    .hero-content{padding:35px 6%}
    .hero p{font-size:14px}
    .cards{grid-template-columns:1fr}
    .card-image{height:170px}
    .stats{grid-template-columns:1fr;gap:10px}
    .stat{border-left:0;border-bottom:1px solid #c8ddd0;padding:12px}
    .stat:last-child{border-bottom:0}
    .container{padding:25px 5%}
}
</style>
</head>

<body>
<header class="navbar">
    <div class="brand">🌿 د زراعت <span>مدیریت سیستم</span></div>

    <nav class="nav-links">
        <a href="/agriculture" class="active">کورپاڼه</a>
        <a href="/farmers">بزګران</a>
        <a href="/crops">فصلونه</a>
        <a href="/fields">کرنیزې ځمکې</a>
    </nav>

    <div class="nav-note">🌱 ښه کرنه، ښه راتلونکی</div>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">🌱 هوښیار زراعت، روښانه راتلونکی</span>
        <h1>د زراعت د مدیریت سیستم ته<br><span>ښه راغلاست!</span></h1>
        <p>
            د بزګرانو، فصلونو او کرنیزو ځمکو معلومات په یوه منظم
            سیستم کې وساتئ او خپل کرنیز کارونه په اسانۍ مدیریت کړئ.
        </p>
        <div class="actions">
            <a href="/farmers" class="btn btn-primary">د سیستم پیل کول ←</a>
            <a href="#services" class="btn btn-outline">نور معلومات وګورئ ▦</a>
        </div>
    </div>
</section>

<main class="container" id="services">
    <div class="layout">
        <section>
            <h2 class="section-title">زموږ د سیستم برخې</h2>
            <p class="section-sub">د زراعت مهم معلومات په یوه ځای کې تنظیم کړئ.</p>

            <div class="cards">
                <article class="card">
                    <div class="card-image farmers"></div>
                    <div class="card-body">
                        <div class="card-icon">♟</div>
                        <h3>بزګران</h3>
                        <p>د بزګرانو نومونه او نور اړوند معلومات ثبت او منظم کړئ.</p>
                        <a class="card-link" href="/farmers">د بزګرانو برخه ←</a>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image crops"></div>
                    <div class="card-body">
                        <div class="card-icon">🌾</div>
                        <h3>فصلونه</h3>
                        <p>د کرل شوو فصلونو معلومات په منظم ډول وساتئ.</p>
                        <a class="card-link" href="/crops">د فصلونو برخه ←</a>
                    </div>
                </article>

                <article class="card">
                    <div class="card-image fields"></div>
                    <div class="card-body">
                        <div class="card-icon">🌱</div>
                        <h3>کرنیزې ځمکې</h3>
                        <p>د کرنیزو ځمکو ساحه او اړوند معلومات تنظیم کړئ.</p>
                        <a class="card-link" href="/fields">د ځمکو برخه ←</a>
                    </div>
                </article>
            </div>

            <section class="stats">
                <div class="stat">
                    <strong>بزګران</strong>
                    <span>د بزګرانو معلومات</span>
                </div>
                <div class="stat">
                    <strong>فصلونه</strong>
                    <span>د فصلونو معلومات</span>
                </div>
                <div class="stat">
                    <strong>ځمکې</strong>
                    <span>د کرنیزو ځمکو معلومات</span>
                </div>
            </section>
        </section>

        <aside class="goal">
            <h2>🌿 زموږ موخه</h2>
            <p>
                د زراعت د معلوماتو منظمول، د بزګرانو د کارونو اسانه کول
                او د کرنیزو ځمکو او فصلونو د مدیریت لپاره یو ساده سیستم برابرول.
            </p>

            <ul class="goal-list">
                <li><span>✓</span> د معلوماتو منظم مدیریت</li>
                <li><span>👨‍🌾</span> د بزګرانو معلومات</li>
                <li><span>🌱</span> د فصلونو مدیریت</li>
                <li><span>🛡</span> د معلوماتو ساتنه</li>
            </ul>
        </aside>
    </div>
</main>

<footer class="footer">
    <span>© 2026 د زراعت د مدیریت سیستم</span>
    <span>🌿 د کرنې پرمختګ، د ښه راتلونکي په لور</span>
</footer>
</body>
</html>
```