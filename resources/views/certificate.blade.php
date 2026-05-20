<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - 10X Certificate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --cert-gold: #d4af37;
            --cert-gold-dark: #aa7c11;
            --cert-navy: #0b0d10;
            --cert-text: #f1f5f9;
            --cert-muted: #94a3b8;
            --lang-color: {{ $color }};
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #050608;
            color: var(--cert-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow-x: hidden;
        }

        /* Certificate Frame styling */
        .certificate-wrapper {
            position: relative;
            width: 100%;
            max-width: 950px;
            background: linear-gradient(135deg, #0f1115 0%, #07080a 100%);
            border: 2px solid var(--cert-gold);
            padding: 10px;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 40px rgba(212, 175, 55, 0.1);
        }

        .certificate-inner {
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 8px;
            padding: 3rem 4rem;
            position: relative;
            background-image: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.01) 0%, transparent 80%);
            overflow: hidden;
        }

        /* Corner accents */
        .corner {
            position: absolute;
            width: 40px;
            height: 40px;
            border-color: var(--cert-gold);
            border-style: solid;
            pointer-events: none;
        }
        .top-left { top: 15px; left: 15px; border-width: 3px 0 0 3px; }
        .top-right { top: 15px; right: 15px; border-width: 3px 3px 0 0; }
        .bottom-left { bottom: 15px; left: 15px; border-width: 0 0 3px 3px; }
        .bottom-right { bottom: 15px; right: 15px; border-width: 0 3px 3px 0; }

        /* Header Logo styling */
        .cert-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .brand-logo {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(135deg, var(--cert-gold), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand-logo span {
            background: linear-gradient(135deg, var(--lang-color), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .badge-10x {
            font-size: 1.2rem;
            font-weight: 700;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            background: rgba(212, 175, 55, 0.05);
            color: var(--cert-gold);
            letter-spacing: 1px;
        }

        /* Certificate text flow */
        .cert-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 2px;
            text-align: center;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            text-shadow: 0 2px 10px rgba(255, 255, 255, 0.05);
        }

        .cert-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: var(--cert-muted);
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 1.5rem;
        }

        .recipient-name {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-style: italic;
            font-weight: 600;
            color: var(--cert-gold);
            text-align: center;
            margin-bottom: 1.5rem;
            border-bottom: 1px dashed rgba(212, 175, 55, 0.3);
            padding-bottom: 0.5rem;
            display: inline-block;
            width: 80%;
            margin-left: 10%;
        }

        .cert-body {
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--cert-text);
            max-width: 700px;
            margin: 0 auto 2.5rem auto;
        }

        .cert-body strong {
            color: #ffffff;
            font-weight: 600;
        }

        .course-highlight {
            color: var(--lang-color) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 2px;
        }

        /* Footer sections */
        .cert-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 1rem;
        }

        .verify-box {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qr-placeholder {
            width: 80px;
            height: 80px;
            background: #ffffff;
            padding: 5px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .qr-placeholder img {
            width: 100%;
            height: 100%;
        }

        .verify-details {
            font-size: 0.8rem;
            color: var(--cert-muted);
            line-height: 1.5;
        }

        .verify-code {
            font-family: monospace;
            color: var(--cert-gold);
            font-weight: 700;
            font-size: 0.9rem;
            margin-top: 2px;
        }

        .signature-box {
            text-align: center;
            border-top: 1px solid rgba(212, 175, 55, 0.3);
            padding-top: 0.5rem;
            width: 220px;
        }

        .signature {
            font-family: 'Alex Brush', cursive;
            font-size: 2.8rem;
            color: #ffffff;
            line-height: 1;
            margin-bottom: -5px;
            background: linear-gradient(135deg, #ffffff 0%, var(--cert-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .signature-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--cert-muted);
        }

        /* Control Panel */
        .control-panel {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border-radius: 30px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-print {
            background: linear-gradient(135deg, var(--cert-gold) 0%, var(--cert-gold-dark) 100%);
            color: #0b0d10;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.05);
            color: var(--cert-text);
            border: 1px solid var(--cert-muted);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* Print optimization style block */
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
            }

            .control-panel {
                display: none !important;
            }

            .certificate-wrapper {
                border: 4px double #aa7c11 !important;
                box-shadow: none !important;
                background: #ffffff !important;
                color: #000000 !important;
                width: 100% !important;
                max-width: 100% !important;
                border-radius: 0 !important;
                padding: 0 !important;
                transform: scale(1) !important;
            }

            .certificate-inner {
                border: 1px solid #aa7c11 !important;
                background: #ffffff !important;
                color: #000000 !important;
                padding: 3rem 4rem !important;
            }

            .cert-title h1 {
                color: #000000 !important;
            }

            .recipient-name {
                color: #aa7c11 !important;
                border-bottom-color: #aa7c11 !important;
            }

            .cert-body {
                color: #333333 !important;
            }

            .cert-body strong {
                color: #000000 !important;
            }

            .course-highlight {
                color: #000000 !important;
                border-bottom-color: #333333 !important;
            }

            .signature {
                color: #000000 !important;
                background: none !important;
                -webkit-text-fill-color: initial !important;
            }
        }
    </style>
</head>
<body>

    <div class="certificate-wrapper">
        <div class="certificate-inner">
            <div class="corner top-left"></div>
            <div class="corner top-right"></div>
            <div class="corner bottom-left"></div>
            <div class="corner bottom-right"></div>

            <div class="cert-header">
                <div class="brand-logo">
                    <i class="fa-solid fa-graduation-cap" style="color: var(--cert-gold);"></i>
                    10X<span>Knowledge</span>
                </div>
                <div class="badge-10x">10X ELITE</div>
            </div>

            <div class="cert-title">
                <h1>Certificate of Completion</h1>
            </div>

            <div class="cert-subtitle">This certifies that</div>

            <div class="recipient-name">
                {{ $user->name }}
            </div>

            <div class="cert-body">
                has successfully completed all advanced requirements, assignments, and curriculum criteria for the comprehensive course of study in 
                <strong class="course-highlight">{{ $courseName }}</strong> 
                and is hereby declared a verified
                <strong>{{ $title }}</strong> 
                with full professional proficiency and knowledge.
            </div>

            <div class="cert-footer">
                <div class="verify-box">
                    <div class="qr-placeholder">
                        <!-- Generating a beautifully custom qr style using visual code blocks -->
                        <svg viewBox="0 0 100 100" style="width: 100%; height: 100%; fill: #0b0d10;">
                            <!-- Top Left -->
                            <rect x="5" y="5" width="25" height="25" />
                            <rect x="10" y="10" width="15" height="15" fill="#ffffff" />
                            <rect x="15" y="15" width="5" height="5" />
                            
                            <!-- Top Right -->
                            <rect x="70" y="5" width="25" height="25" />
                            <rect x="75" y="10" width="15" height="15" fill="#ffffff" />
                            <rect x="80" y="15" width="5" height="5" />
                            
                            <!-- Bottom Left -->
                            <rect x="5" y="70" width="25" height="25" />
                            <rect x="10" y="75" width="15" height="15" fill="#ffffff" />
                            <rect x="15" y="80" width="5" height="5" />
                            
                            <!-- Randomized custom dot pattern representing QR structure -->
                            <rect x="40" y="5" width="5" height="5" />
                            <rect x="50" y="10" width="5" height="5" />
                            <rect x="60" y="5" width="5" height="5" />
                            <rect x="35" y="20" width="10" height="5" />
                            <rect x="55" y="20" width="5" height="10" />
                            
                            <rect x="35" y="40" width="5" height="5" />
                            <rect x="45" y="45" width="10" height="5" />
                            <rect x="60" y="40" width="5" height="10" />
                            <rect x="80" y="45" width="15" height="5" />
                            
                            <rect x="40" y="60" width="15" height="5" />
                            <rect x="70" y="60" width="5" height="15" />
                            <rect x="85" y="70" width="10" height="5" />
                            <rect x="45" y="80" width="10" height="15" />
                            <rect x="60" y="85" width="5" height="5" />
                            <rect x="80" y="85" width="5" height="5" />
                        </svg>
                    </div>
                    <div class="verify-details">
                        <div>Verify completion authenticity at:</div>
                        <div style="font-weight: 600; color: #ffffff;">verify.10xknowledge.com</div>
                        <div class="verify-code">ID: {{ $serialNumber }}</div>
                    </div>
                </div>

                <div class="signature-box">
                    <div class="signature">10X Core Team</div>
                    <div class="signature-title">Authorized Signature</div>
                </div>
            </div>
        </div>
    </div>

    <div class="control-panel no-print">
        <button onclick="window.print()" class="btn btn-print">
            <i class="fa-solid fa-file-pdf"></i> Download PDF / Print
        </button>
        <a href="{{ route('dashboard') }}" class="btn btn-back">
            <i class="fa-solid fa-house"></i> Back to Dashboard
        </a>
    </div>

</body>
</html>
