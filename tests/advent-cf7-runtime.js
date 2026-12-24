const fs=require('fs'),vm=require('vm'),assert=require('assert');
const src=fs.readFileSync(require('path').join(__dirname,'../assets/advent.js'),'utf8');
const injected=src.replace(/if\(document\.readyState==='loading'\)[^\n]+/, 'window.testBindDetail=bindDetail;');
let calls=0;
let doc={createElement(){return {setAttribute(){},focus(){this.focused=true;}}}};
let win={wpcf7:{init(form){calls++;form.wpcf7={id:42};}}};
vm.runInNewContext(injected,{window:win,document:doc});
function fake(existing=false){return {dataset:{},wpcf7:existing?{}:undefined,events:{},children:[],setAttribute(){},addEventListener(n,cb,capture){this.events[n]=[cb,capture];},appendChild(n){this.children.push(n);}};}
function root(forms,lang='fr'){return {getAttribute(k){return k==='data-language'?lang:'';},querySelector(){return null;},querySelectorAll(q){return q.includes('.parcs-ht-advent-final-form')?forms:[];}};}
let f=fake(),r=root([f]);win.testBindDetail(r);assert.equal(calls,1);assert(f.wpcf7);assert(!f.events.submit);win.testBindDetail(r);assert.equal(calls,1);
let second=fake();win.testBindDetail(root([second]));assert.equal(calls,2);
let existing=fake(true);win.testBindDetail(root([existing]));assert.equal(calls,2);
delete win.wpcf7;let missing=fake();win.testBindDetail(root([missing],'en'));assert(missing.children[0].textContent.includes('refresh'));let stopped=false,prevented=false;missing.events.submit[0]({preventDefault(){prevented=true;},stopImmediatePropagation(){stopped=true;}});assert(stopped&&prevented&&missing.children[0].focused);
win.wpcf7={init(){throw Error('init');}};let broken=fake();win.testBindDetail(root([broken]));assert(broken.events.submit);
assert(/final\.outerHTML=String\(data\.html\|\|''\);\s*bindDetail\(root\);/.test(src));
assert(src.includes("detail.innerHTML=String(data.html||'');"));
console.log('PASS: newly inserted CF7, day replacement, no duplicate initialization, existing form, no CF7 / failed init blocks raw submit.');
