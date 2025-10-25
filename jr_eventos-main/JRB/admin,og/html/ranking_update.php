<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<title>Chaveamento — Jr Eventos Jiu-Jitsu</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<style>
:root {
  --vermelho: #c00000;
  --preto: #111;
  --texto: #222;
  --cinza: #f4f4f4;
  --border: #ddd;
  --radius: 10px;
  --shadow: 0 4px 15px rgba(0,0,0,0.08);
  --winner-bg: #d4f0d6;
  --winner-color: #1e7a1e;
  --ouro: #ffc107;
  --prata: #c0c0c0;
  --bronze: #cd7f32;
}

/* ======== GERAL ======== */
body { margin:0; font-family:"Segoe UI", Arial, sans-serif; background:#fff; color:var(--texto); }
header { background:var(--preto); color:#fff; border-bottom:4px solid var(--vermelho); padding:10px 0; position:sticky; top:0; z-index:10; }
header .nav { display:flex; justify-content:space-between; align-items:center; max-width:1200px; margin:0 auto; padding:0 20px; }
header .brand { font-size:1.3rem; font-weight:bold; }
header .muted { font-size:0.9rem; color:#aaa; }
header nav { display:flex; flex-wrap:wrap; justify-content:center; gap:10px; }
header nav a { color:#fff; text-decoration:none; font-weight:500; transition:0.3s; padding:6px 10px; border-radius:6px; }
header nav a:hover { background:var(--vermelho); }

main { max-width:1200px; margin:1rem auto; padding:1rem; }

.top-buttons { display:flex; flex-wrap:wrap; justify-content:center; gap:10px; margin-bottom:1rem; }
button { padding:10px 18px; border:none; border-radius:var(--radius); background:var(--vermelho); color:#fff; font-weight:bold; cursor:pointer; box-shadow:var(--shadow); transition:all .2s ease; }
button:hover { background:#8a0000; transform:scale(1.03); }

#brackets { overflow-x:auto; -webkit-overflow-scrolling:touch; padding-bottom:1rem; }

.fight-card { background:var(--cinza); box-shadow:var(--shadow); border-radius:var(--radius); padding:10px; margin:8px; text-align:center; width:180px; min-width:160px; flex-shrink:0; }
.team { background:#fff; margin:4px 0; padding:6px; border-radius:4px; border:1px solid var(--border); font-size:0.9rem; }
.winner { background:var(--winner-bg); color:var(--winner-color); font-weight:bold; padding:5px; border-radius:4px; margin-top:6px; }

.medal { font-weight:bold; margin-left:4px; }
.gold { color:var(--ouro); }
.silver { color:var(--prata); }
.bronze { color:var(--bronze); }

.bracket-tree { display:flex; gap:20px; overflow-x:auto; justify-content:flex-start; padding-bottom:10px; }
.bracket-column { display:flex; flex-direction:column; align-items:center; flex-shrink:0; }
.category-title { font-weight:bold; margin:15px 0; font-size:1.2rem; text-align:center; color:var(--vermelho); }

select { width:100%; margin:6px 0; padding:6px; border-radius:6px; border:1px solid var(--border); background:#fff; }

@media(max-width:768px){
  header .nav { flex-direction:column; text-align:center; gap:10px; }
  header .brand { font-size:1.1rem; }
  .fight-card { width:150px; }
  button { font-size:0.9rem; padding:8px 14px; }
  .category-title { font-size:1rem; }
}
@media(max-width:480px){
  header nav { flex-direction:column; gap:5px; }
  .fight-card { width:100%; max-width:250px; }
  .bracket-tree { flex-direction:column; align-items:center; }
  main { padding:0.5rem; }
}
</style>
</head>
<body>

<header>
  <div class="nav">
    <div class="brand">Jr eventos Jiu-Jitsu <span class="muted">| Admin</span></div>
    <nav>
      <a href="index.html">Dashboard</a>
      <a href="teams.html">Equipes</a>
      <a href="athletes.html">Atletas</a>
      <a href="brackets.html">Chaves</a>
    </nav>
  </div>
</header>

<main>
  <div class="top-buttons">
    <button id="generateBtn">Gerar Chaveamento</button>
    <button id="resetBtn" style="background:#555;">Resetar</button>
    <button id="downloadBtn" style="background:#1e7a1e;">Baixar Imagem</button>
  </div>

  <div id="brackets"></div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function shuffle(array){for(let i=array.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[array[i],array[j]]=[array[j],array[i]];}return array;}

async function fetchAthletes(){ const res=await fetch('brackets_list.php'); return await res.json(); }

function makeInitialRounds(athletes){
  const roundsByCategory={};
  athletes.forEach(cat=>{
    const shuffled=shuffle(cat.fights.flatMap(f=>[ f.a_entry_id?{id:f.a_entry_id,name:f.a_name,team:f.a_team}:null, f.b_entry_id?{id:f.b_entry_id,name:f.b_name,team:f.b_team}:null ].filter(Boolean)));
    let rounds=[], current=[];
    for(let i=0;i<shuffled.length;i+=2){
      current.push({id:r0m${i/2},teamA:shuffled[i],teamB:shuffled[i+1]||null,winner:shuffled[i+1]?null:shuffled[i]});
    }
    rounds.push(current);
    while(current.length>1){
      const next=[];
      for(let i=0;i<Math.ceil(current.length/2);i++)
        next.push({id:r${rounds.length}m${i},teamA:null,teamB:null,winner:null});
      rounds.push(next);
      current=next;
    }
    roundsByCategory[cat.category_key]=rounds;
  });
  return roundsByCategory;
}

function getRoundName(roundIndex,totalRounds){
  const roundFromEnd=totalRounds-roundIndex;
  if(roundFromEnd===1) return 'Final';
  if(roundFromEnd===2) return 'Semifinais';
  if(roundFromEnd===3) return 'Quartas';
  if(roundFromEnd===4) return 'Oitavas';
  return Round ${roundIndex+1};
}

function renderBracket(state){
  const container=document.getElementById('brackets');
  container.innerHTML='';
  Object.keys(state).forEach(catKey=>{
    const rounds=state[catKey];
    const catDiv=document.createElement('div');
    const title=document.createElement('div'); title.className='category-title'; title.textContent=Categoria: ${catKey};
    const wrapper=document.createElement('div'); wrapper.className='bracket-tree';

    rounds.forEach((round,roundIndex)=>{
      const col=document.createElement('div'); col.className='bracket-column';
      const roundTitle=document.createElement('h4'); roundTitle.textContent=getRoundName(roundIndex,rounds.length);
      col.appendChild(roundTitle);

      round.forEach((match,matchIndex)=>{
        const m=document.createElement('div'); m.className='fight-card';
        const a=document.createElement('div'); a.className='team'; a.textContent=${match.teamA?.name || '---'} (${match.teamA?.team || ''});
        const b=document.createElement('div'); b.className='team'; b.textContent=${match.teamB?.name || '---'} (${match.teamB?.team || ''});
        const w=document.createElement('div'); w.className='winner';
        if(match.teamA && !match.teamB && !match.winner){ match.winner=match.teamA; }
        w.textContent=match.winner?${match.winner.name} (${match.winner.team}):'';

        const select=document.createElement('select');
        select.innerHTML='<option value="">Selecionar vencedor</option>'+
          (match.teamA?<option value="${match.teamA.id}">${match.teamA.name}</option>:'')+
          (match.teamB?<option value="${match.teamB.id}">${match.teamB.name}</option>:'');

        const btn=document.createElement('button'); btn.textContent='Salvar';
        btn.addEventListener('click',()=>{
          if(!match.teamB && match.teamA){ match.winner=match.teamA; }
          else{
            if(!select.value){alert('Selecione um vencedor'); return;}
            match.winner = select.value===match.teamA?.id?match.teamA:match.teamB;
          }

          const winnerObj=match.winner;
          if(!winnerObj) return;

          const nextR=roundIndex+1;
          if(nextR<rounds.length){
            const nextI=Math.floor(matchIndex/2);
            const slot=matchIndex%2===0?'teamA':'teamB';
            rounds[nextR][nextI][slot]=winnerObj;
            rounds[nextR][nextI].winner=null;
          }

          // FINAL — medalhas
          if(roundIndex===rounds.length-1){
            const champion=winnerObj;
            const loser=(champion.id===match.teamA?.id)?match.teamB:match.teamA;

            const form1=new FormData();
            form1.append('name',champion.name); form1.append('team',champion.team);
            form1.append('category',catKey); form1.append('position','1º');
            fetch('ranking_update.php',{method:'POST',body:form1});

            if(loser){
              const form2=new FormData();
              form2.append('name',loser.name); form2.append('team',loser.team);
              form2.append('category',catKey); form2.append('position','2º');
              fetch('ranking_update.php',{method:'POST',body:form2});
            }

            if(rounds.length>=2){
              const semifinais=rounds[rounds.length-2];
              semifinais.forEach(sf=>{
                if(sf.teamA && sf.teamB && sf.winner){
                  const perdedor=(sf.winner.id===sf.teamA.id)?sf.teamB:sf.teamA;
                  if(perdedor){
                    const form3=new FormData();
                    form3.append('name',perdedor.name); form3.append('team',perdedor.team);
                    form3.append('category',catKey); form3.append('position','3º');
                    fetch('ranking_update.php',{method:'POST',body:form3});
                  }
                }
              });
            }

            alert(🏆 ${champion.name} (${champion.team}) é o campeão da categoria ${catKey}!);
          }

          saveBracket(state);
          renderBracket(state);
        });

        m.append(a,b,w,select,btn);
        col.appendChild(m);
      });

      wrapper.appendChild(col);
    });

    catDiv.append(title,wrapper);
    container.appendChild(catDiv);
  });
}

async function saveBracket(state){
  await fetch('save_brackets.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(state)});
  await fetch('update_brackets_json.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(state)});
}

document.getElementById('generateBtn').addEventListener('click',async ()=>{
  const athletes=await fetchAthletes();
  if(!athletes.length){alert('Nenhum atleta cadastrado'); return;}
  const state=makeInitialRounds(athletes);
  renderBracket(state);
  saveBracket(state);
});

document.getElementById('resetBtn').addEventListener('click',()=>{
  if(confirm("Deseja realmente resetar o chaveamento?")){
    document.getElementById('brackets').innerHTML='';
    fetch('save_brackets.php',{method:'POST',headers:{'Content-Type':'application/json'},body:'{}'});
    fetch('update_brackets_json.php',{method:'POST',headers:{'Content-Type':'application/json'},body:'{}'});
  }
});

document.getElementById('downloadBtn').addEventListener('click',()=>{
  const brackets=document.getElementById('brackets');
  if(!brackets.innerHTML.trim()){ alert('Chaveamento vazio'); return; }
  html2canvas(brackets,{scale:2}).then(canvas=>{
    const link=document.createElement('a');
    link.download='chaveamento.png';
    link.href=canvas.toDataURL('image/png');
    link.click();
  });
});
</script>

</body>
</html>