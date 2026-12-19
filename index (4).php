<?php
// Configurações do site (edite aqui)
$nome  = "Mesa Justa";
$senha = "1234"; // senha de demonstração dos cartões
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($nome) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<style>
:root{--bg:#040817;--card:rgba(18,30,76,.6);--line:rgba(130,170,255,.22);--tx:#eaf0ff;--mute:#9aaee3;--ac:#5b8cff;--ac2:#8f6bff;--ok:#5ee0b0;--bad:#ff7b8f;
box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px);color-scheme:dark}
*,*::before,*::after{box-sizing:inherit}
html{scroll-padding-top:env(safe-area-inset-top,0px)}
body{margin:0;min-height:100vh;color:var(--tx);font-family:"Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif;background-color:var(--bg);
background-image:radial-gradient(ellipse at 15% 0%,rgba(91,140,255,.3),transparent 55%),radial-gradient(ellipse at 95% 40%,rgba(143,107,255,.22),transparent 50%),
radial-gradient(1px 1px at 12% 22%,#fff,transparent),radial-gradient(1px 1px at 33% 68%,#cfe0ff,transparent),radial-gradient(1.5px 1.5px at 58% 33%,#fff,transparent),
radial-gradient(1px 1px at 78% 82%,#cfe0ff,transparent),radial-gradient(1px 1px at 92% 12%,#fff,transparent),radial-gradient(1px 1px at 46% 92%,#fff,transparent);background-attachment:fixed}
main{max-width:620px;margin:0 auto;padding:32px 18px 60px}
header{text-align:center;margin-bottom:28px}
h1{font-size:clamp(2rem,7vw,2.8rem);margin:0;letter-spacing:-.5px;background:linear-gradient(90deg,#a8c6ff,#c0a8ff);-webkit-background-clip:text;background-clip:text;color:transparent}
.sub{color:var(--mute);margin:8px 0 0}
.hero{height:170px;border-radius:22px;overflow:hidden;border:1px solid var(--line);margin-bottom:12px}.hero svg,.hero img{width:100%;height:100%;object-fit:cover;display:block}.photo{display:inline-block;margin-bottom:16px;padding:6px 14px;border-radius:999px;border:1px solid var(--line);color:var(--mute);font-size:.8rem;cursor:pointer}.photo:hover{color:#fff;border-color:var(--ac)}
.steps{display:flex;gap:8px;margin-bottom:22px}
.steps button{flex:1;margin:0;padding:10px 4px;border-radius:12px;border:1px solid var(--line);background:rgba(5,10,31,.5);color:var(--mute);font-size:.78rem;cursor:pointer}
.steps button.on{color:#fff;border-color:var(--ac);background:linear-gradient(135deg,rgba(91,140,255,.4),rgba(143,107,255,.3))}
.steps button.done{color:var(--ok)}
.panel{display:none;background:var(--card);border:1px solid var(--line);border-radius:22px;padding:30px 24px;backdrop-filter:blur(10px);animation:in .35s}
.panel.on{display:block}
@keyframes in{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
h2{margin:0 0 6px;font-size:1.35rem}
.lead{color:var(--mute);margin:0 0 26px;font-size:.92rem}
.field{margin-bottom:28px}
label.t{display:block;font-size:.9rem;color:var(--mute);margin-bottom:10px}
.stepper{display:flex;align-items:center;justify-content:center;gap:22px}
.stepper b{font-size:2.6rem;min-width:70px;text-align:center}
.round{width:52px;height:52px;border-radius:50%;border:1px solid var(--line);background:rgba(91,140,255,.18);color:#fff;font-size:1.6rem;cursor:pointer;margin:0;padding:0}
.round:hover{background:rgba(91,140,255,.4)}
input[type=range]{width:100%;accent-color:var(--ac)}
.rl{display:flex;justify-content:space-between;color:var(--mute);font-size:.8rem}
.money{position:relative}
.money span{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--mute)}
input[type=number],input[type=text]{width:100%;padding:16px 16px 16px 48px;border-radius:14px;border:1px solid var(--line);background:rgba(5,10,31,.65);color:var(--tx);font-size:1.15rem}
input[type=text]{padding-left:16px}
input:focus{outline:2px solid var(--ac);border-color:transparent}
.chips{display:flex;gap:10px;flex-wrap:wrap}
.chip{margin:0;padding:10px 16px;border-radius:999px;border:1px solid var(--line);background:rgba(5,10,31,.5);color:var(--tx);cursor:pointer}
.chip.on{border-color:var(--ac);background:linear-gradient(135deg,rgba(91,140,255,.4),rgba(143,107,255,.3))}
.nav{display:flex;justify-content:space-between;gap:12px;margin-top:10px}
.btn{margin:0;padding:14px 24px;border-radius:14px;border:0;background:linear-gradient(135deg,var(--ac),var(--ac2));color:#fff;font-weight:600;font-size:1rem;cursor:pointer}
.btn.ghost{background:transparent;border:1px solid var(--line);color:var(--mute)}
.btn:disabled{opacity:.4;cursor:not-allowed}
.btn.full{width:100%}
.dd{position:relative}
.dd-head{width:100%;margin:0;display:flex;justify-content:space-between;align-items:center;padding:18px;border-radius:14px;border:1px solid var(--line);background:rgba(5,10,31,.65);color:var(--tx);font-size:1.05rem;cursor:pointer;text-align:left}
.dd-head small{color:var(--ok);display:block;font-size:.78rem}
.dd-head i{transition:.25s;font-style:normal}
.dd.open .dd-head i{transform:rotate(180deg)}
.dd-list{display:none;margin-top:8px;border:1px solid var(--line);border-radius:14px;overflow:hidden;background:#0b1538}
.dd.open .dd-list{display:block;animation:in .25s}
.opt{width:100%;margin:0;display:flex;justify-content:space-between;align-items:center;padding:16px 18px;background:none;border:0;border-bottom:1px solid var(--line);color:var(--tx);font-size:1rem;cursor:pointer;text-align:left}
.opt:last-child{border:0}
.opt:hover{background:rgba(91,140,255,.18)}
.opt em{font-style:normal;color:var(--ok);font-size:.82rem}
.box{border:1px solid var(--line);border-radius:18px;padding:22px;background:rgba(5,10,31,.5);text-align:center;margin-bottom:16px}
.box small{color:var(--mute)}
.box .v{font-size:2.3rem;font-weight:700;margin:6px 0}
.box .d{font-size:.82rem;color:var(--mute)}
.box.me{border-color:var(--ac);box-shadow:0 0 22px rgba(91,140,255,.3)}
.sum{font-size:.88rem;color:var(--mute);line-height:1.7;margin:18px 0}
.sum b{color:var(--tx)}
.warn{color:#ffb86b;font-size:.85rem;margin-top:8px}
.row{display:flex;gap:10px;flex-wrap:wrap}
.row .btn{flex:1}
.ov{position:fixed;inset:0;background:rgba(2,5,16,.82);display:none;align-items:center;justify-content:center;padding:18px;z-index:20}
.ov.on{display:flex}
.modal{width:100%;max-width:340px;background:#0b1538;border:1px solid var(--line);border-radius:24px;padding:26px;text-align:center;animation:in .3s}
.dots{display:flex;justify-content:center;gap:14px;margin:18px 0}
.dots span{width:16px;height:16px;border-radius:50%;border:2px solid var(--ac)}
.dots span.f{background:var(--ac)}
.shake{animation:sh .4s}
@keyframes sh{20%,60%{transform:translateX(-10px)}40%,80%{transform:translateX(10px)}}
.pad{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.pad button{margin:0;padding:16px;border-radius:14px;border:1px solid var(--line);background:rgba(91,140,255,.12);color:#fff;font-size:1.3rem;cursor:pointer}
.pad button:hover{background:rgba(91,140,255,.35)}
.err{color:var(--bad);min-height:1.2em;font-size:.88rem}
.hint{color:var(--mute);font-size:.76rem;margin-top:12px}
.modal{max-height:92vh;overflow:auto}
.badge{position:fixed;top:calc(12px + env(safe-area-inset-top,0px));right:12px;z-index:30;display:none;align-items:center;gap:10px;padding:6px 16px 6px 6px;border-radius:999px;border:1px solid var(--line);background:rgba(11,21,56,.94);backdrop-filter:blur(8px);max-width:min(270px,72vw);cursor:pointer;text-align:left}
.badge.on{display:flex;animation:in .4s}
.badge img,.av{width:42px;height:42px;border-radius:50%;object-fit:cover;flex:none}
.av{display:flex;align-items:center;justify-content:center;font-weight:700;background:linear-gradient(135deg,var(--ac),var(--ac2))}
.badge b{display:block;font-size:.85rem;max-width:170px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.badge small{color:var(--ok);font-size:.68rem}
.rrow{display:flex;justify-content:space-between;align-items:center;margin:10px 0;font-size:.95rem}
.stars{display:flex}.stars button{margin:0;background:none;border:0;font-size:1.7rem;cursor:pointer;color:#3b4a7d;padding:0 2px}.stars button.on{color:#ffd166}
textarea{width:100%;padding:12px;border-radius:12px;border:1px solid var(--line);background:rgba(5,10,31,.65);color:var(--tx);font:inherit;resize:vertical;margin-top:8px}
.check{width:84px;height:84px;border-radius:50%;margin:0 auto 14px;background:linear-gradient(135deg,var(--ok),#3aa6ff);display:flex;align-items:center;justify-content:center;font-size:2.6rem;color:#04122e;animation:pop .5s}
@keyframes pop{from{transform:scale(0)}to{transform:scale(1)}}
.spin{width:44px;height:44px;border-radius:50%;border:4px solid var(--line);border-top-color:var(--ac);margin:20px auto;animation:r 1s linear infinite}
@keyframes r{to{transform:rotate(360deg)}}
</style>
</head>
<body>
<div class="badge" id="badge" title="Toque para colocar a foto do restaurante"><span class="av" id="bAv"></span><img id="bImg" alt="Foto do restaurante" hidden><div><b id="bName"></b><small>📍 Restaurante · toque p/ foto</small></div></div><input type="file" accept="image/*" id="restPhoto" hidden>
<main>
<header><div class="hero"><svg viewBox="0 0 600 220" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Mesa de restaurante vista de cima"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1b3a9c"/><stop offset="1" stop-color="#4a2fa0"/></linearGradient></defs><rect width="600" height="220" fill="url(#g)"/><g fill="#fff" opacity=".7"><circle cx="40" cy="30" r="1.5"/><circle cx="120" cy="170" r="1"/><circle cx="500" cy="40" r="1.5"/><circle cx="560" cy="150" r="1"/><circle cx="330" cy="20" r="1"/></g><ellipse cx="300" cy="120" rx="230" ry="80" fill="#0c1a4d" stroke="#7ea2ff" stroke-opacity=".5"/><g fill="#eaf0ff"><circle cx="190" cy="118" r="26"/><circle cx="300" cy="100" r="26"/><circle cx="410" cy="118" r="26"/></g><g fill="#9fb8ff"><circle cx="190" cy="118" r="15"/><circle cx="300" cy="100" r="15"/><circle cx="410" cy="118" r="15"/></g><g fill="#ffd166"><circle cx="240" cy="150" r="9"/><circle cx="360" cy="150" r="9"/><circle cx="250" cy="80" r="9"/></g></svg><img id="heroImg" alt="Foto da mesa" hidden></div><label class="photo" for="photoIn">📷 Trocar foto</label><input type="file" accept="image/*" id="photoIn" hidden><h1>🍽️ <?= htmlspecialchars($nome) ?></h1><p class="sub">Cada um paga o que consumiu, sem confusão.</p></header>
<nav class="steps" id="steps"></nav>

<div class="panel on" data-p="0">
<h2>Quem está na mesa?</h2><p class="lead">Conte as pessoas e quantas bebem álcool.</p>
<div class="field"><label class="t">Total de pessoas</label>
<div class="stepper"><button class="round" data-d="people:-1" aria-label="menos">−</button><b id="peopleV">6</b><button class="round" data-d="people:1" aria-label="mais">+</button></div></div>
<div class="field"><label class="t">Quantas bebem álcool: <b id="drinkV">4</b></label>
<input type="range" id="drinkers" min="0" max="6" value="4"><div class="rl"><span>0</span><span id="maxL">6</span></div>
<div class="warn" id="noDrink"></div></div>
<div class="nav"><span></span><button class="btn" data-go="1">Continuar →</button></div>
</div>

<div class="panel" data-p="1">
<h2>Quanto deu a conta?</h2><p class="lead">A comida é dividida por todos. A bebida alcoólica só entre quem bebe.</p>
<div class="field"><label class="t" for="food">🍽️ Comida (todos dividem)</label><div class="money"><span>R$</span><input type="number" id="food" min="0" step="0.01" value="300"></div></div>
<div class="field"><label class="t" for="drinks">🍻 Bebidas alcoólicas (só quem bebe)</label><div class="money"><span>R$</span><input type="number" id="drinks" min="0" step="0.01" value="200"></div></div>
<div class="field"><label class="t">Gorjeta de 10%?</label><div class="chips"><button class="chip on" data-tip="0">Sem gorjeta</button><button class="chip" data-tip="1">Incluir 10%</button></div></div>
<div class="nav"><button class="btn ghost" data-go="0">← Voltar</button><button class="btn" data-go="2">Continuar →</button></div>
</div>

<div class="panel" data-p="2">
<h2>Pagamento</h2><p class="lead">Conte onde você está e escolha como vai pagar.</p>
<div class="field"><label class="t" for="restName">🍴 Qual o nome do restaurante?</label><input type="text" id="restName" placeholder="Ex.: Cantina do Zé" maxlength="40" autocomplete="off"><div class="err" id="restErr"></div><div class="hint">Um cartãozinho do restaurante aparece no canto da tela.</div></div>
<div class="field"><label class="t">💳 Como vai pagar? Toque na aba para ver as opções.</label><div class="dd" id="dd">
<button class="dd-head" id="ddHead" aria-expanded="false"><span id="ddLabel">Selecione a forma de pagamento</span><i>▼</i></button>
<div class="dd-list" id="ddList"></div></div></div>
<div class="nav"><button class="btn ghost" data-go="1">← Voltar</button><button class="btn" id="toRes" data-go="3" disabled>Ver resultado →</button></div>
</div>

<div class="panel" data-p="3">
<h2>Resultado</h2><p class="lead">Quem não bebe tem 60% de desconto na sua parte, e o desconto do pagamento vem depois.</p>
<div class="field"><label class="t">Eu sou:</label><div class="chips"><button class="chip on" data-who="d">🍽️🍻 Comi e bebi</button><button class="chip" data-who="n">🍽️ Só comi</button></div></div>
<div class="box" id="bD"><small>🍽️🍻 Comeu e bebeu</small><div class="v" id="vD">—</div><div class="d" id="dD"></div></div>
<div class="box" id="bN"><small>🍽️ Só comeu</small><div class="v" id="vN">—</div><div class="d" id="dN"></div></div>
<div class="sum" id="sum"></div>
<div class="row"><button class="btn full" id="pay">Pagar</button></div>
<div class="row" style="margin-top:10px"><button class="btn ghost" id="share">📋 Copiar resumo</button><button class="btn ghost" data-go="0">↺ Refazer</button></div>
<div class="hint" id="shareMsg"></div>
<div class="nav"><button class="btn ghost" data-go="2">← Mudar pagamento</button><span></span></div>
</div>
</main>

<div class="ov" id="ovPin"><div class="modal" id="pinBox">
<h2 style="font-size:1.2rem">🔒 Digite a senha do cartão</h2><div class="dots" id="dots"></div><div class="err" id="err"></div>
<div class="pad" id="pad"></div><button class="btn ghost full" id="pinCancel" style="margin-top:14px">Cancelar</button>
<div class="hint">Senha de demonstração: <?= htmlspecialchars($senha) ?></div></div></div>

<div class="ov" id="ovPix"><div class="modal">
<h2 style="font-size:1.2rem">💠 Pagamento via Pix</h2><p class="lead" style="margin-bottom:14px">Informe sua chave Pix para receber o pagamento (opcional) e confirme.</p>
<input type="text" id="pixkey" placeholder="Chave Pix"><div class="row" style="margin-top:14px"><button class="btn ghost" id="pixCancel">Cancelar</button><button class="btn" id="pixOk">Confirmar Pix</button></div></div></div>

<div class="ov" id="ovRes"><div class="modal" id="resBox"></div></div>

<script>
const $=id=>document.getElementById(id);
const brl=n=>n.toLocaleString("pt-BR",{style:"currency",currency:"BRL"});
const METHODS=[{id:"pix",name:"💠 Pix",d:.2,tag:"20% de desconto"},{id:"debito",name:"💳 Cartão de débito",d:0,tag:"sem desconto"},{id:"credito",name:"💳 Cartão de crédito à vista",d:.25,tag:"25% de desconto"},{id:"dinheiro",name:"💵 Dinheiro",d:0,tag:"sem desconto"}];
const S={people:6,drinkers:4,tip:0,who:"d",method:null,step:0};
let pin="",amount=0;
const names=["Mesa","Valores","Pagamento","Resultado"];
$("steps").innerHTML=names.map((n,i)=>`<button data-go="${i}">${i+1}. ${n}</button>`).join("");
function go(i){
  if(i>2&&(!S.method||R.name.trim().length<2)){i=2;if(R.name.trim().length<2)$("restErr").textContent="Digite o nome do restaurante."}
  S.step=i;
  document.querySelectorAll(".panel").forEach(p=>p.classList.toggle("on",+p.dataset.p===i));
  document.querySelectorAll("#steps button").forEach((b,k)=>{b.classList.toggle("on",k===i);b.classList.toggle("done",k<i)});
  calc();window.scrollTo({top:0,behavior:"smooth"});
}
function sync(){
  S.drinkers=Math.min(S.drinkers,S.people);
  $("peopleV").textContent=S.people;$("drinkers").max=S.people;$("drinkers").value=S.drinkers;
  $("maxL").textContent=S.people;$("drinkV").textContent=S.drinkers;
  $("noDrink").textContent=S.drinkers===0?"Sem bebedores: a bebida da conta não terá quem divida.":"";
}
function nums(){
  const food=Math.max(0,+$("food").value||0),drinks=Math.max(0,+$("drinks").value||0),k=S.tip?1.1:1;
  const m=METHODS.find(x=>x.id===S.method)||{d:0};
  const nonD=S.people-S.drinkers,fs=food*k/S.people,ds=S.drinkers?drinks*k/S.drinkers:0;
  const fD=(fs+ds)*(1-m.d),fN=fs*.4*(1-m.d);
  return{food,drinks,k,m,nonD,fs,ds,fD,fN,bill:(food+drinks)*k};
}
function calc(){
  const n=nums();
  $("vD").textContent=S.drinkers?brl(n.fD):"—";
  $("dD").textContent=S.drinkers?`${S.drinkers} pessoa(s) · comida ${brl(n.fs)} + bebida ${brl(n.ds)}`:"Ninguém neste grupo";
  $("vN").textContent=n.nonD?brl(n.fN):"—";
  $("dN").textContent=n.nonD?`${n.nonD} pessoa(s) · comida ${brl(n.fs)} com 60% off`:"Ninguém neste grupo";
  const got=S.drinkers*n.fD+n.nonD*n.fN;
  $("sum").innerHTML=`Conta${S.tip?" com gorjeta":""}: <b>${brl(n.bill)}</b><br>Forma: <b>${n.m.name||"—"}</b> (${n.m.tag||""})<br>Total arrecadado: <b>${brl(got)}</b> · diferença: <b>${brl(n.bill-got)}</b>`;
  const mine=S.who==="d"?n.fD:n.fN;amount=mine;
  $("bD").classList.toggle("me",S.who==="d");$("bN").classList.toggle("me",S.who==="n");
  $("pay").textContent=`Pagar minha parte: ${brl(mine)}`;
  $("pay").disabled=(S.who==="d"&&!S.drinkers)||(S.who==="n"&&!n.nonD);
}
document.addEventListener("click",e=>{
  const t=e.target.closest("button");if(!t)return;
  if(t.dataset.go!==undefined){go(+t.dataset.go);return}
  if(t.dataset.d){const[k,v]=t.dataset.d.split(":");S.people=Math.min(40,Math.max(1,S.people+ +v));sync();return}
  if(t.dataset.tip!==undefined){S.tip=+t.dataset.tip;document.querySelectorAll("[data-tip]").forEach(c=>c.classList.toggle("on",c===t));return}
  if(t.dataset.who){S.who=t.dataset.who;document.querySelectorAll("[data-who]").forEach(c=>c.classList.toggle("on",c===t));calc();return}
});
$("drinkers").addEventListener("input",e=>{S.drinkers=+e.target.value;sync()});
$("food").addEventListener("input",calc);$("drinks").addEventListener("input",calc);
$("ddList").innerHTML=METHODS.map(m=>`<button class="opt" data-m="${m.id}"><span>${m.name}</span><em>${m.tag}</em></button>`).join("");
$("ddHead").addEventListener("click",()=>{const o=$("dd").classList.toggle("open");$("ddHead").setAttribute("aria-expanded",o)});
$("ddList").addEventListener("click",e=>{
  const b=e.target.closest(".opt");if(!b)return;
  S.method=b.dataset.m;const m=METHODS.find(x=>x.id===S.method);
  $("ddLabel").innerHTML=`${m.name}<small>${m.tag}</small>`;
  $("dd").classList.remove("open");gate();calc();
});
function renderPin(msg){
  $("dots").innerHTML=[0,1,2,3].map(i=>`<span class="${i<pin.length?"f":""}"></span>`).join("");
  $("err").textContent=msg||"";
}
$("pad").innerHTML=[1,2,3,4,5,6,7,8,9,"C",0,"⌫"].map(k=>`<button data-k="${k}">${k}</button>`).join("");
function key(k){
  if(k==="C")pin="";else if(k==="⌫")pin=pin.slice(0,-1);else if(pin.length<4)pin+=k;
  renderPin();
  if(pin.length===4){
    if(pin===<?= json_encode($senha) ?>){$("ovPin").classList.remove("on");pin="";processing()}
    else{pin="";const b=$("pinBox");b.classList.remove("shake");void b.offsetWidth;b.classList.add("shake");renderPin("Senha incorreta. Tente novamente.")}
  }
}
$("pad").addEventListener("click",e=>{const b=e.target.closest("button");if(b)key(b.dataset.k)});
document.addEventListener("keydown",e=>{if(!$("ovPin").classList.contains("on"))return;if(/^\d$/.test(e.key))key(e.key);else if(e.key==="Backspace")key("⌫")});
$("pinCancel").addEventListener("click",()=>{pin="";$("ovPin").classList.remove("on")});
$("pixCancel").addEventListener("click",()=>$("ovPix").classList.remove("on"));
$("pixOk").addEventListener("click",()=>{$("ovPix").classList.remove("on");processing()});
$("pay").addEventListener("click",()=>{
  if(S.method==="credito"||S.method==="debito"){pin="";renderPin();$("ovPin").classList.add("on")}
  else if(S.method==="pix")$("ovPix").classList.add("on");
  else processing();
});
function processing(){
  $("resBox").innerHTML=`<h2 style="font-size:1.2rem">Processando pagamento…</h2><div class="spin"></div>`;
  $("ovRes").classList.add("on");
  setTimeout(success,1400);
}
function success(){
  const m=METHODS.find(x=>x.id===S.method),code=Math.random().toString(36).slice(2,10).toUpperCase();
  $("resBox").innerHTML=`<div class="check">✓</div><h2>Pagamento realizado com sucesso!</h2>
  <p class="lead" style="margin-bottom:8px">${brl(amount)} via ${m.name}</p><div class="hint">Comprovante: ${code}</div>
  <div id="rate"></div><button class="btn ghost full" id="again" style="margin-top:18px">Novo racha</button>`;
  $("again").addEventListener("click",()=>{$("ovRes").classList.remove("on");go(0);R.name="";$("restName").value="";$("bImg").hidden=true;$("bAv").style.display="";badge();$("restErr").textContent="";gate()});renderRate();
}
$("share").addEventListener("click",async()=>{
  const n=nums(),m=n.m.name||"";
  const txt=`<?= addslashes($nome) ?>\nConta: ${brl(n.bill)} · ${S.people} pessoas (${S.drinkers} bebem)\nPagamento: ${m} (${n.m.tag||""})\nComeu e bebeu: ${brl(n.fD)}\nSó comeu: ${brl(n.fN)}`;
  try{await navigator.clipboard.writeText(txt);$("shareMsg").textContent="Resumo copiado!"}catch(e){$("shareMsg").textContent="Não foi possível copiar aqui."}
});
$("photoIn").addEventListener("change",e=>{const f=e.target.files[0];if(!f)return;const r=new FileReader();r.onload=()=>{try{$("heroImg").src=r.result;$("heroImg").hidden=false;document.querySelector(".hero svg").style.display="none"}catch(x){}};r.readAsDataURL(f)});
const R={name:""},CATS=["Atendimento","Comida","Local","Ambientação"];let rt={};
const esc=s=>s.replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
function gate(){$("toRes").disabled=!(S.method&&R.name.trim().length>=2)}
function badge(){const n=R.name.trim();$("badge").classList.toggle("on",!!n);$("bName").textContent=n;$("bAv").textContent=n?n[0].toUpperCase():""}
$("restName").addEventListener("input",e=>{R.name=e.target.value;$("restErr").textContent="";badge();gate()});
$("badge").addEventListener("click",()=>$("restPhoto").click());
$("restPhoto").addEventListener("change",e=>{const f=e.target.files[0];if(!f)return;const r=new FileReader();r.onload=()=>{$("bImg").src=r.result;$("bImg").hidden=false;$("bAv").style.display="none"};r.readAsDataURL(f)});
function renderRate(){
  rt={};const box=$("rate");
  box.innerHTML=`<h3 style="margin:18px 0 4px;font-size:1.05rem">Como foi no ${esc(R.name)}?</h3><p class="hint" style="margin:0 0 8px">Toque nas estrelas para avaliar.</p>`+CATS.map((c,i)=>`<div class="rrow"><span>${c}</span><div class="stars" data-c="${i}">${[1,2,3,4,5].map(n=>`<button data-n="${n}" aria-label="${n} estrelas">★</button>`).join("")}</div></div>`).join("")+`<textarea id="rcom" rows="2" maxlength="300" placeholder="Comentário (opcional)"></textarea><button class="btn full" id="rsend" disabled style="margin-top:10px">Enviar avaliação</button>`;
  box.querySelectorAll(".stars").forEach(row=>row.addEventListener("click",e=>{
    const b=e.target.closest("button");if(!b)return;
    const c=+row.dataset.c,n=+b.dataset.n;rt[c]=n;
    row.querySelectorAll("button").forEach((x,k)=>x.classList.toggle("on",k<n));
    $("rsend").disabled=Object.keys(rt).length<CATS.length;
  }));
  $("rsend").addEventListener("click",()=>{
    const avg=CATS.reduce((a,_,i)=>a+rt[i],0)/CATS.length,com=$("rcom").value.trim();
    box.innerHTML=`<div class="box" style="margin-top:16px"><small>Obrigado pela avaliação!</small><div class="v">${avg.toFixed(1)} ★</div><div class="d">${esc(R.name)}<br>${CATS.map((c,i)=>c+" "+rt[i]).join(" · ")}</div>${com?`<div class="d" style="margin-top:8px">“${esc(com)}”</div>`:""}</div>`;
  });
}
sync();go(0);
</script>
</body>
</html>