<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>مولد الرابط الذكي</title>
<style>
body {font-family: Tahoma, sans-serif; text-align: center; margin: 20px;}
input, button {padding: 10px; margin: 5px; width: 80%;}
.qr {margin-top: 20px;}
</style>
</head>
<body>

<h1>🔗 مولد الرابط الذكي</h1>
<p>أدخل الروابط لكل جهاز:</p>

<input type="text" id="android" placeholder="رابط أندرويد">
<input type="text" id="ios" placeholder="رابط آيفون">
<input type="text" id="pc" placeholder="رابط الكمبيوتر">
<br>
<button onclick="generateLink()">إنشاء الرابط الذكي</button>

<div id="result" style="display:none;">
    <h3>رابطك الذكي:</h3>
    <input type="text" id="smartLink" readonly>
    <div class="qr">
        <img id="qrCode" alt="QR Code">
    </div>
</div>

<script>
function detectDevice(androidLink, iosLink, pcLink) {
    const ua = navigator.userAgent;
    if (/android/i.test(ua)) return androidLink;
    if (/iPhone|iPad|iPod/i.test(ua)) return iosLink;
    return pcLink;
}

function generateLink() {
    const android = document.getElementById('android').value.trim();
    const ios = document.getElementById('ios').value.trim();
    const pc = document.getElementById('pc').value.trim();

    if (!android || !ios || !pc) {
        alert("من فضلك أدخل جميع الروابط");
        return;
    }

    // تخزين الروابط في الرابط نفسه
    const params = new URLSearchParams({a: android, i: ios, p: pc});
    const smartURL = window.location.origin + window.location.pathname + "?" + params.toString();

    document.getElementById('smartLink').value = smartURL;
    document.getElementById('qrCode').src = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" + encodeURIComponent(smartURL);
    document.getElementById('result').style.display = "block";
}

// عند فتح الرابط الذكي
window.onload = function() {
    const params = new URLSearchParams(window.location.search);
    if (params.has('a') && params.has('i') && params.has('p')) {
        const target = detectDevice(params.get('a'), params.get('i'), params.get('p'));
        window.location.href = target;
    }
}
</script>

</body>
</html>
