<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Courier Express - Register</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>



:root{
    --bg-dark-main:#050711;
    --bg-card-dark:#090e24;
    --input-bg:#03050c;

    --border-color:rgba(255,255,255,.06);
    --input-border:rgba(255,255,255,.08);

    --purple:#5630ff;
    --purple-light:#7653ff;

    --text-main:#fff;
    --text-muted:#747b9e;

    --shadow:0 20px 40px rgba(0,0,0,.4);
}



*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Plus Jakarta Sans',sans-serif;
}

html,
body{
    width:100%;
    height:100%;
}

body{
    background:var(--bg-dark-main);
    color:var(--text-main);
    overflow:hidden;
}



.auth-wrapper{
    display:flex;
    width:100%;
    height:100vh;
}



/* .auth-sidebar{
    flex:1.1;
    padding:32px 40px;

    display:flex;
    flex-direction:column;
    justify-content:space-between;

    border-right:1px solid var(--border-color);

    background-image:
    linear-gradient(
        180deg,
        rgba(5,7,17,.45),
        rgba(5,7,17,0),
        rgba(5,7,17,.9)
    ),
    url("asset/images/Delivery Truck with Cargo Airplane5.png");

    background-size:cover;
    background-position:center left;
    background-repeat:no-repeat;
} */

.auth-sidebar {
    flex: 1.1;
    padding: 32px 40px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-right: 1px solid var(--border-color);


    background: linear-gradient(180deg, rgba(5,7,17,.45), rgba(5,7,17,0), rgba(5,7,17,.9)),
                url("asset/images/Delivery Truck with Cargo Airplane5.png");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}


.brand-header{
    display:flex;
    align-items:center;
    gap:12px;
}

.brand-logo{
    width:42px;
    height:42px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:var(--purple);
    border-radius:10px;

    box-shadow:0 0 18px rgba(86,48,255,.35);
}

.brand-header h3{
    font-size:15px;
    font-weight:800;
    letter-spacing:.5px;
}

.brand-header p{
    font-size:9px;
    color:var(--text-muted);
    letter-spacing:1px;
}



.sidebar-main-content{
    margin-top:40px;
    max-width:450px;
}

.sidebar-main-content .badge{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:6px 14px;

    border-radius:30px;

    background:rgba(86,48,255,.15);
    border:1px solid rgba(118,83,255,.3);

    color:#c3b4ff;

    font-size:11px;
    font-weight:600;

    backdrop-filter:blur(6px);

    margin-bottom:20px;
}

.sidebar-main-content h1{
    font-size:34px;
    line-height:1.2;
    font-weight:800;
    margin-bottom:15px;
}

.purple-gradient-text{
    background:linear-gradient(
        135deg,
        #c9bbff,
        #6037ff
    );

    background-clip:text;
    -webkit-background-clip:text;

    color:transparent;
    -webkit-text-fill-color:transparent;
}

.sidebar-description{
    color:#939cc3;
    font-size:14px;
    line-height:1.6;
}



.sidebar-footer{
    margin-top:30px;
}

.features-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;

    margin-bottom:18px;
}

.feature-item{
    padding:14px 10px;

    text-align:center;

    border-radius:12px;

    background:rgba(9,14,36,.45);

    border:1px solid rgba(255,255,255,.05);

    backdrop-filter:blur(10px);
}

.feature-icon{
    width:30px;
    height:30px;

    margin:0 auto 8px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;

    color:#fff;
    background:var(--purple);

    box-shadow:0 0 15px rgba(86,48,255,.35);
}

.feature-icon svg{
    width:14px;
    height:14px;
}

.feature-item h4{
    font-size:12px;
    margin-bottom:4px;
}

.feature-item p{
    font-size:10px;
    color:var(--text-muted);
    line-height:1.4;
}

.trust-text{
    display:flex;
    align-items:center;
    gap:8px;

    color:var(--text-muted);

    font-size:12px;
}



@media(max-width:1200px){

    .auth-sidebar{
        display:none;
    }
}

/* .auth-form-container{
    flex:1;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    position:relative;

    padding:25px;

    overflow-y:auto;

    background:var(--bg-dark-main);

    background-image:
    radial-gradient(circle at 80% 20%,
    rgba(86,48,255,.08),
    transparent 50%);
} */
.auth-form-container {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center; 
    align-items: center;
    padding: 40px;
    overflow-y: auto;
    background: var(--bg-dark-main);
    background-image: radial-gradient(circle at 80% 20%, rgba(86,48,255,.08), transparent 50%);

    /* Ensure the container doesn't collapse */
    width: 100%;
    min-height: 100vh;
}

/* Add this to ensure the card stays within the container padding */
.form-card-wrapper {
    width: 100%;
    max-width: 450px; /* Adjust this value to make the card wider or thinner */
    padding: 30px;
    border-radius: 18px;
    background: var(--bg-card-dark);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow);
    margin: auto; /* Helps with centering */
}

.auth-form-container::-webkit-scrollbar{
    width:8px;
}

.auth-form-container::-webkit-scrollbar-track{
    background:#090e24;
}

.auth-form-container::-webkit-scrollbar-thumb{
    background:var(--purple);
    border-radius:20px;
}


.top-nav-redirect{

    position:absolute;

    top:20px;
    right:30px;

    display:flex;
    align-items:center;
    gap:12px;

    font-size:13px;
    color:var(--text-muted);

}

.btn-signin-outline{

    text-decoration:none;

    color:white;

    padding:8px 18px;

    border-radius:8px;

    border:1px solid var(--border-color);

    background:rgba(255,255,255,.03);

    transition:.3s;

}

.btn-signin-outline:hover{

    background:var(--purple);

    border-color:var(--purple);

}



.form-card-wrapper{

    width:100%;
    max-width:500px;

    padding:30px;

    border-radius:18px;

    background:var(--bg-card-dark);

    border:1px solid var(--border-color);

    box-shadow:var(--shadow);

}

.user-avatar-icon{

    width:48px;
    height:48px;

    margin:0 auto 15px;

    display:flex;
    justify-content:center;
    align-items:center;

    border-radius:50%;

    background:rgba(86,48,255,.08);

    color:#9f88ff;

    border:1px solid rgba(255,255,255,.05);

}

.form-title{

    text-align:center;

    font-size:24px;

    font-weight:700;

    margin-bottom:8px;

}

.form-subtitle{

    text-align:center;

    color:var(--text-muted);

    font-size:13px;

    margin-bottom:24px;

}


.form-row{

    display:flex;

    gap:15px;

}

.form-row .form-group{

    flex:1;

}

.form-group{

    margin-bottom:16px;

}

.form-group label{

    display:block;

    margin-bottom:7px;

    color:#aab2d6;

    font-size:12px;

    font-weight:600;

}

.input-wrapper{

    position:relative;

    display:flex;

    align-items:center;

}

.input-icon{

    position:absolute;

    left:14px;

    display:flex;

    align-items:center;

    color:#56608c;

    pointer-events:none;

}

.input-action-toggle{

    position:absolute;

    right:14px;

    display:flex;

    align-items:center;

    color:#56608c;

    cursor:pointer;

    transition:.3s;

}

.input-action-toggle:hover{

    color:white;

}

.input-wrapper input,
.input-wrapper select{

    width:100%;

    height:46px;

    padding-left:42px;

    padding-right:42px;

    border-radius:10px;

    border:1px solid var(--input-border);

    background:var(--input-bg);

    color:white;

    font-size:13px;

    outline:none;

    transition:
    background-color .25s,
    border-color .25s,
    box-shadow .25s;

}

.input-wrapper select{

    cursor:pointer;

}

.input-wrapper input::placeholder{

    color:#505978;

}

.input-wrapper input:focus,
.input-wrapper select:focus{

    border-color:var(--purple-light);

    background:#08112d;

    box-shadow:0 0 0 4px rgba(86,48,255,.15);

}



.terms-card{

    display:flex;

    align-items:center;

    gap:12px;

    padding:14px;

    margin-bottom:20px;

    border-radius:10px;

    background:rgba(255,255,255,.02);

    border:1px solid var(--border-color);

}

.terms-icon{

    color:var(--purple-light);

    flex-shrink:0;

}

.terms-card p{

    font-size:12px;

    color:var(--text-muted);

    line-height:1.6;

}

.terms-card a{

    color:var(--purple-light);

    text-decoration:none;

}

.terms-card a:hover{

    text-decoration:underline;

}


.btn-submit-primary{

    width:100%;

    height:48px;

    border:none;

    border-radius:10px;

    cursor:pointer;

    color:white;

    font-size:14px;

    font-weight:700;

    background:
    linear-gradient(
        90deg,
        var(--purple),
        var(--purple-light)
    );

    box-shadow:
    0 10px 25px rgba(86,48,255,.30);

    transition:
    transform .25s,
    box-shadow .25s;

}

.btn-submit-primary:hover{

    transform:
    translateY(-2px)
    scale(1.01);

    box-shadow:
    0 15px 30px rgba(86,48,255,.45);

}

.btn-submit-primary:active{

    transform:scale(.98);

}

.oauth-divider{
    position:relative;
    margin:22px 0;
    text-align:center;
}

.oauth-divider::before{
    content:"";
    position:absolute;
    top:50%;
    left:0;
    width:100%;
    height:1px;
    background:rgba(255,255,255,.08);
    transform:translateY(-50%);
}

.oauth-divider span{
    position:relative;
    z-index:2;

    display:inline-block;

    padding:0 12px;

    background:var(--bg-card-dark);

    color:var(--text-muted);

    font-size:12px;
}


.oauth-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}

.btn-oauth{

    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;

    height:45px;

    border-radius:10px;

    cursor:pointer;

    border:1px solid var(--input-border);

    background:rgba(255,255,255,.02);

    color:var(--text-main);

    font-size:13px;
    font-weight:600;

    transition:
    background-color .25s,
    border-color .25s,
    transform .25s;

}

.btn-oauth img{
    width:18px;
    height:18px;
}

.btn-oauth:hover{

    background:rgba(255,255,255,.06);

    border-color:rgba(255,255,255,.15);

    transform:translateY(-2px);

}



a{
    transition:.25s;
}

a:hover{
    opacity:.9;
}



input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus{

    -webkit-text-fill-color:white;

    -webkit-box-shadow:0 0 0px 1000px var(--input-bg) inset;

    transition:background-color 9999s ease-in-out 0s;

}



svg{
    display:block;
}



@media (max-width:1200px){

    .auth-sidebar{
        display:none;
    }

    .auth-form-container{
        width:100%;
    }

}



@media (max-width:768px){

    .auth-form-container{

        padding:20px;

    }

    .top-nav-redirect{

        position:static;

        margin-bottom:20px;

        justify-content:center;

        flex-wrap:wrap;

    }

    .form-card-wrapper{

        max-width:100%;

        padding:24px;

    }

    .form-row{

        flex-direction:column;

        gap:0;

    }

    .oauth-grid{

        grid-template-columns:1fr;

    }

}



@media (max-width:480px){

    .auth-form-container{

        padding:15px;

    }

    .form-card-wrapper{

        padding:20px;

        border-radius:14px;

    }

    .form-title{

        font-size:22px;

    }

    .form-subtitle{

        font-size:12px;

    }

    .btn-submit-primary{

        height:46px;

        font-size:13px;

    }

    .btn-oauth{

        font-size:12px;

        height:42px;

    }

}



.form-card-wrapper{

    animation:fadeUp .5s ease;

}

@keyframes fadeUp{

    from{

        opacity:0;

        transform:translateY(25px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

button:focus,
input:focus,
select:focus,
a:focus{

    outline:none;

}
</style>
</head>
<body>
<div class="auth-wrapper">
<div class="auth-sidebar">
<div class="brand-header">
<div class="brand-logo">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
</div>
<div>
<h3>COURIER</h3>
<p>MANAGEMENT SYSTEM</p>
</div>
</div>

<div class="sidebar-main-content">
<div class="badge">
<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
Join Thousands of Users
</div>
<h1>Create Account <br><span class="purple-gradient-text">Get Started Today!</span></h1>
<p class="sidebar-description">Create your account and start managing shipments, tracking deliveries and growing your business with us.</p>
</div>

<div class="sidebar-footer">
<div class="features-grid">
<div class="feature-item">
<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
</div>
<h4>Secure & Safe</h4>
<p>Your data is 100% secure</p>
</div>
<div class="feature-item">
<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
</div>
<h4>Fast & Reliable</h4>
<p>Real-time fleet tracking</p>
</div>
<div class="feature-item">
<div class="feature-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
</div>
<h4>Analytics</h4>
<p>Powerful dashboard metrics</p>
</div>
</div>
<p class="trust-text">
<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
Your trust is our priority. We deliver excellence.
</p>
</div>
</div>

<div class="auth-form-container">
<div class="top-nav-redirect">
<span>Already have an account?</span>
<a href="{{ route('login') }}" class="btn-signin-outline">Sign In</a>
</div>

<div class="form-card-wrapper">
<div class="user-avatar-icon">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
</div>

<h2 class="form-title">Create Your Account</h2>
<p class="form-subtitle">Fill in the details below to get started</p>

<form action="{{ route('register') }}" method="POST">
@csrf

<div class="form-row">
<div class="form-group">
<label>Full Name</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
<input type="text" name="name" required placeholder="Enter full name">
</div>
</div>
<div class="form-group">
<label>Username</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
<input type="text" name="username" required placeholder="Choose username">
</div>
</div>
</div>

<div class="form-group">
<label>Email Address</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg></span>
<input type="email" name="email" required placeholder="Enter email address">
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Password</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></span>
<input type="password" name="password" id="password" required placeholder="Create password">
<span class="input-action-toggle"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></span>
</div>
</div>
<div class="form-group">
<label>Confirm Password</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></span>
<input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Confirm password">
<span class="input-action-toggle"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></span>
</div>
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Phone Number</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 .8.7A2 2 0 0 1 22 16.92z"></path></svg></span>
<input type="text" name="phone" placeholder="Enter phone number">
</div>
</div>
<div class="form-group">
<label>User Type</label>
<div class="input-wrapper">
<span class="input-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
<select name="user_type">
<option value="" disabled selected>Select type</option>
<option value="customer">Individual Customer</option>
<option value="business">Business Merchant</option>
</select>
</div>
</div>
</div>

<div class="terms-card">
<div class="terms-icon">
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 11 11 13 15 9"></polyline></svg>
</div>
<p>By creating an account, you agree to our <a href="#">Terms</a> and <a href="#">Privacy</a>.</p>
</div>

<button type="submit" class="btn-submit-primary">Create Account &nbsp; →</button>
</form>

<div class="oauth-divider">
<span>or sign up with</span>
</div>

<div class="oauth-grid">
<button class="btn-oauth">
<img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" width="14"> Google
</button>
<button class="btn-oauth">
<img src="https://www.svgrepo.com/show/448239/microsoft.svg" alt="Microsoft" width="14"> Microsoft
</button>
<button class="btn-oauth">
<img src="https://www.svgrepo.com/show/511332/apple.svg" alt="Apple" width="14" style="filter: invert(1);"> Apple
</button>
</div>
</div>
</div>
</div>
</body>
<script>
document.querySelectorAll('.input-action-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        });
    });
    </script>
</html>
