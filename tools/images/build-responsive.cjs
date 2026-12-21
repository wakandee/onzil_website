// Optional authoring helper. Generated WebP files are served directly; production needs no Node dependency.
const fs = require('node:fs/promises');
const path = require('node:path');
const crypto = require('node:crypto');
const {execFileSync} = require('node:child_process');
let sharp;
try { sharp = require('sharp'); }
catch { sharp = require(path.resolve(path.dirname(process.execPath), '../node_modules/sharp')); }
const root = path.resolve(__dirname, '../..');
const imageRoot = path.join(root, 'public', 'assets', 'images');
const sha256 = bytes => crypto.createHash('sha256').update(bytes).digest('hex');
(async () => {
  const code = "$config=require 'app/bootstrap.php';echo json_encode(['services'=>array_values(array_unique(array_column($config['business']['services'],'image'))),'hero'=>$config['business']['hero_image']],JSON_THROW_ON_ERROR);";
  const sources = JSON.parse(execFileSync('php', ['-r', code], {cwd:root, encoding:'utf8'}));
  const manifest = [];
  for (const src of [...new Set([...sources.services, sources.hero])]) {
    if (!/^\/assets\/images\/[a-zA-Z0-9_.-]+\.webp$/.test(src)) throw new Error('Expected a local WebP source.');
    const source = path.join(root, 'public', src.slice(1));
    const input = await fs.readFile(source), metadata = await sharp(input).metadata();
    // Existing hero sizes already include 640/960/1024; services also need a middle candidate.
    for (const width of src === sources.hero ? [400] : [400,640]) {
      if (metadata.width <= width) continue;
      const name = src === sources.hero ? 'hero-materials-400.webp' : path.basename(src, '.webp')+'-'+width+'.webp';
      const target = path.resolve(imageRoot, name);
      if (!target.startsWith(imageRoot+path.sep)) throw new Error('Image output must stay in the public image directory.');
      const result = await sharp(input).rotate().resize({width,withoutEnlargement:true}).webp({quality:78,effort:6}).toFile(target);
      const output = await fs.readFile(target);
      manifest.push({source:src,sourceBytes:input.length,sourceSha256:sha256(input),
        output:'/assets/images/'+name,width:result.width,height:result.height,bytes:result.size,sha256:sha256(output)});
    }
  }
  await fs.writeFile(path.join(root,'docs/responsive-image-manifest.json'),JSON.stringify(manifest,null,2)+'\n');
  console.log(JSON.stringify(manifest.map(({output,bytes})=>({output,bytes})),null,2));
})().catch(error=>{console.error(error.message);process.exitCode=1;});
