<x-dynamic-component :component="Auth::user()->role === 'admin' ? 'admin-layout' : 'user-layout'">
    <div class="receipt-show-wrapper fade-up" id="receipt-app-root">
        
        <!-- HEADER ACTIONS & VIEW MODE SWITCHER (no-print) -->
        <div class="header-toolbar-container no-print">
            <div class="flex justify-between items-center flex-wrap gap-4 mb-5">
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.receipts.index') : route('receipts.index') }}"
                    class="btn-back">
                    <i class="fas fa-arrow-left mr-2"></i> Back to History
                </a>

                <!-- VIEW MODE TOGGLE (2-in-1 Dual Print vs Single Original) -->
                @if(Auth::user()->role === 'admin')
                    <div class="mode-toggle-group" role="tablist">
                        <button type="button" id="mode-dual-btn" class="mode-btn active" onclick="switchReceiptMode('dual')">
                            <i class="fas fa-columns mr-1.5"></i> 2-in-1 Print (Landscape + Duplicate)
                        </button>
                        <button type="button" id="mode-single-btn" class="mode-btn" onclick="switchReceiptMode('single')">
                            <i class="fas fa-file-invoice mr-1.5"></i> Single Original (For Sending/Client)
                        </button>
                    </div>
                @endif

                <!-- ACTION BUTTONS -->
                <div class="flex gap-2.5 items-center flex-wrap">
                    @if($receipt->booking_id && Auth::user()->role === 'admin')
                        <form action="{{ route('admin.receipts.send', $receipt->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-send-client" title="Send Receipt via SMS and Email">
                                <i class="fas fa-paper-plane mr-2"></i> Send to Client
                            </button>
                        </form>
                    @endif
                    <button onclick="window.print()" class="btn-print" id="print-action-btn">
                        <i class="fas fa-print mr-2"></i> <span id="print-btn-label">Print (2-in-1)</span>
                    </button>
                    <button id="download-pdf-btn" class="btn-download">
                        <i class="fas fa-file-pdf mr-2"></i> <span id="download-btn-label">Download PDF</span>
                    </button>
                    <button id="share-receipt-btn" class="btn-share">
                        <i class="fas fa-share-alt mr-2"></i> Share
                    </button>
                </div>
            </div>
        </div>

        <!-- ================= RECEIPT MAIN CONTAINER ================= -->
        <div class="receipt-container-viewport" id="receipt-viewport">
            
            <div class="receipt-sheet-wrapper mode-dual shadow-2xl" id="printable-receipt">
                
                <!-- ================= LEFT: ORIGINAL COPY ================= -->
                <div class="receipt-column original-copy" id="original-receipt-panel">
                    <div class="receipt-card-body">
                        
                        <!-- Header: Brand & Meta -->
                        <div class="receipt-header">
                            <div class="company-brand">
                                <img src="{{ asset('Images/image.png') }}" alt="Mwigito Excel Logo" class="receipt-logo">
                                <div class="brand-text">
                                    <h1>MWIGITO EXCEL</h1>
                                    <p>PREMIUM BUS SERVICES & FLEET MANAGEMENT</p>
                                </div>
                            </div>
                            <div class="receipt-meta">
                                <div class="badge-group">
                                    <span class="receipt-badge badge-original">OFFICIAL RECEIPT</span>
                                    <span class="copy-tag copy-tag-original">ORIGINAL COPY</span>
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
                        <div class="customer-section">
                            <div class="customer-grid">
                                <div class="customer-item">
                                    <span class="customer-label">NAME:</span>
                                    <span class="customer-value">{{ $receipt->customer_name ?? 'Valued Customer' }}</span>
                                </div>
                                <div class="customer-item">
                                    <span class="customer-label">PHONE:</span>
                                    <span class="customer-value">{{ $receipt->customer_phone ?? 'N/A' }}</span>
                                </div>
                                @if($receipt->payment_method)
                                    <div class="customer-item">
                                        <span class="customer-label">PAYMENT:</span>
                                        <span class="customer-value">{{ $receipt->payment_method }}</span>
                                    </div>
                                @endif
                                <div class="customer-item">
                                    <span class="customer-label">ISSUED BY:</span>
                                    <span class="customer-value">Mwigito Excel Accounts</span>
                                </div>
                            </div>
                        </div>

                        <!-- Service Details Table -->
                        <div class="service-section">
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
                                            <strong class="route-title">{{ $receipt->trip_route ?? 'Passenger Transport Route' }}</strong>
                                            <div class="service-note">Passenger transport service &amp; logistics</div>
                                        </td>
                                        <td class="vehicle-cell">{{ $receipt->bus_number ?? 'N/A' }}</td>
                                        <td class="text-right amount-value">{{ number_format($receipt->amount ?? 0, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Total Amount Highlight -->
                        <div class="total-amount-section">
                            <div class="total-label">TOTAL AMOUNT PAID</div>
                            <div class="total-value-line">
                                <span class="total-currency">Kenya Shillings</span>
                                <span class="total-figure">KES {{ number_format($receipt->amount ?? 0, 2) }}</span>
                            </div>
                        </div>

                        <!-- Thank You & Signature/Stamp Area -->
                        <div class="thankyou-signature-row">
                            <div class="thankyou-left">
                                <div class="thankyou-text-simple">
                                    Thank you for choosing<br>
                                    <span class="company-name-bold">Mwigito Excel Bus Services.</span><br>
                                    We appreciate your trust.
                                </div>
                            </div>
                            <div class="signature-right">
                                <div class="stamp-circle">
                                    <span class="stamp-text">MWIGITO EXCEL</span>
                                    <span class="stamp-verified">VERIFIED</span>
                                    <span class="stamp-date">{{ $receipt->receipt_date ? $receipt->receipt_date->format('Y') : date('Y') }}</span>
                                </div>
                                <div class="signature-area">
                                    <div class="signature-label">AUTHORIZED SIGNATURE</div>
                                    <div class="signature-line"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Footer -->
                        <div class="contact-footer-row">
                            <div class="contact-item"><i class="fas fa-phone-alt"></i> +254 722 319 146</div>
                            <div class="contact-item"><i class="fas fa-envelope"></i> mwigitoexcelseniorschool@gmail.com</div>
                            <div class="contact-item"><i class="fas fa-map-marker-alt"></i> Njoro, Kenya</div>
                        </div>

                    </div>
                </div>

                <!-- ================= CENTER EXACT A4 CUT DIVIDER ================= -->
                <div class="receipt-center-divider" id="receipt-divider">
                    <div class="cut-guide-top">
                        <i class="fas fa-scissors cut-icon"></i>
                        <span class="cut-text-vertical">CUT HERE (EXACT CENTER)</span>
                    </div>
                    <div class="divider-dashed-line"></div>
                    <div class="cut-guide-bottom">
                        <span class="cut-text-vertical">50% A4 SPLIT</span>
                        <i class="fas fa-scissors cut-icon"></i>
                    </div>
                </div>

                <!-- ================= RIGHT: DUPLICATE COPY ================= -->
                <div class="receipt-column duplicate-copy" id="duplicate-receipt-panel">
                    
                    <!-- FULL EXTENDED WATERMARK OVERLAY (ACROSS ENTIRE DUPLICATE RECEIPT) -->
                    <div class="watermark-duplicate-full" aria-hidden="true">
                        <div class="watermark-band-top">DUPLICATE COPY &bull; MWIGITO EXCEL &bull; OFFICE RECORD</div>
                        <div class="watermark-main-stamp">
                            <div class="watermark-stamp-inner">
                                <div class="watermark-text-huge">DUPLICATE</div>
                                <div class="watermark-sub-text">OFFICIAL OFFICE RECORD COPY</div>
                            </div>
                        </div>
                        <div class="watermark-band-bottom">ACCOUNTING &bull; NON-TRANSFERABLE &bull; DUPLICATE</div>
                    </div>

                    <div class="receipt-card-body">
                        
                        <!-- Header: Brand & Meta -->
                        <div class="receipt-header">
                            <div class="company-brand">
                                <img src="{{ asset('Images/image.png') }}" alt="Mwigito Excel Logo" class="receipt-logo">
                                <div class="brand-text">
                                    <h1>MWIGITO EXCEL</h1>
                                    <p>PREMIUM BUS SERVICES & FLEET MANAGEMENT</p>
                                </div>
                            </div>
                            <div class="receipt-meta">
                                <div class="badge-group">
                                    <span class="receipt-badge badge-duplicate">OFFICIAL RECEIPT</span>
                                    <span class="copy-tag copy-tag-duplicate">DUPLICATE COPY</span>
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
                        <div class="customer-section">
                            <div class="customer-grid">
                                <div class="customer-item">
                                    <span class="customer-label">NAME:</span>
                                    <span class="customer-value">{{ $receipt->customer_name ?? 'Valued Customer' }}</span>
                                </div>
                                <div class="customer-item">
                                    <span class="customer-label">PHONE:</span>
                                    <span class="customer-value">{{ $receipt->customer_phone ?? 'N/A' }}</span>
                                </div>
                                @if($receipt->payment_method)
                                    <div class="customer-item">
                                        <span class="customer-label">PAYMENT:</span>
                                        <span class="customer-value">{{ $receipt->payment_method }}</span>
                                    </div>
                                @endif
                                <div class="customer-item">
                                    <span class="customer-label">ISSUED BY:</span>
                                    <span class="customer-value">Mwigito Excel Accounts</span>
                                </div>
                            </div>
                        </div>

                        <!-- Service Details Table -->
                        <div class="service-section">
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
                                            <strong class="route-title">{{ $receipt->trip_route ?? 'Passenger Transport Route' }}</strong>
                                            <div class="service-note">Passenger transport service &amp; logistics</div>
                                        </td>
                                        <td class="vehicle-cell">{{ $receipt->bus_number ?? 'N/A' }}</td>
                                        <td class="text-right amount-value">{{ number_format($receipt->amount ?? 0, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Total Amount Highlight -->
                        <div class="total-amount-section">
                            <div class="total-label">TOTAL AMOUNT PAID</div>
                            <div class="total-value-line">
                                <span class="total-currency">Kenya Shillings</span>
                                <span class="total-figure">KES {{ number_format($receipt->amount ?? 0, 2) }}</span>
                            </div>
                        </div>

                        <!-- Thank You & Signature/Stamp Area -->
                        <div class="thankyou-signature-row">
                            <div class="thankyou-left">
                                <div class="thankyou-text-simple">
                                    Thank you for choosing<br>
                                    <span class="company-name-bold">Mwigito Excel Bus Services.</span><br>
                                    We appreciate your trust.
                                </div>
                            </div>
                            <div class="signature-right">
                                <div class="stamp-circle">
                                    <span class="stamp-text">MWIGITO EXCEL</span>
                                    <span class="stamp-verified">VERIFIED</span>
                                    <span class="stamp-date">{{ $receipt->receipt_date ? $receipt->receipt_date->format('Y') : date('Y') }}</span>
                                </div>
                                <div class="signature-area">
                                    <div class="signature-label">AUTHORIZED SIGNATURE</div>
                                    <div class="signature-line"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Footer -->
                        <div class="contact-footer-row">
                            <div class="contact-item"><i class="fas fa-phone-alt"></i> +254 722 319 146</div>
                            <div class="contact-item"><i class="fas fa-envelope"></i> mwigitoexcelseniorschool@gmail.com</div>
                            <div class="contact-item"><i class="fas fa-map-marker-alt"></i> Njoro, Kenya</div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="mt-5 text-center text-gray-400 text-xs no-print" id="footer-status-text">
                <i class="fas fa-lock mr-1"></i> Official System-Generated Document &bull; 
                <span id="mode-hint-text">2-in-1 Landscape Format (Original + Office Duplicate)</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT CONTROLLER (MODE TOGGLE + PDF GENERATOR) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <script>
        let currentMode = 'dual'; // 'dual' (Landscape 2-in-1) or 'single' (Portrait Original Only)

        function switchReceiptMode(mode) {
            currentMode = mode;
            const sheet = document.getElementById('printable-receipt');
            const dualBtn = document.getElementById('mode-dual-btn');
            const singleBtn = document.getElementById('mode-single-btn');
            const printLabel = document.getElementById('print-btn-label');
            const downloadLabel = document.getElementById('download-btn-label');
            const hintText = document.getElementById('mode-hint-text');

            if (mode === 'single') {
                sheet.classList.remove('mode-dual');
                sheet.classList.add('mode-single');
                if (dualBtn) dualBtn.classList.remove('active');
                if (singleBtn) singleBtn.classList.add('active');
                if (printLabel) printLabel.textContent = 'Print (Single Original)';
                if (downloadLabel) downloadLabel.textContent = 'Download PDF (Single)';
                if (hintText) hintText.textContent = 'Single Original Format (Portrait / Ready for Sending & Download)';
                document.body.classList.add('print-single-mode');
                document.body.classList.remove('print-dual-mode');
            } else {
                sheet.classList.remove('mode-single');
                sheet.classList.add('mode-dual');
                if (dualBtn) dualBtn.classList.add('active');
                if (singleBtn) singleBtn.classList.remove('active');
                if (printLabel) printLabel.textContent = 'Print (2-in-1 Landscape)';
                if (downloadLabel) downloadLabel.textContent = 'Download PDF (2-in-1)';
                if (hintText) hintText.textContent = '2-in-1 Landscape Format (Original + Office Duplicate)';
                document.body.classList.add('print-dual-mode');
                document.body.classList.remove('print-single-mode');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Check URL parameters for initial mode e.g. ?view=single
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('view') === 'single' || {{ Auth::user()->role !== 'admin' ? 'true' : 'false' }}) {
                switchReceiptMode('single');
            } else {
                switchReceiptMode('dual');
            }

            // DOWNLOAD PDF HANDLER
            const downloadBtn = document.getElementById('download-pdf-btn');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', function () {
                    const isSingle = currentMode === 'single';
                    const element = isSingle 
                        ? document.getElementById('original-receipt-panel') 
                        : document.getElementById('printable-receipt');
                    
                    const options = {
                        margin: isSingle ? [0.25, 0.3, 0.25, 0.3] : [0.15, 0.2, 0.15, 0.2],
                        filename: isSingle 
                            ? 'Mwigito_Receipt_Original_{{ $receipt->receipt_no ?? "MW-DW7M8CDV" }}.pdf'
                            : 'Mwigito_Receipt_2in1_{{ $receipt->receipt_no ?? "MW-DW7M8CDV" }}.pdf',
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
                            orientation: isSingle ? 'portrait' : 'landscape' 
                        }
                    };

                    downloadBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> Generating PDF...';
                    downloadBtn.disabled = true;

                    html2pdf().from(element).set(options).save().then(() => {
                        downloadBtn.innerHTML = '<i class="fas fa-file-pdf mr-2"></i> ' + (isSingle ? 'Download PDF (Single)' : 'Download PDF (2-in-1)');
                        downloadBtn.disabled = false;
                    }).catch(err => {
                        console.error('PDF Error:', err);
                        downloadBtn.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> Error';
                        downloadBtn.disabled = false;
                        alert('Could not generate PDF. Please use the Print button instead.');
                    });
                });
            }

            // SHARE RECEIPT HANDLER
            const shareBtn = document.getElementById('share-receipt-btn');
            if (shareBtn) {
                shareBtn.addEventListener('click', function () {
                    const shareData = {
                        title: 'Mwigito Excel Receipt - {{ $receipt->receipt_no ?? "MW-DW7M8CDV" }}',
                        text: 'Official Receipt for {{ $receipt->customer_name ?? "Valued Customer" }} (KES {{ number_format($receipt->amount ?? 0, 2) }}) from Mwigito Excel.',
                        url: window.location.origin + window.location.pathname + '?view=single'
                    };

                    if (navigator.share) {
                        navigator.share(shareData).catch(err => console.log('Error sharing:', err));
                    } else {
                        const dummy = document.createElement('input');
                        document.body.appendChild(dummy);
                        dummy.value = shareData.url;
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
            --maroon-deep: #400000;
            --gold: #c9a84c;
            --slate-text: #0f172a;
            --slate-muted: #64748b;
            --slate-border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        .receipt-show-wrapper {
            padding: 24px 16px 40px;
            background: #f1f5f9;
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .header-toolbar-container {
            max-width: 1340px;
            margin: 0 auto;
        }

        .receipt-container-viewport {
            max-width: 1340px;
            margin: 0 auto;
        }

        /* ─── MODE TOGGLE PILLS ─── */
        .mode-toggle-group {
            display: inline-flex;
            background: #e2e8f0;
            padding: 4px;
            border-radius: 12px;
            gap: 4px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }

        .mode-btn {
            border: none;
            background: transparent;
            padding: 8px 16px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
        }

        .mode-btn:hover {
            color: var(--maroon);
        }

        .mode-btn.active {
            background: #ffffff;
            color: var(--maroon);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        /* ─── ACTION BUTTONS ─── */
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
            padding: 9px 18px;
            border-radius: 10px;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(128, 0, 0, 0.2);
        }
        .btn-print:hover { transform: translateY(-2px); background: var(--maroon-dark); }
        .btn-download {
            background: #1e293b;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-weight: 800;
        }
        .btn-download:hover { background: #000; transform: translateY(-2px); }
        .btn-share {
            background: #059669;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-weight: 800;
        }
        .btn-share:hover { background: #047857; transform: translateY(-2px); }
        .btn-send-client {
            background: var(--gold);
            color: #1e1b10;
            border: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-weight: 800;
        }
        .btn-send-client:hover { filter: brightness(1.06); transform: translateY(-2px); }
        .btn-back {
            color: var(--maroon);
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            background: transparent;
        }

        /* ==========================================================================
           MAIN RECEIPT CONTAINER STYLING (2-IN-1 DUAL MODE)
           ========================================================================== */
        .receipt-sheet-wrapper {
            background: #ffffff;
            border-radius: 14px;
            color: var(--slate-text);
            position: relative;
            background-color: #ffffff;
            transition: all 0.3s ease;
        }

        /* ─── DUAL MODE (2-IN-1 LANDSCAPE) ─── */
        .receipt-sheet-wrapper.mode-dual {
            display: grid;
            grid-template-columns: 1fr 28px 1fr;
            align-items: stretch;
            padding: 24px 28px;
            min-height: 640px;
            width: 100%;
        }

        /* ─── SINGLE MODE (ORIGINAL ONLY PORTRAIT) ─── */
        .receipt-sheet-wrapper.mode-single {
            display: block;
            max-width: 820px;
            margin: 0 auto;
            padding: 32px 40px;
        }

        .receipt-sheet-wrapper.mode-single #duplicate-receipt-panel,
        .receipt-sheet-wrapper.mode-single #receipt-divider {
            display: none !important;
        }

        .receipt-sheet-wrapper.mode-single .receipt-column {
            width: 100% !important;
            max-width: 100% !important;
            border: none !important;
            padding: 0 !important;
        }

        /* ─── COLUMN STYLING ─── */
        .receipt-column {
            position: relative;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
            border-radius: 8px;
            overflow: hidden;
            height: 100%;
        }

        .receipt-sheet-wrapper.mode-dual .receipt-column {
            padding: 16px 20px 18px 20px;
            border: 1px solid #edf2f7;
        }

        .original-copy {
            border-top: 4px solid var(--maroon) !important;
        }

        .duplicate-copy {
            border-top: 4px solid #475569 !important;
            background: #fafbfc;
        }

        .receipt-card-body {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            height: 100%;
            justify-content: space-between;
            flex: 1;
        }

        /* ==========================================================================
           FULL EXTENDED DUPLICATE WATERMARK (COVERS THE ENTIRE DUPLICATE RECEIPT)
           ========================================================================== */
        .watermark-duplicate-full {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 30px 15px;
            pointer-events: none;
            user-select: none;
            z-index: 1;
            overflow: hidden;
            opacity: 0.16;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .watermark-band-top,
        .watermark-band-bottom {
            font-size: 8.5px;
            font-weight: 900;
            letter-spacing: 4px;
            color: #b91c1c;
            text-transform: uppercase;
            white-space: nowrap;
            transform: rotate(-10deg);
        }

        .watermark-main-stamp {
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(-30deg);
            margin: auto 0;
        }

        .watermark-stamp-inner {
            border: 5px dashed #b91c1c;
            padding: 12px 36px;
            border-radius: 14px;
            background: rgba(254, 242, 242, 0.45);
            text-align: center;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .watermark-text-huge {
            font-family: 'Outfit', sans-serif;
            font-size: 64px;
            font-weight: 950;
            letter-spacing: 10px;
            color: #b91c1c;
            line-height: 1;
            text-transform: uppercase;
        }

        .watermark-sub-text {
            font-size: 8px;
            font-weight: 900;
            letter-spacing: 3px;
            color: #991b1b;
            margin-top: 6px;
            text-transform: uppercase;
            border-top: 1px solid rgba(185, 28, 28, 0.4);
            padding-top: 4px;
        }

        /* ==========================================================================
           CENTER EXACT A4 CUT / TEAR DIVIDER (50% SPLIT)
           ========================================================================== */
        .receipt-center-divider {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            color: #94a3b8;
            user-select: none;
        }

        .cut-guide-top,
        .cut-guide-bottom {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .divider-dashed-line {
            flex: 1;
            border-left: 2px dashed #cbd5e1;
            width: 1px;
            margin: 6px 0;
        }

        .cut-icon {
            font-size: 12px;
            color: #94a3b8;
            transform: rotate(90deg);
        }

        .cut-text-vertical {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            font-size: 7px;
            letter-spacing: 1.5px;
            color: #94a3b8;
            font-weight: 800;
            text-transform: uppercase;
        }

        /* ==========================================================================
           RECEIPT INTERNAL COMPONENTS (PROPORTIONED FOR TALLER/FULL A4 FIT)
           ========================================================================== */
        /* Header */
        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
            gap: 12px;
            border-bottom: 1.5px solid #f1f5f9;
            padding-bottom: 12px;
        }
        .company-brand {
            display: flex;
            align-items: center;
            gap: 12px;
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
            font-weight: 800;
            color: var(--slate-muted);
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
            gap: 5px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }
        .receipt-badge {
            color: white;
            padding: 3px 9px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.8px;
            border-radius: 4px;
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
            padding: 2.5px 6px;
            border-radius: 4px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .copy-tag-original {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .copy-tag-duplicate {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .meta-row {
            display: flex;
            justify-content: flex-end;
            gap: 6px;
            margin-bottom: 2.5px;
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

        /* Customer Section */
        .customer-section {
            margin-bottom: 14px;
            background: #f8fafc;
            border-radius: 6px;
            padding: 10px 14px;
            border-left: 3.5px solid var(--gold);
        }
        .customer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 14px;
            font-size: 11px;
        }
        .customer-item {
            display: flex;
            gap: 6px;
            align-items: baseline;
        }
        .customer-label {
            font-weight: 800;
            color: #64748b;
            font-size: 9.5px;
            min-width: 52px;
        }
        .customer-value {
            font-weight: 700;
            color: #0f172a;
            font-size: 11px;
            word-break: break-word;
        }

        /* Service Section */
        .service-section {
            margin-bottom: 12px;
            flex-grow: 1;
        }
        .section-title {
            font-size: 9px;
            font-weight: 800;
            color: #64748b;
            letter-spacing: 1px;
            margin-bottom: 6px;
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
            border-bottom: 1.5px solid #e2e8f0;
            letter-spacing: 0.5px;
        }
        .receipt-table td {
            padding: 10px 6px 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 11px;
            vertical-align: top;
        }
        .receipt-table td:last-child, .receipt-table th:last-child {
            padding-right: 0;
        }
        .text-right {
            text-align: right;
        }
        .route-title {
            font-size: 11.5px;
            color: #0f172a;
        }
        .service-note {
            font-size: 8.5px;
            color: #94a3b8;
            margin-top: 2px;
        }
        .vehicle-cell {
            font-weight: 700;
            color: #334155;
        }
        .amount-value {
            font-weight: 900;
            color: #0f172a;
        }

        /* Total Section */
        .total-amount-section {
            background: #fffdfa;
            padding: 10px 14px;
            margin: 10px 0 14px;
            border-left: 3.5px solid var(--gold);
            border-radius: 5px;
            border: 1px solid #fef3c7;
            border-left-width: 3.5px;
        }
        .total-label {
            font-size: 8.5px;
            font-weight: 800;
            color: #78350f;
            letter-spacing: 1px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .total-value-line {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .total-currency {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
        }
        .total-figure {
            font-size: 19px;
            font-weight: 900;
            color: var(--maroon);
            font-family: 'Outfit', sans-serif;
        }

        /* Thank You & Signature Row */
        .thankyou-signature-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin: 8px 0;
            padding-top: 6px;
        }
        .thankyou-left {
            flex: 1;
        }
        .thankyou-text-simple {
            font-size: 9.5px;
            font-weight: 500;
            color: #475569;
            line-height: 1.5;
        }
        .company-name-bold {
            font-weight: 800;
            color: var(--maroon);
            font-size: 10px;
        }
        .signature-right {
            flex-shrink: 0;
            text-align: center;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stamp-circle {
            width: 58px;
            height: 58px;
            border: 2px double rgba(128, 0, 0, 0.45);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: rotate(-8deg);
            color: rgba(128, 0, 0, 0.7);
            background: #fffaf5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .stamp-text {
            font-size: 5.5px;
            font-weight: 900;
            letter-spacing: 0.3px;
        }
        .stamp-verified {
            font-size: 6.5px;
            font-weight: 950;
            border-top: 0.8px solid rgba(128, 0, 0, 0.3);
            border-bottom: 0.8px solid rgba(128, 0, 0, 0.3);
            margin: 1.5px 0;
            padding: 0 3px;
        }
        .stamp-date {
            font-size: 5.5px;
            font-weight: 800;
        }
        .signature-area {
            text-align: center;
        }
        .signature-label {
            font-size: 7px;
            font-weight: 800;
            color: #8c9aaf;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .signature-line {
            border-bottom: 1.2px solid #cbd5e1;
            width: 90px;
            margin: 0 auto;
        }

        /* Contact Footer */
        .contact-footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #edf2f7;
            font-size: 8px;
            color: #64748b;
        }
        .contact-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 500;
        }
        .contact-item i {
            font-size: 8px;
            color: var(--gold);
        }

        /* Utility */
        .flex { display: flex; }
        .justify-between { justify-content: space-between; }
        .items-center { align-items: center; }
        .mb-5 { margin-bottom: 20px; }
        .gap-4 { gap: 16px; }
        .gap-2\.5 { gap: 10px; }
        .mt-5 { margin-top: 20px; }
        .text-center { text-align: center; }
        .text-gray-400 { color: #94a3b8; }
        .text-xs { font-size: 10px; }
        .mr-1 { margin-right: 4px; }
        .mr-1\.5 { margin-right: 6px; }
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
           PRINT MEDIA QUERY (LANDSCAPE A4 EXACT 50% CENTER CUT & TALL FIT)
           ========================================================================== */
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
            .receipt-container-viewport {
                display: block !important;
                position: static !important;
                width: 100% !important;
                height: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
                background: white !important;
                border: none !important;
                box-shadow: none !important;
            }

            /* DUAL MODE (LANDSCAPE A4 EXACT FIT) */
            body.print-dual-mode {
                /* page rule */
            }

            @page {
                size: landscape;
                margin: 4mm 6mm;
            }

            .receipt-sheet-wrapper.mode-dual {
                display: grid !important;
                grid-template-columns: calc(50% - 10px) 20px calc(50% - 10px) !important;
                width: 100% !important;
                height: 196mm !important;
                min-height: 196mm !important;
                max-height: 196mm !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                background: white !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                box-sizing: border-box !important;
            }

            .receipt-sheet-wrapper.mode-dual .receipt-column {
                height: 100% !important;
                min-height: 196mm !important;
                max-height: 196mm !important;
                box-sizing: border-box !important;
                padding: 12px 16px !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 6px !important;
                background: #ffffff !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
            }

            .duplicate-copy {
                background: #fbfcfd !important;
            }

            .watermark-duplicate-full {
                opacity: 0.18 !important;
                display: flex !important;
            }

            .receipt-center-divider {
                width: 20px !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 6px 0 !important;
            }

            .divider-dashed-line {
                border-left: 2px dashed #94a3b8 !important;
            }

            .cut-icon, .cut-text-vertical {
                color: #64748b !important;
            }

            /* SINGLE MODE (PORTRAIT A4) */
            body.print-single-mode {
                /* page rule */
            }

            .receipt-sheet-wrapper.mode-single {
                display: block !important;
                width: 100% !important;
                height: auto !important;
                margin: 0 !important;
                padding: 10mm 15mm !important;
                box-shadow: none !important;
                border: none !important;
            }

            .receipt-sheet-wrapper.mode-single .receipt-column {
                border: 1px solid #cbd5e1 !important;
                padding: 20mm !important;
                border-radius: 8px !important;
            }
        }

        /* ─── SCREEN RESPONSIVENESS (< 980px) ─── */
        @media screen and (max-width: 980px) {
            .receipt-sheet-wrapper.mode-dual {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 16px;
            }
            .receipt-center-divider {
                flex-direction: row;
                width: 100%;
                height: 32px;
                padding: 0 10px;
            }
            .cut-guide-top, .cut-guide-bottom {
                flex-direction: row;
            }
            .divider-dashed-line {
                border-left: none;
                border-top: 2px dashed #cbd5e1;
                width: 100%;
                height: 1px;
                margin: 0 8px;
            }
            .cut-icon {
                transform: rotate(0deg);
            }
            .cut-text-vertical {
                writing-mode: horizontal-tb;
            }
        }
    </style>
</x-dynamic-component>