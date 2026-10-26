from pathlib import Path
import zipfile
root=Path(__file__).resolve().parents[2]
release=Path((root/'storage/cloudflare/current-release.txt').read_text().strip())
target=root/'storage/ONZIL_Cloudflare_Preview_Ready.zip'
with zipfile.ZipFile(target,'w',zipfile.ZIP_DEFLATED) as z:
    for folder in ['app','public','tests','docs','tools/cloudflare']:
        for p in (root/folder).rglob('*'):
            if p.is_file() and '__pycache__' not in p.parts:
                z.write(p,'source/'+p.relative_to(root).as_posix())
    for name in ['.env.example','.htaccess','.gitignore','README.md']:
        z.write(root/name,'source/'+name)
    for name in ['worker.mjs','settings.mjs','wrangler.json']:
        z.write(release/name,'release/'+name)
    for p in (release/'assets').rglob('*'):
        if p.is_file(): z.write(p,'release/'+p.relative_to(release).as_posix())
with zipfile.ZipFile(target) as z:
    assert not any('/storage/' in n or n.endswith('/.env') or 'auth-source' in n or n.endswith('.log') for n in z.namelist())
    print(f'Packaged {len(z.namelist())} files, {target.stat().st_size} bytes. No private storage or credentials included.')
