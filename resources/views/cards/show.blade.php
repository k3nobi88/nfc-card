<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $card->display_name }} | Digital Business Card</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #1e293b;
        }

        .container {
            max-width: 420px;
            margin: 0 auto;
            padding: 20px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
        }

        .profile-header {
            padding: 32px 20px;
            text-align: center;
            background: #151d33;
            color: white;
            border-radius: 18px;
        }

        .avatar {
            width: 90px;
            height: 90px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e1e9ff;
            color: #264aa3;
            font-size: 36px;
            font-weight: bold;
        }

        h1 {
            margin: 0 0 10px;
            font-size: 26px;
        }

        .job-title {
            font-size: 15px;
            color: #d1d9eb;
        }

        .company {
            margin-top: 6px;
            color: #a8b7d5;
            font-size: 14px;
        }

        .bio {
            margin: 24px 4px;
            text-align: center;
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 24px 0;
        }

        .contact-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 18px 8px;
            border-radius: 14px;
            background: #f0f4fa;
            color: #2857ac;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .contact-item:hover {
            background: #e0eaff;
        }

        .contact-item span {
            font-size: 24px;
        }

        .contact-item.disabled {
            visibility: hidden;
        }

        .save-contact {
            display: block;
            padding: 16px;
            border-radius: 14px;
            background: #2058c9;
            color: white;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
        }

        .save-contact:hover {
            background: #1747aa;
        }

        .qr-section {
            margin-top: 28px;
            text-align: center;
        }

        .qr-section img {
            width: 160px;
            max-width: 100%;
            height: auto;
        }

        .qr-section p {
            color: #64748b;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            margin-top: 28px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 360px) {
            .contact-grid {
                gap: 6px;
            }

            .contact-item {
                padding: 14px 4px;
            }
        }

        
/* Social Links Section */
.social-links {
    margin: 26px 0;
}

.social-links h2 {
    margin: 0 0 14px;
    font-size: 17px;
    color: #1e293b;
    text-align: center;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    margin-bottom: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #f8fafc;
    color: #1e293b;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
    transition: background 0.2s;
}

.social-link:hover {
    background: #e0eaff;
}

.social-link .arrow {
    color: #64748b;
    flex-shrink: 0;
}


/* Custom Links Section */
.custom-links {
    margin: 26px 0;
}

.custom-links h2 {
    margin: 0 0 14px;
    font-size: 17px;
    color: #1e293b;
    text-align: center;
}

.custom-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    margin-bottom: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #f8fafc;
    color: #1e293b;
    text-decoration: none;
    transition: background 0.2s;
}

.custom-link:hover {
    background: #e0eaff;
}

.custom-link-content {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
    overflow-wrap: anywhere;
}

.custom-link-title {
    font-size: 14px;
    font-weight: 600;
}

.custom-link-description {
    font-size: 12px;
    color: #64748b;
    font-weight: normal;
}

.custom-link-arrow {
    color: #64748b;
    flex-shrink: 0;
}

    </style>
</head>
<body>

@php
    $initial = mb_strtoupper(
        mb_substr(trim($card->display_name), 0, 1)
    );

    $website = $card->website;
    $websiteScheme = $website
        ? strtolower(parse_url($website, PHP_URL_SCHEME) ?? '')
        : '';

    $validWebsite = $website
        && filter_var($website, FILTER_VALIDATE_URL)
        && in_array($websiteScheme, ['http', 'https'], true);
@endphp

<main class="container">

    <!-- Profile Header -->
    <section class="profile-header">

        <div class="avatar">
            {{ $initial }}
        </div>

        <h1>{{ $card->display_name }}</h1>

        @if($card->job_title)
            <div class="job-title">
                {{ $card->job_title }}
            </div>
        @endif

        @if($card->company)
            <div class="company">
                {{ $card->company }}
            </div>
        @endif

    </section>

    <!-- Biography -->
    @if($card->bio)
        <div class="bio">
            {{ $card->bio }}
        </div>
    @endif

    <!-- Contact Options -->
    <section class="contact-grid">

        @if($card->contact_email)
            <a
                class="contact-item"
                href="mailto:{{ $card->contact_email }}"
            >
                <span>✉</span>
                Email
            </a>
        @else
            <div class="contact-item disabled"></div>
        @endif

        @if($card->phone)
            <a
                class="contact-item"
                href="tel:{{ preg_replace('/[^0-9+]/', '', $card->phone) }}"
            >
                <span>☎</span>
                Call
            </a>
        @else
            <div class="contact-item disabled"></div>
        @endif

        @if($validWebsite)
            <a
                class="contact-item"
                href="{{ $website }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <span>🌐</span>
                Website
            </a>
        @else
            <div class="contact-item disabled"></div>
        @endif

    </section>

    
<!-- Social Links -->
@if($card->socialLinks->isNotEmpty())
    <section class="social-links">
        <h2>Connect With Me</h2>

        @foreach($card->socialLinks as $link)
            @php
                $scheme = strtolower(
                    parse_url($link->url, PHP_URL_SCHEME) ?? ''
                );

                $safeUrl = filter_var(
                    $link->url,
                    FILTER_VALIDATE_URL
                ) && in_array($scheme, ['http', 'https'], true);
            @endphp

            @if($safeUrl)
                <a
                    class="social-link"
                    href="{{ $link->url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <span>
                        {{ $link->label ?: ucfirst($link->platform) }}
                    </span>

                    <span class="arrow">↗</span>
                </a>
            @endif
        @endforeach
    </section>
@endif


<!-- Custom Links -->
@if($card->customLinks->isNotEmpty())
    <section class="custom-links">
        <h2>My Links</h2>

        @foreach($card->customLinks as $link)
            @php
                $scheme = strtolower(
                    parse_url($link->url, PHP_URL_SCHEME) ?? ''
                );

                $safeUrl = filter_var(
                    $link->url,
                    FILTER_VALIDATE_URL
                ) && in_array($scheme, ['http', 'https'], true);
            @endphp

            @if($safeUrl)
                <a
                    class="custom-link"
                    href="{{ $link->url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <div class="custom-link-content">
                        <span class="custom-link-title">
                            {{ $link->title }}
                        </span>

                        @if($link->description)
                            <span class="custom-link-description">
                                {{ $link->description }}
                            </span>
                        @endif
                    </div>

                    <span class="custom-link-arrow">↗</span>
                </a>
            @endif
        @endforeach
    </section>
@endif


    <!-- Download Contact -->
    <a
        class="save-contact"
        href="{{ route('cards.vcard', ['slug' => $card->slug]) }}"
    >
        Save Contact
    </a>

    <!-- QR Code -->
    <section class="qr-section">

        <img
            src="{{ route('cards.qrcode', ['slug' => $card->slug]) }}"
            alt="QR Code for {{ $card->display_name }}"
        >

        <p>Scan to share this digital business card</p>

    </section>

    <footer class="footer">
        Powered by NFC Digital Card
    </footer>

</main>

</body>
</html>
