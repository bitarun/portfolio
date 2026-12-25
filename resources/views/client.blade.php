@php
    $l = app()->getLocale();
    $isFa = $l === 'fa';
    $other = $isFa ? 'en' : 'fa';
    $digits = ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹'];
    $num = fn ($n) => $isFa ? strtr((string) $n, $digits) : (string) $n;
    $tg = 'https://t.me/' . $contact['telegram'];
    $wa = 'https://wa.me/' . $contact['whatsapp'];
    $tel = 'tel:+98' . ltrim($contact['phone'], '0');
    $mail = 'mailto:' . $contact['email'];
    $minPrice = collect($pricing)->min('price');
    $heroItem = $items->first(fn ($x) => $x['project'] && ($x['project']->video_embed_url || $x['project']->video_url)) ?? $items->first();
    $icons = [
        '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
        '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
        '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    ];
@endphp
    <!DOCTYPE html>
<html lang="{{ $l }}" dir="{{ $isFa ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('client.meta_title') }}</title>
    <meta name="description" content="{{ __('client.meta_description') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="BitaDev">
    <meta property="og:title" content="{{ __('client.meta_title') }}">
    <meta property="og:description" content="{{ __('client.meta_description') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/me.webp') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>document.documentElement.classList.add('js');</script>
    <style>
        @font-face{font-family:'IRANYekan';src:url('{{ asset('fonts/iranyekan/IRANYekanWebRegular.woff2') }}') format('woff2');font-weight:400;font-display:swap}
        @font-face{font-family:'IRANYekan';src:url('{{ asset('fonts/iranyekan/IRANYekanWebMedium.woff2') }}') format('woff2');font-weight:500;font-display:swap}
        @font-face{font-family:'IRANYekan';src:url('{{ asset('fonts/iranyekan/IRANYekanWebBold.woff2') }}') format('woff2');font-weight:700;font-display:swap}
        @font-face{font-family:'IRANYekan';src:url('{{ asset('fonts/iranyekan/IRANYekanWebExtraBold.woff2') }}') format('woff2');font-weight:800;font-display:swap}
        @font-face{font-family:'Inter';src:url('{{ asset('fonts/inter/inter-v20-latin-regular.woff2') }}') format('woff2');font-weight:400;font-display:swap}
        @font-face{font-family:'Inter';src:url('{{ asset('fonts/inter/inter-v20-latin-500.woff2') }}') format('woff2');font-weight:500;font-display:swap}
        @font-face{font-family:'Inter';src:url('{{ asset('fonts/inter/inter-v20-latin-600.woff2') }}') format('woff2');font-weight:600;font-display:swap}

        :root{
            --bg:#0b0d17; --raise:#12152a; --card:#161a33; --line:#262b4d;
            --blue:#5b8cff; --pink:#ff5fa8; --violet:#9b6bff; --text:#eef0ff; --muted:#9aa0c7;
            --grad:linear-gradient(120deg,var(--blue),var(--violet) 50%,var(--pink));
        }
        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{background:var(--bg);color:var(--text);line-height:1.8;overflow-x:hidden;font-family:'IRANYekan',sans-serif}
        body:lang(en){font-family:'Inter',sans-serif;line-height:1.65}
        body.lock{overflow:hidden}
        a{color:inherit;text-decoration:none}
        button{font:inherit;color:inherit}
        .wrap{max-width:1120px;margin:auto;padding:0 20px;position:relative;z-index:2}

        .bg{position:fixed;inset:0;z-index:0;overflow:hidden;pointer-events:none}
        .blob{position:absolute;border-radius:50%;filter:blur(90px);opacity:.38;animation:float 18s ease-in-out infinite}
        .b1{width:480px;height:480px;background:var(--blue);top:-120px;left:-100px}
        .b2{width:420px;height:420px;background:var(--pink);top:30%;right:-120px;animation-delay:-6s}
        .b3{width:380px;height:380px;background:var(--violet);bottom:-100px;left:30%;animation-delay:-11s}
        @keyframes float{50%{transform:translate(60px,-50px) scale(1.15)}}
        .grid-bg{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:48px 48px;-webkit-mask-image:radial-gradient(ellipse 80% 60% at 50% 0,#000 40%,transparent 100%);mask-image:radial-gradient(ellipse 80% 60% at 50% 0,#000 40%,transparent 100%)}

        nav.top{position:sticky;top:0;z-index:20;backdrop-filter:blur(14px);background:rgba(11,13,23,.65);border-bottom:1px solid var(--line)}
        nav.top .wrap{display:flex;align-items:center;justify-content:space-between;height:64px;gap:12px}
        .logo{font-weight:800;font-size:20px;font-family:'Inter',sans-serif}
        .logo span{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .nav-r{display:flex;gap:10px;align-items:center;font-size:14px}
        .nav-r .lbl-s{display:none}
        .pill{display:inline-block;border:1px solid var(--line);padding:6px 14px;border-radius:99px;color:var(--muted);transition:.25s;cursor:pointer;background:none}
        .pill:hover{color:var(--text);border-color:var(--blue)}
        .pill.lang{color:var(--text);font-family:'Inter',sans-serif}

        .hero{padding:90px 20px 70px;text-align:center}
        .badge{display:inline-flex;gap:8px;align-items:center;border:1px solid var(--line);background:rgba(22,26,51,.7);padding:6px 16px;border-radius:99px;font-size:14px;color:var(--muted)}
        .dot{width:8px;height:8px;border-radius:50%;background:#3ddc97;animation:pulse 2s infinite}
        @keyframes pulse{0%{box-shadow:0 0 0 0 rgba(61,220,151,.6)}70%{box-shadow:0 0 0 10px transparent}100%{box-shadow:0 0 0 0 transparent}}
        h1{font-size:clamp(30px,5.2vw,56px);font-weight:800;line-height:1.35;margin:22px 0 14px}
        .grad{background:var(--grad);background-size:200% auto;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shine 6s linear infinite}
        @keyframes shine{to{background-position:200% center}}
        .rot{display:inline-block;min-width:6ch;border-bottom:3px solid var(--pink);padding:0 6px;transition:opacity .3s}
        .lead{max-width:640px;margin:0 auto 32px;color:var(--muted);font-size:18px}
        .btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
        .btn{display:inline-block;padding:13px 28px;border-radius:14px;font-weight:700;transition:.25s;cursor:pointer;border:0}
        .btn.p{background:var(--grad);color:#fff;box-shadow:0 10px 30px -10px var(--pink)}
        .btn.p:hover{transform:translateY(-3px)}
        .btn.s{border:1px solid var(--line);background:rgba(22,26,51,.7);color:var(--text)}
        .btn.s:hover{border-color:var(--blue)}

        .me{display:block;width:100%;padding:30px 14px 44px}
        .frame{position:relative;width:min(100%,260px);aspect-ratio:4/5;margin-inline:auto}
        .about{display:grid;grid-template-columns:1fr auto;gap:60px;align-items:center;max-width:860px;margin:auto}
        .about.no-photo{grid-template-columns:1fr;text-align:center}
        .about.no-photo .about-text p{margin-inline:auto}
        .about-text h2{margin-bottom:10px}
        .about-text p{color:var(--muted);font-size:17px;margin-bottom:24px;max-width:480px}
        .about .me{width:300px;padding-inline:20px}
        .frame::before{content:"";position:absolute;inset:0;border-radius:130px 130px 26px 26px;padding:3px;background:var(--grad);-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask:linear-gradient(#000 0 0) content-box exclude,linear-gradient(#000 0 0);pointer-events:none;z-index:2}
        .photo{position:absolute;inset:0;border-radius:130px 130px 26px 26px;overflow:hidden}
        .photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 15%;display:block;transition:transform .8s}
        .frame:hover .photo img{transform:scale(1.04)}
        .ring{position:absolute;pointer-events:none}
        .ring.r1{inset:-12px;border-radius:142px 142px 38px 38px;border:1.5px solid rgba(155,107,255,.55);animation:ringp 4s ease-in-out infinite}
        .ring.r2{inset:-26px;border-radius:156px 156px 50px 50px;border:1px dashed rgba(255,95,168,.4);animation:ringp 4s ease-in-out -2s infinite}
        @keyframes ringp{50%{opacity:.35;transform:scale(1.015)}}
        .swoosh{position:absolute;left:-12%;width:124%;bottom:-38px;height:52px;pointer-events:none;overflow:visible}
        .swoosh path{fill:none;stroke-linecap:round;stroke-dasharray:700;stroke-dashoffset:700}
        .swoosh.in path{animation:draw 2.8s ease forwards}
        .swoosh.in path:nth-of-type(2){animation-delay:.5s}.swoosh.in path:nth-of-type(3){animation-delay:1s}
        @keyframes draw{to{stroke-dashoffset:0}}

        .marquee{overflow:hidden;border-block:1px solid var(--line);background:rgba(18,21,42,.6);padding:14px 0;direction:ltr;position:relative;z-index:2}
        .track{display:flex;gap:48px;width:max-content;animation:scroll 28s linear infinite;color:var(--muted);font-weight:600;white-space:nowrap}
        .track b{color:var(--pink);font-weight:400}
        @keyframes scroll{to{transform:translateX(-50%)}}

        section.wrap{padding-block:80px}
        .eyebrow{color:var(--pink);font-weight:700;font-size:14px}
        h2{font-size:clamp(26px,4vw,40px);font-weight:800;margin:6px 0 12px;line-height:1.4}
        .sub{color:var(--muted);max-width:640px}

        .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px;margin-top:36px}
        .card{background:linear-gradient(160deg,var(--card),var(--raise));border:1px solid var(--line);border-radius:20px;padding:26px;transition:.35s}
        .card:hover{transform:translateY(-6px);border-color:var(--violet)}
        .card .ic{font-size:30px;margin-bottom:10px}
        .card h3{font-size:18px;margin-bottom:6px}
        .card p{color:var(--muted);font-size:15px}

        .note{border:1px solid var(--line);border-radius:22px;padding:28px;background:linear-gradient(120deg,rgba(91,140,255,.1),rgba(255,95,168,.1));display:flex;gap:18px;align-items:flex-start}
        .note .ic{font-size:32px}
        .note h3{margin-bottom:4px}
        .note p{color:var(--muted)}

        /* projects */
        .proj{display:grid;grid-template-columns:1.1fr 1fr;gap:40px;align-items:center;margin-top:70px}
        .proj.alt .shot{order:2}
        .shot{perspective:1000px}
        .browser{background:var(--card);border:1px solid var(--line);border-radius:16px;overflow:hidden;box-shadow:0 30px 80px -30px rgba(91,140,255,.45);transition:transform .15s;transform-style:preserve-3d;direction:ltr;cursor:pointer}
        .bar{display:flex;gap:6px;padding:10px 14px;background:var(--raise);align-items:center}
        .bar i{width:10px;height:10px;border-radius:50%;background:#3a3f6b}
        .bar span{margin-inline-start:10px;font-size:11px;color:var(--muted);background:var(--bg);padding:2px 12px;border-radius:6px;font-family:'Inter',sans-serif}
        .screen{aspect-ratio:16/10;position:relative;overflow:hidden}
        .screen img{width:100%;height:100%;object-fit:cover;object-position:top;display:block}
        .sk-wrap{padding:16px;display:grid;gap:10px;height:100%}
        .sk{background:linear-gradient(90deg,#1d2245,#262c58,#1d2245);background-size:200% 100%;animation:sk 2.4s infinite;border-radius:8px}
        @keyframes sk{to{background-position:-200% 0}}
        .l-grid{grid-template-columns:repeat(3,1fr);grid-template-rows:30px 1fr 1fr}
        .l-grid .sk:first-child{grid-column:1/-1}
        .l-split{grid-template-columns:2fr 1fr;grid-template-rows:90px 1fr 1fr}
        .l-split .sk:first-child{grid-column:1/-1}.l-split .sk:nth-child(2){grid-row:2/4}
        .l-side{grid-template-columns:2fr 1fr;grid-template-rows:1fr 1fr 1fr}
        .l-side .sk:first-child{grid-row:1/4}
        .l-list{grid-template-rows:40px 1fr 1fr 1fr}
        .play{position:absolute;inset:0;display:grid;place-items:center;background:rgba(11,13,23,.35);opacity:0;transition:.3s}
        .browser:hover .play,.browser:focus-visible .play{opacity:1}
        .play b{width:64px;height:64px;border-radius:50%;background:var(--grad);display:grid;place-items:center;font-size:22px;color:#fff;box-shadow:0 0 40px var(--pink)}
        .tag{display:inline-block;font-size:12px;padding:2px 12px;border-radius:99px;border:1px solid var(--line);color:var(--blue);margin-bottom:10px}
        .proj h3{font-size:28px;margin-bottom:6px;font-weight:800}
        .proj p.d{color:var(--muted);margin-bottom:14px}
        .feats{list-style:none;display:grid;gap:8px;margin-bottom:18px}
        .feats li{display:flex;gap:10px;font-size:15px}
        .feats li::before{content:"✦";color:var(--pink)}
        .price-line{font-weight:700;margin-bottom:14px;color:var(--text)}
        .price-line em{font-style:normal;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .links{display:flex;gap:10px;flex-wrap:wrap}

        /* why */
        .why{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-top:10px}
        .box{border:1px solid var(--line);border-radius:26px;padding:34px;background:linear-gradient(165deg,var(--card),var(--raise));position:relative;overflow:hidden}
        .box::before{content:"";position:absolute;width:260px;height:260px;border-radius:50%;filter:blur(80px);opacity:.25;top:-100px;inset-inline-end:-80px;background:var(--blue)}
        .box.me-box::before{background:var(--pink)}
        .box h2{font-size:26px;position:relative}
        .box ul{list-style:none;display:grid;gap:18px;margin-top:22px;position:relative}
        .box li{padding-inline-start:30px;position:relative}
        .box li::before{content:"✓";position:absolute;inset-inline-start:0;top:2px;width:20px;height:20px;border-radius:50%;background:var(--grad);display:grid;place-items:center;font-size:12px;color:#fff}
        .box li b{display:block}
        .box li span{color:var(--muted);font-size:15px}

        /* price strip */
        .pricegrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:30px}
        .pcard{border:1px solid var(--line);border-radius:20px;padding:22px;background:var(--card);text-align:start;cursor:pointer;transition:.3s;display:block;width:100%}
        .pcard:hover{border-color:var(--pink);transform:translateY(-4px)}
        .pcard small{color:var(--muted)}
        .pcard strong{display:block;font-size:30px;line-height:1.3;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .pcard span{color:var(--muted);font-size:14px}
        a.pcard{text-decoration:none;color:inherit}
        .pcard .pt{display:block;font-size:16px;margin-bottom:4px}
        .pcard em{display:block;font-style:normal;color:var(--muted);font-size:13px;margin-top:8px;line-height:1.7}
        .num{font-family:'Inter',sans-serif;font-weight:600}
        .wa-note{margin-top:18px;color:var(--muted);font-size:14px}
        .wa-note a{color:var(--text);border-bottom:1px dashed var(--pink)}
        .custom{position:relative;overflow:hidden;text-align:center;border:1px dashed var(--line);border-radius:26px;padding:48px 24px;margin-top:70px;background:linear-gradient(140deg,rgba(91,140,255,.08),rgba(255,95,168,.08))}
        .custom>*{position:relative;z-index:1}
        .custom-note{color:var(--text)!important;font-size:14px!important}
        .pcard strong small,.pcard strong .cnt{font-size:inherit;color:transparent}
        .pcard strong small{font-size:16px;color:var(--muted);-webkit-text-fill-color:var(--muted)}
        .price-note{margin-top:20px;color:var(--muted);font-size:14px}

        .steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:18px;margin-top:36px}
        .step{border-top:2px solid var(--line);padding-top:18px}
        .step .n{font-weight:800;font-size:34px;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;font-family:'Inter',sans-serif;line-height:1.4}
        .step h3{font-size:17px;margin:4px 0}
        .step p{color:var(--muted);font-size:14px}

        .cta{text-align:center;border:1px solid var(--line);border-radius:28px;padding:60px 24px;background:radial-gradient(ellipse at top,rgba(155,107,255,.25),transparent 70%),var(--raise)}
        footer{padding:30px 0;color:var(--muted);text-align:center;font-size:14px;border-top:1px solid var(--line);position:relative;z-index:2}

        /* modal */
        .modal{position:fixed;inset:0;background:rgba(5,6,12,.88);display:none;z-index:50;padding:20px;overflow-y:auto}
        .modal.on{display:block}
        .mbox{width:min(900px,100%);margin:20px auto;background:var(--card);border:1px solid var(--line);border-radius:22px;position:relative;overflow:hidden}
        .mhead{padding:26px 28px 10px}
        .mhead h3{font-size:26px;font-weight:800}
        .x{position:absolute;top:12px;inset-inline-end:14px;width:38px;height:38px;border-radius:50%;border:1px solid var(--line);background:var(--raise);cursor:pointer;font-size:22px;line-height:1;z-index:3}
        .x:hover{border-color:var(--pink)}
        .tabs{display:flex;gap:8px;padding:0 28px 14px}
        .tabs button{border:1px solid var(--line);background:none;padding:5px 18px;border-radius:99px;color:var(--muted);cursor:pointer;-webkit-appearance:none;appearance:none;outline:none;transition:.25s}
        .tabs button:hover{color:var(--text);border-color:var(--blue)}
        .tabs button:focus-visible{box-shadow:0 0 0 2px var(--violet)}
        .tabs button.on{background:var(--grad);background-origin:border-box;background-repeat:no-repeat;color:#fff;border-color:transparent}
        .media{margin:0 28px;border-radius:14px;overflow:hidden;border:1px solid var(--line);background:#000;aspect-ratio:16/9;position:relative;direction:ltr}
        .media iframe{width:100%;height:100%;border:0;display:block}
        .media .slide{width:100%;height:100%;object-fit:contain;display:none}
        .media .slide.on{display:block}
        .media .nv{position:absolute;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;border:0;background:rgba(11,13,23,.75);color:#fff;font-size:22px;cursor:pointer}
        .media .nv.pv{left:10px}.media .nv.nx{right:10px}
        .pane{display:none}.pane.on{display:block}
        .vnote{margin:14px 28px 0}
        .vnote.on{display:flex;flex-wrap:wrap;gap:12px;align-items:center}
        .vpn{flex:1 1 100%;margin:0;background:rgba(255,200,87,.08);border:1px solid rgba(255,200,87,.35);color:#ffd98a;border-radius:12px;padding:9px 14px;font-size:13px;line-height:1.8}
        .vpn a{color:#fff;text-decoration:underline;white-space:nowrap}
        .mbody{padding:24px 28px 30px;display:grid;gap:22px}
        .mbody h4{font-size:15px;color:var(--pink);margin-bottom:6px}
        .mbody p{color:var(--muted)}
        .two{display:grid;grid-template-columns:1fr 1fr;gap:22px}
        .vhint{margin-top:16px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;border:1px dashed var(--line);border-radius:14px;padding:12px 16px;background:rgba(155,107,255,.07)}
        .vhint p{margin:0;font-size:14px;color:var(--muted);flex:1 1 260px}
        .mbody ul{list-style:none;display:grid;gap:7px}
        .mbody li{font-size:15px;display:flex;gap:8px;justify-content:space-between}
        .mbody .inc li{justify-content:flex-start}
        .mbody .inc li::before{content:"✓";color:#3ddc97}
        .mbody ul.add{display:flex;flex-wrap:wrap;gap:8px}
        .mbody .add li{border:1px dashed var(--line);border-radius:99px;padding:3px 14px;font-size:14px;color:var(--text);transition:.25s}
        .mbody .add li::before{content:"＋";color:var(--pink);margin-inline-end:6px}
        .mbody .add li:hover{border-color:var(--pink);transform:translateY(-2px)}
        .thumbs.pane.on{display:flex}
        .thumbs{gap:8px;padding:12px 28px 0;overflow-x:auto;direction:ltr}
        .thumbs button{flex:0 0 auto;width:84px;aspect-ratio:16/10;border-radius:8px;overflow:hidden;border:2px solid transparent;padding:0;cursor:pointer;opacity:.55;transition:.25s;background:none}
        .thumbs button.on,.thumbs button:hover{opacity:1;border-color:var(--pink)}
        .thumbs img{width:100%;height:100%;object-fit:cover;object-position:top;display:block}
        .pricebar{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;border:1px solid var(--line);border-radius:16px;padding:16px 20px;background:var(--raise)}
        .pricebar strong{font-size:24px;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .foot{font-size:13px;color:var(--muted)}

        /* mosaic of screenshots inside the browser frame */
        .mosaic{position:absolute;inset:0;padding:8px;display:grid;gap:8px;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(3,1fr)}
        .mosaic img{width:100%;height:100%;object-fit:cover;object-position:top;border-radius:9px;border:1px solid var(--line);transition:transform .45s,box-shadow .45s;cursor:pointer;min-height:0}
        .mosaic img:hover{transform:scale(1.05);z-index:2;box-shadow:0 14px 40px -10px rgba(0,0,0,.8),0 0 0 2px var(--pink)}
        .mosaic .m1{grid-area:1/1/3/3}.mosaic .m2{grid-area:1/3/2/4}.mosaic .m3{grid-area:1/4/3/5}
        .mosaic .m4{grid-area:2/3/3/4}.mosaic .m5{grid-area:3/1/4/3}.mosaic .m6{grid-area:3/3/4/5}
        .mosaic.n5 .m5{grid-area:3/1/4/5}
        .mosaic.n4 .m1{grid-area:1/1/4/3}.mosaic.n4 .m2{grid-area:1/3/2/5}.mosaic.n4 .m3{grid-area:2/3/4/4}.mosaic.n4 .m4{grid-area:2/4/4/5}
        .mosaic.n3 .m1{grid-area:1/1/4/3}.mosaic.n3 .m2{grid-area:1/3/3/5}.mosaic.n3 .m3{grid-area:3/3/4/5}
        .mosaic.n2 .m1{grid-area:1/1/4/4}.mosaic.n2 .m2{grid-area:1/4/4/5}
        .mosaic.n1 .m1{grid-area:1/1/4/5}
        /* big play button on the project frame */
        .vplay{position:absolute;inset:0;z-index:3;display:grid;place-items:center;pointer-events:none;background:radial-gradient(circle at center,rgba(11,13,23,.6),rgba(11,13,23,.1) 70%)}
        .vbtn{display:flex;flex-direction:column;align-items:center;gap:10px;pointer-events:auto;cursor:pointer;color:#fff;transition:transform .25s}
        .vbtn:hover{transform:scale(1.07)}
        .vbtn b{width:78px;height:78px;border-radius:50%;background:var(--grad);display:grid;place-items:center;padding-inline-start:4px;animation:ring 2.2s infinite}
        .vlabel{font-size:14px;font-weight:700;background:rgba(11,13,23,.8);border:1px solid var(--line);padding:4px 16px;border-radius:99px;white-space:nowrap}
        @keyframes ring{0%{box-shadow:0 0 0 0 rgba(255,95,168,.65),0 10px 40px rgba(255,95,168,.45)}70%{box-shadow:0 0 0 24px rgba(255,95,168,0),0 10px 40px rgba(255,95,168,.45)}100%{box-shadow:0 0 0 0 rgba(255,95,168,0),0 10px 40px rgba(255,95,168,.45)}}
        .pill.vid{background:var(--grad);border-color:transparent;color:#fff;font-weight:700;box-shadow:0 8px 24px -10px var(--pink)}
        .pill.vid:hover{color:#fff;border-color:transparent;transform:translateY(-2px)}
        .play{display:none}
        /* inline SVG icons (look the same on every phone, unlike text glyphs) */
        svg.pi{width:13px;height:13px;fill:currentColor;margin-inline-end:7px;vertical-align:-2px;flex:0 0 auto}
        svg.pi.st{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;margin-inline-end:8px;vertical-align:-3px}
        svg.ext{width:12px;height:12px;fill:none;stroke:currentColor;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round;margin-inline-start:5px;vertical-align:-1px}
        .pill.vid{display:inline-flex;align-items:center;justify-content:center}
        .vbtn b svg{width:30px;height:30px;fill:#fff;margin:0}

        /* hero with a live sample next to the headline */
        .hero{display:grid;grid-template-columns:1.02fr 1fr;gap:44px;align-items:center;text-align:start;padding:64px 20px 56px}
        .hero h1{font-size:clamp(28px,3.9vw,48px)}
        .hero .lead{margin:0 0 28px;max-width:520px}
        .hero .btns{justify-content:flex-start}
        .hero-shot{perspective:1000px}
        .badge .av{width:26px;height:26px;border-radius:50%;object-fit:cover;object-position:50% 18%;border:1.5px solid var(--violet)}

        /* highlight band with real facts */
        section.wrap.facts{padding-block:34px}
        .facts-in{display:grid;grid-template-columns:repeat(3,1fr);border:1px solid var(--line);border-radius:26px;background:linear-gradient(120deg,rgba(91,140,255,.16),rgba(155,107,255,.12) 50%,rgba(255,95,168,.16));padding:10px}
        .facts-in>div{padding:18px 22px;text-align:center}
        .facts-in>div+div{border-inline-start:1px solid var(--line)}
        .facts-in strong{display:block;font-size:34px;line-height:1.4;font-weight:800;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .facts-in strong small{font-size:16px;font-weight:600;-webkit-text-fill-color:var(--muted)}
        .facts-in span{color:var(--muted);font-size:14px}

        /* icon tiles instead of emoji */
        .card .ic{width:54px;height:54px;border-radius:16px;background:var(--grad);display:grid;place-items:center;margin-bottom:16px;box-shadow:0 10px 26px -12px var(--pink);font-size:0}
        .card:nth-child(2) .ic{filter:hue-rotate(35deg)}
        .card:nth-child(3) .ic{filter:hue-rotate(-30deg)}
        .card .ic svg{width:26px;height:26px;stroke:#fff;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}

        /* short inline note under the projects heading */
        .note-sm{margin-top:16px;max-width:720px;font-size:14px;color:var(--muted);border-inline-start:3px solid var(--violet);padding:6px 14px;background:rgba(155,107,255,.08);border-radius:6px 14px 14px 6px}
        .note-sm b{color:var(--text)}

        /* collapsible extra-costs box */
        details.sep summary{cursor:pointer;list-style:none;display:flex;align-items:center;justify-content:space-between;gap:14px}
        details.sep summary::-webkit-details-marker{display:none}
        details.sep .tg{flex:0 0 auto;display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line);border-radius:99px;padding:7px 18px;font-size:14px;font-weight:700;color:var(--text);background:rgba(22,26,51,.7);transition:.25s}
        details.sep .tg::after{content:"";width:8px;height:8px;border-right:2px solid var(--pink);border-bottom:2px solid var(--pink);transform:rotate(45deg) translateY(-2px);transition:transform .25s}
        details.sep summary:hover .tg{border-color:var(--pink)}
        details.sep[open] .tg::after{transform:rotate(-135deg) translateY(-2px)}
        details.sep .tg .t-hide{display:none}
        details.sep[open] .tg .t-show{display:none}
        details.sep[open] .tg .t-hide{display:inline}
        details.sep[open] summary{margin-bottom:14px}
        details.sep summary h3{margin:0}

        /* scroll progress + parallax */
        #prog{position:fixed;top:0;left:0;right:0;height:3px;background:var(--grad);transform-origin:0 50%;transform:scaleX(0);z-index:60}
        html[dir=rtl] #prog{transform-origin:100% 50%}
        .par{position:absolute;inset:0;will-change:transform}

        /* spotlight that follows the mouse */
        .spot{position:relative;overflow:hidden}
        .spot::after{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .3s;background:radial-gradient(320px circle at var(--mx,50%) var(--my,50%),rgba(155,107,255,.2),transparent 60%)}
        .spot:hover::after{opacity:1}
        .card .ic{display:grid;place-items:center;transition:transform .4s}
        .card:hover .ic{transform:rotate(-10deg) scale(1.25)}

        /* staggered entrance */
        @keyframes rise{from{opacity:0;transform:translateY(40px) scale(.96)}}
        .js .stagger:not(.in)>*{opacity:0}
        .stagger.in>*{animation:rise 1.3s cubic-bezier(.2,.7,.2,1) both;animation-delay:calc(var(--i,0) * 180ms)}
        .mosaic.stagger.in>img{animation-delay:calc(var(--i,0) * 220ms + 250ms)}
        .box.stagger.in>*{animation-delay:calc(var(--i,0) * 150ms)}

        /* steps: line draws itself */
        .step{position:relative}
        .step::after{content:"";position:absolute;top:-2px;inset-inline-start:0;height:2px;width:0;background:var(--grad);transition:width 1.8s ease;transition-delay:calc(var(--i,0) * .45s + .3s)}
        .steps.in .step::after{width:100%}
        .step .n{display:inline-block;transition:transform .4s}
        .step:hover .n{transform:scale(1.15) rotate(-4deg)}

        .sep{margin-top:28px;border:1px solid var(--line);border-radius:22px;padding:28px;background:linear-gradient(160deg,var(--card),var(--raise))}
        .sep h3{font-size:20px;margin:2px 0 6px}
        .sep .sub{margin-bottom:20px}
        .sep-cols{display:grid;grid-template-columns:1fr 1fr;gap:22px}
        .sep h4{font-size:15px;margin-bottom:8px;color:var(--pink)}
        .sep ul{list-style:none;display:grid;gap:8px}
        .sep li{display:flex;gap:8px;font-size:15px}
        .sep .in li::before{content:"✓";color:#3ddc97}
        .sep .out li::before{content:"";display:inline-block;width:13px;height:13px;flex:0 0 auto;background:var(--blue);-webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M7 17 17 7M8 7h9v9'/%3E%3C/svg%3E") center/contain no-repeat;mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M7 17 17 7M8 7h9v9'/%3E%3C/svg%3E") center/contain no-repeat}
        .sep .foot{margin-top:16px}
        /* price */
        .pbanner{margin-top:28px;border-radius:22px;padding:2px;background:linear-gradient(120deg,var(--blue),var(--pink),var(--violet),var(--blue));background-size:300% 100%;animation:shine 7s linear infinite}
        .pbanner>div{background:var(--raise);border-radius:20px;padding:22px 26px;display:flex;gap:16px;align-items:flex-start}
        .pbanner .ic{font-size:30px;animation:heart 1.8s ease-in-out infinite}
        @keyframes heart{50%{transform:scale(1.25)}}
        .pbanner h3{font-size:18px;margin-bottom:2px}
        .pbanner p{color:var(--muted);font-size:15px}
        .chip{display:inline-flex;gap:6px;margin-top:22px;border:1px solid var(--line);background:rgba(22,26,51,.7);padding:5px 16px;border-radius:99px;font-size:14px;color:var(--text);transition:.25s}
        .chip:hover{border-color:var(--pink)}

        /* CTA */
        .cta{position:relative;overflow:hidden}
        .cta>*{position:relative;z-index:1}
        .orb{position:absolute;border-radius:50%;filter:blur(40px);opacity:.5;animation:float 9s ease-in-out infinite}
        .orb.o1{width:160px;height:160px;background:var(--blue);top:-40px;inset-inline-start:8%}
        .orb.o2{width:200px;height:200px;background:var(--pink);bottom:-70px;inset-inline-end:10%;animation-delay:-4s}
        .btn.p.pulse{animation:glow 2.6s ease-in-out infinite}
        @keyframes glow{50%{box-shadow:0 10px 50px -4px var(--pink)}}
        .btn.p,.btn.s{background-origin:border-box}

        .js .reveal{opacity:0;transform:translateY(44px);transition:opacity 1.4s ease,transform 1.4s cubic-bezier(.2,.7,.2,1)}
        .js .reveal.in{opacity:1;transform:none}
        @media(max-width:820px){
            .about{grid-template-columns:1fr;text-align:center;gap:34px}
            .about .me{width:100%;max-width:300px;margin:auto;padding-bottom:50px}
            .about-text p{margin-inline:auto}
            .proj{grid-template-columns:1fr}.proj.alt .shot{order:0}
            .hero{padding-top:40px}  .note{flex-direction:column}.why,.two,.sep-cols{grid-template-columns:1fr}
            .nav-r .lbl-l{display:none}.nav-r .lbl-s{display:inline}
            .nav-r{gap:8px}.nav-r .pill{padding:7px 14px;font-size:13px}
        }
        @media(max-width:900px){
            .hero{grid-template-columns:1fr;text-align:center;gap:34px}
            .hero .lead{margin-inline:auto}
            .hero .btns{justify-content:center}
            .facts-in>div{padding:12px 6px}
            .facts-in strong{font-size:22px}
            .facts-in strong small{font-size:12px}
            .facts-in span{font-size:11.5px;display:block;line-height:1.6}
        }
        @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
    </style>
</head>
<body>
<div id="prog"></div>
<div class="bg"><div class="grid-bg"></div>
    <div class="par" data-s=".10"><div class="blob b1"></div></div>
    <div class="par" data-s=".22"><div class="blob b2"></div></div>
    <div class="par" data-s=".16"><div class="blob b3"></div></div>
</div>

<nav class="top"><div class="wrap">
        <a class="logo" href="{{ route('client') }}">Bita<span>Dev</span></a>
        <div class="nav-r">
            <a class="pill" href="{{ route('home') }}"><span class="lbl-l">{{ __('client.for_hiring') }}</span><span class="lbl-s">{{ __('client.for_hiring_short') }}</span></a>
            <a class="pill lang" href="{{ route('locale.switch', $other) }}">{{ strtoupper($other) }}</a>
        </div>
    </div></nav>

<header class="hero wrap">
    <div class="hero-text">
        <span class="badge">@if($hasPhoto)<img class="av" src="{{ asset($photo) }}" alt="" width="26" height="26">@endif<i class="dot"></i><span>{{ __('client.badge') }}</span></span>
        <h1>{{ __('client.hero_a') }}<br><span class="grad rot" id="rot">{{ __('client.words')[0] }}</span></h1>
        <p class="lead">{{ __('client.lead') }}</p>
        <div class="btns">
            <a class="btn p" href="#projects">{{ __('client.cta_projects') }}</a>
            <a class="btn s" href="#contact">{{ __('client.cta_contact') }}</a>
        </div>
        <a class="chip" href="#pricing">💚 {{ __('client.hero_chip') }}</a>
    </div>
    @if($heroItem)
        <div class="hero-shot">
            @include('partials.client-browser', ['it' => $heroItem, 'eager' => true])
        </div>
    @endif
</header>

<div class="marquee"><div class="track">
        @foreach([1, 2] as $_)
            @foreach(__('client.marquee') as $m)<span>{{ $m }}</span><b>✦</b>@endforeach
        @endforeach
    </div></div>

<section class="wrap facts reveal">
    <div class="facts-in stagger">
        <div><strong>{{ $num($items->count()) }}</strong><span>{{ __('client.fact_projects') }}</span></div>
        <div><strong><small>{{ __('client.from') }}</small> {{ $num($minPrice) }}</strong><span>{{ __('client.fact_price') }}</span></div>
        <div><strong>{{ __('client.fact_direct_v') }}</strong><span>{{ __('client.fact_direct') }}</span></div>
    </div>
</section>

<section class="wrap reveal">
    <div class="eyebrow">{{ __('client.what_eyebrow') }}</div>
    <h2>{{ __('client.what_title') }}</h2>
    <div class="cards stagger">
        @foreach(__('client.cards') as $ci => $c)
            <div class="card spot"><div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$ci] ?? $icons[0] !!}</svg></div><h3>{{ $c[1] }}</h3><p>{{ $c[2] }}</p></div>
        @endforeach
    </div>
</section>

<section class="wrap" id="projects">
    <div class="reveal">
        <div class="eyebrow">{{ __('client.proj_eyebrow') }}</div>
        <h2>{{ __('client.proj_title') }}</h2>
        <p class="sub">{{ __('client.proj_sub') }}</p>
        <p class="note-sm"><b>{{ __('client.note_title') }}</b> {{ __('client.note_text') }}</p>
    </div>

    @foreach($items as $i => $it)
        @php
            $d = $it['data']; $p = $it['project'];
            $title = $p?->title ?? ucfirst($it['slug']);
            $mos = array_slice($p?->screenshots ?? [], 0, 6);
            $hasVideo = $p && ($p->video_embed_url || $p->video_url);
            $frameTab = $hasVideo ? 'video' : (count($mos) ? 'images' : 'info');
        @endphp
        <article class="proj reveal {{ $i % 2 ? 'alt' : '' }}">
            <div class="shot">
                @include('partials.client-browser', ['it' => $it])
            </div>
            <div>
                <span class="tag">{{ $d['tag'][$l] }}</span>
                <h3>{{ $title }}</h3>
                <p class="d">{{ $d['summary'][$l] }}</p>
                <ul class="feats stagger">@foreach($d['features'][$l] as $f)<li>{{ $f }}</li>@endforeach</ul>
                <p class="price-line"><em>{{ __('client.from_price', ['price' => $num($d['price'])]) }}</em></p>
                <div class="links">
                    <button type="button" class="btn p" style="padding:9px 22px" data-open="{{ $it['slug'] }}" data-tab="info">{{ __('client.details_btn') }}</button>
                    @if($hasVideo)<button type="button" class="pill vid" data-open="{{ $it['slug'] }}" data-tab="video"><svg class="pi" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>{{ __('client.watch_video') }}</button>@endif
                    @if($p?->github_url)<a class="pill" href="{{ $p->github_url }}" target="_blank" rel="noopener">GitHub<svg class="ext" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a>@endif
                </div>
            </div>
        </article>
    @endforeach
</section>

<section class="wrap reveal" style="padding-top:0">
    <div class="custom">
        <span class="orb o1"></span><span class="orb o2"></span>
        <div class="eyebrow">{{ __('client.custom_eyebrow') }}</div>
        <h2>{{ __('client.custom_title') }}</h2>
        <p class="sub" style="margin:0 auto 24px">{{ __('client.custom_text') }}</p>
        <div class="btns">
            <a class="btn p" href="#contact">{{ __('client.custom_btn') }}</a>
            <a class="btn s" href="{{ $tg }}" target="_blank" rel="noopener">{{ __('client.custom_btn2') }}</a>
        </div>
    </div>
</section>

<section class="wrap reveal" id="about" style="padding-block:40px">
    <div class="about {{ $hasPhoto ? '' : 'no-photo' }}">
        <div class="about-text">
            <div class="eyebrow">{{ __('client.about_eyebrow') }}</div>
            <h2>{{ __('client.about_title') }}</h2>
            <p>{{ __('client.about_text') }}</p>
            <a class="btn p" href="#contact">{{ __('client.cta_contact') }}</a>
        </div>
        @if($hasPhoto)
            <div class="me">
                <div class="frame">
                    <span class="ring r1"></span><span class="ring r2"></span>
                    <div class="photo"><img src="{{ asset($photo) }}" alt="Bita" width="800" height="1000" loading="lazy"></div>
                    <svg class="swoosh" viewBox="0 0 500 60" preserveAspectRatio="none" aria-hidden="true">
                        <defs><linearGradient id="sw" x1="0" x2="1"><stop offset="0" stop-color="#5b8cff"/><stop offset=".5" stop-color="#9b6bff"/><stop offset="1" stop-color="#ff5fa8"/></linearGradient></defs>
                        <path d="M0 18 Q125 -8 250 18 T500 18" stroke="url(#sw)" stroke-width="3"/>
                        <path d="M20 34 Q145 8 270 34 T490 34" stroke="url(#sw)" stroke-width="2" opacity=".7"/>
                        <path d="M50 50 Q170 28 290 50 T470 50" stroke="url(#sw)" stroke-width="1.5" opacity=".45"/>
                    </svg>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="wrap reveal">
    <div class="why">
        <div class="box spot">
            <div class="eyebrow">{{ __('client.why_site_eyebrow') }}</div>
            <h2>{{ __('client.why_site_title') }}</h2>
            <ul class="stagger">@foreach(__('client.why_site_items') as $w)<li><b>{{ $w[0] }}</b><span>{{ $w[1] }}</span></li>@endforeach</ul>
        </div>
        <div class="box me-box spot">
            <div class="eyebrow">{{ __('client.why_me_eyebrow') }}</div>
            <h2>{{ __('client.why_me_title') }}</h2>
            <ul class="stagger">@foreach(__('client.why_me_items') as $w)<li><b>{{ $w[0] }}</b><span>{{ $w[1] }}</span></li>@endforeach</ul>
        </div>
    </div>
</section>

<section class="wrap reveal" id="pricing" style="padding-top:20px">
    <div class="eyebrow">{{ __('client.price_eyebrow') }}</div>
    <h2>{{ __('client.price_title') }}</h2>
    <p class="sub">{{ __('client.price_text') }}</p>
    <div class="pricegrid stagger">
        @foreach($pricing as $pc)
            @php $inner = '<b class="pt">' . e($pc['label'][$l]) . '</b><strong><small>' . e(__('client.from')) . '</small> <span class="cnt" data-count="' . $pc['price'] . '">' . $num($pc['price']) . '</span></strong><span>' . e(__('client.million_toman')) . '</span><em>' . e($pc['desc'][$l]) . '</em>'; @endphp
            @if($pc['open'])
                <button type="button" class="pcard spot" data-open="{{ $pc['open'] }}" data-tab="info">{!! $inner !!}</button>
            @else
                <a class="pcard spot" href="#contact">{!! $inner !!}</a>
            @endif
        @endforeach
    </div>
    <div class="pbanner"><div><span class="ic">💚</span><div><h3>{{ __('client.price_banner_title') }}</h3><p>{{ __('client.price_banner_text') }}</p></div></div></div>
    <details class="sep reveal">
        <summary><div><div class="eyebrow">{{ __('client.sep_eyebrow') }}</div>
        <h3>{{ __('client.sep_title') }}</h3></div><span class="tg"><span class="t-show">{{ __('client.sep_show') }}</span><span class="t-hide">{{ __('client.sep_hide') }}</span></span></summary>
        <p class="sub">{{ __('client.sep_text') }}</p>
        <div class="sep-cols">
            <div class="in"><h4>{{ __('client.sep_in_title') }}</h4><ul>@foreach(__('client.sep_in') as $x)<li>{{ $x }}</li>@endforeach</ul></div>
            <div class="out"><h4>{{ __('client.sep_out_title') }}</h4><ul>@foreach(__('client.sep_out') as $x)<li>{{ $x }}</li>@endforeach</ul></div>
        </div>
        <p class="foot">{{ __('client.sep_note') }}</p>
    </details>
   {{-- <p class="price-note">{{ __('client.price_note') }}</p> --}}
</section>

<section class="wrap reveal">
    <div class="eyebrow">{{ __('client.steps_eyebrow') }}</div>
    <h2>{{ __('client.steps_title') }}</h2>
    <div class="steps stagger">
        @foreach(__('client.steps') as $n => $s)
            <div class="step"><div class="n">{{ $num('0' . ($n + 1)) }}</div><h3>{{ $s[0] }}</h3><p>{{ $s[1] }}</p></div>
        @endforeach
    </div>
</section>

<section class="wrap reveal" id="contact">
    <div class="cta">
        <span class="orb o1"></span><span class="orb o2"></span>
        <h2>{{ __('client.cta_title') }}</h2>
        <p class="sub" style="margin:0 auto 26px">{{ __('client.cta_text') }}</p>
        <div class="btns">
            <a class="btn p pulse" href="{{ $tel }}">📞 {{ __('client.call') }} <span dir="ltr" class="num">{{ $contact['phone_label'] }}</span></a>
            <a class="btn s" href="{{ $tg }}" target="_blank" rel="noopener">{{ __('client.telegram') }}</a>
            <a class="btn s" href="{{ $mail }}">{{ __('client.email') }}</a>
        </div>
        <p class="wa-note">{{ __('client.whatsapp_note') }} <a href="{{ $wa }}" target="_blank" rel="noopener">{{ __('client.whatsapp_link') }}</a></p>
    </div>
</section>

<footer>© {{ date('Y') }} BitaDev · bitadev.pro · {{ __('client.footer') }}</footer>

{{-- ===== modals ===== --}}
@foreach($items as $it)
    @php
        $d = $it['data']; $p = $it['project'];
        $title = $p?->title ?? ucfirst($it['slug']);
        $embed = $p?->video_embed_url;
        $vurl = $p?->video_url;
        $shots = $p?->screenshots ?? [];
        $hasVideo = $embed || $vurl;
    @endphp
    <div class="modal" id="m-{{ $it['slug'] }}" role="dialog" aria-modal="true" aria-label="{{ $title }}">
        <div class="mbox">
            <button type="button" class="x" data-close aria-label="{{ __('client.close') }}">×</button>
            <div class="mhead"><span class="tag">{{ $d['tag'][$l] }}</span><h3>{{ $title }}</h3></div>

            @if($hasVideo || count($shots))
                <div class="tabs">
                    @if($hasVideo)<button type="button" data-tab="video">{{ __('client.modal_video') }}</button>@endif
                    @if(count($shots))<button type="button" data-tab="images">{{ __('client.modal_images') }}</button>@endif
                </div>
                @if($hasVideo)
                    <div class="media pane" data-pane="video">
                        @if($embed)
                            <iframe data-src="{{ $embed }}" allowfullscreen loading="lazy" title="{{ $title }}"></iframe>
                        @else
                            <div style="display:grid;place-items:center;height:100%"><a class="btn p" href="{{ $vurl }}" target="_blank" rel="noopener">{{ __('client.modal_watch_external') }}</a></div>
                        @endif
                    </div>
                @endif
                @if($hasVideo)
                    <div class="vnote pane" data-pane="video">
                        @if(str_contains((string) $embed, 'aparat.com'))
                            <p class="vpn">{{ __('client.vpn_note') }} <a href="{{ $vurl }}" target="_blank" rel="noopener">{{ __('client.open_aparat') }}<svg class="ext" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a></p>
                        @endif
                        @if(count($shots))<button type="button" class="btn s" style="padding:9px 22px" data-goto="images"><svg class="pi st" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><circle cx="9" cy="10" r="1.6"/><path d="m21 16-5-5L7 20"/></svg>{{ __('client.view_images') }}</button>@endif
                    </div>
                @endif
                @if(count($shots))
                    <div class="media pane" data-pane="images">
                        @foreach($shots as $k => $shot)
                            <img class="slide {{ $k === 0 ? 'on' : '' }}" src="{{ asset('images/projects/' . $shot) }}" alt="{{ $title }} {{ $k + 1 }}" loading="lazy">
                        @endforeach
                        @if(count($shots) > 1)
                            <button type="button" class="nv pv" aria-label="{{ __('client.prev') }}">‹</button>
                            <button type="button" class="nv nx" aria-label="{{ __('client.next') }}">›</button>
                        @endif
                    </div>
                    @if(count($shots) > 1)
                        <div class="thumbs pane" data-pane="images">
                            @foreach($shots as $k => $shot)
                                <button type="button" class="{{ $k === 0 ? 'on' : '' }}" data-go="{{ $k }}"><img src="{{ asset('images/projects/' . $shot) }}" alt="" loading="lazy"></button>
                            @endforeach
                        </div>
                    @endif
                @endif
            @endif

            <div class="mbody">
                <div><h4>{{ __('client.modal_about') }}</h4><p>{{ $d['details'][$l] }}</p></div>
                <div>
                    <h4>{{ __('client.modal_included') }}</h4>
                    <ul class="inc">@foreach($d['included'][$l] as $x)<li>{{ $x }}</li>@endforeach</ul>
                    @if($hasVideo)
                        <div class="vhint">
                            <p>{{ __('client.modal_video_hint') }}</p>
                            <button type="button" class="pill vid" data-goto="video"><svg class="pi" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>{{ __('client.watch_video') }}</button>
                        </div>
                    @endif
                </div>
                <div class="pricebar">
                    <div><div class="foot">{{ __('client.modal_base') }}</div><strong>{{ $num($d['price']) }} {{ __('client.million_toman') }}</strong></div>
                    <a class="btn p" href="#contact" data-close>{{ __('client.modal_ask') }}</a>
                </div>
                <p class="foot custom-note">{{ __('client.modal_custom_note') }}</p>
            </div>
        </div>
    </div>
@endforeach

<script>
    (function () {
        var isFa = document.documentElement.lang === 'fa';
        var faDigits = '۰۱۲۳۴۵۶۷۸۹';
        function fmt(n) { return isFa ? String(n).replace(/\d/g, function (d) { return faDigits[d]; }) : String(n); }

        // rotating word in hero
        var words = @json(__('client.words'));
        var rot = document.getElementById('rot'), wi = 0;
        if (rot) setInterval(function () {
            rot.style.opacity = 0;
            setTimeout(function () { wi = (wi + 1) % words.length; rot.textContent = words[wi]; rot.style.opacity = 1; }, 300);
        }, 2800);

        // stagger index for children
        document.querySelectorAll('.stagger').forEach(function (g) {
            Array.prototype.forEach.call(g.children, function (c, i) { c.style.setProperty('--i', i); });
        });

        // count-up for prices
        function countUp(el) {
            var to = parseFloat(el.dataset.count), t0 = null, dur = 1200;
            function tick(t) {
                if (!t0) t0 = t;
                var p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
                el.textContent = fmt(Math.round(to * e));
                if (p < 1) requestAnimationFrame(tick);
            }
            el.textContent = fmt(0); requestAnimationFrame(tick);
        }

        // reveal on scroll
        var els = document.querySelectorAll('.reveal, .stagger');
        function show(e) {
            e.classList.add('in');
            e.querySelectorAll('.cnt').forEach(countUp);
        }
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (es) {
                es.forEach(function (e) { if (e.isIntersecting) { show(e.target); io.unobserve(e.target); } });
            }, { threshold: .15, rootMargin: '0px 0px -14% 0px' });
            els.forEach(function (e) { io.observe(e); });
        } else { els.forEach(show); }

        // the colored lines under the photo draw only once they are fully on screen
        var sw = document.querySelector('.swoosh');
        if (sw) {
            if ('IntersectionObserver' in window) {
                var so = new IntersectionObserver(function (es) {
                    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); so.unobserve(e.target); } });
                }, { threshold: 1, rootMargin: '0px 0px -8% 0px' });
                so.observe(sw);
            } else { sw.classList.add('in'); }
        }

        // scroll progress + parallax blobs
        var prog = document.getElementById('prog'), pars = document.querySelectorAll('.par'), ticking = false;
        function onScroll() {
            var h = document.documentElement.scrollHeight - window.innerHeight, y = window.scrollY;
            if (prog) prog.style.transform = 'scaleX(' + (h > 0 ? y / h : 0) + ')';
            var pr = h > 0 ? y / h : 0;
            // the glows drift gently but always stay on screen (they used to scroll away)
            pars.forEach(function (p, i) {
                var s = parseFloat(p.dataset.s);
                p.style.transform = 'translate(' + (Math.cos(pr * 6.28 * 1.5 + i * 2) * 90 * s * 5) + 'px,' + (Math.sin(pr * 6.28 * 2 + i * 2) * 120 * s * 5) + 'px)';
            });
            ticking = false;
        }
        window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
        onScroll();

        // spotlight follows the mouse
        document.querySelectorAll('.spot').forEach(function (el) {
            el.addEventListener('mousemove', function (e) {
                var r = el.getBoundingClientRect();
                el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                el.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });

        // 3D tilt on the project frames
        document.querySelectorAll('.tilt').forEach(function (el) {
            el.addEventListener('mousemove', function (e) {
                var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
                el.style.transform = 'rotateY(' + x * 8 + 'deg) rotateX(' + (-y * 8) + 'deg)';
            });
            el.addEventListener('mouseleave', function () { el.style.transform = ''; });
        });

        // modals
        var current = null;
        function setTab(m, tab) {
            var panes = m.querySelectorAll('[data-pane]'), tabs = m.querySelectorAll('.tabs button');
            if (!panes.length) return;
            var names = Array.prototype.map.call(panes, function (p) { return p.dataset.pane; });
            if (names.indexOf(tab) === -1) tab = names[0];
            panes.forEach(function (p) {
                var on = p.dataset.pane === tab;
                p.classList.toggle('on', on);
                var f = p.querySelector('iframe');
                if (f) { if (on) { if (!f.getAttribute('src')) f.src = f.dataset.src; } else { f.removeAttribute('src'); } }
            });
            tabs.forEach(function (b) { b.classList.toggle('on', b.dataset.tab === tab); });
        }
        function openModal(slug, tab, idx) {
            var m = document.getElementById('m-' + slug); if (!m) return;
            current = m; m.classList.add('on'); document.body.classList.add('lock');
            if (tab === 'info') tab = m.querySelector('[data-pane="video"]') ? 'video' : 'images';
            setTab(m, tab);
            if (idx !== undefined && m._go) m._go(idx);
            m.scrollTop = 0;
        }
        function closeModal() {
            if (!current) return;
            current.querySelectorAll('iframe').forEach(function (f) { f.removeAttribute('src'); });
            current.classList.remove('on'); document.body.classList.remove('lock'); current = null;
        }
        document.querySelectorAll('[data-open]').forEach(function (b) {
            function go(e) {
                var i = e && e.target && e.target.dataset ? e.target.dataset.idx : undefined;
                // only a click on an actual screenshot opens the screenshots; anything else shows the video first
                openModal(b.dataset.open, i !== undefined ? 'images' : b.dataset.tab, i !== undefined ? parseInt(i, 10) : undefined);
            }
            b.addEventListener('click', go);
            b.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } });
        });
        document.querySelectorAll('.modal').forEach(function (m) {
            m.addEventListener('click', function (e) { if (e.target === m || e.target.hasAttribute('data-close')) closeModal(); });
            m.querySelectorAll('.tabs button').forEach(function (b) { b.addEventListener('click', function () { setTab(m, b.dataset.tab); }); });
            m.querySelectorAll('[data-goto]').forEach(function (b) { b.addEventListener('click', function () { setTab(m, b.dataset.goto); var t = m.querySelector('.tabs'); if (t && t.scrollIntoView) t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }); });
            var slides = m.querySelectorAll('.slide'), thumbs = m.querySelectorAll('.thumbs button'), idx = 0;
            m._go = function (n) {
                if (!slides.length) return;
                slides[idx].classList.remove('on'); if (thumbs[idx]) thumbs[idx].classList.remove('on');
                idx = (n + slides.length) % slides.length;
                slides[idx].classList.add('on'); if (thumbs[idx]) thumbs[idx].classList.add('on');
            };
            m._step = function (d) { m._go(idx + d); };
            var nx = m.querySelector('.nx'), pv = m.querySelector('.pv');
            if (nx) nx.addEventListener('click', function () { m._go(idx + 1); });
            if (pv) pv.addEventListener('click', function () { m._go(idx - 1); });
            thumbs.forEach(function (t) { t.addEventListener('click', function () { m._go(parseInt(t.dataset.go, 10)); }); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
            if (current && current._step) {
                if (e.key === 'ArrowRight') current._step(1);
                if (e.key === 'ArrowLeft') current._step(-1);
            }
        });
    })();
</script>
</body>
</html>
