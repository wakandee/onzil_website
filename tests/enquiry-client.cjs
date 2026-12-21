// Isolated tests of the real form script. DOM objects are test doubles, not a browser.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const {spawnSync} = require('node:child_process');
const root = path.resolve(__dirname, '..');
let checks = 0;
function check(ok, label) { assert.ok(ok, label); checks++; }
const defaults = {name:'Test customer',phone:'0716519223',email:'',message:'Ballast to site.'};
function create(values={}, transport) {
  let focused = null;
  const element = (value='') => ({dataset:{},dispatchEvent(event){this.lastEvent=event.type;},value,textContent:'',hidden:false,disabled:false,attrs:{},events:{},validity:{typeMismatch:false},
    addEventListener(event,callback) { this.events[event]=callback; },
    setAttribute(k,v) {this.attrs[k]=v;}, removeAttribute(k){delete this.attrs[k];}, focus(){focused=this;}});
  const fields=Object.fromEntries(Object.entries({...defaults,...values,csrf_token:'csrf',submission_token:'submission'}).map(([k,v])=>[k,element(v)]));
  const form=element(); form.action='/onzil/contact'; form.elements={namedItem:key=>fields[key]};
  const notice=element(), button=element(), whatsapp=element();whatsapp.dataset={whatsappBase:'https://wa.me/254716519223?text='};
  const nodes={'enquiry-form':form,'form-notice':notice,'enquiry-submit':button,'enquiry-whatsapp':whatsapp};
  for(const key of Object.keys(defaults)) nodes[key+'-error']=element();
  const calls=[];const window={events:{},addEventListener(k,v){this.events[k]=v;},setTimeout(){return 1;},clearTimeout(){}};
  const failure={headers:{get:()=> 'application/json'},json:async()=>({ok:false,notice:'Could not send. Use WhatsApp.',errors:{},csrf:'new-csrf',submission:'submission'})};
  const context={document:{getElementById:key=>nodes[key]},window,Event,AbortController,FormData:class {
    constructor(){this.data=Object.fromEntries(Object.entries(fields).map(([k,v])=>[k,v.value]));}
    set(k,v){this.data[k]=v;}
  },fetch:async(url,options)=>{calls.push({url,options});return transport ? transport(options,failure) : failure;}};
  vm.runInNewContext(fs.readFileSync(path.join(root,'public/assets/scripts/enquiry.js'),'utf8'),context);
  return {fields,form,notice,button,whatsapp,calls,nodes,window,focused:()=>focused,submit:()=>form.events.submit({preventDefault(){}})};
}
const cases=[
  {}, {phone:'0112345678'}, {phone:'+254716519223'}, {phone:'0716 519-223'}, {phone:'0716\u00a0519223'}, {phone:'0716\u2003519223'}, {phone:'0716\ufeff519223'},
  {phone:'0816519223'}, {phone:'+255716519223'}, {phone:'+2540716519223'}, {phone:'071651922'},
  {name:''}, {name:'\u00a0'}, {message:'\u2003'}, {name:'x'.repeat(101)}, {message:'x'.repeat(2001)},
  {email:'person@example.test'}, {email:'bad'}, {email:'a@b'}, {email:'a@@example.test'}, {email:'a..b@example.test'}, {email:'.a@example.test'},
  {email:'a.@example.test'}, {email:'name+tag@example.test'}, {email:'a@-example.test'}, {email:'a@example_.test'}, {email:'a'.repeat(65)+'@example.test'}, {email:'a@'+ 'b'.repeat(64)+'.test'}, {email:'a@b.c'}, {email:'a\n@example.test'},
  {message:'My budget is KES 10000.'}, {message:'<script>example</script>'}
];
(async()=>{
  const code="$config=require 'app/bootstrap.php';$cases=json_decode(stream_get_contents(STDIN),true);foreach($cases as $case){$out[]=Onzil\\EnquiryForm::validate($case);}echo json_encode($out);";
  const server=spawnSync('php',['-r',code],{cwd:root,input:JSON.stringify(cases.map(c=>({...defaults,...c}))),encoding:'utf8'});
  assert.equal(server.status,0,server.stderr);
  const results=JSON.parse(server.stdout);
  for (const [i,values] of cases.entries()) {
    const client=create(values);await client.submit();
    const errors=Object.keys(defaults).filter(k=>client.nodes[k+'-error'].textContent);
    const expected=Object.keys(results[i].errors);
    check(JSON.stringify(errors.sort())===JSON.stringify(expected.sort()),'client/server errors agree for '+JSON.stringify(values));
    if (!expected.length) check(client.calls[0].options.body.data.phone===results[i].clean.phone,'phone normalization parity');
  }
  let release;
  const app=create({name:'Jane & Sam',message:'Sand + ballast'},()=>new Promise(resolve=>release=resolve));
  const first=app.submit();
  check(app.button.disabled && app.form.attrs['aria-busy']==='true','pending state');
  await app.submit();check(app.calls.length===1,'double submit blocked while pending');
  release({headers:{get:()=> 'application/json'},json:async()=>({ok:false,notice:'Try again',errors:{},csrf:'fresh',submission:'same'})});await first;
  check(!app.button.disabled && !app.form.attrs['aria-busy'],'retry enabled after failure');
  check(app.fields.name.value==='Jane & Sam' && app.fields.message.value==='Sand + ballast','failure preserves values');
  check(app.focused()===app.notice && app.notice.textContent==='Try again','error focus and message');
  check(app.fields.csrf_token.value==='fresh','refreshed token applied');
  const text=new URL(app.whatsapp.href).searchParams.get('text');
  check(text.includes('Jane & Sam') && text.includes('Sand + ballast'),'WhatsApp draft encoding');
  for (const transport of [async()=>{throw new Error('offline');},async()=>({headers:{get:()=> 'text/html'}})]) {
    const fail=create({},transport);await fail.submit();
    check(!fail.button.disabled && fail.fields.message.value===defaults.message && fail.notice.textContent.includes("couldn't confirm"),'network/invalid response recovery');
  }
  app.button.disabled=true;app.window.events.pageshow();check(!app.button.disabled,'history restore resets pending state');
  console.log(`PASS: ${checks} client interaction and client/server parity assertions (DOM test doubles).`);
})().catch(error=>{console.error(error.message);process.exitCode=1;});
