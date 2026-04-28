<?php include 'counter.php'; ?>
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- Favicon -->
    <link rel="shortcut icon" href="Government_Seal_of_Bangladesh.svg.webp" />
    <link rel="icon" href="Government_Seal_of_Bangladesh.svg.webp" sizes="32x32" />
    <link rel="apple-touch-icon" href="Government_Seal_of_Bangladesh.svg.webp">

    <!-- SEO Meta Tags -->
    <title>অবিবাহিত কার্ড জেনারেটর | নিজের প্রিমিয়াম ব্যাচেলর কার্ড তৈরি করুন</title>
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="author" content="Md Shafiqul Islam" />
    <meta name="developer" content="Md Shafiqul Islam" />
    <meta name="keywords" content="অবিবাহিত কার্ড, ব্যাচেলর কার্ড জেনারেটর, Bachelor Card Generator, Fun ID Card, Single Card Bangladesh, ডিজিটাল অবিবাহিত কার্ড, Shafiqul Islam, Bachelor Identity Card, ব্যাচেলর আইডি কার্ড তৈরি" />
    <meta name="description" content="আপনার নাম ও ছবি দিয়ে মাত্র কয়েক সেকেন্ডে প্রিমিয়াম অবিবাহিত বা ব্যাচেলর কার্ড তৈরি করুন। এটি একটি মজার ডিজিটাল আইডি কার্ড জেনারেটর যা বন্ধুদের সাথে শেয়ার করার জন্য সেরা।" />
    <meta name="url" content="https://unmarriedcard.shafiqdevs.com/" />

    <!-- Open Graph / Facebook -->
    <meta property="og:site_name" content="জাতীয় অবিবাহিত সনদপত্র">
    <meta property="og:title" content="ডিজিটাল অবিবাহিত পরিচয়পত্র">
    <meta property="og:description" content="ডিজিটাল রূপান্তরের অঙ্গীকারে অবিবাহিত নাগরিকদের জন্য ডিজিটাল পরিচয়পত্র সেবা। আপনার অবিবাহিত স্ট্যাটাস নিশ্চিত করতে এবং ডিজিটাল সনদপত্র সংগ্রহ করতে এখনই তথ্য প্রদান করুন।">
    <meta property="og:url" content="https://unmarriedcard.shafiqdevs.com/">
    <meta property="og:type" content="website">
    <meta property="og:image" content="Government_Seal_of_Bangladesh.svg.webp">


    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="অবিবাহিত কার্ড জেনারেটর | Bachelor Card">
    <meta name="twitter:description" content="ডিজিটাল ব্যাচেলর কার্ড তৈরি করুন মাত্র কয়েক সেকেন্ডে।">
    <meta name="twitter:image" content="Government_Seal_of_Bangladesh.svg.webp">

    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --bg-green: #01783e;
            --text-yellow: #fff412;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f0f2f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 10px;
        }

        .header {
            text-align: center;
            margin: 15px 0;
        }

        .header h1 {
            color: var(--bg-green);
            font-size: 22px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card-wrapper {
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            padding: 10px 0;
        }

        .card {
            width: 100%;
            max-width: 450px;
            aspect-ratio: 1.58 / 1;
            background-color: var(--bg-green);

            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: var(--white);
            z-index: 1;
            flex-shrink: 0;
        }

        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
            pointer-events: none;
            border-radius: 12px;
        }

        .card-inner {
            padding: 4%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .top-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-img {
            width: clamp(35px, 10vw, 50px);
            height: auto;
        }

        .brand-txt h2 {
            font-size: clamp(14px, 4vw, 20px);
            font-weight: 700;
            line-height: 1.1;
        }

        .brand-txt p {
            font-size: clamp(8px, 2vw, 10px);
            opacity: 0.8;
        }

        .badge {
            background: var(--text-yellow);
            color: #000;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: clamp(9px, 2.5vw, 17px);
            font-weight: 700;

        }


        .mid-row {
            display: flex;
            gap: 10px;
            align-items: center;
            margin: 5px 0;
        }

        .info-col {
            flex: 1;
            min-width: 0;
        }

        .name {
            font-size: clamp(16px, 5vw, 24px);
            color: var(--text-yellow);
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .status {
            font-size: clamp(12px, 3.5vw, 16px);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .details {
            font-size: clamp(9px, 2.8vw, 12px);
            line-height: 1.4;
        }

        .details div {
            display: flex;
        }

        .details span {
            width: 65px;
            opacity: 0.8;
            flex-shrink: 0;
        }

        .photo-box {
            width: clamp(75px, 22vw, 100px);
            height: clamp(95px, 28vw, 125px);
            border: 2px solid var(--white);
            border-radius: 8px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .photo-ph {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            opacity: 0.5;
        }


        .bottom-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 6px;
        }

        .qr-box {
            width: clamp(35px, 10vw, 45px);
            height: clamp(35px, 10vw, 45px);
            background: #fff;
            padding: 2px;
            border-radius: 4px;
        }

        .qr-box img {
            width: 100%;
            height: 100%;
        }

        .icon-group {
            display: flex;
            gap: 8px;
        }

        .icon-item {
            text-align: center;
            font-size: clamp(6px, 1.8vw, 9px);
        }

        .icon-item i {
            color: var(--text-yellow);
            display: block;
            font-size: clamp(9px, 2.5vw, 12px);
            margin-bottom: 2px;
        }

        .form-area {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .input-box {
            margin-bottom: 15px;
        }

        .input-box label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .input-box input,
        .input-box select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }

        .btn {
            width: 100%;
            padding: 15px;
            background: var(--bg-green);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .page-footer {
            margin-top: 10px;
            text-align: center;
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .dev-link {
            color: #00d4ff;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s ease;
            border-bottom: 1px solid transparent;
        }


        .card-note {
            font-size: clamp(6px, 1.8vw, 8px);
            text-align: center;
            opacity: 0.7;
            position: absolute;
            bottom: 3px;
            left: 0;
            width: 100%;
            letter-spacing: 0.5px;
            color: var(--white);
            font-style: italic;
            pointer-events: none;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>ডিজিটাল অবিবাহিত পরিচয়পত্র</h1>
    </div>

    <div class="container">
        <div class="card-wrapper">
            <div class="card" id="bCard">
                <div class="card-inner">
                    <div class="top-row">
                        <div class="logo-box">
                            <img
                                src="Government_Seal_of_Bangladesh.svg.webp"
                                class="logo-img" alt="logo" crossorigin="anonymous">
                            <div class="brand-txt">
                                <h2>অবিবাহিত পরিচয়পত্র</h2>
                                 <p>জাতীয় অবিবাহিত নিবন্ধন কর্তৃপক্ষ</p>
                            </div>
                        </div>
                        <div class="badge">অবিবাহিত</div>
                    </div>

                    <div class="mid-row">
                        <div class="info-col">
                            <div class="name" id="dispName">আপনার নাম</div>
                            <div class="status" id="dispStatus">আপনার অবস্থা</div>
                            <div class="details">
                                <div><span>কার্ড আইডি</span><strong id="dispId">: BN-558210</strong></div>
                                <div><span>ইস্যু তারিখ</span><strong id="dispDate">: ২০/০৫/২০২৪</strong></div>
                                <div><span>কার্ডের মেয়াদ</span><strong style="color: var(--text-yellow)">: বিয়ের আগ পর্যন্ত</strong>
                                </div>
                            </div>
                        </div>
                        <div class="photo-box">
                            <div class="photo-ph" id="pholder">ফটো দিন</div>
                            <img id="cardImg" src="" alt="profile">
                        </div>
                    </div>

                    <div class="bottom-row">
                        <div class="qr-box">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=Bachelor" id="qrImg" alt="qr"
                                crossorigin="anonymous">
                        </div>
                        <div class="icon-group">
                             <div class="icon-item"><i class="fas fa-shield-alt"></i>আজীবন মেম্বারশিপ</div>
                             <div class="icon-item"><i class="fas fa-microchip"></i>সিঙ্গেল ভেরিফাইড</div>
                            <div class="icon-item"><i class="fas fa-rocket"></i>প্যারা-প্রতিরোধক</div>
                        </div>
                    </div>
                    <div class="card-note">কার্ডটি শুধুমাত্র মজার জন্য তৈরি</div>
                </div>
            </div>
        </div>

        <div class="form-area">
            <div class="input-box">
                <label>আপনার নাম</label>
                <input type="text" id="inName" placeholder="উদাঃ আব্দুল্লাহ" oninput="update()">
            </div>
            <div class="input-box">
                <label>আপনার অবস্থা</label>
                <select id="inOcc" onchange="update()">
                    <option value="গর্বিত অবিবাহিত">-- নির্বাচন করুন --</option>
                    <option value="অবিবাহিত সরকারি চাকরিজীবী">অবিবাহিত সরকারি চাকরিজীবী</option>
                    <option value="অবিবাহিত প্রো">অবিবাহিত প্রো</option>
                    <option value="অবিবাহিত বেকার">অবিবাহিত বেকার</option>
                    <option value="অবিবাহিত ব্যাচেলর">অবিবাহিত ব্যাচেলর</option>
                </select>
            </div>
            <div class="input-box">
                <label>ছবি নির্বাচন করুন</label>
                <input type="file" accept="image/*" onchange="preview(this)">
            </div>
            <button class="btn" onclick="download()">কার্ড ডাউনলোড করুন</button>
        </div>

        <div class="page-footer">
            Developed by <a href="https://shafiqdevs.com/" target="_blank" class="dev-link">Shafiqul Islam</a><br>
            Cards are generated locally. No data is uploaded.
        </div>
    </div>

    <script>
        function update() {
            const name = document.getElementById('inName').value || "আপনার নাম";
            const occ = document.getElementById('inOcc').value;
            document.getElementById('dispName').innerText = name;
            document.getElementById('dispStatus').innerText = occ;

            const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=${encodeURIComponent(name + ' - ' + occ)}`;
            document.getElementById('qrImg').src = qrUrl;
        }

        function preview(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    document.getElementById('cardImg').src = e.target.result;
                    document.getElementById('cardImg').style.display = 'block';
                    document.getElementById('pholder').style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        window.onload = () => {
            const d = new Date();
            document.getElementById('dispDate').innerText = ": " + d.getDate() + "/" + (d.getMonth() + 1) + "/" + d.getFullYear();
            document.getElementById('dispId').innerText = ": BN-" + Math.floor(100000 + Math.random() * 900000);
        };

        async function download() {
            const card = document.getElementById('bCard');
            const btn = document.querySelector('.btn');
            btn.innerText = "তৈরি হচ্ছে...";

            try {
                const canvas = await html2canvas(card, {
                    scale: 3,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: null,
                    width: card.offsetWidth,
                    height: card.offsetHeight
                });

                const link = document.createElement('a');
                link.download = 'Bachelor_ID.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            } catch (e) {
                alert("ডাউনলোড সমস্যা হয়েছে। ব্রাউজার আপডেট করুন।");
            }
            btn.innerText = "কার্ড ডাউনলোড করুন";
        }
    </script>

    <script>
        // রাইট ক্লিক বন্ধ এবং মেসেজ প্রদর্শন
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            alert('ডান ক্লিক করে লাভ নাই ভাই ,এভাবে কোড পাওয়া যাবে না 😏');
        }, false);

        // কিবোর্ড শর্টকাট বন্ধ করা (F12, Ctrl+U, Ctrl+Shift+I ইত্যাদি)
        document.onkeydown = function(e) {
            // F12 কী ব্লক
            if (event.keyCode == 123) {
                return false;
            }
            // Ctrl+Shift+I (Inspect Element) ব্লক
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
                return false;
            }
            // Ctrl+Shift+C (Inspect Element) ব্লক
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
                return false;
            }
            // Ctrl+Shift+J (Console) ব্লক
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
                return false;
            }
            // Ctrl+U (View Source) ব্লক
            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
                return false;
            }
            // Ctrl+S (Save Page) ব্লক
            if (e.ctrlKey && e.keyCode == 'S'.charCodeAt(0)) {
                return false;
            }
        };
    </script>
</body>

</html>