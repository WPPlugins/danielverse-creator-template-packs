/* DanielVerse Creator Template Packs — WordPress admin picker.
   Preview rendering uses safe DOM construction (createElement /
   textContent / replaceChildren) throughout; no innerHTML assignment.
   HTML strings are generated only for the copy/download export, where
   every user-entered value is escaped. No network requests are made. */
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function safeAccent(v){
  const s=String(v||'').trim();
  return /^#[0-9a-fA-F]{3}$/.test(s)||/^#[0-9a-fA-F]{6}$/.test(s)||/^#[0-9a-fA-F]{8}$/.test(s)?s:'#f59e0b';
}
function safeToken(v,fallback){
  const s=String(v||'').trim();
  return /^[a-zA-Z0-9_-]+$/.test(s)?s:fallback;
}
function parseBlock(src){
  src=(src||'').trim();
  if(src.startsWith('{')){try{return JSON.parse(src);}catch(e){}}
  const o={};
  src.split(/\n/).forEach(line=>{const i=line.indexOf(':');if(i<0)return;const k=line.slice(0,i).trim(),v=line.slice(i+1).trim();
    if(k==='items'||k==='labels')o[k]=v.split('|').map(x=>x.trim()).filter(Boolean);
    else if(k==='numbers')o[k]=v.split(/[,\s]+/).map(Number).filter(n=>!isNaN(n));
    else if(k==='percent')o[k]=Number(v);
    else o[k]=v;});
  return o;
}
/* Export-only: builds an escaped HTML string for copy/download. This string
   is never assigned to a DOM node in the extension page. */
function cardHTML(d,accent){
  const a=esc(safeAccent(d.accent||accent));
  const rawTitle=String(d.title||''),rawBody=String(d.body||'');
  const title=esc(rawTitle),body=esc(rawBody);
  let inner='';
  if(d.type==='comparison'){
    inner=`<div class="ctp-compare"><div class="ctp-side ctp-left"><h4>${esc(d.leftTitle||'Before')}</h4><p>${esc(d.leftBody||'')}</p></div><div class="ctp-vs">VS</div><div class="ctp-side ctp-right"><h4>${esc(d.rightTitle||'After')}</h4><p>${esc(d.rightBody||'')}</p></div></div>`;
  }else if(d.type==='steps'||d.type==='checklist'||d.type==='timeline'){
    const items=(d.items||[]).map((it,i)=>`<li style="animation-delay:${i*0.35}s"><span class="ctp-mark">${d.type==='checklist'?'✓':(i+1)}</span>${esc(it)}</li>`).join('');
    inner=`<h3>${title}</h3><ol class="ctp-list ctp-${esc(d.type)}">${items}</ol>`;
  }else if(d.type==='mockup'){
    inner=`<div class="ctp-mockup"><div class="ctp-mock-bar"><span></span><span></span><span></span><em>${esc(d.url||'your-product.com')}</em></div><div class="ctp-mock-body">🖥️ ${body}<div class="ctp-cursor">↖</div><div class="ctp-callout">${title}</div></div></div>`;
  }else if(d.type==='progress'){
    const p=Math.max(0,Math.min(100,Number(d.percent)||0));
    inner=`<h3>${title}</h3><div class="ctp-progress"><div style="width:${p}%"></div></div><p>${body||(p+'%')}</p>`;
  }else if(d.type==='article'){
    let b=body;
    if(d.highlight&&rawBody.includes(d.highlight)){
      const at=rawBody.indexOf(d.highlight);
      b=esc(rawBody.slice(0,at))+'<mark>'+esc(d.highlight)+'</mark>'+esc(rawBody.slice(at+String(d.highlight).length));
    }
    inner=`<div class="ctp-article"><div class="ctp-source">${esc(d.source||'')}</div><h3>${title}</h3><p>${b}</p></div>`;
  }else if(d.type==='bar'){
    const nums=d.numbers||[],labels=d.labels||[],max=Math.max(...nums,1);
    inner=`<h3>${title}</h3><div class="ctp-bars">${nums.map((n,i)=>`<div class="ctp-bar-wrap"><div class="ctp-bar" style="height:${Math.round(n/max*160)}px;animation-delay:${i*0.15}s"><span>${esc(n)}${esc(d.unit||'')}</span></div><label>${esc(labels[i]||'')}</label></div>`).join('')}</div><p>${body}</p>`;
  }else if(d.type==='line'){
    const nums=d.numbers||[],labels=d.labels||[],max=Math.max(...nums,1),min=Math.min(...nums,0);
    const pts=nums.map((n,i)=>`${nums.length<2?0:i/(nums.length-1)*560+20},${180-((n-min)/((max-min)||1))*150}`).join(' ');
    inner=`<h3>${title}</h3><svg class="ctp-line" viewBox="0 0 600 200" preserveAspectRatio="none"><polyline points="${pts}"/></svg><div class="ctp-labels">${labels.map(l=>`<span>${esc(l)}</span>`).join('')}</div><p>${body}</p>`;
  }else if(d.type==='hook'){
    inner=`<div class="ctp-hook"><h2>${title}</h2><p>${body}</p></div>`;
  }else if(d.type==='badge'){
    inner=`<div class="ctp-badge"><strong>${title}</strong><span>${body}</span></div>`;
  }else if(d.type==='transition'){
    inner=`<div class="ctp-transition"><h2>${title}</h2><p>${body}</p></div>`;
  }else{ // kinetic
    inner=`<div class="ctp-kinetic"><h2>${rawTitle.split('').map((c,i)=>`<span style="animation-delay:${i*0.06}s">${esc(c)}</span>`).join('')}</h2><p>${body}</p><small>🔊 音效預留位 / sound placeholder</small></div>`;
  }
  const anim=d._tpl?d._tpl.animation:'pop';
  return `<div class="ctp-card ctp-type-${esc(safeToken(d.type,'kinetic'))} ctp-anim-${esc(safeToken(anim,'pop'))}" style="--ctp-accent:${a}">${inner}</div>`;
}
function standaloneHTML(d,accent,css){
  return `<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>${esc(d.title||'Creator Card')}</title><style>body{margin:0;background:#111;display:grid;place-items:center;min-height:100vh;font-family:system-ui,'Noto Sans TC',sans-serif}${css||''}</style></head><body>${cardHTML(d,accent)}</body></html>`;
}
const SNIPPET_CSS=`.ctp-card{--ctp-accent:#f59e0b;background:#fff;color:#111;border-radius:20px;padding:28px;max-width:720px;margin:16px auto;box-shadow:0 18px 50px rgba(0,0,0,.25);font-family:system-ui,sans-serif}.ctp-card h2{font-size:44px;margin:.1em 0}.ctp-card mark{background:linear-gradient(transparent 55%,#fde047 55%)}.ctp-compare{display:grid;grid-template-columns:1fr auto 1fr;gap:14px;align-items:stretch}.ctp-side{border-radius:14px;padding:16px;background:#f3f4f6}.ctp-right{background:#fef3c7}.ctp-vs{align-self:center;font-weight:900;color:var(--ctp-accent)}.ctp-list li{margin:10px 0;list-style:none}.ctp-mark{display:inline-grid;place-items:center;width:26px;height:26px;border-radius:50%;background:var(--ctp-accent);color:#fff;margin-right:8px;font-weight:800}.ctp-progress{height:18px;background:#e5e7eb;border-radius:99px;overflow:hidden}.ctp-progress div{height:100%;background:var(--ctp-accent)}.ctp-bars{display:flex;align-items:end;gap:14px;height:200px}.ctp-bar-wrap{flex:1;text-align:center}.ctp-bar{background:var(--ctp-accent);border-radius:10px 10px 0 0;min-height:8px}.ctp-line{width:100%;height:200px}.ctp-line polyline{fill:none;stroke:var(--ctp-accent);stroke-width:5;stroke-linejoin:round}.ctp-badge{display:inline-flex;gap:12px;background:#111;color:#fff;padding:16px 20px;border-radius:99px}.ctp-mockup{border-radius:18px;overflow:hidden;border:1px solid #ddd}.ctp-mock-bar{background:#f3f4f6;padding:10px 14px}.ctp-mock-body{padding:48px 20px;text-align:center;background:#fafafa;position:relative}.ctp-callout{display:inline-block;background:var(--ctp-accent);color:#fff;padding:6px 12px;border-radius:99px;font-weight:800}`;

/* Preview rendering: pure DOM construction. Every user-entered or template
   string reaches the page only through textContent / text nodes. */
function el(tag,className,text){
  const node=document.createElement(tag);
  if(className)node.className=className;
  if(text!=null)node.textContent=String(text);
  return node;
}
function add(parent){
  for(let i=1;i<arguments.length;i++){
    const child=arguments[i];
    if(child==null)continue;
    parent.appendChild(typeof child==='string'?document.createTextNode(child):child);
  }
  return parent;
}
function cardDOM(d,accent){
  const title=String(d.title||''),body=String(d.body||'');
  const card=el('div','ctp-card ctp-type-'+safeToken(d.type,'kinetic')+' ctp-anim-'+safeToken(d._tpl?d._tpl.animation:'pop','pop'));
  card.style.setProperty('--ctp-accent',safeAccent(d.accent||accent));
  if(d.type==='comparison'){
    const wrap=el('div','ctp-compare');
    const left=el('div','ctp-side ctp-left');
    add(left,el('h4',null,d.leftTitle||'Before'),el('p',null,d.leftBody||''));
    const right=el('div','ctp-side ctp-right');
    add(right,el('h4',null,d.rightTitle||'After'),el('p',null,d.rightBody||''));
    add(wrap,left,el('div','ctp-vs','VS'),right);
    add(card,wrap);
  }else if(d.type==='steps'||d.type==='checklist'||d.type==='timeline'){
    add(card,el('h3',null,title));
    const list=el('ol','ctp-list ctp-'+d.type);
    (d.items||[]).forEach((it,i)=>{
      const li=el('li');
      li.style.animationDelay=(i*0.35)+'s';
      add(li,el('span','ctp-mark',d.type==='checklist'?'✓':String(i+1)),String(it));
      add(list,li);
    });
    add(card,list);
  }else if(d.type==='mockup'){
    const wrap=el('div','ctp-mockup');
    const bar=el('div','ctp-mock-bar');
    add(bar,el('span'),el('span'),el('span'),el('em',null,d.url||'your-product.com'));
    const mockBody=el('div','ctp-mock-body');
    add(mockBody,'🖥️ '+body,el('div','ctp-cursor','↖'),el('div','ctp-callout',title));
    add(wrap,bar,mockBody);
    add(card,wrap);
  }else if(d.type==='progress'){
    const p=Math.max(0,Math.min(100,Number(d.percent)||0));
    const track=el('div','ctp-progress');
    const fill=el('div');
    fill.style.width=p+'%';
    add(track,fill);
    add(card,el('h3',null,title),track,el('p',null,body||(p+'%')));
  }else if(d.type==='article'){
    const wrap=el('div','ctp-article');
    const para=el('p');
    if(d.highlight&&body.includes(d.highlight)){
      const at=body.indexOf(d.highlight);
      add(para,body.slice(0,at),el('mark',null,d.highlight),body.slice(at+String(d.highlight).length));
    }else{
      para.textContent=body;
    }
    add(wrap,el('div','ctp-source',d.source||''),el('h3',null,title),para);
    add(card,wrap);
  }else if(d.type==='bar'){
    const nums=d.numbers||[],labels=d.labels||[],max=Math.max(...nums,1);
    add(card,el('h3',null,title));
    const bars=el('div','ctp-bars');
    nums.forEach((n,i)=>{
      const wrap=el('div','ctp-bar-wrap');
      const bar=el('div','ctp-bar');
      bar.style.height=Math.round(n/max*160)+'px';
      bar.style.animationDelay=(i*0.15)+'s';
      add(bar,el('span',null,String(n)+(d.unit||'')));
      add(wrap,bar,el('label',null,labels[i]||''));
      add(bars,wrap);
    });
    add(card,bars,el('p',null,body));
  }else if(d.type==='line'){
    const nums=d.numbers||[],labels=d.labels||[],max=Math.max(...nums,1),min=Math.min(...nums,0);
    add(card,el('h3',null,title));
    const NS='http://www.w3.org/2000/svg';
    const svg=document.createElementNS(NS,'svg');
    svg.setAttribute('class','ctp-line');
    svg.setAttribute('viewBox','0 0 600 200');
    svg.setAttribute('preserveAspectRatio','none');
    const line=document.createElementNS(NS,'polyline');
    line.setAttribute('points',nums.map((n,i)=>(nums.length<2?0:i/(nums.length-1)*560+20)+','+(180-((n-min)/((max-min)||1))*150)).join(' '));
    svg.appendChild(line);
    const labelRow=el('div','ctp-labels');
    labels.forEach(l=>add(labelRow,el('span',null,l)));
    add(card,svg,labelRow,el('p',null,body));
  }else if(d.type==='hook'){
    const wrap=el('div','ctp-hook');
    add(wrap,el('h2',null,title),el('p',null,body));
    add(card,wrap);
  }else if(d.type==='badge'){
    const wrap=el('div','ctp-badge');
    add(wrap,el('strong',null,title),el('span',null,body));
    add(card,wrap);
  }else if(d.type==='transition'){
    const wrap=el('div','ctp-transition');
    add(wrap,el('h2',null,title),el('p',null,body));
    add(card,wrap);
  }else{ // kinetic
    const wrap=el('div','ctp-kinetic');
    const heading=el('h2');
    title.split('').forEach((c,i)=>{
      const span=el('span',null,c);
      span.style.animationDelay=(i*0.06)+'s';
      add(heading,span);
    });
    add(wrap,heading,el('p',null,body),el('small',null,(window.dvctpAdmin&&dvctpAdmin.strings?dvctpAdmin.strings.soundNote:'Sound placeholder')));
    add(card,wrap);
  }
  return card;
}


// ---- WordPress admin UI ----
(function () {
  var templates = (window.dvctpAdmin && dvctpAdmin.templates) || [];
  var strings = (window.dvctpAdmin && dvctpAdmin.strings) || {};
  if (!templates.length) { return; }
  var state = {
    pack: 'ALL',
    query: '',
    selected: templates[0],
    fields: JSON.parse(JSON.stringify(templates[0].fields || {}))
  };
  function $(id) { return document.getElementById(id); }
  function currentData() {
    return Object.assign({}, state.fields, { type: state.selected.type, _tpl: state.selected });
  }
  function syncInputs() {
    $('ctp-field-title').value = state.fields.title || '';
    $('ctp-field-body').value = state.fields.body || '';
    $('ctp-field-items').value = (state.fields.items || []).join('\n');
    $('ctp-field-numbers').value = (state.fields.numbers || []).join(',');
    $('ctp-field-labels').value = (state.fields.labels || []).join(',');
    $('ctp-field-accent').value = safeAccent(state.fields.accent);
  }
  function readInputs() {
    state.fields.title = $('ctp-field-title').value;
    state.fields.body = $('ctp-field-body').value;
    state.fields.items = $('ctp-field-items').value.split('\n').map(function (s) { return s.trim(); }).filter(Boolean);
    state.fields.numbers = $('ctp-field-numbers').value.split(/[,\s]+/).map(Number).filter(function (n) { return !isNaN(n); });
    state.fields.labels = $('ctp-field-labels').value.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
    state.fields.accent = $('ctp-field-accent').value;
  }
  function attrValue(v) {
    return String(v == null ? '' : v).replace(/"/g, '&quot;');
  }
  function buildShortcode() {
    readInputs();
    var f = state.fields;
    var parts = ['[dvctp_template id="' + attrValue(state.selected.id) + '"'];
    if (f.title) { parts.push('title="' + attrValue(f.title) + '"'); }
    if (f.body) { parts.push('body="' + attrValue(f.body) + '"'); }
    if (f.items && f.items.length) { parts.push('items="' + attrValue(f.items.join('|')) + '"'); }
    if (f.numbers && f.numbers.length) { parts.push('numbers="' + attrValue(f.numbers.join(',')) + '"'); }
    if (f.labels && f.labels.length) { parts.push('labels="' + attrValue(f.labels.join(',')) + '"'); }
    if (f.accent) { parts.push('accent="' + attrValue(safeAccent(f.accent)) + '"'); }
    if (typeof f.percent !== 'undefined' && f.percent !== null && f.percent !== '') { parts.push('percent="' + attrValue(f.percent) + '"'); }
    if (f.unit) { parts.push('unit="' + attrValue(f.unit) + '"'); }
    if (f.source) { parts.push('source="' + attrValue(f.source) + '"'); }
    if (f.highlight) { parts.push('highlight="' + attrValue(f.highlight) + '"'); }
    if (f.url) { parts.push('url="' + attrValue(f.url) + '"'); }
    if (f.leftTitle) { parts.push('left_title="' + attrValue(f.leftTitle) + '"'); }
    if (f.leftBody) { parts.push('left_body="' + attrValue(f.leftBody) + '"'); }
    if (f.rightTitle) { parts.push('right_title="' + attrValue(f.rightTitle) + '"'); }
    if (f.rightBody) { parts.push('right_body="' + attrValue(f.rightBody) + '"'); }
    return parts.join(' ') + ']';
  }
  function renderPreview() {
    readInputs();
    $('ctp-selected-name').textContent = '[' + state.selected.pack + '] ' + state.selected.nameZh + ' | ' + state.selected.nameEn;
    $('ctp-preview').replaceChildren(cardDOM(currentData(), state.fields.accent));
    $('ctp-shortcode-output').value = buildShortcode();
  }
  function renderList() {
    var list = $('ctp-list');
    list.replaceChildren();
    var shown = 0;
    templates.forEach(function (t) {
      if (state.pack !== 'ALL' && t.pack !== state.pack) { return; }
      if (state.query && JSON.stringify(t).toLowerCase().indexOf(state.query.toLowerCase()) === -1) { return; }
      shown++;
      var b = el('button', 'ctp-item' + (t.id === state.selected.id ? ' selected' : ''));
      b.type = 'button';
      add(b, '[' + t.pack + '] ' + t.nameZh, el('small', null, t.nameEn + ' - ' + t.category + ' - ' + t.description));
      b.addEventListener('click', function () {
        state.selected = t;
        state.fields = JSON.parse(JSON.stringify(t.fields || {}));
        syncInputs(); renderList(); renderPreview();
      });
      list.appendChild(b);
    });
    if (!shown) { list.appendChild(el('p', null, strings.notFound || 'No templates found.')); }
  }
  var packLabels = { ALL: strings.all || 'All 58', A: strings.packA || 'A', B: strings.packB || 'B', C: strings.packC || 'C' };
  ['ALL', 'A', 'B', 'C'].forEach(function (p) {
    var b = el('button', 'button' + (p === 'ALL' ? ' active' : ''), packLabels[p]);
    b.type = 'button';
    b.addEventListener('click', function () {
      state.pack = p;
      Array.prototype.forEach.call(document.querySelectorAll('#ctp-tabs button'), function (x) { x.classList.remove('active'); });
      b.classList.add('active');
      renderList();
    });
    $('ctp-tabs').appendChild(b);
  });
  $('ctp-search').addEventListener('input', function (e) { state.query = e.target.value; renderList(); });
  ['ctp-field-title', 'ctp-field-body', 'ctp-field-items', 'ctp-field-numbers', 'ctp-field-labels', 'ctp-field-accent'].forEach(function (id) {
    $(id).addEventListener('input', renderPreview);
  });
  $('ctp-replay').addEventListener('click', renderPreview);
  function copyText(text, okMessage) {
    function done() { $('ctp-notice').textContent = okMessage; }
    function fail() { $('ctp-notice').textContent = strings.copyFailed || 'Copy failed.'; }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done, fail);
    } else { fail(); }
  }
  $('ctp-copy-shortcode').addEventListener('click', function () {
    copyText(buildShortcode(), strings.copiedCode || 'Shortcode copied.');
  });
  $('ctp-copy-html').addEventListener('click', function () {
    readInputs();
    copyText(standaloneHTML(currentData(), state.fields.accent, SNIPPET_CSS), strings.copiedHtml || 'HTML copied.');
  });
  $('ctp-download-html').addEventListener('click', function () {
    readInputs();
    var html = standaloneHTML(currentData(), state.fields.accent, SNIPPET_CSS);
    var url = URL.createObjectURL(new Blob([html], { type: 'text/html' }));
    var a = document.createElement('a');
    a.href = url;
    a.download = state.selected.id + '.html';
    a.click();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    $('ctp-notice').textContent = (strings.downloaded || 'Downloaded') + ' ' + state.selected.id + '.html';
  });
  syncInputs(); renderList(); renderPreview();
})();
