<!DOCTYPE html>
@php
    $allowedThemes = array_map(fn ($i) => 'theme-' . $i, range(1, 10));
    $requestedTheme = request('theme');
    $theme = in_array($requestedTheme, $allowedThemes, true)
        ? $requestedTheme
        : (in_array($customer->theme, $allowedThemes, true) ? $customer->theme : 'theme-1');

    $imageUrl = function ($path) {
        if (!$path) return null;
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) return $path;
        if (\Illuminate\Support\Str::startsWith($path, 'storage/')) return asset($path);
        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $profileImage = $imageUrl($customer->photo) ?: asset('images/default-profile.png');
    $primaryMobile = $customer->user?->mobile ?: $customer->mobile2;
    $whatsappNumber = preg_replace('/\D+/', '', $customer->whatsapp ?: $primaryMobile ?: '');

    $vcardNameParts = explode(' ', trim($customer->owner_name ?: $customer->business_name), 2);
    $lastName = $vcardNameParts[1] ?? '';
    $firstName = $vcardNameParts[0] ?? '';

    $vcardLines = [
        'BEGIN:VCARD',
        'VERSION:3.0',
        'N:' . $lastName . ';' . $firstName . ';;;',
        'FN:' . ($customer->owner_name ?: $customer->business_name),
        'ORG:' . $customer->business_name,
    ];
    if ($primaryMobile) {
        $vcardLines[] = 'TEL:' . $primaryMobile;
    }
    if ($customer->mail) {
        $vcardLines[] = 'EMAIL:' . $customer->mail;
    }
    $vcardLines[] = 'END:VCARD';
    $vcardHref = 'data:text/vcard;charset=utf-8,' . rawurlencode(implode("\r\n", $vcardLines));

    $videoEmbedUrl = function ($url) {
        if (!$url) return null;
        if (str_contains($url, 'youtube.com/embed/')) return $url;
        $host = parse_url($url, PHP_URL_HOST) ?: '';
        $path = parse_url($url, PHP_URL_PATH) ?: '';
        $query = [];
        parse_str(parse_url($url, PHP_URL_QUERY) ?: '', $query);
        $id = $query['v'] ?? (str_contains($host, 'youtu.be') ? trim($path, '/') : null);
        return $id ? 'https://www.youtube.com/embed/' . $id : $url;
    };
@endphp
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $customer->business_name }} - Digital Card</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- html2canvas Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --primary: #0284c7;
            --bg: #0f172a;
            --card-bg: #1e293b;
            --text: #f8fafc;
            --accent: #38bdf8;
            --muted: #94a3b8;
        }

        /* 10 Dynamic Premium Themes */
        .theme-1 { --primary: #0284c7; --bg: #0f172a; --card-bg: #1e293b; --text: #f8fafc; --accent: #38bdf8; }
        .theme-2 { --primary: #059669; --bg: #064e3b; --card-bg: #047857; --text: #ecfdf5; --accent: #34d399; }
        .theme-3 { --primary: #d97706; --bg: #451a03; --card-bg: #78350f; --text: #fffbeb; --accent: #fbbf24; }
        .theme-4 { --primary: #dc2626; --bg: #450a0a; --card-bg: #991b1b; --text: #fef2f2; --accent: #f87171; }
        .theme-5 { --primary: #7c3aed; --bg: #2e1065; --card-bg: #5b21b6; --text: #faf5ff; --accent: #c084fc; }
        .theme-6 { --primary: #0d9488; --bg: #115e59; --card-bg: #134e4a; --text: #ccfbf1; --accent: #2dd4bf; }
        .theme-7 { --primary: #e11d48; --bg: #4c0519; --card-bg: #881337; --text: #fff1f2; --accent: #fb7185; }
        .theme-8 { --primary: #4f46e5; --bg: #1e1b4b; --card-bg: #312e81; --text: #eef2ff; --accent: #818cf8; }
        .theme-9 { --primary: #ea580c; --bg: #431407; --card-bg: #7c2d12; --text: #fff7ed; --accent: #fb923c; }
        .theme-10 { --primary: #16a34a; --bg: #14532d; --card-bg: #166534; --text: #f0fdf4; --accent: #4ade80; }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        body { background-color: var(--bg); color: var(--text); display: flex; justify-content: center; padding-top: 95px; padding-bottom: 30px; }

        .card-container { width: 100%; max-width: 480px; background-color: var(--card-bg); border-radius: 0 0 20px 20px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.5); position: relative; }

        /* FIXED NAVBAR */
        .fixed-header-wrapper { position: fixed; top: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 480px; z-index: 1000; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        .nav-bar { background: rgba(15, 23, 42, 0.96); backdrop-filter: blur(8px); display: flex; overflow-x: auto; padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.1); gap: 12px; scrollbar-width: none; }
        .nav-bar::-webkit-scrollbar { display: none; }
        .nav-bar a { color: var(--text); text-decoration: none; font-size: 13px; font-weight: 500; white-space: nowrap; padding: 4px 10px; border-radius: 20px; transition: 0.3s; }
        .nav-bar a:hover { background: var(--primary); color: #fff; }

        .top-utility-bar { display: flex; justify-content: space-between; align-items: center; padding: 8px 18px; background: #0b1329; font-size: 12px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .lang-btn { color: var(--accent); text-decoration: none; font-weight: 600; margin-left: 8px; }

        /* HOME SECTION & PROFILE OVERLAY */
        #home { text-align: center; padding-bottom: 25px; position: relative; }
        .hero-banner { height: 160px; background: linear-gradient(135deg, var(--primary), var(--accent)); position: relative; z-index: 1; }
        .profile-img-container { position: relative; z-index: 2; margin-top: -65px; display: inline-block; }

        .profile-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 4px solid var(--card-bg);
            object-fit: cover;
            object-position: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
            background-color: var(--card-bg);
        }

        .hero-content { position: relative; z-index: 2; }
        .hero-title { font-size: 24px; font-weight: 700; margin-top: 10px; }
        .hero-subtitle { color: var(--accent); font-size: 14px; font-weight: 500; }
        .hero-tagline { font-size: 12px; color: var(--muted); margin: 6px 20px 15px 20px; }

        .cta-btns { display: flex; justify-content: center; gap: 10px; margin-bottom: 10px; flex-wrap: wrap; padding: 0 15px; }
        .btn-action { background: var(--primary); color: #fff; border: none; padding: 10px 16px; border-radius: 30px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: 0.3s; }
        .btn-action:hover { opacity: 0.9; transform: translateY(-2px); }
        .btn-outline { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); }

        /* HIGH-RES DOWNLOAD BUTTON */
        .btn-download-wrapper { padding: 0 15px; margin-top: 5px; }
        .btn-download-card { width: 100%; background: linear-gradient(45deg, var(--primary), var(--accent)); color: #fff; border: none; padding: 12px; border-radius: 30px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.3); transition: 0.3s; }
        .btn-download-card:hover { transform: translateY(-2px); opacity: 0.95; }

        .social-row { display: flex; justify-content: center; gap: 15px; margin-top: 15px; }
        .social-icon { width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: var(--text); text-decoration: none; transition: 0.3s; }
        .social-icon:hover { background: var(--primary); transform: scale(1.1); }

        /* SECTIONS */
        .section { padding: 25px 20px; border-top: 1px solid rgba(255,255,255,0.08); }
        .section-title { font-size: 18px; font-weight: 600; margin-bottom: 18px; color: var(--accent); border-left: 4px solid var(--primary); padding-left: 10px; display: flex; align-items: center; gap: 8px; }

        .theme-selector { background: rgba(0,0,0,0.2); padding: 12px; border-radius: 12px; margin-bottom: 20px; }
        .theme-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-top: 8px; }
        .theme-btn { height: 30px; border-radius: 6px; text-align: center; line-height: 30px; font-size: 11px; font-weight: bold; text-decoration: none; color: #fff; border: 1px solid rgba(255,255,255,0.2); }

        .services-list { display: flex; flex-direction: column; gap: 12px; }
        .service-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06); padding: 14px; border-radius: 12px; display: flex; gap: 14px; align-items: flex-start; }
        .service-icon { background: var(--primary); color: #fff; width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .service-info h4 { font-size: 15px; font-weight: 600; margin-bottom: 3px; }
        .service-info p { font-size: 12px; color: var(--muted); line-height: 1.4; }

        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .gallery-item img { width: 100%; height: 95px; object-fit: cover; border-radius: 10px; }

        .video-grid { display: flex; flex-direction: column; gap: 15px; }
        .video-card iframe { width: 100%; height: 210px; border-radius: 12px; border: none; }

        /* WEBSITE THEME FOOTER STYLING (#contact) */
        .website-theme-footer {
            background-color: var(--primary);
            color: #ffffff;
            padding: 30px 20px 25px 20px;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            margin-top: 20px;
        }

        .ws-footer-title {
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
            margin-bottom: 20px;
        }

        .ws-action-pills {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .ws-pill-btn {
            background: rgba(0, 0, 0, 0.4);
            color: #ffffff;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .ws-pill-btn:hover { background: rgba(255, 255, 255, 0.2); }

        .ws-footer-details {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
        }

        .ws-detail-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .ws-detail-icon {
            width: 36px;
            height: 36px;
            background: #ffffff;
            color: var(--primary);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .ws-detail-text {
            font-size: 13px;
            line-height: 1.5;
            color: #ffffff;
            word-break: break-word;
        }

        .ws-social-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .ws-social-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .ws-social-btn:hover { background: #ffffff; color: var(--primary); }

        /* EXACT DOWNLOAD CANVAS STYLING */
        .card-export-wrapper { position: absolute; left: -9999px; top: -9999px; }
        .vcard-exact-template {
            width: 440px;
            height: 750px;
            background-color: #ffffff;
            color: #333333;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .vc-top-curve-area {
            background-color: var(--primary);
            height: 200px;
            position: relative;
            text-align: center;
        }

        .vc-profile-circle-wrap {
            position: absolute;
            left: 50%;
            bottom: -65px;
            transform: translateX(-50%);
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: #ffffff;
            padding: 5px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
            box-sizing: border-box;
            z-index: 10;
        }

        .vc-profile-img-inner {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 4px solid var(--primary);
            background-color: #ffffff;
            box-sizing: border-box;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vc-profile-img-inner img {
            width: 100% !important;
            height: 100% !important;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover !important;
            object-position: center top !important;
            display: block !important;
            border-radius: 50% !important;
        }

        .vc-middle-content {
            padding: 72px 20px 5px 20px;
            text-align: center;
            background-color: #ffffff;
        }

        .vc-owner-main-name {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .vc-owner-subtitle {
            font-size: 11px;
            color: #64748b;
            font-weight: 500;
            margin-top: 2px;
            margin-bottom: 8px;
        }

        .vc-company-header-title {
            font-size: 32px;
            font-weight: 700;
            text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            margin-top: 8px;
            margin-bottom: 8px;
        }

        .vc-features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px 20px;
            margin: 12px auto 18px auto;
            text-align: left;
            padding: 0 35px;
            width: 100%;
            box-sizing: border-box;
        }

        .vc-feature-item {
            font-size: 13px;
            color: #1e293b;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .vc-feature-item i {
            color: var(--primary);
            font-size: 13px;
        }

        .vc-bottom-theme-footer {
            background-color: var(--primary);
            color: #ffffff;
            padding: 22px 25px 18px 25px;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            box-sizing: border-box;
        }

        .vc-footer-info-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
        }

        .vc-footer-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .vc-footer-icon-box {
            width: 30px;
            height: 30px;
            background: #ffffff;
            color: var(--primary);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .vc-footer-text {
            font-size: 11.5px;
            color: #ffffff;
            font-weight: 500;
            line-height: 1.3;
        }

        .vc-footer-socials {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .vc-social-dot {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(255,255,255,0.25);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

/* INQUIRY MODAL */
.inquiry-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    background: rgba(0, 0, 0, 0.75);
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.inquiry-modal-content {
    width: 100%;
    max-width: 420px;
    background: var(--card-bg);
    color: var(--text);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 18px;
    padding: 22px;
    position: relative;
    box-shadow: 0 15px 40px rgba(0,0,0,0.5);
}

.inquiry-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.inquiry-modal-header h3 {
    color: var(--accent);
    font-size: 18px;
}

.inquiry-close {
    background: transparent;
    border: none;
    color: var(--text);
    font-size: 25px;
    cursor: pointer;
}

.inquiry-field {
    margin-bottom: 14px;
}

.inquiry-field label {
    display: block;
    font-size: 13px;
    margin-bottom: 6px;
}

.inquiry-field input,
.inquiry-field textarea {
    width: 100%;
    padding: 11px;
    border-radius: 9px;
    border: 1px solid rgba(255,255,255,0.2);
    background: rgba(0,0,0,0.2);
    color: var(--text);
    outline: none;
    font-size: 13px;
}

.inquiry-field textarea {
    min-height: 90px;
    resize: vertical;
}

.inquiry-submit {
    width: 100%;
    border: none;
    padding: 12px;
    border-radius: 25px;
    background: var(--primary);
    color: white;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.inquiry-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.inquiry-status {
    font-size: 13px;
    margin-bottom: 12px;
    display: none;
}

    </style>
</head>
<body class="{{ $theme }}">

<!-- FIXED NAVBAR & LANGUAGE -->
<div class="fixed-header-wrapper">
    <nav class="nav-bar">
        <a href="#home"><i class="fa-solid fa-house"></i> होम</a>
        <a href="#about"><i class="fa-solid fa-user"></i> आमच्याबद्दल</a>
        <a href="#services"><i class="fa-solid fa-briefcase"></i> सेवा व पॅकेजेस</a>
        <a href="#gallery"><i class="fa-solid fa-images"></i> गॅलरी</a>
        <a href="#videos"><i class="fa-solid fa-video"></i> व्हिडिओ</a>
        <a href="#contact"><i class="fa-solid fa-envelope"></i> संपर्क</a>
    </nav>
    <div class="top-utility-bar">
        <span><i class="fa-solid fa-globe"></i> Language:</span>
        <div>
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'marathi', 'theme' => $theme]) }}" class="lang-btn">मराठी</a> |
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'english', 'theme' => $theme]) }}" class="lang-btn">English</a>
        </div>
    </div>
</div>

<div class="card-container">

    <!-- 1. HOME SECTION -->
    <section id="home">
        <div class="hero-banner"></div>
        <div class="profile-img-container">
            <img src="{{ $profileImage }}" alt="{{ $customer->business_name }}" class="profile-img" crossorigin="anonymous">
        </div>

        <div class="hero-content">
            <h1 class="hero-title">{{ $customer->business_name }}</h1>
            <p class="hero-subtitle">
                {{ $customer->owner_name }}@if($customer->designation) ({{ $customer->designation }})@endif
            </p>
            @if($customer->tagline)
                <p class="hero-tagline">{{ $customer->tagline }}</p>
            @endif

            <!-- Actions: Save & Share -->
            <div class="cta-btns">
                <a href="{{ $vcardHref }}" download="{{ \Illuminate\Support\Str::slug($customer->business_name) }}_Contact.vcf" class="btn-action">
                    <i class="fa-solid fa-address-book"></i> संपर्क सेव्ह करा
                </a>
                <button type="button" onclick="shareCard()" class="btn-action btn-outline">
                    <i class="fa-solid fa-share-nodes"></i> कार्ड शेअर करा
                </button>


                @if($canSendInquiry)
                    <button type="button" class="btn-action"
                            onclick="openInquiryModal()">
                        <i class="fa-solid fa-paper-plane"></i>
                        Send Inquiry
                    </button>
                @endif

            </div>


            <!-- Single High-Res Card Download Button -->
            <div class="btn-download-wrapper">
                <button type="button" onclick="downloadExactCard()" class="btn-download-card">
                    <i class="fa-solid fa-download"></i> डिजिटल कार्ड डाऊनलोड करा (Download Card)
                </button>
            </div>

            <div class="social-row">
                @if($whatsappNumber)
                    <a href="https://wa.me/{{ $whatsappNumber }}" class="social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i></a>
                @endif
                @if($customer->facebook_link)
                    <a href="{{ $customer->facebook_link }}" class="social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                @endif
                @if($customer->instagram_link)
                    <a href="{{ $customer->instagram_link }}" class="social-icon" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
                @endif
                @if($customer->direction)
                    <a href="{{ $customer->direction }}" class="social-icon" target="_blank" rel="noopener"><i class="fa-solid fa-location-dot"></i></a>
                @endif
            </div>
        </div>
    </section>

    
    <!-- 2. ABOUT SECTION -->
    <section id="about" class="section">
        <h3 class="section-title"><i class="fa-solid fa-circle-info"></i> आमच्याबद्दल (About Us)</h3>
        <p style="font-size: 13px; line-height: 1.6; color: var(--muted);">
            {{ $customer->aboutUs?->aboutus_details ?: 'माहिती लवकरच उपलब्ध होईल.' }}
        </p>
    </section>

    <!-- 3. SERVICES SECTION -->
    <section id="services" class="section">
        <h3 class="section-title"><i class="fa-solid fa-list-check"></i> आमच्या प्रमुख सेवा (Products/Services)</h3>
        <div class="services-list">
            @forelse($customer->services as $index => $service)
                <div class="service-card">
                    <div class="service-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="service-info">
                        <h4>{{ $index + 1 }}. {{ $service->title }}</h4>
                        <p>{{ $service->description }}</p>
                    </div>
                </div>
            @empty
                <p style="font-size:13px; color:var(--muted);">सेवांची माहिती लवकरच उपलब्ध होईल.</p>
            @endforelse
        </div>
    </section>

    <!-- 4. GALLERY SECTION -->
    <section id="gallery" class="section">
        <h3 class="section-title"><i class="fa-solid fa-camera"></i> फोटो गॅलरी (Gallery)</h3>
        <div class="gallery-grid">
            @forelse($customer->photoGalleries as $gallery)
                @php $gImg = $imageUrl($gallery->photo); @endphp
                @if($gImg)
                    <div class="gallery-item">
                        <img src="{{ $gImg }}" alt="{{ $customer->business_name }} photo" loading="lazy">
                    </div>
                @endif
            @empty
                <p style="font-size:13px; color:var(--muted);">फोटो गॅलरी लवकरच उपलब्ध होईल.</p>
            @endforelse
        </div>
    </section>

    <!-- 5. VIDEOS SECTION -->
    <section id="videos" class="section">
        <h3 class="section-title"><i class="fa-brands fa-youtube"></i> व्हिडिओ गॅलरी (Youtube Videos)</h3>
        <div class="video-grid">
            @forelse($customer->videoGalleries as $video)
                @php $embed = $videoEmbedUrl($video->video_url); @endphp
                @if($embed)
                    <div class="video-card">
                        <iframe src="{{ $embed }}" title="{{ $customer->business_name }} video" allowfullscreen loading="lazy"></iframe>
                    </div>
                @endif
            @empty
                <p style="font-size:13px; color:var(--muted);">व्हिडिओ लवकरच उपलब्ध होतील.</p>
            @endforelse
        </div>
    </section>

    <!-- 6. CONTACT SECTION -->
    <footer id="contact" class="website-theme-footer">
        <div class="ws-footer-title">{{ $customer->business_name }}</div>
        <div class="ws-action-pills">
            @if($primaryMobile)
                <a href="tel:{{ $primaryMobile }}" class="ws-pill-btn"><i class="fa-solid fa-phone"></i> Call</a>
            @endif
            @if($whatsappNumber)
                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener" class="ws-pill-btn"><i class="fa-brands fa-whatsapp"></i> Whatsapp</a>
            @endif
            @if($customer->direction)
                <a href="{{ $customer->direction }}" target="_blank" rel="noopener" class="ws-pill-btn"><i class="fa-solid fa-location-arrow"></i> Direction</a>
            @endif
            @if($customer->mail)
                <a href="mailto:{{ $customer->mail }}" class="ws-pill-btn"><i class="fa-solid fa-envelope"></i> Mail</a>
            @endif
        </div>
        <div class="ws-footer-details">
            @if($customer->address)
                <div class="ws-detail-item">
                    <div class="ws-detail-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="ws-detail-text">{{ $customer->address }}</div>
                </div>
            @endif
            @if($customer->website_url ?? false)
                <div class="ws-detail-item">
                    <div class="ws-detail-icon"><i class="fa-solid fa-globe"></i></div>
                    <div class="ws-detail-text">{{ $customer->website_url }}</div>
                </div>
            @endif
            @if($primaryMobile || $customer->mobile2)
                <div class="ws-detail-item">
                    <div class="ws-detail-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="ws-detail-text">{{ $primaryMobile }}@if($customer->mobile2)<br>{{ $customer->mobile2 }}@endif</div>
                </div>
            @endif
            @if($customer->mail)
                <div class="ws-detail-item">
                    <div class="ws-detail-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="ws-detail-text">{{ $customer->mail }}</div>
                </div>
            @endif
        </div>
        <div class="ws-social-row">
            @if($customer->facebook_link)
                <a href="{{ $customer->facebook_link }}" target="_blank" rel="noopener" class="ws-social-btn"><i class="fa-brands fa-facebook-f"></i></a>
            @endif
            @if($customer->instagram_link)
                <a href="{{ $customer->instagram_link }}" target="_blank" rel="noopener" class="ws-social-btn"><i class="fa-brands fa-instagram"></i></a>
            @endif
            @if($customer->youtube_link)
                <a href="{{ $customer->youtube_link }}" target="_blank" rel="noopener" class="ws-social-btn"><i class="fa-brands fa-youtube"></i></a>
            @endif
        </div>
    </footer>
</div>

<!-- DOWNLOAD CARD TEMPLATE -->
<div class="card-export-wrapper">
    <div id="vcard-exact-node" class="vcard-exact-template">

        <div class="vc-top-curve-area">
            <div class="vc-profile-circle-wrap">
                <div class="vc-profile-img-inner">
                    <img src="{{ $profileImage }}" alt="{{ $customer->owner_name ?: $customer->business_name }}" crossorigin="anonymous">
                </div>
            </div>
        </div>

        <div class="vc-middle-content">
            <div class="vc-owner-main-name">{{ $customer->owner_name ?: $customer->business_name }}</div>
            <div class="vc-owner-subtitle">{{ $customer->designation }}</div>
            <div class="vc-company-header-title">{{ $customer->business_name }}</div>
        </div>

        <!-- 2 Columns and 3 Rows Bullet Points -->
        <div class="vc-features-grid">
            @foreach($customer->services->take(6) as $service)
                <div class="vc-feature-item"><i class="fa-solid fa-circle-check"></i> {{ $service->title }}</div>
            @endforeach
        </div>

        <div class="vc-bottom-theme-footer">
            <div class="vc-footer-info-group">
                @if($customer->address)
                    <div class="vc-footer-item">
                        <div class="vc-footer-icon-box"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="vc-footer-text">{{ $customer->address }}</div>
                    </div>
                @endif
                @if($primaryMobile || $customer->mobile2)
                    <div class="vc-footer-item">
                        <div class="vc-footer-icon-box"><i class="fa-solid fa-phone"></i></div>
                        <div class="vc-footer-text">{{ $primaryMobile }}@if($customer->mobile2)<br>{{ $customer->mobile2 }}@endif</div>
                    </div>
                @endif
            </div>

            <div class="vc-footer-socials">
                @if($customer->facebook_link)<div class="vc-social-dot"><i class="fa-brands fa-facebook-f"></i></div>@endif
                @if($customer->instagram_link)<div class="vc-social-dot"><i class="fa-brands fa-instagram"></i></div>@endif
                @if($customer->youtube_link)<div class="vc-social-dot"><i class="fa-brands fa-youtube"></i></div>@endif
            </div>
        </div>

    </div>
</div>


@if($canSendInquiry)
<div class="inquiry-modal" id="inquiryModal">
    <div class="inquiry-modal-content">

        <div class="inquiry-modal-header">
            <h3>Send Inquiry</h3>
            <button type="button" class="inquiry-close"
                    onclick="closeInquiryModal()">&times;</button>
        </div>

        <div id="inquiryStatus" class="inquiry-status"></div>

        <form id="inquiryForm">
            <div class="inquiry-field">
                <label for="inquiryName">Your Name *</label>
                <input type="text" id="inquiryName"
                       name="name" maxlength="255" required>
            </div>

            <div class="inquiry-field">
                <label for="inquiryContact">Contact Number *</label>
                <input type="text" id="inquiryContact"
                       name="contact" maxlength="30" required>
            </div>

            <div class="inquiry-field">
                <label for="inquiryMessage">Message</label>
                <textarea id="inquiryMessage"
                          name="message"></textarea>
            </div>

            <button type="submit" class="inquiry-submit"
                    id="inquirySubmit">
                Submit Inquiry
            </button>
        </form>

    </div>
</div>
@endif


<script>
    function shareCard() {
        if (navigator.share) {
            navigator.share({
                title: @json($customer->business_name),
                text: @json($customer->tagline ?: $customer->business_name),
                url: window.location.href
            }).catch(console.error);
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(window.location.href);
            alert('Digital Card Link Copied!');
        }
    }

    function downloadExactCard() {
        const cardElement = document.getElementById('vcard-exact-node');

        cardElement.style.position = 'static';
        cardElement.style.left = '0';
        cardElement.style.top = '0';

        html2canvas(cardElement, {
            useCORS: true,
            allowTaint: false,
            scale: 3,
            backgroundColor: null
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = @json(\Illuminate\Support\Str::slug($customer->business_name) . '_digital_card.png');
            link.href = canvas.toDataURL('image/png');
            link.click();

            cardElement.style.position = 'absolute';
            cardElement.style.left = '-9999px';
            cardElement.style.top = '-9999px';
        }).catch(() => {
            cardElement.style.position = 'absolute';
            cardElement.style.left = '-9999px';
            cardElement.style.top = '-9999px';
            alert('Card image export failed. Check image CORS / storage link.');
        });
    }

function openInquiryModal() {
    document.getElementById('inquiryModal').style.display = 'flex';
}

function closeInquiryModal() {
    document.getElementById('inquiryModal').style.display = 'none';
}

document.getElementById('inquiryForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();

    const form = this;
    const submitButton = document.getElementById('inquirySubmit');
    const status = document.getElementById('inquiryStatus');

    status.style.display = 'none';
    submitButton.disabled = true;
    submitButton.textContent = 'Submitting...';

    try {
        const response = await fetch(
            @json(url('/api/public/' . $customer->slug . '/inquiries')),
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: form.name.value.trim(),
                    contact: form.contact.value.trim(),
                    message: form.message.value.trim()
                })
            }
        );

        const result = await response.json();

        if (!response.ok) {
            let errorMessage = result.message || 'Unable to submit inquiry.';

            if (result.errors) {
                errorMessage = Object.values(result.errors).flat().join(' ');
            }

            throw new Error(errorMessage);
        }

        status.textContent = result.message || 'Inquiry submitted successfully!';
        status.style.color = '#4ade80';
        status.style.display = 'block';

        form.reset();

    } catch (error) {
        status.textContent = error.message || 'Something went wrong.';
        status.style.color = '#f87171';
        status.style.display = 'block';

    } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Submit Inquiry';
    }
});

document.getElementById('inquiryModal')?.addEventListener('click', function (e) {
    if (e.target === this) {
        closeInquiryModal();
    }
});

</script>
</body>
</html>