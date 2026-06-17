<?php
session_start();
include "../config/config.php";
include "../include/header.php";

$total = $conn->query("SELECT COUNT(*) as total FROM qr_codes")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>QR Scanner</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://unpkg.com/html5-qrcode"></script>

<style>
body{
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
}

.card-box{
background:white;
color:black;
padding:20px;
border-radius:20px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

#reader{
width:300px;
height:300px;
margin:auto;
background:black;
border-radius:10px;
}

.counter{
font-size:40px;
font-weight:bold;
}
</style>

</head>

<body>

<div class="container mt-4">

<h2 class="text-center mb-4">📷 QR Scanner</h2>

<div class="row">

<!-- Scanner -->
<div class="col-md-6">
<div class="card-box">

<h5>Scan QR Code</h5>

<div id="reader"></div>

<p class="mt-2 text-muted">📷 Allow camera OR 📁 upload QR image</p>

<!-- Upload Button -->
<div class="mt-3">
    <label class="btn btn-dark">
        📁 Upload QR Image
        <input type="file" id="qrFile" accept="image/*" hidden>
    </label>
</div>

</div>
</div>

<!-- Result -->
<div class="col-md-6">

<div class="card-box">
<h5>Total Attendance</h5>
<div class="counter" id="counter"><?php echo $total; ?></div>
</div>

<div class="card-box mt-3" id="resultCard" style="display:none;">
<h4>✅ Entry Verified</h4>
<p id="name"></p>
<p id="email"></p>
<p id="stream"></p>
</div>

</div>

</div>

</div>

<script>

// GLOBAL SCANNER
let html5QrCode;

// START CAMERA SCANNER
function startScanner(){

    html5QrCode = new Html5Qrcode("reader");

    Html5Qrcode.getCameras().then(devices => {

        if (devices && devices.length) {

            let cameraId = devices[0].id;

            html5QrCode.start(
                cameraId,
                {
                    fps: 10,
                    qrbox: { width: 200, height: 200 }
                },
                onScanSuccess
            );

        } else {
            alert("No camera found");
        }

    }).catch(err => {
        console.log(err);
        alert("Camera Permission Error");
    });

}

// SCAN SUCCESS
function onScanSuccess(decodedText){

console.log("QR DATA:", decodedText);

// READ QR DATA
let params = new URLSearchParams(decodedText);

let name = params.get("name");
let email = params.get("email");
let stream = params.get("stream");
let qr_image = params.get("qr_image");

// SUPPORT OLD QR
if(!name && decodedText){
    name = decodedText;
    email = "N/A";
    stream = "N/A";
}

// INVALID CHECK
if(!name){
    alert("❌ Invalid QR Code");
    return;
}

// SAVE DATA
fetch("save_scan.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:
"name="+name+
"&email="+email+
"&stream="+stream+
"&qr_image="+qr_image
})

.then(res=>res.text())

.then(data=>{

if(data=="duplicate"){
alert("⚠️ Already Scanned");
return;
}

// SHOW RESULT
document.getElementById("resultCard").style.display="block";

document.getElementById("name").innerHTML="Name : "+name;
document.getElementById("email").innerHTML="Email : "+email;
document.getElementById("stream").innerHTML="Stream : "+stream;

// UPDATE COUNT
let counter = document.getElementById("counter");
counter.innerHTML = parseInt(counter.innerHTML)+1;

// STOP CAMERA AFTER SUCCESS
html5QrCode.stop();

});

}

// IMAGE SCAN
document.getElementById("qrFile").addEventListener("change", function(e){

let file = e.target.files[0];

if(!file) return;

// STOP CAMERA BEFORE SCANNING IMAGE
if(html5QrCode){
    html5QrCode.stop();
}

let qr = new Html5Qrcode("reader");

qr.scanFile(file, true)
.then(decodedText => {
    onScanSuccess(decodedText);
})
.catch(err => {
    alert("❌ Cannot read QR from image");
    console.log(err);
});

});

// LOAD SCANNER
window.onload = startScanner;

</script>
<?php
include "../include/footer.php";
?>
</body>
</html>