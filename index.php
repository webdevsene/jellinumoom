<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>JËL LIÑU MOOM — Bientôt disponible</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --green-deep:#056B36;
  --green-mid:#034a26;
  --green-bright:#056B36;
  --green-light:#80AC4B;
  --gold:#90bd58;
  --white:#deeece;
  --text-soft:rgba(255,255,255,0.72);
}
html,body{height:100%;font-family:'Inter',sans-serif}
body{
  min-height:100vh;
  background:var(--green-deep);
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:2rem 1.5rem;
  position:relative;
  overflow:hidden;
}

/* Fond texture géométrique subtile */
body::before{
  content:'';
  position:absolute;
  inset:0;
  background-image:
    radial-gradient(circle at 20% 20%, rgba(42,138,87,0.18) 0%, transparent 50%),
    radial-gradient(circle at 80% 80%, rgba(42,138,87,0.12) 0%, transparent 50%),
    radial-gradient(circle at 60% 10%, rgba(200,168,75,0.06) 0%, transparent 40%);
  pointer-events:none;
}

/* Motif de lignes subtil */
body::after{
  content:'';
  position:absolute;
  inset:0;
  background-image:repeating-linear-gradient(
    -45deg,
    transparent,
    transparent 40px,
    rgba(255,255,255,0.015) 40px,
    rgba(255,255,255,0.015) 41px
  );
  pointer-events:none;
}

.container{
  position:relative;
  z-index:1;
  text-align:center;
  max-width:620px;
  width:100%;
}

/* Logo / identité */
.logo-wrap{
  display:inline-flex;
  align-items:center;
  gap:14px;
  margin-bottom:3rem;
  padding:14px 24px;
  border:1px solid rgba(255,255,255,0.12);
  border-radius:12px;
  background:rgba(255,255,255,0.04);
}
.logo-icon{
  width:44px;
  height:44px;
  border-radius:50%;
  background:var(--green-bright);
  border:2px solid var(--gold);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:var(--white);
  font-weight:700;
  letter-spacing:-0.5px;
  flex-shrink:0;
}
.logo-text{
  text-align:left;
}
.logo-name{
  font-size:13px;
  font-weight:600;
  color:var(--white);
  letter-spacing:0.08em;
  text-transform:uppercase;
}
.logo-sub{
  font-size:11px;
  color:var(--gold);
  margin-top:2px;
  letter-spacing:0.04em;
}

/* Titre principal */
.headline{
  font-family:'Playfair Display',Georgia,serif;
  font-size:clamp(2.4rem, 6vw, 3.6rem);
  font-weight:700;
  color:var(--white);
  line-height:1.12;
  margin-bottom:1.25rem;
  letter-spacing:-0.02em;
}
.headline span{
  color:var(--gold);
}

.subline{
  font-size:1.05rem;
  color:var(--text-soft);
  line-height:1.65;
  margin-bottom:2.75rem;
  font-weight:300;
  max-width:480px;
  margin-left:auto;
  margin-right:auto;
}

/* Ligne décorative dorée */
.divider{
  width:48px;
  height:2px;
  background:var(--gold);
  margin:0 auto 2.75rem;
  border-radius:2px;
}

/* Compte à rebours */
.countdown{
  display:flex;
  gap:1.5rem;
  justify-content:center;
  margin-bottom:3rem;
  flex-wrap:wrap;
}
.cd-item{
  display:flex;
  flex-direction:column;
  align-items:center;
  min-width:72px;
}
.cd-num{
  font-family:'Playfair Display',serif;
  font-size:2.8rem;
  font-weight:700;
  color:var(--white);
  line-height:1;
  min-width:60px;
  text-align:center;
}
.cd-sep{
  font-family:'Playfair Display',serif;
  font-size:2.2rem;
  color:var(--gold);
  line-height:1;
  padding-top:2px;
  opacity:0.6;
  animation:blink 1s step-end infinite;
}
@keyframes blink{0%,100%{opacity:0.6}50%{opacity:0.1}}
.cd-label{
  font-size:10px;
  color:var(--gold);
  letter-spacing:0.14em;
  text-transform:uppercase;
  margin-top:6px;
  font-weight:500;
}

/* Formulaire e-mail */
.form-wrap{
  margin-bottom:2.5rem;
}
.form-label{
  font-size:13px;
  color:var(--text-soft);
  margin-bottom:12px;
  display:block;
}
.form-row{
  display:flex;
  gap:10px;
  max-width:420px;
  margin:0 auto;
}
.form-input{
  flex:1;
  padding:13px 16px;
  border-radius:8px;
  border:1px solid rgba(255,255,255,0.15);
  background:rgba(255,255,255,0.08);
  color:var(--white);
  font-size:14px;
  font-family:'Inter',sans-serif;
  outline:none;
  transition:border-color 0.2s;
}
.form-input::placeholder{color:rgba(255,255,255,0.35)}
.form-input:focus{border-color:var(--gold)}
.form-btn{
  padding:13px 20px;
  border-radius:8px;
  border:none;
  background:var(--gold);
  color:var(--green-deep);
  font-size:13px;
  font-weight:600;
  cursor:pointer;
  font-family:'Inter',sans-serif;
  white-space:nowrap;
  transition:opacity 0.2s,transform 0.1s;
  letter-spacing:0.02em;
}
.form-btn:hover{opacity:0.88}
.form-btn:active{transform:scale(0.97)}
.form-success{
  display:none;
  font-size:13px;
  color:#6EE7B7;
  margin-top:10px;
  align-items:center;
  justify-content:center;
  gap:6px;
}
.form-success.show{display:flex}

/* Réseaux sociaux */
.social-wrap{
  display:flex;
  gap:14px;
  justify-content:center;
  margin-bottom:3rem;
}
.social-link{
  width:40px;
  height:40px;
  border-radius:8px;
  border:1px solid rgba(255,255,255,0.14);
  background:rgba(255,255,255,0.05);
  display:flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
  transition:border-color 0.2s,background 0.2s;
}
.social-link:hover{border-color:var(--gold);background:rgba(200,168,75,0.1)}
.social-link svg{width:18px;height:18px;fill:var(--text-soft)}
.social-link:hover svg{fill:var(--gold)}

/* Footer */
.footer{
  font-size:12px;
  color:rgba(255,255,255,0.28);
  letter-spacing:0.03em;
}
.footer a{color:rgba(255,255,255,0.4);text-decoration:none}
.footer a:hover{color:var(--gold)}

/* Barre de progression en haut */
.progress-bar{
  position:fixed;
  top:0;left:0;right:0;
  height:3px;
  background:rgba(255,255,255,0.08);
  z-index:10;
}
.progress-fill{
  height:100%;
  background:linear-gradient(90deg,var(--green-bright),var(--gold));
  border-radius:0 2px 2px 0;
  transition:width 1s linear;
}

@media(max-width:480px){
  .logo-wrap{gap:10px;padding:12px 18px}
  .form-row{flex-direction:column}
  .form-btn{width:100%}
  .countdown{gap:1rem}
  .cd-num{font-size:2.2rem}
}
</style>
</head>
<body>

<div class="progress-bar">
  <div class="progress-fill" id="prog" style="width:0%"></div>
</div>

<div class="container">

  <div class="logo-wrap">
    <div class="logo-icon">JLM</div>
    <div class="logo-text">
      <div class="logo-name">JËL LIÑU MOOM</div>
      <div class="logo-sub">LES NATIONALISTES · BÉGG RÉEW MI, BÉGG WA RÉEW MI</div>
    </div>
  </div>

  <h1 class="headline">
    Notre site arrive<br><span>très bientôt</span>
  </h1>

  <!--p class="subline">
    Nous préparons quelque chose de grand pour le Sénégal.<br>
    Restez connectés — le lancement approche.
  </p-->

  <div class="divider"></div>




  <div class="footer">
    © 2026 PARTI JËL LIÑU MOOM — LES NATIONALISTES ·
    <a href="mailto:jellinumoom@gmail.com">jellinumoom@gmail.com</a>
  </div>

</div>

<script>
// Date de lancement — modifiez ici (YYYY, MM-1, JJ)
const LAUNCH = new Date(2026, 10, 1, 0, 0, 0);
const TOTAL  = LAUNCH - new Date('2026-01-01');

function pad(n){return String(n).padStart(2,'0')}

function tick(){
  const now  = new Date();
  const diff = LAUNCH - now;
  if(diff <= 0){
    document.getElementById('cd-j').textContent='00';
    document.getElementById('cd-h').textContent='00';
    document.getElementById('cd-m').textContent='00';
    document.getElementById('cd-s').textContent='00';
    document.getElementById('prog').style.width='100%';
    return;
  }
  const j = Math.floor(diff/86400000);
  const h = Math.floor((diff%86400000)/3600000);
  const m = Math.floor((diff%3600000)/60000);
  const s = Math.floor((diff%60000)/1000);
  document.getElementById('cd-j').textContent=pad(j);
  document.getElementById('cd-h').textContent=pad(h);
  document.getElementById('cd-m').textContent=pad(m);
  document.getElementById('cd-s').textContent=pad(s);

  // Barre de progression
  const elapsed = TOTAL - diff;
  const pct = Math.min(100, Math.max(0, (elapsed/TOTAL)*100));
  document.getElementById('prog').style.width=pct.toFixed(2)+'%';
}

tick();
setInterval(tick, 1000);

function subscribe(){
  const v = document.getElementById('email-input').value.trim();
  if(!v || !v.includes('@')){
    document.getElementById('email-input').focus();
    document.getElementById('email-input').style.borderColor='rgba(239,68,68,0.6)';
    setTimeout(()=>document.getElementById('email-input').style.borderColor='',1800);
    return;
  }
  // Ici : brancher votre API ou service e-mail
  document.getElementById('form-success').classList.add('show');
  document.getElementById('email-input').value='';
}
</script>
</body>
</html>


