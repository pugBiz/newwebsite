<?php
$wolfForm = [
    'to' => '',
    'cc' => '',
    'subject' => 'Message from Modern Business',
    'sent' => 'Thank you for submitting this form.',
    'redirect' => '',
    'secret' => '',
    'replyTo' => '',
    'fields' => [
    ['name' => 'form0', 'label' => 'Your name', 'type' => 'text', 'required' => false],
    ['name' => 'form1', 'label' => 'Email', 'type' => 'email', 'required' => false],
    ['name' => 'form2', 'label' => 'How can we help?', 'type' => 'textarea', 'required' => false]
    ],
];
$wolfMessage = '';
$wolfOk = false;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!empty($_POST['website'])) {
        // The hidden trap field was filled in, so this is a bot. Pretend it worked.
        $wolfMessage = $wolfForm['sent'];
        $wolfOk = true;
    } else {
        $wolfErrors = [];
        $wolfRows = [];
        $wolfValues = [];
        foreach ($wolfForm['fields'] as $field) {
            $raw = $_POST[$field['name']] ?? '';
            if (is_array($raw)) { $raw = implode(', ', array_map('strval', $raw)); }
            $value = trim(strip_tags((string)$raw));
            $wolfValues[$field['name']] = $value;
            if ($field['required'] && $value === '') { $wolfErrors[] = 'required'; }
            if ($field['type'] === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) { $wolfErrors[] = 'email'; }
            $wolfRows[] = '<p><b>' . htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8') . '</b><br>' . nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8')) . '</p>';
        }
        if ($wolfForm['secret'] !== '') {
            $captcha = (string)($_POST['g-recaptcha-response'] ?? '');
            $captchaOk = false;
            if ($captcha !== '') {
                $context = stream_context_create(['http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content' => http_build_query(['secret' => $wolfForm['secret'], 'response' => $captcha]),
                    'timeout' => 10,
                ]]);
                $reply = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
                $decoded = $reply ? json_decode($reply, true) : null;
                $captchaOk = is_array($decoded) && !empty($decoded['success']);
            }
            if (!$captchaOk) { $wolfErrors[] = 'captcha'; }
        }
        if (in_array('captcha', $wolfErrors, true)) {
            $wolfMessage = 'Please confirm you are not a robot and try again.';
        } elseif ($wolfErrors) {
            $wolfMessage = 'Please complete the required fields and enter valid values, then submit again.';
        } elseif ($wolfForm['to'] === '') {
            $wolfMessage = 'This form has no recipient set up yet.';
        } else {
            $headers = ['MIME-Version: 1.0', 'Content-Type: text/html; charset=UTF-8'];
            $host = preg_replace('/[^a-z0-9.\-]/i', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
            $headers[] = 'From: Website <noreply@' . ($host !== '' ? $host : 'localhost') . '>';
            if ($wolfForm['replyTo'] !== '') {
                $replyAddress = $wolfValues[$wolfForm['replyTo']] ?? '';
                if ($replyAddress !== '' && filter_var($replyAddress, FILTER_VALIDATE_EMAIL)) { $headers[] = 'Reply-To: ' . $replyAddress; }
            }
            if ($wolfForm['cc'] !== '') { $headers[] = 'Cc: ' . $wolfForm['cc']; }
            $subject = '=?UTF-8?B?' . base64_encode($wolfForm['subject']) . '?=';
            if (mail($wolfForm['to'], $subject, implode('', $wolfRows), implode("\r\n", $headers))) {
                if ($wolfForm['redirect'] !== '') { header('Location: ' . $wolfForm['redirect']); exit; }
                $wolfMessage = $wolfForm['sent'];
                $wolfOk = true;
            } else {
                $wolfMessage = 'Sorry, the message could not be sent. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="">
<meta name="keywords" content="">
<title>Modern Business</title>
<link rel="stylesheet" href="wolf_frameworks/bootstrap-5.3.9/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css?family=Lato:300|Montserrat&subset=latin,latin-ext&display=swap" rel="stylesheet">
<style>
body{background:#0E1116;margin:0;}
.container-fluid{padding:0;}
.wolf-section>div{position:relative;}
.wolf-block{box-sizing:border-box;}
.wolf-block img,.wolf-img{max-width:100%;height:auto;}
table.wolf-grid{width:100%;border-collapse:collapse;}
table.wolf-grid td{vertical-align:top;}
@media (max-width:767px){.wolf-abs{position:static!important;width:auto!important;margin-left:0!important;margin-top:0!important;}}
.s1{min-height:70px;}
.s1c0{min-height:70px;background-color:#0E1116;}
.s1b1{width:100%;margin-left:0%;margin-top:0px;}
.s1b1{background-color:#0E1116;border:0;border-radius:0;}
.s1b1 .nav-link,.s1b1 .dropdown-item{color:#F2F4F8;font-family:"Montserrat",sans-serif;font-size:18px;}
.s1b1 .navbar-brand{color:#3DD6B5;font-family:"Montserrat",sans-serif;font-size:24px;}
.s1b1 .nav-link:hover,.s1b1 .nav-link:focus,.s1b1 .dropdown-item:hover,.s1b1 .dropdown-item:focus{color:#0E1116;background-color:#3DD6B5;}
.s1b1 .dropdown-menu{background-color:#0E1116;border:0;border-radius:0;}
.s2{min-height:520px;}
.s2c0{min-height:520px;background-color:#161B22;}
.s2b1{width:85%;margin-left:7.5%;margin-top:120px;font-family:"Montserrat",sans-serif;font-size:54px;color:#F2F4F8;text-align:left;min-height:140px;}
.s2b2{width:85%;margin-left:7.5%;margin-top:20px;font-family:"Lato",sans-serif;font-size:24px;color:#A3ACBA;text-align:left;min-height:80px;}
.s2b3{width:27.5%;margin-left:7.5%;margin-top:30px;font-family:"Lato",sans-serif;font-size:22px;color:#0E1116;text-align:center;background-color:#3DD6B5;border-radius:10px;min-height:60px;display:flex;flex-direction:column;justify-content:center;}
.s2c1{min-height:520px;background-color:#161B22;}
.s2b4{width:95%;margin-left:2.5%;margin-top:60px;}
.s2b4 .wolf-thumb{cursor:zoom-in;}
.s3{min-height:150px;}
.s3c0{min-height:150px;background-color:#0E1116;}
.s3b1{width:83.33%;margin-left:8.33%;margin-top:50px;font-family:"Montserrat",sans-serif;font-size:40px;color:#F2F4F8;text-align:center;min-height:60px;}
.s4{min-height:300px;}
.s4c0{min-height:300px;background-color:#0E1116;}
.s4b1{width:85.04%;margin-left:7.48%;margin-top:40px;font-family:"Montserrat",sans-serif;font-size:28px;color:#F2F4F8;text-align:left;min-height:44px;}
.s4b2{width:85.04%;margin-left:7.48%;margin-top:16px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:left;min-height:130px;}
.s4c1{min-height:300px;background-color:#0E1116;}
.s4b3{width:85%;margin-left:7.5%;margin-top:40px;font-family:"Montserrat",sans-serif;font-size:28px;color:#F2F4F8;text-align:left;min-height:44px;}
.s4b4{width:85%;margin-left:7.5%;margin-top:16px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:left;min-height:130px;}
.s4c2{min-height:300px;background-color:#0E1116;}
.s4b5{width:85%;margin-left:7.5%;margin-top:40px;font-family:"Montserrat",sans-serif;font-size:28px;color:#F2F4F8;text-align:left;min-height:44px;}
.s4b6{width:85%;margin-left:7.5%;margin-top:16px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:left;min-height:130px;}
.s5{min-height:220px;}
.s5c0{min-height:220px;background-color:#161B22;}
.s5b1{width:86.71%;margin-left:6.64%;margin-top:50px;font-family:"Montserrat",sans-serif;font-size:56px;color:#3DD6B5;text-align:center;min-height:70px;}
.s5b2{width:86.71%;margin-left:6.64%;margin-top:15px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;min-height:32px;}
.s5c1{min-height:220px;background-color:#161B22;}
.s5b3{width:86.71%;margin-left:6.64%;margin-top:50px;font-family:"Montserrat",sans-serif;font-size:56px;color:#3DD6B5;text-align:center;min-height:70px;}
.s5b4{width:86.71%;margin-left:6.64%;margin-top:15px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;min-height:32px;}
.s5c2{min-height:220px;background-color:#161B22;}
.s5b5{width:86.67%;margin-left:6.67%;margin-top:50px;font-family:"Montserrat",sans-serif;font-size:56px;color:#3DD6B5;text-align:center;min-height:70px;}
.s5b6{width:86.67%;margin-left:6.67%;margin-top:15px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;min-height:32px;}
.s5c3{min-height:220px;background-color:#161B22;}
.s5b7{width:86.67%;margin-left:6.67%;margin-top:50px;font-family:"Montserrat",sans-serif;font-size:56px;color:#3DD6B5;text-align:center;min-height:70px;}
.s5b8{width:86.67%;margin-left:6.67%;margin-top:15px;font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;min-height:32px;}
.s6{min-height:400px;}
.s6c0{min-height:400px;background-color:#0E1116;}
.s6b1{width:83.33%;margin-left:8.33%;margin-top:40px;font-family:"Montserrat",sans-serif;font-size:40px;color:#F2F4F8;text-align:center;min-height:56px;}
.s6b2{width:75%;margin-left:12.5%;margin-top:24px;}
.s6b2 .carousel-inner{padding:0 50px 40px;}
.s6b2 .carousel-control-prev,.s6b2 .carousel-control-next{width:50px;}
.s6b2 .carousel-indicators{margin-bottom:8px;}
.s6b2q0t{font-family:"Montserrat",sans-serif;font-size:28px;color:#F2F4F8;text-align:center;}
.s6b2q0g{font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;}
.s6b2q1t{font-family:"Montserrat",sans-serif;font-size:28px;color:#F2F4F8;text-align:center;}
.s6b2q1g{font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;}
.s6b2q2t{font-family:"Montserrat",sans-serif;font-size:28px;color:#F2F4F8;text-align:center;}
.s6b2q2g{font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:center;}
.s7{min-height:600px;}
.s7c0{min-height:600px;background-color:#161B22;}
.s7b1{width:80%;margin-left:10%;margin-top:80px;font-family:"Montserrat",sans-serif;font-size:40px;color:#F2F4F8;text-align:left;min-height:56px;}
.s7b2{width:80%;margin-left:10%;margin-top:24px;font-family:"Lato",sans-serif;font-size:22px;color:#A3ACBA;text-align:left;min-height:100px;}
.s7b3{width:80%;margin-left:10%;margin-top:30px;font-family:"Lato",sans-serif;font-size:22px;color:#F2F4F8;text-align:left;min-height:110px;}
.s7c1{min-height:600px;background-color:#161B22;}
.s7b4{width:86.67%;margin-left:6.67%;margin-top:60px;}
.s7b4 .wolf-label{display:block;font-family:"Lato",sans-serif;font-size:20px;color:#F2F4F8;text-align:left;}
.s7b4 .wolf-control{font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:left;background-color:#0E1116;border:1px solid #2B3240;border-radius:8px;}
.s7b5{width:86.67%;margin-left:6.67%;margin-top:22px;}
.s7b5 .wolf-label{display:block;font-family:"Lato",sans-serif;font-size:20px;color:#F2F4F8;text-align:left;}
.s7b5 .wolf-control{font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:left;background-color:#0E1116;border:1px solid #2B3240;border-radius:8px;}
.s7b6{width:86.67%;margin-left:6.67%;margin-top:22px;}
.s7b6 .wolf-label{display:block;font-family:"Lato",sans-serif;font-size:20px;color:#F2F4F8;text-align:left;}
.s7b6 .wolf-control{font-family:"Lato",sans-serif;font-size:20px;color:#A3ACBA;text-align:left;background-color:#0E1116;border:1px solid #2B3240;border-radius:8px;}
.s7b7{width:36.67%;margin-left:6.67%;margin-top:48px;}
.s7b7 .wolf-label{display:block;font-family:"Lato",sans-serif;font-size:22px;color:#0E1116;text-align:center;background-color:#3DD6B5;}
.s7b7 .wolf-submit{font-family:"Lato",sans-serif;font-size:22px;color:#0E1116;text-align:center;background-color:#3DD6B5;width:100%;min-height:56px;cursor:pointer;border:0;border-radius:10px;}
.s8{min-height:120px;}
.s8c0{min-height:120px;background-color:#0E1116;}
.s8b1{width:83.33%;margin-left:8.33%;margin-top:44px;font-family:"Lato",sans-serif;font-size:18px;color:#A3ACBA;text-align:center;min-height:32px;}
</style>
</head>
<body>
<form method="post" action="" class="wolf-form">
<?php if ($wolfMessage !== '') { echo '<div class="alert alert-' . ($wolfOk ? 'success' : 'danger') . '" role="alert">' . htmlspecialchars($wolfMessage, ENT_QUOTES, 'UTF-8') . '</div>'; } ?>
<div class="container-fluid">
<div class="row g-0 wolf-section s1">
<div class="s1c0 col-12 col-md-12 col-lg-12 col-xl-12">
<nav class="navbar navbar-expand-md wolf-block s1b1" data-bs-theme="dark">
<div class="container-fluid">
<a class="navbar-brand" href="#">Harbor & Co</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar1" aria-controls="navbar1" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navbar1">
<ul class="navbar-nav">
<li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
<li class="nav-item"><a class="nav-link" href="#about">About</a></li>
<li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
<li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
</ul>
</div>
</div>
</nav>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s2">
<div class="s2c0 col-12 col-md-8 col-lg-8 col-xl-8">
<div class="wolf-block s2b1">Local expertise,<br>built around you</div>
<div class="wolf-block s2b2">Practical advice and reliable work from a team that knows your neighbourhood.</div>
<div class="wolf-block s2b3">Book a call</div>
</div>
<div class="s2c1 col-12 col-md-4 col-lg-4 col-xl-4">
<div class="row g-0 wolf-block s2b4">
<div class="col-6 col-md-6" style="padding:8px"><a class="wolf-thumb-link" href="#gallery1" role="button" data-bs-toggle="modal" data-bs-target="#gallery1" data-wolf-gallery="0"><img class="wolf-img wolf-thumb" src="index/image0.JPG" alt=""></a></div>
<div class="col-6 col-md-6" style="padding:8px"><a class="wolf-thumb-link" href="#gallery1" role="button" data-bs-toggle="modal" data-bs-target="#gallery1" data-wolf-gallery="1"><img class="wolf-img wolf-thumb" src="index/image1.JPG" alt=""></a></div>
</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s3">
<div class="s3c0 col-12 col-md-12 col-lg-12 col-xl-12">
<div class="wolf-block s3b1">What we do</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s4">
<div class="s4c0 col-12 col-md-4 col-lg-4 col-xl-4">
<div class="wolf-block s4b1">Plan</div>
<div class="wolf-block s4b2">We listen first, then lay out a clear plan with a price you can count on.</div>
</div>
<div class="s4c1 col-12 col-md-4 col-lg-4 col-xl-4">
<div class="wolf-block s4b3">Build</div>
<div class="wolf-block s4b4">Our team does the work properly, on time, and keeps you posted along the way.</div>
</div>
<div class="s4c2 col-12 col-md-4 col-lg-4 col-xl-4">
<div class="wolf-block s4b5">Support</div>
<div class="wolf-block s4b6">After we finish, we stay close. Questions are answered the same day.</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s5">
<div class="s5c0 col-12 col-md-3 col-lg-3 col-xl-3">
<div class="wolf-block s5b1">12</div>
<div class="wolf-block s5b2">years in business</div>
</div>
<div class="s5c1 col-12 col-md-3 col-lg-3 col-xl-3">
<div class="wolf-block s5b3">480</div>
<div class="wolf-block s5b4">projects finished</div>
</div>
<div class="s5c2 col-12 col-md-3 col-lg-3 col-xl-3">
<div class="wolf-block s5b5">96%</div>
<div class="wolf-block s5b6">clients who return</div>
</div>
<div class="s5c3 col-12 col-md-3 col-lg-3 col-xl-3">
<div class="wolf-block s5b7">24h</div>
<div class="wolf-block s5b8">average reply time</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s6">
<div class="s6c0 col-12 col-md-12 col-lg-12 col-xl-12">
<div class="wolf-block s6b1">Kind words</div>
<div id="carousel1" class="carousel slide wolf-block s6b2" data-bs-ride="carousel" data-bs-interval="6000">
<div class="carousel-indicators"><button type="button" data-bs-target="#carousel1" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button><button type="button" data-bs-target="#carousel1" data-bs-slide-to="1" aria-label="Slide 2"></button><button type="button" data-bs-target="#carousel1" data-bs-slide-to="2" aria-label="Slide 3"></button></div>
<div class="carousel-inner">
<div class="carousel-item active"><div class="s6b2q0t">“They finished a week early and left the place cleaner than they found it.”</div><div class="s6b2q0g">Dana Whitfield</div></div>
<div class="carousel-item"><div class="s6b2q1t">“Honest prices, clear answers, and a result we are proud of.”</div><div class="s6b2q1g">Marcus Bell</div></div>
<div class="carousel-item"><div class="s6b2q2t">“The only team we call now. Every time, it just gets done.”</div><div class="s6b2q2g">Elena Ortiz</div></div>
</div>
<button class="carousel-control-prev" type="button" data-bs-target="#carousel1" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
<button class="carousel-control-next" type="button" data-bs-target="#carousel1" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s7">
<div class="s7c0 col-12 col-md-6 col-lg-6 col-xl-6">
<div class="wolf-block s7b1">Get in touch</div>
<div class="wolf-block s7b2">Tell us a little about what you need and we will reply within a day.</div>
<div class="wolf-block s7b3">hello@harborandco.example<br>(555) 010-2030<br>12 Quay Street</div>
</div>
<div class="s7c1 col-12 col-md-6 col-lg-6 col-xl-6">
<div class="wolf-block s7b4">
<label class="form-label wolf-label" for="form0">Your name</label>
<input class="form-control wolf-control" id="form0" type="text" name="form0" placeholder="Full name">
</div>
<div class="wolf-block s7b5">
<label class="form-label wolf-label" for="form1">Email</label>
<input class="form-control wolf-control" id="form1" type="email" name="form1" placeholder="name@example.com">
</div>
<div class="wolf-block s7b6">
<label class="form-label wolf-label" for="form2">How can we help?</label>
<textarea class="form-control wolf-control" id="form2" rows="8" name="form2" placeholder="A few words about your project"></textarea>
</div>
<div class="wolf-block s7b7">
<button type="submit" class="btn wolf-submit">Send message</button>
</div>
</div>
</div>
</div>
<div class="container-fluid">
<div class="row g-0 wolf-section s8">
<div class="s8c0 col-12 col-md-12 col-lg-12 col-xl-12">
<div class="wolf-block s8b1">© 2026 Harbor &amp; Co. All rights reserved.</div>
</div>
</div>
</div>
<div style="position:absolute;left:-5000px" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
</form>
<div class="modal fade" id="gallery1" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content bg-transparent border-0">
<div id="gallery1-slides" class="carousel slide" data-bs-interval="false" data-bs-theme="dark">
<div class="carousel-inner">
<div class="carousel-item active"><img class="d-block mx-auto mw-100" src="index/image0o.JPG" alt=""></div>
<div class="carousel-item"><img class="d-block mx-auto mw-100" src="index/image1o.JPG" alt=""></div>
</div>
<button class="carousel-control-prev" type="button" data-bs-target="#gallery1-slides" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
<button class="carousel-control-next" type="button" data-bs-target="#gallery1-slides" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
</div>
</div></div></div>
<script src="wolf_frameworks/bootstrap-5.3.9/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll("[data-wolf-gallery]").forEach(function(link){
link.addEventListener("click",function(){
var carousel=document.querySelector(link.getAttribute("data-bs-target")+"-slides");
bootstrap.Carousel.getOrCreateInstance(carousel,{interval:false}).to(parseInt(link.getAttribute("data-wolf-gallery"),10));
});
});
</script>
</body>
</html>
