// Attendance app logic: counting, validation, interactions, persistence
const table=document.getElementById("attendanceTable");
const tbody=table?table.querySelector("tbody"):null;
const reportSection=document.getElementById("reportSection");
function countAbsences(row){const present=row.querySelectorAll('.att .att-present-check:checked').length;return Math.max(0,6-present)}
function countParticipation(row){return row.querySelectorAll('.par .par-check:checked').length}
function rowStatus(a){return a<3?"good":a<5?"warn":"bad"}
function statusMessage(a,p){return a>=5?"Excluded – too many absences – You need to participate more":a>=3?"Warning – attendance low – You need to participate more":p>=4?"Good attendance – Excellent participation":"Good attendance – You need to participate more"}
function updateRow(row){const a=countAbsences(row),p=countParticipation(row);row.querySelector('.abs').textContent=a+" Abs";row.querySelector('.par-total').textContent=p+" Par";row.querySelector('.msg').textContent=statusMessage(a,p);row.classList.remove('row-good','row-warn','row-bad');row.classList.add('row-'+rowStatus(a))}
function recalcAll(){
  if(!tbody) return;
  tbody.querySelectorAll("tr").forEach(updateRow);
}
// Legacy togglers kept for clarity (unused after delegation)
function toggleAttendanceCell(td){td.classList.toggle('att-mark');td.textContent=td.classList.contains('att-mark')?'\u2713':''}
function toggleParticipationCell(td){td.classList.toggle('par-on');td.textContent=td.classList.contains('par-on')?'✓':''}
if(tbody) $(tbody).on('change','.att .att-present-check',function(){
  const td=this.closest('td');
  if(!td)return;
  const sess=this.getAttribute('data-sess');
  const row=td.parentElement;
  const ac=row.querySelector('.attPa [data-sess="'+sess+'"].att-absent-check');
  if(this.checked && ac) ac.checked=false;
  const present=!!this.checked;
  td.classList.toggle('att-mark',present);
  td.classList.toggle('att-present',present);
  td.classList.toggle('att-absent',!present);
  const lbl=td.querySelector('.att-label');
  if(lbl) lbl.textContent=present?'P':'Pa';
  updateRow(td.parentElement);
});
if(tbody) $(tbody).on('change','.att .att-absent-check',function(){
  const td=this.closest('td');
  if(!td)return;
  const sess=this.getAttribute('data-sess');
  const row=td.parentElement;
  const pc=row.querySelector('.attP [data-sess="'+sess+'"].att-present-check');
  if(this.checked && pc) pc.checked=false;
  const present=!!(pc && pc.checked);
  td.classList.toggle('att-mark',present);
  td.classList.toggle('att-present',present);
  td.classList.toggle('att-absent',!present);
  const lbl=td.querySelector('.att-label');
  if(lbl) lbl.textContent=present?'P':'Pa';
  updateRow(td.parentElement);
});
if(tbody) $(tbody).on('change','.par .par-check',function(){
  const td=this.closest('td');
  if(!td)return;
  const lbl=td.querySelector('.par-label');
  if(lbl) lbl.textContent=this.checked?'✓':'';
  updateRow(td.parentElement);
});
recalcAll();

$(tbody).on('change','.att .att-present-check',function(){
  const td=this.closest('td');
  if(!td)return;
  const ac=td.querySelector('.att-absent-check');
  if(this.checked && ac) ac.checked=false;
  const present=!!this.checked;
  td.classList.toggle('att-mark',present);
  td.classList.toggle('att-present',present);
  td.classList.toggle('att-absent',!present);
  updateRow(td.parentElement);
});
$(tbody).on('change','.att .att-absent-check',function(){
  const td=this.closest('td');
  if(!td)return;
  const pc=td.querySelector('.att-present-check');
  if(this.checked && pc) pc.checked=false;
  const present=!!(pc && pc.checked);
  td.classList.toggle('att-mark',present);
  td.classList.toggle('att-present',present);
  td.classList.toggle('att-absent',!present);
  updateRow(td.parentElement);
});
$(tbody).on('change','.par .par-check',function(){
  const td=this.closest('td');
  if(!td)return;
  const lbl=td.querySelector('.par-label');
  if(lbl) lbl.textContent=this.checked?'✓':'';
  updateRow(td.parentElement);
});

// Build and show report metrics + simple chart
const showReportEl=document.getElementById('showReport');
if(showReportEl){
  showReportEl.addEventListener('click',()=>{
    let total=0,present=0,participated=0;
    if(tbody){
      const rows=[...tbody.querySelectorAll('tr')];
      total=rows.length;
      present=rows.filter(r=>countAbsences(r)<6).length;
      participated=rows.filter(r=>countParticipation(r)>0).length;
    } else {
      const data=JSON.parse(localStorage.getItem('attendanceData')||'[]');
      total=data.length;
      present=data.filter(d=>Array.isArray(d.sessions)&&d.sessions.some(Boolean)).length;
      participated=data.filter(d=>Array.isArray(d.parts)&&d.parts.some(Boolean)).length;
    }
    document.getElementById('metricTotal').textContent=total;
    document.getElementById('metricPresent').textContent=present;
    document.getElementById('metricParticipated').textContent=participated;
    const chart=document.getElementById('chart');
    chart.innerHTML='';
    const max=Math.max(total,1);
  [{v:total,l:'Total',cls:''},{v:present,l:'Present',cls:'success'},{v:participated,l:'Participated',cls:'warning'}]
      .forEach(b=>{const h=Math.round((b.v/max)*100),bar=document.createElement('div');bar.className='bar'+(b.cls?' '+b.cls:'');bar.style.height=h+'%';bar.textContent=b.v;chart.appendChild(bar);const lbl=document.createElement('div');lbl.className='bar-label';lbl.textContent=b.l;chart.appendChild(lbl)});
    location.hash='#reports';
    setTimeout(function(){const ch=document.getElementById('chart');if(ch) ch.scrollIntoView({behavior:'smooth'});},0);
  });
}

// Form inputs
const idInput=document.getElementById("studentId");
const lnInput=document.getElementById("lastName");
const fnInput=document.getElementById("firstName");
const emailLocal=document.getElementById("emailLocal");
function setError(el,msg){
  document.getElementById(el.id+"Error").textContent=msg||"";
}
// Validate all fields; block submission if any error
function validate(){
  let ok=true;
  if(!idInput.value.trim()||!/^[0-9]+$/.test(idInput.value.trim())){setError(idInput,"ID must be numbers only");ok=false}else setError(idInput,"");
  if(!lnInput.value.trim()||!/^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]+$/.test(lnInput.value.trim())){setError(lnInput,"Last Name letters only");ok=false}else setError(lnInput,"");
  if(!fnInput.value.trim()||!/^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]+$/.test(fnInput.value.trim())){setError(fnInput,"First Name letters only");ok=false}else setError(fnInput,"");
  const local=emailLocal.value.trim();
  if(!local||!/^[A-Za-z0-9._%+-]+$/.test(local)){setError(emailLocal,"Invalid email username");ok=false}else setError(emailLocal,"");
  return ok;
}
// Add student row dynamically and persist
document.getElementById("addStudentForm").addEventListener("submit",e=>{
  e.preventDefault();
  if(!validate())return;
  const tr=document.createElement("tr");
  tr.setAttribute("data-id",idInput.value.trim());
  const emailFull=emailLocal.value.trim()+"@gmail.com";
  tr.setAttribute("data-email",emailFull);
  const cells=[];
  // add names (ID kept in data attributes only)
  const base=[lnInput.value.trim(),fnInput.value.trim()];
  base.forEach(v=>{const td=document.createElement("td");td.textContent=v;cells.push(td)});
  for(let i=0;i<6;i++){const td=document.createElement("td");td.className="att att-absent";const p=document.createElement('input');p.type='checkbox';p.className='att-present-check';const attLbl=document.createElement('span');attLbl.className='att-label';attLbl.textContent='Pa';td.appendChild(p);td.appendChild(attLbl);cells.push(td)}
  for(let i=0;i<6;i++){const td=document.createElement("td");td.className="par";const par=document.createElement('input');par.type='checkbox';par.className='par-check';const parLbl=document.createElement('span');parLbl.className='par-label';td.appendChild(par);td.appendChild(parLbl);cells.push(td)}
  const tdAbs=document.createElement("td");tdAbs.className="abs";cells.push(tdAbs);
  const tdPar=document.createElement("td");tdPar.className="par-total";cells.push(tdPar);
  const tdMsg=document.createElement("td");tdMsg.className="msg";cells.push(tdMsg);
  const tdAct=document.createElement("td");
  tdAct.innerHTML='<button type="button" class="btn danger small remove-btn">Remove</button> <button type="button" class="btn small modify-btn">Modify</button>';
  cells.push(tdAct);
  cells.forEach(td=>tr.appendChild(td));
  tbody.appendChild(tr);
  updateRow(tr);
  document.getElementById("confirmMessage").textContent="Student added successfully";
  e.target.reset();
  saveData();
});

// Hover lighten on rows (not editing-specific)
$(document).on('mouseenter mouseleave','#attendanceTable tbody tr',function(e){
  $(this).toggleClass('row-hover',e.type==='mouseenter');
});
// Show row info when not editing
if(tbody){
  $(document).on("click","#attendanceTable tbody tr",function(){
    const $row=$(this);
    if($row.hasClass("editing"))return;
    const ln=$row.children().eq(0).text();
    const fn=$row.children().eq(1).text();
    const abs=$row.find(".abs").text();
    alert(ln+" "+fn+" – "+abs);
  });
}
// removed row-click alert to avoid interruption during editing

function applyExcellentHighlight(){const rows=$("#attendanceTable tbody tr");rows.removeClass("row-good row-warn row-bad excellent highlight-other highlight-excellent").each(function(){(parseInt($(this).find('.abs').text())||0)<3?$(this).addClass('highlight-excellent'):$(this).addClass('highlight-other')})}
// Highlight Excellent Students mode
$("#highlightExcellent").on("click",function(){
  applyExcellentHighlight();
});
// Reset colors to natural mode
$("#resetColors").on("click",function(){
  const rows=$("#attendanceTable tbody tr");
  rows.removeClass("excellent highlight-excellent highlight-other row-hover row-good row-warn row-bad");
  recalcAll();
});

// Prevent digits in names (typing/paste) + live error
function attachNameInputGuards(el){
  el.addEventListener("keypress",(ev)=>{
    if(/[0-9]/.test(ev.key))ev.preventDefault();
  });
  el.addEventListener("input",(ev)=>{
    ev.target.value=ev.target.value.replace(/[0-9]/g,"");
  });
}
attachNameInputGuards(lnInput);
attachNameInputGuards(fnInput);

// Force numeric-only ID (typing/paste) + live error
function attachNumericGuard(el){
  el.addEventListener("keydown",(ev)=>{
    const allowed=["Backspace","Delete","ArrowLeft","ArrowRight","Tab","Home","End"];
    if(allowed.includes(ev.key) || ev.ctrlKey || ev.metaKey) return;
    if(!/^[0-9]$/.test(ev.key)) ev.preventDefault();
  });
  el.addEventListener("input",(ev)=>{
    ev.target.value=ev.target.value.replace(/[^0-9]/g,"");
    const ok=/^[0-9]+$/.test(ev.target.value.trim());
    setError(ev.target, ok?"":"ID must be numbers only");
  });
}
attachNumericGuard(idInput);

const $search=$("#searchName");
if($search.length){
  if(tbody){
    $search.on("keyup",function(){
      const q=this.value.toLowerCase(),rows=$("#attendanceTable tbody tr");
      if(!q){rows.show();return}
      rows.each(function(){
        const c=$(this).children(),ok=c.eq(0).text().toLowerCase().includes(q)||c.eq(1).text().toLowerCase().includes(q);
        $(this).toggle(ok);
      });
    });
  }
}

function sortBy(sel,desc){
  const rows=$("#attendanceTable tbody tr").get().sort((a,b)=>{const av=parseInt($(a).find(sel).text())||0,bv=parseInt($(b).find(sel).text())||0;return desc?bv-av:av-bv});
  $("#attendanceTable tbody").append(rows);
}
$("#sortAbsAsc").on("click",function(){
  if(tbody){sortBy('.abs');$("#sortStatus").text("Currently sorted by absences (ascending)");}
  else{$("#sortStatus").text("No table to sort")}
});
$("#sortParDesc").on("click",function(){
  if(tbody){sortBy('.par-total',true);$("#sortStatus").text("Currently sorted by participation (descending)");}
  else{$("#sortStatus").text("No table to sort")}
});

function setAbsences(row,count){
  const cells=row.querySelectorAll(".att");
  const n=Math.max(0,Math.min(6,Number(count)||0));
  cells.forEach((c,i)=>{
    if(i<n){c.classList.remove("att-present");c.classList.add("att-absent");c.textContent="Pa";} else {c.classList.remove("att-absent");c.classList.add("att-present");c.textContent="P";}
  });
}
function setParticipations(row,count){
  const cells=row.querySelectorAll(".par");
  const n=Math.max(0,Math.min(6,Number(count)||0));
  cells.forEach((c,i)=>{
    if(i<n){c.classList.add("par-on");c.textContent="✓";} else {c.classList.remove("par-on");c.textContent="";}
  });
}
function setManageError(id,msg){
  document.getElementById(id).textContent=msg||"";
}
 

// Remove row and persist
$(document).on("click",".remove-btn",function(){
  $(this).closest("tr").remove();
  recalcAll();
  saveData();
});

// Toggle row edit mode (Modify/Confirm)
$(document).on("click",".modify-btn",function(){
  const $row=$(this).closest("tr");
  const editing=$row.hasClass("editing");
  if(editing){
    $row.removeClass("editing");
    $(this).text("Modify");
    updateRow($row[0]);
    saveData();
  }else{
    $row.addClass("editing");
    $(this).text("Confirm");
  }
});

// Persist: serialize table to localStorage
function serializeTable(){
  const rows=[...tbody.querySelectorAll("tr")];
  return rows.map(r=>{
    const id=r.getAttribute("data-id");
    const ln=r.children[0].textContent.trim();
    const fn=r.children[1].textContent.trim();
    const email=r.getAttribute("data-email")||"";
    const sessions=[...r.querySelectorAll('.att .att-present-check')].map(c=>c.checked);
    const parts=[...r.querySelectorAll('.par .par-check')].map(c=>c.checked);
    return {id,ln,fn,email,sessions,parts};
  });
}
// Persist: rebuild row from stored object
function buildRow(obj){
  const tr=document.createElement("tr");
  tr.setAttribute("data-id",obj.id);
  tr.setAttribute("data-email",obj.email||"");
  const lnTd=document.createElement("td");lnTd.textContent=obj.ln;tr.appendChild(lnTd);
  const fnTd=document.createElement("td");fnTd.textContent=obj.fn;tr.appendChild(fnTd);
  for(let i=0;i<6;i++){const td=document.createElement("td");td.className="att";const p=document.createElement('input');p.type='checkbox';p.className='att-present-check';const attLbl=document.createElement('span');attLbl.className='att-label';const present=!!(obj.sessions&&obj.sessions[i]);if(present){p.checked=true;td.classList.add('att-mark','att-present');attLbl.textContent='P';} else {td.classList.add('att-absent');attLbl.textContent='Pa';}td.appendChild(p);td.appendChild(attLbl);tr.appendChild(td)}
  for(let i=0;i<6;i++){const td=document.createElement("td");td.className="par";const par=document.createElement('input');par.type='checkbox';par.className='par-check';const parLbl=document.createElement('span');parLbl.className='par-label';const part=!!(obj.parts&&obj.parts[i]);if(part){par.checked=true;parLbl.textContent='✓';}td.appendChild(par);td.appendChild(parLbl);tr.appendChild(td)}
  const tdAbs=document.createElement("td");tdAbs.className="abs";tr.appendChild(tdAbs);
  const tdPar=document.createElement("td");tdPar.className="par-total";tr.appendChild(tdPar);
  const tdMsg=document.createElement("td");tdMsg.className="msg";tr.appendChild(tdMsg);
  const tdAct=document.createElement("td");tdAct.innerHTML='<button type="button" class="btn danger small remove-btn">Remove</button> <button type="button" class="btn small modify-btn">Modify</button>';tr.appendChild(tdAct);
  updateRow(tr);
  return tr;
}
function saveData(){
  const data=serializeTable();
  localStorage.setItem("attendanceData",JSON.stringify(data));
}
function loadData(){
  const raw=localStorage.getItem("attendanceData");
  if(!raw){
    const data=[
      {id:'1001',ln:'Ahmed',fn:'Sara',email:'',sessions:[false,true,false,false,false,false],parts:[true,false,false,false,false,false]},
      {id:'1002',ln:'Yacine',fn:'Ali',email:'',sessions:[true,false,true,true,true,true],parts:[true,true,true,true,true,false]},
      {id:'1003',ln:'Houcine',fn:'Rania',email:'',sessions:[true,false,true,false,false,false],parts:[true,false,true,false,false,false]}
    ];
    localStorage.setItem("attendanceData",JSON.stringify(data));
  }
  let data=[];try{data=JSON.parse(localStorage.getItem("attendanceData"))||[]}catch(e){data=[]}
  tbody.innerHTML="";
  data.forEach(d=>tbody.appendChild(buildRow(d)));
  recalcAll();
}

loadData();
;(function(){
  function showPage(p){
    var ids={home:'home',attendance:'attendance',add:'add',reports:'reportSection'};
    Object.keys(ids).forEach(function(k){
      var el=document.getElementById(ids[k]);
      if(!el)return;
      if(k===p){el.classList.add('active');} else {el.classList.remove('active');}
    });
  }
  function init(){
    var h=(location.hash||'').replace('#','')||'home';
    if(h==='logout'){try{localStorage.clear();}catch(e){} h='home';}
    showPage(h);
    document.querySelectorAll('.navbar a').forEach(function(a){
      a.addEventListener('click',function(e){
        var href=this.getAttribute('href')||'';
        if(href.indexOf('index.html#')===0){
          e.preventDefault();
          var target=href.split('#')[1]||'home';
          if(target==='logout'){try{localStorage.clear();}catch(e){} target='home';}
          location.hash='#'+target;
          showPage(target);
        }
      });
    });
    window.addEventListener('hashchange',function(){
      var h=(location.hash||'').replace('#','')||'home';
      if(h==='logout'){try{localStorage.clear();}catch(e){} h='home';}
      showPage(h);
    });
  }
  if(document.readyState!=='loading')init();else document.addEventListener('DOMContentLoaded',init);
})();
