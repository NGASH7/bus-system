<x-dynamic-component :component="Auth::user()->role === 'admin' ? 'admin-layout' : 'user-layout'">
    <div class="receipt-show-wrapper fade-up">
        <div class="landscape-page-container">

            <!-- HEADER ACTIONS (no-print) -->
            <div class="flex justify-between items-center mb-6 no-print header-toolbar">
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.receipts.index') : route('receipts.index') }}"
                    class="btn-back">
                    <i class="fas fa-arrow-left mr-2"></i> Back to History
                </a>
                <div class="flex gap-3 items-center flex-wrap">
                    @if($receipt->booking_id && Auth::user()->role === 'admin')
                        <form action="{{ route('admin.receipts.send', $receipt->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-send-client">
                                <i class="fas fa-paper-plane mr-2"></i> Send to User
                            </button>
                        </form>
                    @endif
                    <button onclick="window.print()" class="btn-print">
                        <i class="fas fa-print mr-2"></i> Print
                    </button>
                    <button id="download-pdf-btn" class="btn-download">
                        <i class="fas fa-file-pdf mr-2"></i> Download PDF
                    </button>
                    <button id="share-receipt-btn" class="btn-share">
                        <i class="fas fa-share-alt mr-2"></i> Share
                    </button>
                </div>
            </div>

            <!-- TWO RECEIPTS ON ONE LANDSCAPE SHEET -->
            <div class="receipt-landscape-sheet shadow-2xl" id="printable-receipt">
                
                <!-- ================= LEFT: ORIGINAL RECEIPT ================= -->
                <div class="receipt-card original-card">
                    <div class="receipt-inner">
                        
                        <!-- Header: Logo/Brand left, Badge/Meta right -->
                        <div class="receipt-header">
                            <div class="company-brand">
                                <img src="{{ asset('Images/image.png') }}" alt="Mwigito Excel Logo" class="receipt-logo">
                                <div class="brand-text">
                                    <h1>MWIGITO EXCEL</h1>
                                    <p>PREMIUM BUS SERVICES &amp; FLEET MANAGEMENT</p>
                                </div>
                            </div>
                            <div class="receipt-meta">
                                <div class="badge-group">
                                    <span class="receipt-badge badge-original">OFFICIAL RECEIPT</span>
                                    <span class="copy-tag copy-original">ORIGINAL COPY</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-label">RECEIPT NO:</span>
                                    <span class="meta-value">{{ $receipt->receipt_no ?? 'MW-DW7M8CDV' }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-label">DATE:</span>
                                    <span class="meta-value text-uppercase">{{ $receipt->receipt_date ? $receipt->receipt_date->format('d M Y') : date('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Info Box -->
                        <div class="customer-info-box">
                            <div class="customer-info-grid">
                                <div class="info-cell">
                                    <span class="info-label">NAME:</span>
                                    <span class="info-value">{{ $receipt->customer_name ?? 'Agrochemicals Association of Kenya' }}</span>
                                </div>
                                <div class="info-cell">
                                    <span class="info-label">PHONE:</span>
                                    <span class="info-value">{{ $receipt->customer_phone ?? '0710447777' }}</span>
                                </div>
                                @if($receipt->payment_method)
                                    <div class="info-cell">
                                        <span class="info-label">PAYMENT:</span>
                                        <span class="info-value">{{ $receipt->payment_method }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Service Details Table -->
                        <div class="service-details-section">
                            <div class="section-title">SERVICE DETAILS</div>
                            <table class="receipt-table">
                                <thead>
                                    <tr>
                                        <th>DESCRIPTION</th>
                                        <th>VEHICLE</th>
                                        <th class="text-right">TOTAL (KES)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <strong class="route-name">{{ $receipt->trip_route ?? 'Nganogoeri to Egerton' }}</strong>
                                            <div class="service-subtext">Passenger transport service</div>
                                        </td>
                                        <td class="vehicle-plate">{{ $receipt->bus_number ?? 'KDK 755P' }}</td>
                                        <td class="text-right amount-cell">{{ number_format($receipt->amount ?? 25500, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Total Amount Paid Box -->
                        <div class="total-amount-box">
                            <div class="total-heading">TOTAL AMOUNT PAID</div>
                            <div class="total-content-row">
                                <span class="total-curr-name">Kenya Shillings</span>
                                <span class="total-curr-figure">KES {{ number_format($receipt->amount ?? 25500, 2) }}</span>
                            </div>
                        </div>

                        <!-- Thank you and Signature Row -->
                        <div class="bottom-signatures-row">
                            <div class="thankyou-block">
                                <p class="thankyou-text">
                                    Thank you for choosing<br>
                                    <span class="bold-brand-name">Mwigito Excel Bus Services.</span><br>
                                    We appreciate your trust.
                                </p>
                            </div>
                            <div class="signature-stamp-block">
                                <div class="stamp-circle">
                                    <span class="stamp-line-1">MWIGITO EXCEL</span>
                                    <span class="stamp-line-2">VERIFIED</span>
                                    <span class="stamp-line-3">{{ $receipt->receipt_date ? $receipt->receipt_date->format('Y') : date('Y') }}</span>
                                </div>
                                <div class="signature-area">
                                    <div class="sig-title">AUTHORIZED SIGNATURE</div>
                                    <div class="sig-line"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Footer -->
                        <div class="contacts-footer">
                            <div class="contact-pill"><i class="fas fa-phone-alt"></i> +254 722 319 146</div>
                            <div class="contact-pill"><i class="fas fa-envelope"></i> mwigitoexcelseniorschool@gmail.com</div>
                            <div class="contact-pill"><i class="fas fa-map-marker-alt"></i> Njoro, Kenya</div>
                        </div>

                    </div>
                </div>

                <!-- ================= CENTER CUT DIVIDER ================= -->
                <div class="center-cut-divider">
                    <span class="scissor-icon top-scissor"><i class="fas fa-scissors"></i></span>
                    <div class="vertical-dashed-line"></div>
                    <span class="cut-guide-text">CUT HERE</span>
                    <div class="vertical-dashed-line"></div>
                    <span class="scissor-icon bottom-scissor"><i class="fas fa-scissors"></i></span>
                </div>

                <!-- ================= RIGHT: DUPLICATE RECEIPT ================= -->
                <div class="receipt-card duplicate-card">
                    
                    <!-- Prominent DUPLICATE Watermark across the right receipt -->
                    <div class="watermark-duplicate">
                        <span>DUPLICATE</span>
                    </div>

                    <div class="receipt-inner">
                        
                        <!-- Header: Logo/Brand left, Badge/Meta right -->
                        <div class="receipt-header">
                            <div class="company-brand">
                                <img src="{{ asset('Images/image.png') }}" alt="Mwigito Excel Logo" class="receipt-logo">
                                <div class="brand-text">
                                    <h1>MWIGITO EXCEL</h1>
                                    <p>PREMIUM BUS SERVICES &amp; FLEET MANAGEMENT</p>
                                </div>
                            </div>
                            <div class="receipt-meta">
                                <div class="badge-group">
                                    <span class="receipt-badge badge-duplicate">OFFICIAL RECEIPT</span>
                                    <span class="copy-tag copy-duplicate">DUPLICATE COPY</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-label">RECEIPT NO:</span>
                                    <span class="meta-value">{{ $receipt->receipt_no ?? 'MW-DW7M8CDV' }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-label">DATE:</span>
                                    <span class="meta-value text-uppercase">{{ $receipt->receipt_date ? $receipt->receipt_date->format('d M Y') : date('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Info Box -->
                        <div class="customer-info-box">
                            <div class="customer-info-grid">
                                <div class="info-cell">
                                    <span class="info-label">NAME:</span>
                                    <span class="info-value">{{ $receipt->customer_name ?? 'Agrochemicals Association of Kenya' }}</span>
                                </div>
                                <div class="info-cell">
                                    <span class="info-label">PHONE:</span>
                                    <span class="info-value">{{ $receipt->customer_phone ?? '0710447777' }}</span>
                                </div>
                                @if($receipt->payment_method)
                                    <div class="info-cell">
                                        <span class="info-label">PAYMENT:</span>
                                        <span class="info-value">{{ $receipt->payment_method }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Service Details Table -->
                        <div class="service-details-section">
                            <div class="section-title">SERVICE DETAILS</div>
                            <table class="receipt-table">
                                <thead>
                                    <tr>
                                        <th>DESCRIPTION</th>
                                        <th>VEHICLE</th>
                                        <th class="text-right">TOTAL (KES)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <strong class="route-name">{{ $receipt->trip_route ?? 'Nganogoeri to Egerton' }}</strong>
                                            <div class="service-subtext">Passenger transport service</div>
                                        </td>
                                        <td class="vehicle-plate">{{ $receipt->bus_number ?? 'KDK 755P' }}</td>
                                        <td class="text-right amount-cell">{{ number_format($receipt->amount ?? 25500, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Total Amount Paid Box -->
                        <div class="total-amount-box">
                            <div class="total-heading">TOTAL AMOUNT PAID</div>
                            <div class="total-content-row">
                                <span class="total-curr-name">Kenya Shillings</span>
                                <span class="total-curr-figure">KES {{ number_format($receipt->amount ?? 25500, 2) }}</span>
                            </div>
                        </div>

                        <!-- Thank you and Signature Row -->
                        <div class="bottom-signatures-row">
                            <div class="thankyou-block">
                                <p class="thankyou-text">
                                    Thank you for choosing<br>
                                    <span class="bold-brand-name">Mwigito Excel Bus Services.</span><br>
                                    We appreciate your trust.
                                </p>
                            </div>
                            <div class="signature-stamp-block">
                                <div class="stamp-circle">
                                    <span class="stamp-line-1">MWIGITO EXCEL</span>
                                    <span class="stamp-line-2">VERIFIED</span>
                                    <span class="stamp-line-3">{{ $receipt->receipt_date ? $receipt->receipt_date->format('Y') : date('Y') }}</span>
                                </div>
                                <div class="signature-area">
                                    <div class="sig-title">AUTHORIZED SIGNATURE</div>
                                    <div class="sig-line"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Footer -->
                        <div class="contacts-footer">
                            <div class="contact-pill"><i class="fas fa-phone-alt"></i> +254 722 319 146</div>
                            <div class="contact-pill"><i class="fas fa-envelope"></i> mwigitoexcelseniorschool@gmail.com</div>
                            <div class="contact-pill"><i class="fas fa-map-marker-alt"></i> Njoro, Kenya</div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="mt-6 text-center text-gray-400 text-xs no-print">
                <i class="fas fa-lock mr-1"></i> Official System-Generated Document &bull; Valid Without Physical Stamp
            </div>
        </div>
    </div>

    <!-- PDF GENERATOR (LANDSCAPE A4) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('download-pdf-btn');
            if (btn) {
                btn.addEventListener('click', function () {
                    const element = document.getElementById('printable-receipt');
                    
                    const options = {
                        margin: [0.15, 0.2, 0.15, 0.2],
                        filename: 'Mwigito_Receipt_{{ $receipt->receipt_no ?? "MW-DW7M8CDV" }}.pdf',
                        image: { type: 'jpeg', quality: 0.98 },
                        html2canvas: { 
                            scale: 2,
                            useCORS: true, 
                            letterRendering: true,
                            logging: false
                        },
                        jsPDF: { 
                            unit: 'in', 
                            format: 'a4',
                            orientation: 'landscape' 
                        }
                    };

                    btn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> Generating PDF...';
                    btn.disabled = true;

                    html2pdf().from(element).set(options).save().then(() => {
                        btn.innerHTML = '<i class="fas fa-file-pdf mr-2"></i> Download PDF';
                        btn.disabled = false;
                    }).catch(err => {
                        console.error('PDF Error:', err);
                        btn.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> Error';
                        btn.disabled = false;
                        alert('Could not generate PDF. Please use the Print button instead.');
                    });
                });
            }

            const shareBtn = document.getElementById('share-receipt-btn');
            if (shareBtn) {
                shareBtn.addEventListener('click', function () {
                    const shareData = {
                        title: 'Mwigito Excel Receipt - {{ $receipt->receipt_no ?? "MW-DW7M8CDV" }}',
                        text: 'Official Receipt for {{ $receipt->customer_name ?? "Agrochemicals Association of Kenya" }} (KES {{ number_format($receipt->amount ?? 25500, 2) }}) from Mwigito Excel.',
                        url: window.location.href
                    };

                    if (navigator.share) {
                        navigator.share(shareData).catch(err => console.log('Error sharing:', err));
                    } else {
                        const dummy = document.createElement('input');
                        document.body.appendChild(dummy);
                        dummy.value = window.location.href;
                        dummy.select();
                        document.execCommand('copy');
                        document.body.removeChild(dummy);

                        shareBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Link Copied';
                        setTimeout(() => {
                            shareBtn.innerHTML = '<i class="fas fa-share-alt mr-2"></i> Share';
                        }, 2000);
                    }
                });
            }
        });
    </script>

    <style>
        :root {
            --maroon: #800000;
            --maroon-dark: #600000;
            --gold: #c9a84c;
            --slate-text: #1e293b;
            --slate-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .receipt-show-wrapper {
            padding: 30px 15px 40px;
            background: #f1f5f9;
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .landscape-page-container {
            max-width: 1320px;
            margin: 0 auto;
        }

        /* Toolbar buttons */
        .header-toolbar {
            gap: 12px;
        }
        .btn-print, .btn-download, .btn-share, .btn-send-client, .btn-back {
            transition: all 0.2s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }
        .btn-print {
            background: var(--maroon);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(128, 0, 0, 0.2);
        }
        .btn-print:hover { transform: translateY(-2px); background: var(--maroon-dark); }
        .btn-download {
            background: #1f2937;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 800;
            min-width: 140px;
        }
        .btn-download:hover { background: #000; transform: translateY(-2px); }
        .btn-share {
            background: #0aa622;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 800;
        }
        .btn-share:hover { background: #008211; transform: translateY(-2px); }
        .btn-send-client {
            background: var(--gold);
            color: #1e1b10;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 800;
        }
        .btn-send-client:hover { filter: brightness(1.05); transform: translateY(-2px); }
        .btn-back {
            color: var(--maroon);
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            background: transparent;
        }

        /* ─── 2-IN-1 LANDSCAPE SHEET ─── */
        .receipt-landscape-sheet {
            background: #ffffff;
            border-radius: 12px;
            color: var(--slate-text);
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: stretch;
            padding: 24px 26px;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.18);
            width: 100%;
            position: relative;
        }

        /* ─── INDIVIDUAL RECEIPT CARD ─── */
        .receipt-card {
            flex: 1 1 0;
            width: calc(50% - 15px);
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .original-card {
            border-top: 3.5px solid var(--maroon);
        }

        .duplicate-card {
            border-top: 3.5px solid #475569;
            background: #ffffff;
        }

        .receipt-inner {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        /* ─── DUPLICATE WATERMARK (EXACTLY AS IN SCREENSHOT) ─── */
        .duplicate-card .watermark-duplicate {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            pointer-events: none;
            user-select: none;
            z-index: 1;
            text-align: center;
            opacity: 0.18;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .duplicate-card .watermark-duplicate span {
            display: inline-block;
            font-family: 'Outfit', sans-serif;
            font-size: 68px;
            font-weight: 950;
            letter-spacing: 8px;
            color: #dc2626;
            text-transform: uppercase;
            white-space: nowrap;
        }

        /* ─── CENTER CUT GUIDE ─── */
        .center-cut-divider {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            width: 24px;
            flex-shrink: 0;
            color: #94a3b8;
            user-select: none;
        }
        .vertical-dashed-line {
            flex: 1;
            border-left: 1.5px dashed #cbd5e1;
            width: 1px;
            margin: 6px 0;
        }
        .scissor-icon {
            font-size: 12px;
            color: #94a3b8;
            transform: rotate(90deg);
        }
        .cut-guide-text {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            font-size: 7.5px;
            letter-spacing: 1.5px;
            color: #94a3b8;
            font-weight: 800;
            text-transform: uppercase;
            margin: 4px 0;
        }

        /* ─── RECEIPT HEADER ─── */
        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
            gap: 12px;
            padding-bottom: 12px;
        }
        .company-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .receipt-logo {
            height: 48px;
            width: auto;
            object-fit: contain;
        }
        .brand-text h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 900;
            color: var(--maroon);
            margin: 0;
            line-height: 1.1;
            letter-spacing: -0.3px;
        }
        .brand-text p {
            font-size: 7.5px;
            font-weight: 700;
            color: #718096;
            letter-spacing: 0.8px;
            margin: 3px 0 0 0;
        }
        .receipt-meta {
            text-align: right;
        }
        .badge-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }
        .receipt-badge {
            color: white;
            padding: 3px 10px;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            border-radius: 3px;
            display: inline-block;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge-original {
            background: var(--maroon);
        }
        .badge-duplicate {
            background: #475569;
        }
        .copy-tag {
            font-size: 8px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 3px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .copy-original {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .copy-duplicate {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .meta-row {
            display: flex;
            justify-content: flex-end;
            gap: 6px;
            margin-bottom: 3px;
            font-size: 9.5px;
        }
        .meta-label {
            font-weight: 700;
            color: #7f8c9a;
        }
        .meta-value {
            font-weight: 800;
            color: #0f172a;
        }

        /* ─── CUSTOMER INFO BOX ─── */
        .customer-info-box {
            margin-bottom: 16px;
            background: #fafafa;
            border-radius: 4px;
            padding: 10px 14px;
            border-left: 3.5px solid var(--gold);
        }
        .customer-info-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px 16px;
            font-size: 11.5px;
        }
        .info-cell {
            display: flex;
            gap: 6px;
            align-items: baseline;
        }
        .info-label {
            font-weight: 800;
            color: #5b6e8c;
            font-size: 9.5px;
            letter-spacing: 0.5px;
        }
        .info-value {
            font-weight: 700;
            color: #0f172a;
            font-size: 11.5px;
        }

        /* ─── SERVICE DETAILS TABLE ─── */
        .service-details-section {
            margin-bottom: 16px;
        }
        .section-title {
            font-size: 9.5px;
            font-weight: 800;
            color: #5b6e8c;
            letter-spacing: 1px;
            margin-bottom: 8px;
            border-left: 2.5px solid var(--gold);
            padding-left: 6px;
            text-transform: uppercase;
        }
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
        }
        .receipt-table th {
            text-align: left;
            padding: 6px 6px 6px 0;
            font-size: 9px;
            font-weight: 800;
            color: #8c9aaf;
            border-bottom: 1.5px solid #eef2f6;
            letter-spacing: 0.5px;
        }
        .receipt-table td {
            padding: 10px 6px 10px 0;
            border-bottom: 1px solid #f0f3f8;
            font-size: 11.5px;
            vertical-align: top;
        }
        .receipt-table td:last-child, .receipt-table th:last-child {
            padding-right: 0;
        }
        .text-right {
            text-align: right;
        }
        .route-name {
            font-size: 11.5px;
            color: #0f172a;
        }
        .service-subtext {
            font-size: 8.5px;
            color: #94a3b8;
            margin-top: 3px;
        }
        .vehicle-plate {
            font-weight: 600;
            color: #334155;
        }
        .amount-cell {
            font-weight: 800;
            color: #0f172a;
        }

        /* ─── TOTAL AMOUNT PAID BOX ─── */
        .total-amount-box {
            background: #fffdf7;
            padding: 12px 16px;
            margin: 14px 0 18px;
            border: 1px solid #fef3c7;
            border-left: 4px solid var(--gold);
            border-radius: 4px;
        }
        .total-heading {
            font-size: 9px;
            font-weight: 800;
            color: #78350f;
            letter-spacing: 1px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .total-content-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .total-curr-name {
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
        }
        .total-curr-figure {
            font-size: 20px;
            font-weight: 900;
            color: var(--maroon);
            font-family: 'Outfit', sans-serif;
        }

        /* ─── THANK YOU & SIGNATURES ─── */
        .bottom-signatures-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin: 14px 0 10px;
        }
        .thankyou-block {
            flex: 1;
        }
        .thankyou-text {
            font-size: 10px;
            font-weight: 500;
            color: #334155;
            line-height: 1.5;
        }
        .bold-brand-name {
            font-weight: 800;
            color: var(--maroon);
            font-size: 10.5px;
        }
        .signature-stamp-block {
            flex-shrink: 0;
            text-align: center;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stamp-circle {
            width: 62px;
            height: 62px;
            border: 2px double rgba(128, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: rotate(-10deg);
            color: rgba(128, 0, 0, 0.7);
            background: #fffaf5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .stamp-line-1 {
            font-size: 5.5px;
            font-weight: 900;
            letter-spacing: 0.3px;
        }
        .stamp-line-2 {
            font-size: 6.5px;
            font-weight: 950;
            border-top: 0.8px solid rgba(128, 0, 0, 0.3);
            border-bottom: 0.8px solid rgba(128, 0, 0, 0.3);
            margin: 2px 0;
            padding: 0 4px;
        }
        .stamp-line-3 {
            font-size: 5.5px;
            font-weight: 800;
        }
        .signature-area {
            text-align: center;
        }
        .sig-title {
            font-size: 7.5px;
            font-weight: 800;
            color: #8c9aaf;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .sig-line {
            border-bottom: 1.2px solid #cbd5e1;
            width: 105px;
            margin: 0 auto;
        }

        /* ─── CONTACTS FOOTER ─── */
        .contacts-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid #edf2f7;
            font-size: 8.5px;
            color: #64748b;
        }
        .contact-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 500;
        }
        .contact-pill i {
            font-size: 8.5px;
            color: var(--gold);
        }

        /* Utility */
        .flex { display: flex; }
        .justify-between { justify-content: space-between; }
        .items-center { align-items: center; }
        .mb-6 { margin-bottom: 20px; }
        .gap-3 { gap: 12px; }
        .mt-6 { margin-top: 20px; }
        .text-center { text-align: center; }
        .text-gray-400 { color: #94a3b8; }
        .text-xs { font-size: 10px; }
        .mr-1 { margin-right: 4px; }
        .mr-2 { margin-right: 8px; }
        .text-uppercase { text-transform: uppercase; }
        .inline { display: inline; }
        
        .fade-up {
            animation: fadeUp 0.5s ease-out both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ==========================================================================
           PRINT MEDIA QUERY (LANDSCAPE A4 SINGLE SHEET 2-IN-1)
           ========================================================================== */
        @page {
            size: landscape;
            margin: 5mm 8mm;
        }

        @media print {
            .no-print,
            .sidebar,
            .admin-header,
            .sidebar-overlay,
            header,
            nav,
            footer {
                display: none !important;
            }

            html, body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: 100% !important;
                overflow: visible !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .admin-container,
            .main-wrapper,
            .content-area,
            .receipt-show-wrapper,
            .landscape-page-container {
                display: block !important;
                position: static !important;
                width: 100% !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
                background: white !important;
                border: none !important;
                box-shadow: none !important;
            }

            .receipt-landscape-sheet {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: flex-start !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                background: white !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                box-sizing: border-box !important;
            }

            .receipt-card {
                flex: 1 1 0 !important;
                width: calc(50% - 12px) !important;
                box-sizing: border-box !important;
                padding: 16px 18px !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 6px !important;
                background: #ffffff !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .original-card {
                border-top: 3.5px solid var(--maroon) !important;
            }

            .duplicate-card {
                border-top: 3.5px solid #475569 !important;
                background: #ffffff !important;
            }

            .duplicate-card .watermark-duplicate {
                display: block !important;
                opacity: 0.18 !important;
            }

            .duplicate-card .watermark-duplicate span {
                color: #dc2626 !important;
            }

            .center-cut-divider {
                width: 20px !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 6px 0 !important;
            }

            .vertical-dashed-line {
                border-left: 1.5px dashed #94a3b8 !important;
            }

            .scissor-icon, .cut-guide-text {
                color: #64748b !important;
            }
        }

        /* ─── SCREEN RESPONSIVENESS (< 980px) ─── */
        @media screen and (max-width: 980px) {
            .receipt-landscape-sheet {
                flex-direction: column;
                gap: 24px;
                padding: 16px;
            }
            .receipt-card {
                width: 100%;
            }
            .center-cut-divider {
                flex-direction: row;
                width: 100%;
                height: 30px;
                padding: 0 10px;
            }
            .vertical-dashed-line {
                border-left: none;
                border-top: 1.5px dashed #cbd5e1;
                width: 100%;
                height: 1px;
                margin: 0 8px;
            }
            .scissor-icon {
                transform: rotate(0deg);
            }
            .cut-guide-text {
                writing-mode: horizontal-tb;
            }
        }
    </style>
</x-dynamic-component>