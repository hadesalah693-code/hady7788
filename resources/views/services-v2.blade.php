{{-- صفحة الخدمات المستقلة (design-3-final) --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>خدمات الإمداد | سباكة وكهرباء ونجارة وتكييف</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/favicon-1.svg') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/brand/favicon-16.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">

<style>
@font-face{font-family:'Cairo';font-weight:400 900;font-display:swap;src:url({{ asset('fonts/cairo-arabic.woff2') }}) format('woff2');unicode-range:U+0600-06FF,U+0750-077F,U+FB50-FDFF,U+FE70-FEFC}
@font-face{font-family:'Cairo';font-weight:400 900;font-display:swap;src:url({{ asset('fonts/cairo-latin.woff2') }}) format('woff2');unicode-range:U+0000-00FF,U+2000-206F}
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}
:root{
--green:#0e5c43;--green-d:#0a4633;--gold:#c9a227;--gold-l:#e0c160;
--ink:#1d242b;--mut:#68747e;--bg:#f3f5f6;--card:#fff;--line:#e2e7ea;
--sh:0 1px 2px rgba(16,26,34,.05),0 2px 8px -4px rgba(16,26,34,.06);
--sh-h:0 6px 20px -8px rgba(14,92,67,.28);
}
html{scroll-behavior:smooth}
body{font-family:'Cairo',sans-serif;background:var(--bg);color:var(--ink);line-height:1.65;font-size:14.5px}
.wrap{max-width:1240px;margin:0 auto;padding:0 24px}
a{text-decoration:none;color:inherit}
/* topbar */
.topbar{background:var(--green-d);color:#cfe6da;font-size:12.5px;padding:6px 0}
.topbar .wrap{display:flex;justify-content:space-between;align-items:center;gap:16px}
.topbar span{white-space:nowrap}
.topbar b{color:var(--gold-l);font-weight:700}
/* header */
header{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:6}
.hbar{display:flex;align-items:center;gap:24px;height:64px}
.logo{display:flex;align-items:center;gap:9px;font-weight:900;font-size:22px;color:var(--green);white-space:nowrap}
nav.main{display:flex;gap:4px;flex:1}
nav.main a{color:var(--mut);font-weight:700;font-size:14px;padding:8px 13px;border-radius:8px}
nav.main a:hover{color:var(--green);background:#eef5f1}
nav.main a.on{color:var(--green);background:#e5f0ea}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;background:var(--green);color:#fff;border:0;border-radius:9px;padding:10px 18px;font-family:inherit;font-weight:800;font-size:14px;cursor:pointer;box-shadow:var(--sh);white-space:nowrap;min-height:44px}
.btn:hover{background:var(--green-d)}
.btn.gold{background:var(--gold);color:#231d08}
.btn.gold:hover{background:#b8921f}
.btn.line{background:#fff;color:var(--green);border:1.5px solid var(--green)}
/* hero */
.svhero{padding:34px 0 6px;max-width:640px}
.svhero h1{font-size:26px;font-weight:900;margin-bottom:6px}
.svhero p{color:var(--mut);font-size:14px}
/* service cards */
.svcgrid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;padding:20px 0 8px}
.scard{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;box-shadow:var(--sh);transition:.18s;display:flex;flex-direction:column}
.scard:hover{border-color:var(--green);box-shadow:var(--sh-h)}
.scard .ic{width:48px;height:48px;border-radius:12px;background:#e7f1ec;display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.scard b{font-size:16px;font-weight:800}
.scard p{font-size:12.5px;color:var(--mut);margin:4px 0 16px;flex:1}
.scard .btn{width:100%}
/* request section */
.reqsec{margin:26px 0;background:linear-gradient(135deg,#0c3125,#0a4633 55%,#0e5c43);border-radius:20px;padding:32px;color:#eaf4ee;position:relative;overflow:hidden}
.reqsec::after{content:"";position:absolute;inset-inline-start:-90px;top:-90px;width:280px;height:280px;border-radius:50%;background:rgba(201,162,39,.14)}
.reqgrid{display:grid;grid-template-columns:1fr 1.1fr;gap:28px;position:relative;align-items:start}
.reqintro h2{font-size:22px;font-weight:900;color:#fff;margin-bottom:8px}
.reqintro p{color:#bcd8c9;font-size:13.5px;margin-bottom:14px}
.reqintro ul{list-style:none}
.reqintro li{display:flex;gap:10px;align-items:flex-start;color:#dcefe4;font-size:13.5px;margin-bottom:10px}
.reqintro li svg{flex-shrink:0;margin-top:3px}
.reqform{background:#fff;border-radius:16px;padding:22px;color:var(--ink);box-shadow:0 12px 32px -12px rgba(0,0,0,.35)}
.reqform h3{font-size:16px;font-weight:900;margin-bottom:14px}
.field{margin-bottom:12px}
.field label{display:block;font-size:12.5px;font-weight:800;margin-bottom:5px}
.field input,.field select,.field textarea{width:100%;border:1.5px solid var(--line);border-radius:9px;padding:10px 12px;font-family:inherit;font-size:13.5px;background:#fff;color:var(--ink);min-height:44px}
.field textarea{min-height:84px;resize:vertical}
.field input:focus,.field select:focus,.field textarea:focus{outline:0;border-color:var(--green)}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.reqform .btn{width:100%;margin-top:4px}
.reqnote{font-size:11.5px;color:var(--mut);text-align:center;margin-top:10px}
/* steps */
.sec{padding:10px 0 30px}
.sec h2{font-size:19px;font-weight:900;margin-bottom:16px}
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.step{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;box-shadow:var(--sh)}
.step .num{width:36px;height:36px;border-radius:50%;background:var(--green);color:#fff;font-weight:900;display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.step b{display:block;font-size:15px;font-weight:800;margin-bottom:4px}
.step p{font-size:12.5px;color:var(--mut)}
.trust{display:flex;align-items:center;justify-content:center;gap:9px;background:#e9f3ee;border:1px solid #cfe4d8;color:var(--green-d);font-size:13px;font-weight:800;border-radius:12px;padding:12px 16px;margin-top:16px;text-align:center}
/* footer */
footer{background:#0f1d16;color:#b9cec1;padding:40px 0 20px;margin-top:32px}
.fgrid{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:28px;margin-bottom:26px}
footer h4{color:#fff;font-size:14px;margin-bottom:12px}
footer a{display:block;color:#b9cec1;font-size:12.5px;margin-bottom:7px;padding:4px 0}
footer a:hover{color:var(--gold-l)}
.copy{border-top:1px solid rgba(255,255,255,.1);padding-top:16px;text-align:center;font-size:12px;opacity:.7}
.flogo{display:flex;align-items:center;gap:9px;font-weight:900;font-size:20px;color:#fff;margin-bottom:10px}
@media(max-width:900px){
 nav.main{display:none}
 .hbar .btn.line{display:none}
 .hbar{gap:12px}
 .topbar .wrap span:last-child{display:none}
 .svhero{padding:22px 0 2px}
 .svhero h1{font-size:21px}
 .svcgrid{grid-template-columns:1fr 1fr;gap:10px;padding:16px 0 4px}
 .scard{padding:16px 14px}
 .reqgrid{grid-template-columns:1fr;gap:18px}
 .reqsec{padding:22px 16px;margin:18px 0}
 .reqform{padding:18px}
 .frow{grid-template-columns:1fr}
 .steps{grid-template-columns:1fr;gap:10px}
 .step{padding:16px}
 .fgrid{grid-template-columns:1fr 1fr;gap:20px}
 footer{padding:28px 0 16px;margin-top:20px}
}
</style>
</head>
<body>

<div class="topbar"><div class="wrap"><span>منصة الإمداد — عقارات وخدمات في مصر</span><span>وخدمات بيتك: <b>سباكة، كهرباء، نجارة، تكييف</b></span></div></div>

<header><div class="wrap hbar">
<a class="logo" href="{{ url('/') }}"><svg width="30" height="30" viewBox="0 0 48 48"><rect x="2" y="2" width="44" height="44" rx="11" fill="#0e5c43"/><path d="M13 27 24 15l11 12" stroke="#c9a227" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 33h14" stroke="#fff" stroke-width="3.4" stroke-linecap="round"/></svg>الإمداد</a>
<nav class="main">
<a href="{{ url('/') }}">الرئيسية</a><a href="{{ route('services.index') }}" class="on">الخدمات</a><a href="{{ route('properties.index') }}">شراء</a><a href="{{ route('properties.index') }}">إيجار</a><a href="{{ url('/') }}#govs">المحافظات</a>
</nav>
@auth
<a class="btn line" href="{{ route('account.dashboard') }}">حسابي</a>
@else
<a class="btn line" href="{{ route('login') }}">تسجيل الدخول</a>
@endauth
<a class="btn" href="{{ route('account.properties.create') }}">أضف عقارك</a>
</div></header>

<div class="wrap">
<div class="svhero">
<h1>خدمات الإمداد</h1>
<p>سباكة وكهرباء ونجارة وتكييف بفنيين معتمدين. اطلب الخدمة، وهتلاقي فني متعيّن ليك، وتتابع طلبك خطوة بخطوة لحد ما تخلص.</p>
</div>

<div class="svcgrid">
<div class="scard"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></span><b>سباكة</b><p>تأسيس وصيانة شبكات المياه والصرف، إصلاح التسريبات، وتركيب الأدوات الصحية.</p><a class="btn" href="{{ route('services.request') }}">اطلب</a></div>
<div class="scard"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></span><b>كهرباء</b><p>إصلاح الأعطال، تأسيس التمديدات، وتركيب وصيانة لوحات الكهرباء.</p><a class="btn" href="{{ route('services.request') }}">اطلب</a></div>
<div class="scard"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4-1.5 3-8-4z"/><path d="M10.5 7 4 20"/></svg></span><b>نجارة</b><p>أثاث وأبواب وشغل خشب على المقاس، وفك وتركيب وإصلاح.</p><a class="btn" href="{{ route('services.request') }}">اطلب</a></div>
<div class="scard"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="8" rx="2"/><path d="M6 8h8"/><path d="M7 16v3M12 16v4M17 16v3"/></svg></span><b>تكييف وتبريد</b><p>تركيب وصيانة تكييفات، شحن فريون، وتنظيف وإصلاح.</p><a class="btn" href="{{ route('services.request') }}">اطلب</a></div>
</div>

<div class="reqsec" id="request"><div class="reqgrid">
<div class="reqintro">
<h2>اطلب خدمتك في دقيقة</h2>
<p>سيب بياناتك ووصف المشكلة، والإدارة بتراجع الطلب وبتعيّن فني معتمد قريب منك.</p>
<ul>
<li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>فنيون معتمدون من إدارة الإمداد</li>
<li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>متابعة حالة الطلب من حسابك</li>
<li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>تقييم الفني بعد إتمام الخدمة</li>
</ul>
</div>
<form class="reqform" action="{{ route('services.request') }}" method="GET">
<h3>بيانات الطلب</h3>
<div class="frow">
<div class="field"><label for="f-name">الاسم</label><input id="f-name" type="text" name="name" placeholder="اسمك الكامل"></div>
<div class="field"><label for="f-phone">رقم التليفون</label><input id="f-phone" type="tel" name="phone" inputmode="tel" placeholder="01xxxxxxxxx"></div>
</div>
<div class="field"><label for="f-type">نوع الخدمة</label><select id="f-type" name="service"><option>سباكة</option><option>كهرباء</option><option>نجارة</option><option>تكييف وتبريد</option></select></div>
<div class="field"><label for="f-desc">وصف قصير للمشكلة</label><textarea id="f-desc" name="notes" placeholder="مثال: فيه تسريب تحت حوض المطبخ"></textarea></div>
<button class="btn" type="submit">أكمل الطلب</button>
<div class="reqnote">هتكمّل الطلب بحسابك على الإمداد — لو مش مسجل، التسجيل بياخد أقل من دقيقة.</div>
</form>
</div></div>

<div class="sec"><h2>إزاي بنشتغل</h2>
<div class="steps">
<div class="step"><span class="num">١</span><b>اطلب الخدمة</b><p>سجّل طلبك وحدد نوع الخدمة ووصف المشكلة والمنطقة.</p></div>
<div class="step"><span class="num">٢</span><b>الإدارة بتعيّن فني</b><p>فريق الإمداد بيراجع الطلب وبيختار فني معتمد مناسب لمنطقتك.</p></div>
<div class="step"><span class="num">٣</span><b>التنفيذ والمتابعة</b><p>الفني بينفذ الخدمة، وانت بتتابع الحالة من حسابك لحد الإتمام.</p></div>
</div>
<div class="trust"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0a4633" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.4 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>كل الفنيين بيتم اعتمادهم من إدارة الإمداد بعد مراجعة بياناتهم.</div>
</div>
</div>

<footer><div class="wrap">
<div class="fgrid">
<div><div class="flogo"><svg width="28" height="28" viewBox="0 0 48 48"><rect x="2" y="2" width="44" height="44" rx="11" fill="#0e5c43" stroke="rgba(255,255,255,.32)" stroke-width="2"/><path d="M13 27 24 15l11 12" stroke="#c9a227" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 33h14" stroke="#fff" stroke-width="3.4" stroke-linecap="round"/></svg>الإمداد</div><p style="font-size:12.5px">منصة مصرية بتجمّع الباحثين عن عقار بالملّاك والوسطاء، وتوصلك بفنيين معتمدين لخدمات بيتك.</p></div>
<div><h4>المنصة</h4><a href="{{ route('properties.index') }}">العقارات</a><a href="{{ route('services.index') }}">الخدمات</a><a href="{{ url('/') }}#govs">المحافظات</a><a href="{{ route('account.properties.create') }}">أضف عقارك</a></div>
<div><h4>حسابك</h4>@auth<a href="{{ route('account.dashboard') }}">حسابي</a><a href="{{ route('account.properties.index') }}">عقاراتي</a>@else<a href="{{ route('login') }}">تسجيل الدخول</a><a href="{{ route('register') }}">إنشاء حساب</a>@endauth<a href="{{ route('services.request') }}">اطلب خدمة</a></div>
</div>
<div class="copy">© ٢٠٢٦ الإمداد. كل الحقوق محفوظة.</div>
</div></footer>
</body>
</html>
