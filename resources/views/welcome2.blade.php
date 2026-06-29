<!DOCTYPE html>
<html>
<head>
    <title>Hospital PDF</title>

    <style>
        html, body {
            margin: 0;
            height: 100%;
            overflow: hidden;
            background: #f5f6fa;
        }

        .pdf-wrapper {
            position: relative;
            width: 100%;
            height: 100vh;
        }
        iframe {
    width: 100%;
    height: 100vh;
    border: none;
    transform: scale(1.15);
    transform-origin: top center;
}

        #pdfFrame {
            width: 100%;
            height: 100%;
            border: none;
            visibility: hidden;
        }

        .loader-overlay {
            position: absolute;
            inset: 0;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner {
            width: 70px;
            height: 70px;
            border: 6px solid #e5e7eb;
            border-top: 6px solid #dc2626;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-text {
            margin-top: 20px;
            font-family: Arial, sans-serif;
            font-size: 16px;
            color: #555;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .fade-out {
            opacity: 0;
            visibility: hidden;
            transition: all .5s ease;
        }
    </style>
</head>
<body>

<div class="pdf-wrapper">

    <div class="loader-overlay" id="loader">
        <div class="spinner"></div>
        <div class="loading-text">
            Loading Hospital Profile...
        </div>
    </div>

    <iframe
        id="pdfFrame"
        src="{{ asset('hospital.pdf') }}#toolbar=0&navpanes=0&scrollbar=0">
    </iframe>

</div>

<script>
    const iframe = document.getElementById('pdfFrame');
    const loader = document.getElementById('loader');

    let iframeLoaded = false;
    let minimumTimePassed = false;

    function tryHideLoader() {
        if (iframeLoaded && minimumTimePassed) {
            loader.classList.add('fade-out');
            iframe.style.visibility = 'visible';
        }
    }

    // Wait for iframe load
    iframe.onload = function () {
        iframeLoaded = true;
        tryHideLoader();
    };

    // Keep loader visible for at least 5 seconds
    setTimeout(function () {
        minimumTimePassed = true;
        tryHideLoader();
    }, 10000);
</script>

</body>
</html>