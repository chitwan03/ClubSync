<!DOCTYPE html>
<html>
<head>
<title>QR Scanner</title>
<script src="https://unpkg.com/html5-qrcode"></script>
</head>

<body style="text-align:center;background:#111;color:white">

<h2>Scan Ticket</h2>

<div id="reader" style="width:300px;margin:auto;"></div>

<script>
function onScanSuccess(decodedText) {
    window.location.href = "verify.php?ticket=" + decodedText;
}

new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 })
.render(onScanSuccess);
</script>

</body>
</html>