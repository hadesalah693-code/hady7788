{{--
    معاينة تصميم الصفحة الرئيسية الجديد (design-3-final).
    ملف مراجعة فقط: العقارات المعروضة بيانات تجريبية ثابتة وليست من قاعدة البيانات.
    التوصيل الفعلي بالبيانات الحقيقية يتم عند اعتماد التصميم.
--}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>الإمداد | عقارات وخدمات في مصر</title>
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
/* search band */
.sband{background:#fff;padding:16px 0 14px}
.sband2{background:#fff;border-bottom:1px solid var(--line)}
.tabs{display:inline-flex;background:#eef1f3;border-radius:10px;padding:3px;margin-bottom:12px}
.tabs button{border:0;background:transparent;border-radius:8px;padding:6px 26px;font-family:inherit;font-weight:800;font-size:13.5px;color:var(--mut);cursor:pointer;min-height:40px}
.tabs button.on{background:#fff;color:var(--green);box-shadow:var(--sh)}
.srow{display:grid;grid-template-columns:120px 140px 140px 1fr 110px 140px;gap:10px}
.srow select,.srow input{width:100%;border:1.5px solid var(--line);border-radius:9px;padding:10px 12px;font-family:inherit;font-size:13.5px;background:#fff;color:var(--ink);min-height:44px}
.srow select:focus,.srow input:focus{outline:0;border-color:var(--green)}
.srow .btn{padding:10px}
/* services strip */
.svstrip{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;padding:16px 0 4px}
.sv{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid var(--line);border-radius:12px;padding:12px 14px;box-shadow:var(--sh);transition:.18s;min-height:52px}
.sv:hover{border-color:var(--green);box-shadow:var(--sh-h)}
.sv .ic{width:42px;height:42px;flex-shrink:0;border-radius:10px;background:#e7f1ec;display:flex;align-items:center;justify-content:center}
.sv b{display:block;font-size:14px;font-weight:800}
.sv span{font-size:12px;color:var(--mut)}
.sv .ar{margin-inline-start:auto;color:var(--green);font-weight:900}
/* chips */
.chips{display:flex;gap:8px;flex-wrap:wrap;padding:14px 0 14px}
.chip{border:1px solid var(--line);background:#fff;border-radius:99px;padding:5px 15px;font-size:12.5px;font-weight:700;color:var(--mut);cursor:pointer;font-family:inherit;min-height:40px;display:inline-flex;align-items:center}
.chip.on{border-color:var(--green);color:var(--green);background:#e9f3ee}
/* results */
.rhead{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:20px 0 12px}
.rhead h1{font-size:19px;font-weight:900}
.demotag{background:#fdf3d7;color:#8a6d1c;border:1px solid #ecd9a0;font-size:11.5px;font-weight:800;padding:3px 12px;border-radius:99px}
.rhead select{border:1.5px solid var(--line);border-radius:9px;padding:7px 12px;font-family:inherit;font-size:13px;background:#fff;color:var(--ink);min-height:40px}
.results{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.card{background:var(--card);border:1px solid var(--line);border-radius:13px;overflow:hidden;display:block;box-shadow:var(--sh);transition:.18s}
.card:hover{border-color:#b9c8c0;box-shadow:var(--sh-h)}
.ph{height:136px;position:relative}
.ph svg{width:100%;height:100%;display:block}
.tag{position:absolute;top:9px;right:9px;background:var(--green);color:#fff;font-size:11px;font-weight:800;padding:3px 11px;border-radius:99px}
.tag.rent{background:var(--gold);color:#231d08}
.save{position:absolute;top:9px;left:9px;width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.92);display:flex;align-items:center;justify-content:center}
.cbody{padding:11px 13px 13px}
.price{color:var(--green);font-weight:900;font-size:16.5px}
.price small{font-weight:600;color:var(--mut);font-size:11.5px}
.ctitle{font-weight:700;font-size:13.5px;margin:2px 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cloc{color:var(--mut);font-size:12px}
.cmeta{display:flex;gap:10px;color:var(--mut);font-size:11.5px;font-weight:700;margin-top:8px;border-top:1px solid var(--line);padding-top:8px}
/* services section */
.svsec{margin:28px 0 8px;background:linear-gradient(135deg,#0c3125,#0a4633 55%,#0e5c43);border-radius:20px;padding:36px 32px;color:#eaf4ee;position:relative;overflow:hidden;scroll-margin-top:80px}
.svsec::after{content:"";position:absolute;inset-inline-start:-90px;top:-90px;width:280px;height:280px;border-radius:50%;background:rgba(201,162,39,.14)}
.svhead{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:24px;position:relative}
.svhead h2{font-size:23px;font-weight:900;color:#fff;margin-bottom:4px}
.svhead p{color:#bcd8c9;font-size:13.5px;max-width:560px}
.svcards{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;position:relative}
.svc{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.16);border-radius:14px;padding:20px 18px;transition:.18s}
.svc:hover{background:rgba(255,255,255,.11);border-color:var(--gold)}
.svc .ic{width:46px;height:46px;border-radius:12px;background:rgba(201,162,39,.16);border:1px solid rgba(201,162,39,.35);display:flex;align-items:center;justify-content:center;margin-bottom:14px}
.svc b{display:block;font-size:15.5px;color:#fff;font-weight:800;margin-bottom:3px}
.svc p{font-size:12.5px;color:#bcd8c9;margin-bottom:12px}
.svc .go{color:var(--gold-l);font-size:13px;font-weight:800}
/* banner */
.banner{background:#fff;border:1px solid var(--line);border-radius:16px;padding:20px 26px;display:flex;align-items:center;justify-content:space-between;gap:16px;margin:24px 0;box-shadow:var(--sh)}
.banner b{font-size:17px}
.banner p{font-size:13px;color:var(--mut)}
/* govs */
.sec{padding:8px 0 28px;scroll-margin-top:80px}
.sec h2{font-size:18px;font-weight:900;margin-bottom:14px}
.govrow{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.gov{background:#fff;border:1px solid var(--line);border-radius:13px;padding:15px 17px;display:flex;align-items:center;gap:12px;box-shadow:var(--sh);transition:.18s;min-height:56px}
.gov:hover{border-color:var(--green)}
.gov .dot{width:40px;height:40px;border-radius:11px;background:#e7f1ec;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.gov b{display:block;font-size:14px}
.gov span{font-size:11.5px;color:var(--mut)}
/* pick block */
.pick{padding:18px 0 2px}
.pickrow{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.p{display:flex;align-items:center;gap:16px;background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 20px;box-shadow:var(--sh);transition:.18s;min-height:64px}
.p:hover{border-color:var(--green);box-shadow:var(--sh-h)}
.p .pic{width:54px;height:54px;border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.p-prop .pic{background:var(--green)}
.p-svc .pic{background:var(--gold)}
.p b{font-size:18px;font-weight:900;display:block;line-height:1.4}
.p small{font-size:12.5px;color:var(--mut);display:block}
.p .ar{margin-inline-start:auto;color:var(--green);font-weight:900;font-size:19px}
.p-svc .ar{color:#8a6d1c}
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
 .tabs{display:none}
 .sband{position:sticky;top:64px;z-index:5;padding:10px 0;border-bottom:1px solid var(--line)}
 .srow{grid-template-columns:1fr 1fr;gap:8px}
 .svstrip{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:10px;padding:12px 0 10px;scrollbar-width:none}
 .svstrip::-webkit-scrollbar{display:none}
 .sv{flex:0 0 78%;scroll-snap-align:start}
 .chips{flex-wrap:nowrap;overflow-x:auto;padding:4px 0 12px;scrollbar-width:none}
 .chips::-webkit-scrollbar{display:none}
 .chip{min-height:44px;flex-shrink:0}
 .rhead{padding:16px 0 10px}
 .results{grid-template-columns:1fr;gap:14px}
 .ph{height:190px}
 .cbody{padding:13px 15px 15px}
 .svcards{grid-template-columns:1fr 1fr;gap:10px}
 .svc{padding:16px 14px}
 .svc .ic{margin-bottom:10px}
 .svhead{flex-direction:column;align-items:flex-start;margin-bottom:16px;gap:12px}
 .svsec{padding:24px 18px;margin:20px 0 4px}
 .govrow{grid-template-columns:1fr 1fr;gap:10px}
 .fgrid{grid-template-columns:1fr 1fr;gap:20px}
 .banner{flex-direction:column;text-align:center;margin:16px 0;padding:18px}
 .pickrow{grid-template-columns:1fr}
 .pick{padding-top:12px}
 .sec{padding:4px 0 20px}
 footer{padding:28px 0 16px;margin-top:20px}
}
</style>
</head>
<body>

<div class="topbar"><div class="wrap"><span>منصة الإمداد — عقارات وخدمات في مصر</span><span>وخدمات بيتك: <b>سباكة، كهرباء، نجارة، تكييف</b></span></div></div>

<header><div class="wrap hbar">
<a class="logo" href="{{ url('/') }}"><svg width="30" height="30" viewBox="0 0 48 48"><rect x="2" y="2" width="44" height="44" rx="11" fill="#0e5c43"/><path d="M13 27 24 15l11 12" stroke="#c9a227" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 33h14" stroke="#fff" stroke-width="3.4" stroke-linecap="round"/></svg>الإمداد</a>
<nav class="main">
<a href="{{ url('/') }}" class="on">الرئيسية</a><a href="{{ route('services.index') }}">الخدمات</a><a href="{{ route('properties.index') }}">شراء</a><a href="{{ route('properties.index') }}">إيجار</a><a href="#govs">المحافظات</a>
</nav>
@auth
<a class="btn line" href="{{ route('account.dashboard') }}">حسابي</a>
@else
<a class="btn line" href="{{ route('login') }}">تسجيل الدخول</a>
@endauth
<a class="btn" href="{{ route('account.properties.create') }}">أضف عقارك</a>
</div></header>

<div class="pick"><div class="wrap"><div class="pickrow">
<a class="p p-prop" href="{{ route('properties.index') }}"><span class="pic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M9 21v-7h6v7"/></svg></span><span><b>عقارات</b><small>بيع وإيجار في القاهرة والجيزة والإسكندرية ومطروح</small></span><span class="ar">←</span></a>
<a class="p p-svc" href="{{ route('services.index') }}"><span class="pic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#231d08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></span><span><b>خدمات</b><small>سباكة وكهرباء ونجارة وتكييف بفنيين معتمدين</small></span><span class="ar">←</span></a>
</div></div></div>

<div class="sband" id="props"><div class="wrap">
<div class="tabs"><button class="on">بيع</button><button>إيجار</button></div>
<form class="srow" action="{{ route('properties.index') }}" method="GET">
<select name="type"><option value="">النوع</option><option>شقة</option><option>فيلا</option><option>أرض</option><option>مكتب</option><option>محل</option><option>شاليه</option></select>
<select name="gov"><option value="">المحافظة</option><option>القاهرة</option><option>الجيزة</option><option>الإسكندرية</option><option>مطروح</option></select>
<select name="price"><option value="">السعر</option><option>أقل من مليون</option><option>١ - ٣ مليون</option><option>أكثر من ٣ مليون</option></select>
<input type="text" name="q" placeholder="ابحث باسم المنطقة أو الكمبوند">
<button class="btn" type="submit"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>ابحث</button>
<a class="btn gold" href="{{ route('services.index') }}">اطلب خدمة</a>
</form>
</div></div>

<div class="sband2"><div class="wrap">
<div class="svstrip">
<a class="sv" href="{{ route('services.index') }}"><span class="ic"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></span><span><b>سباكة</b><span>فني سباكة معتمد</span></span><span class="ar">←</span></a>
<a class="sv" href="{{ route('services.index') }}"><span class="ic"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></span><span><b>كهرباء</b><span>كهربائي للأعطال والتأسيس</span></span><span class="ar">←</span></a>
<a class="sv" href="{{ route('services.index') }}"><span class="ic"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4-1.5 3-8-4z"/><path d="M10.5 7 4 20"/></svg></span><span><b>نجارة</b><span>نجار للأثاث والأبواب</span></span><span class="ar">←</span></a>
<a class="sv" href="{{ route('services.index') }}"><span class="ic"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="8" rx="2"/><path d="M6 8h8"/><path d="M7 16v3M12 16v4M17 16v3"/></svg></span><span><b>تكييف وتبريد</b><span>فني تكييف صيانة وتركيب</span></span><span class="ar">←</span></a>
</div>

<div class="chips">
<button class="chip on">الكل</button><button class="chip">شقق</button><button class="chip">فلل</button><button class="chip">أراضي</button><button class="chip">مكاتب</button><button class="chip">محلات</button><button class="chip">شاليهات</button><button class="chip">٣ غرف+</button><button class="chip">تشطيب كامل</button>
</div>
</div></div>

<div class="wrap">
<div class="rhead"><h1>عقارات للبيع في مصر</h1><span class="demotag">عينات للعرض فقط — ليست إعلانات حقيقية</span><select><option>الأحدث</option><option>السعر: من الأقل</option><option>السعر: من الأعلى</option><option>المساحة</option></select></div>
<div class="results">
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#dce9e1"/><rect x="95" y="26" width="110" height="110" rx="4" fill="#0e5c43"/><g fill="#c9a227"><rect x="110" y="42" width="16" height="16" rx="2"/><rect x="142" y="42" width="16" height="16" rx="2"/><rect x="174" y="42" width="16" height="16" rx="2"/><rect x="110" y="73" width="16" height="16" rx="2"/><rect x="142" y="73" width="16" height="16" rx="2"/><rect x="174" y="73" width="16" height="16" rx="2"/></g></svg><span class="tag">بيع</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">1,450,000 <small>ج.م</small></div><div class="ctitle">شقة ٢ غرفة تشطيب كامل</div><div class="cloc">حدائق الأهرام، الجيزة</div><div class="cmeta"><span>٢ غرف</span><span>١ حمام</span><span>٩٥ م²</span></div></div></a>
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#e9e2cf"/><path d="M85 136V73l65-41 65 41v63z" fill="#8a6d1c"/><rect x="135" y="95" width="30" height="41" fill="#5c4a12"/><rect x="108" y="84" width="18" height="18" fill="#f4ecd4"/><rect x="174" y="84" width="18" height="18" fill="#f4ecd4"/></svg><span class="tag">بيع</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">5,200,000 <small>ج.م</small></div><div class="ctitle">فيلا تاون هاوس كورنر</div><div class="cloc">التجمع الأول، القاهرة</div><div class="cmeta"><span>٤ غرف</span><span>٣ حمام</span><span>٣٠٠ م²</span></div></div></a>
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#d4e4ec"/><rect x="70" y="18" width="70" height="118" fill="#1f4e5f"/><rect x="155" y="50" width="80" height="86" fill="#2c6a80"/><g fill="#eaf4f8"><rect x="82" y="33" width="12" height="12"/><rect x="106" y="33" width="12" height="12"/><rect x="82" y="58" width="12" height="12"/><rect x="106" y="58" width="12" height="12"/><rect x="168" y="64" width="13" height="13"/><rect x="196" y="64" width="13" height="13"/><rect x="168" y="91" width="13" height="13"/><rect x="196" y="91" width="13" height="13"/></g></svg><span class="tag rent">إيجار</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">12,000 <small>ج.م / شهر</small></div><div class="ctitle">مكتب إداري مفروش</div><div class="cloc">مصطفى النحاس، القاهرة</div><div class="cmeta"><span>٢ غرف</span><span>١ حمام</span><span>٨٥ م²</span></div></div></a>
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#e5e0d5"/><path d="M40 114 90 47l45 41 40-56 85 82z" fill="#7a8b6a"/><rect x="0" y="116" width="300" height="20" fill="#5f7052"/></svg><span class="tag">بيع</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">980,000 <small>ج.م</small></div><div class="ctitle">أرض سكنية ٢٥٠ متر</div><div class="cloc">العلمين الجديدة، مطروح</div><div class="cmeta"><span>أرض</span><span>٢٥٠ م²</span></div></div></a>
</div>

<div class="svsec" id="svcs">
<div class="svhead">
<div><h2>خدمات الإمداد</h2><p>اطلب سباكًا أو نجارًا أو كهربائيًا أو فني تكييف، وتابع طلبك خطوة بخطوة حتى إتمام الخدمة. الفنيون بيتم اعتمادهم من الإدارة بعد مراجعة بياناتهم.</p></div>
<a class="btn gold" href="{{ route('services.index') }}">اطلب خدمة</a>
</div>
<div class="svcards">
<a class="svc" href="{{ route('services.index') }}"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></span><b>سباكة</b><p>تأسيس وصيانة شبكات المياه والصرف</p><span class="go">اطلب فني ←</span></a>
<a class="svc" href="{{ route('services.index') }}"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></span><b>كهرباء</b><p>أعطال، تأسيس، ولوحات كهرباء</p><span class="go">اطلب فني ←</span></a>
<a class="svc" href="{{ route('services.index') }}"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4-1.5 3-8-4z"/><path d="M10.5 7 4 20"/></svg></span><b>نجارة</b><p>أثاث، أبواب، وشغل خشب على المقاس</p><span class="go">اطلب فني ←</span></a>
<a class="svc" href="{{ route('services.index') }}"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#e0c160" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="8" rx="2"/><path d="M6 8h8"/><path d="M7 16v3M12 16v4M17 16v3"/></svg></span><b>تكييف وتبريد</b><p>تركيب وصيانة تكييفات وفريزر</p><span class="go">اطلب فني ←</span></a>
</div>
</div>

<div class="results" style="margin-top:20px">
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#dce9e1"/><path d="M80 136V63h140v73z" fill="#0e5c43"/><path d="M80 63l70-36 70 36z" fill="#0a4633"/><rect x="130" y="94" width="40" height="42" fill="#c9a227"/><rect x="95" y="78" width="20" height="20" fill="#e9f3ee"/><rect x="185" y="78" width="20" height="20" fill="#e9f3ee"/></svg><span class="tag">بيع</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">2,100,000 <small>ج.م</small></div><div class="ctitle">محل تجاري على شارع رئيسي</div><div class="cloc">وسط البلد، الإسكندرية</div><div class="cmeta"><span>محل</span><span>٦٠ م²</span></div></div></a>
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#d9ecf3"/><path d="M95 136V78l55-33 55 33v58z" fill="#2c6a80"/><path d="M60 136c20-12 40-12 60 0s40 12 60 0 40-12 60 0v10H60z" fill="#1f4e5f" opacity=".55"/><rect x="140" y="99" width="22" height="37" fill="#173e4c"/></svg><span class="tag rent">إيجار</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">45,000 <small>ج.م / الموسم</small></div><div class="ctitle">شاليه أول صف على البحر</div><div class="cloc">مرسى مطروح</div><div class="cmeta"><span>٣ غرف</span><span>٢ حمام</span><span>١٢٠ م²</span></div></div></a>
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#e9e2cf"/><rect x="85" y="31" width="130" height="105" rx="4" fill="#6b5516"/><g fill="#f4ecd4"><rect x="100" y="50" width="18" height="18" rx="2"/><rect x="130" y="50" width="18" height="18" rx="2"/><rect x="160" y="50" width="18" height="18" rx="2"/><rect x="100" y="84" width="18" height="18" rx="2"/><rect x="130" y="84" width="18" height="18" rx="2"/><rect x="160" y="84" width="18" height="18" rx="2"/></g></svg><span class="tag">بيع</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">1,750,000 <small>ج.م</small></div><div class="ctitle">شقة ٣ غرف دور عالي</div><div class="cloc">فيصل، الجيزة</div><div class="cmeta"><span>٣ غرف</span><span>٢ حمام</span><span>١٣٥ م²</span></div></div></a>
<a class="card" href="{{ route('properties.index') }}">{{-- عقار تجريبي للعرض فقط --}}<div class="ph"><svg viewBox="0 0 300 136" preserveAspectRatio="xMidYMid slice"><rect width="300" height="136" fill="#dce9e1"/><rect x="100" y="21" width="45" height="115" fill="#0e5c43"/><rect x="155" y="21" width="45" height="115" fill="#126b4f"/><g fill="#c9a227"><rect x="110" y="36" width="11" height="11"/><rect x="128" y="36" width="11" height="11"/><rect x="110" y="60" width="11" height="11"/><rect x="128" y="60" width="11" height="11"/><rect x="165" y="36" width="11" height="11"/><rect x="183" y="36" width="11" height="11"/><rect x="165" y="60" width="11" height="11"/><rect x="183" y="60" width="11" height="11"/></g></svg><span class="tag rent">إيجار</span><span class="save"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.2 1.5 4 3 5.5l7 7Z"/></svg></span></div>
<div class="cbody"><div class="price">9,500 <small>ج.م / شهر</small></div><div class="ctitle">شقة مفروشة للإيجار</div><div class="cloc">سيدي جابر، الإسكندرية</div><div class="cmeta"><span>٢ غرف</span><span>١ حمام</span><span>١٠٠ م²</span></div></div></a>
</div>

<div class="banner"><div><b>عندك عقار للبيع أو الإيجار؟</b><p>أضف إعلانك على الإمداد ووصّل للباحثين مباشرة.</p></div><a class="btn gold" href="{{ route('account.properties.create') }}">أضف عقارك مجاناً</a></div>

<div class="sec" id="govs"><h2>تصفح حسب المحافظة</h2>
<div class="govrow">
<a class="gov" href="{{ route('properties.index') }}"><span class="dot"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span><span><b>القاهرة</b><span>شقق، مكاتب، محلات</span></span></a>
<a class="gov" href="{{ route('properties.index') }}"><span class="dot"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span><span><b>الجيزة</b><span>شقق، فلل، أراضي</span></span></a>
<a class="gov" href="{{ route('properties.index') }}"><span class="dot"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span><span><b>الإسكندرية</b><span>شقق، مكاتب</span></span></a>
<a class="gov" href="{{ route('properties.index') }}"><span class="dot"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0e5c43" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span><span><b>مطروح</b><span>شاليهات، أراضي</span></span></a>
</div>
</div>
</div>

<footer><div class="wrap">
<div class="fgrid">
<div><div class="flogo"><svg width="28" height="28" viewBox="0 0 48 48"><rect x="2" y="2" width="44" height="44" rx="11" fill="#0e5c43" stroke="rgba(255,255,255,.32)" stroke-width="2"/><path d="M13 27 24 15l11 12" stroke="#c9a227" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 33h14" stroke="#fff" stroke-width="3.4" stroke-linecap="round"/></svg>الإمداد</div><p style="font-size:12.5px">منصة مصرية بتجمّع الباحثين عن عقار بالملّاك والوسطاء، وتوصلك بفنيين معتمدين لخدمات بيتك.</p></div>
<div><h4>المنصة</h4><a href="{{ route('properties.index') }}">العقارات</a><a href="{{ route('services.index') }}">الخدمات</a><a href="#govs">المحافظات</a><a href="{{ route('account.properties.create') }}">أضف عقارك</a></div>
<div><h4>حسابك</h4>@auth<a href="{{ route('account.dashboard') }}">حسابي</a><a href="{{ route('account.properties.index') }}">عقاراتي</a>@else<a href="{{ route('login') }}">تسجيل الدخول</a><a href="{{ route('register') }}">إنشاء حساب</a>@endauth<a href="{{ route('services.index') }}">اطلب خدمة</a></div>
</div>
<div class="copy">© ٢٠٢٦ الإمداد. كل الحقوق محفوظة.</div>
</div></footer>
</body>
</html>
