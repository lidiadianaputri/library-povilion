<style>
/* ===== CLOUDS ===== */
.cloud {
    position: fixed;
    background: #fff;
    border-radius: 100px;
    opacity: 0.7;
    z-index: 0;
    pointer-events: none;
}

.cloud::before,
.cloud::after {
    content: '';
    position: absolute;
    background: #fff;
    border-radius: 100px;
}

.cloud1 {
    width: 90px;
    height: 35px;
    top: 5%;
    left: 8%;
    animation: float 20s infinite;
}

.cloud1::before {
    width: 40px;
    height: 40px;
    top: -20px;
    left: 10px;
}

.cloud1::after {
    width: 45px;
    height: 35px;
    top: -18px;
    right: 10px;
}

.cloud2 {
    width: 110px;
    height: 40px;
    top: 8%;
    right: 5%;
    animation: float 25s infinite;
}

.cloud2::before {
    width: 50px;
    height: 50px;
    top: -25px;
    left: 18px;
}

.cloud2::after {
    width: 55px;
    height: 40px;
    top: -20px;
    right: 18px;
}

.cloud3 {
    width: 80px;
    height: 30px;
    top: 18%;
    left: 25%;
    animation: float 18s infinite;
}

.cloud3::before {
    width: 35px;
    height: 35px;
    top: -18px;
    left: 12px;
}

.cloud3::after {
    width: 40px;
    height: 30px;
    top: -15px;
    right: 12px;
}

.cloud4 {
    width: 95px;
    height: 38px;
    top: 22%;
    right: 20%;
    animation: float 22s infinite;
}

.cloud4::before {
    width: 42px;
    height: 42px;
    top: -22px;
    left: 15px;
}

.cloud4::after {
    width: 48px;
    height: 38px;
    top: -19px;
    right: 15px;
}

.cloud5 {
    width: 75px;
    height: 28px;
    top: 35%;
    left: 5%;
    animation: float 19s infinite;
}

.cloud5::before {
    width: 32px;
    height: 32px;
    top: -16px;
    left: 10px;
}

.cloud5::after {
    width: 38px;
    height: 28px;
    top: -14px;
    right: 10px;
}

.cloud6 {
    width: 85px;
    height: 32px;
    top: 38%;
    right: 8%;
    animation: float 21s infinite;
}

.cloud6::before {
    width: 38px;
    height: 38px;
    top: -19px;
    left: 12px;
}

.cloud6::after {
    width: 42px;
    height: 32px;
    top: -16px;
    right: 12px;
}

.cloud7 {
    width: 100px;
    height: 36px;
    top: 45%;
    left: 30%;
    animation: float 23s infinite;
}

.cloud7::before {
    width: 45px;
    height: 45px;
    top: -23px;
    left: 15px;
}

.cloud7::after {
    width: 50px;
    height: 36px;
    top: -18px;
    right: 15px;
}

.cloud8 {
    width: 88px;
    height: 33px;
    top: 52%;
    right: 25%;
    animation: float 20s infinite;
}

.cloud8::before {
    width: 40px;
    height: 40px;
    top: -20px;
    left: 13px;
}

.cloud8::after {
    width: 44px;
    height: 33px;
    top: -17px;
    right: 13px;
}

.cloud9 {
    width: 92px;
    height: 34px;
    top: 60%;
    left: 12%;
    animation: float 24s infinite;
}

.cloud9::before {
    width: 41px;
    height: 41px;
    top: -21px;
    left: 14px;
}

.cloud9::after {
    width: 46px;
    height: 34px;
    top: -17px;
    right: 14px;
}

.cloud10 {
    width: 78px;
    height: 29px;
    top: 65%;
    right: 12%;
    animation: float 19s infinite;
}

.cloud10::before {
    width: 34px;
    height: 34px;
    top: -17px;
    left: 11px;
}

.cloud10::after {
    width: 39px;
    height: 29px;
    top: -15px;
    right: 11px;
}

.cloud11 {
    width: 105px;
    height: 39px;
    top: 72%;
    left: 35%;
    animation: float 26s infinite;
}

.cloud11::before {
    width: 47px;
    height: 47px;
    top: -24px;
    left: 16px;
}

.cloud11::after {
    width: 52px;
    height: 39px;
    top: -20px;
    right: 16px;
}

.cloud12 {
    width: 83px;
    height: 31px;
    top: 78%;
    right: 18%;
    animation: float 21s infinite;
}

.cloud12::before {
    width: 37px;
    height: 37px;
    top: -19px;
    left: 12px;
}

.cloud12::after {
    width: 41px;
    height: 31px;
    top: -16px;
    right: 12px;
}

.cloud13 {
    width: 70px;
    height: 26px;
    top: 85%;
    left: 20%;
    animation: float 18s infinite;
}

.cloud13::before {
    width: 30px;
    height: 30px;
    top: -15px;
    left: 10px;
}

.cloud13::after {
    width: 35px;
    height: 26px;
    top: -13px;
    right: 10px;
}

.cloud14 {
    width: 97px;
    height: 37px;
    top: 88%;
    right: 30%;
    animation: float 22s infinite;
}

.cloud14::before {
    width: 43px;
    height: 43px;
    top: -22px;
    left: 15px;
}

.cloud14::after {
    width: 48px;
    height: 37px;
    top: -19px;
    right: 15px;
}

.cloud15 {
    width: 86px;
    height: 32px;
    top: 12%;
    left: 50%;
    animation: float 20s infinite;
}

.cloud15::before {
    width: 38px;
    height: 38px;
    top: -19px;
    left: 13px;
}

.cloud15::after {
    width: 43px;
    height: 32px;
    top: -16px;
    right: 13px;
}

/* ===== SUNFLOWERS ===== */
.sunflower {
    position: fixed;
    pointer-events: none;
    z-index: 0;
    animation: sway 4s ease-in-out infinite;
}

.sunflower-stem {
    width: 4px;
    height: 80px;
    background: linear-gradient(to bottom, #2d5016, #4a7c2c);
    margin: 0 auto;
    border-radius: 2px;
}

.sunflower-head {
    width: 40px;
    height: 40px;
    background: radial-gradient(circle, #ffd700 30%, #ffb700 70%);
    border-radius: 50%;
    position: relative;
    margin: 0 auto;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.sunflower-head::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, #8b4513 20%, transparent 20%);
    background-size: 8px 8px;
    border-radius: 50%;
}

.sunflower-petal {
    position: absolute;
    width: 16px;
    height: 24px;
    background: linear-gradient(to bottom, #ffeb3b, #ffc107);
    border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
    top: 50%;
    left: 50%;
}

.sunflower-petal:nth-child(1) { transform: translate(-50%, -50%) rotate(0deg) translateY(-20px); }
.sunflower-petal:nth-child(2) { transform: translate(-50%, -50%) rotate(45deg) translateY(-20px); }
.sunflower-petal:nth-child(3) { transform: translate(-50%, -50%) rotate(90deg) translateY(-20px); }
.sunflower-petal:nth-child(4) { transform: translate(-50%, -50%) rotate(135deg) translateY(-20px); }
.sunflower-petal:nth-child(5) { transform: translate(-50%, -50%) rotate(180deg) translateY(-20px); }
.sunflower-petal:nth-child(6) { transform: translate(-50%, -50%) rotate(225deg) translateY(-20px); }
.sunflower-petal:nth-child(7) { transform: translate(-50%, -50%) rotate(270deg) translateY(-20px); }
.sunflower-petal:nth-child(8) { transform: translate(-50%, -50%) rotate(315deg) translateY(-20px); }

.sunflower1 { bottom: 0; left: 3%; }
.sunflower2 { bottom: 0; left: 18%; animation-delay: -1s; }
.sunflower3 { bottom: 0; right: 3%; animation-delay: -2s; }
.sunflower4 { bottom: 0; right: 18%; animation-delay: -1.5s; }
.sunflower5 { bottom: 0; left: 35%; animation-delay: -0.5s; }
.sunflower6 { bottom: 0; right: 35%; animation-delay: -2.5s; }

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-15px);
    }
}

@keyframes sway {
    0%, 100% {
        transform: rotate(0deg);
    }
    25% {
        transform: rotate(2deg);
    }
    75% {
        transform: rotate(-2deg);
    }
}
</style>

<!-- CLOUDS -->
<div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>
<div class="cloud cloud3"></div>
<div class="cloud cloud4"></div>
<div class="cloud cloud5"></div>
<div class="cloud cloud6"></div>
<div class="cloud cloud7"></div>
<div class="cloud cloud8"></div>
<div class="cloud cloud9"></div>
<div class="cloud cloud10"></div>
<div class="cloud cloud11"></div>
<div class="cloud cloud12"></div>
<div class="cloud cloud13"></div>
<div class="cloud cloud14"></div>
<div class="cloud cloud15"></div>

<!-- SUNFLOWERS -->
<div class="sunflower sunflower1">
    <div class="sunflower-head">
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
    </div>
    <div class="sunflower-stem"></div>
</div>

<div class="sunflower sunflower2">
    <div class="sunflower-head">
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
    </div>
    <div class="sunflower-stem"></div>
</div>

<div class="sunflower sunflower3">
    <div class="sunflower-head">
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
    </div>
    <div class="sunflower-stem"></div>
</div>

<div class="sunflower sunflower4">
    <div class="sunflower-head">
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
    </div>
    <div class="sunflower-stem"></div>
</div>

<div class="sunflower sunflower5">
    <div class="sunflower-head">
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
    </div>
    <div class="sunflower-stem"></div>
</div>

<div class="sunflower sunflower6">
    <div class="sunflower-head">
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
        <div class="sunflower-petal"></div>
    </div>
    <div class="sunflower-stem"></div>
</div>
