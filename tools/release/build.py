"""Build/verify a credential-free PHP staging ZIP. No upload, deployment or deletion."""
from pathlib import Path, PurePosixPath
from datetime import datetime, timezone, timedelta
import argparse
import hashlib
import json
import os
import shutil
import stat
import subprocess
import zipfile

ROOT = Path(__file__).resolve().parents[2]
RELEASES = ROOT / 'storage/releases'
STAGING = 'https://dev.onzil.co.ke'
sha = lambda data: hashlib.sha256(data).hexdigest()

def allowed(name):
    path = PurePosixPath(name)
    if path.is_absolute() or '\\' in name or '..' in path.parts or ':' in name:
        return False
    if name in ['.env', '.env.example', '.htaccess', 'app/.htaccess', 'storage/.htaccess', 'storage/.gitkeep']:
        return True
    if name.startswith('app/'):
        return path.suffix in ['.php', '.json'] and not any(part.startswith('.') for part in path.parts)
    if name in ['public/index.php', 'public/.htaccess', 'public/assets/.htaccess']:
        return True
    return name.startswith('public/assets/') and path.suffix.lower() in [
        '.css', '.js', '.mp4', '.webp', '.png', '.jpg', '.jpeg', '.svg', '.ico'
    ] and not any(part.startswith('.') for part in path.parts)

def public_metadata():
    code = r"""$c=require 'app/bootstrap.php';$b=$c['business'];echo json_encode([
        'routes'=>array_keys(routes($b)), 'services'=>array_column($b['services'],'id'),
        'trucks'=>array_column($b['trucks'],'id'), 'phone'=>contact_number($b['phone']),
        'whatsapp'=>contact_number($b['whatsapp']), 'email'=>$b['email'],
        'areas'=>$b['service_areas'], 'canonical'=>Onzil\Seo::PRODUCTION_ORIGIN,
        'analytics_id'=>$c['analytics']['measurement_id']],JSON_THROW_ON_ERROR);"""
    env = dict(os.environ, APP_ENV='staging', APP_URL=STAGING, APP_BASE_PATH='', GA4_ENABLED='false', GA4_TEST_MODE='false')
    data = json.loads(subprocess.check_output([shutil.which('php') or 'php', '-r', code], cwd=ROOT, env=env))
    assert data['phone'] == data['whatsapp'] == '+254727312507'
    assert data['canonical'] == 'https://www.onzil.co.ke'
    assert data['areas'] == ['Kisii area'] and len(data['services']) == 9
    assert data['analytics_id'] == 'G-WG8M5PNJ7W'
    assert '/delivery-and-site-preparation' in data['routes'] and '/gallery' in data['routes'] and len(data['routes']) == 21
    return data

def staging_environment(metadata):
    values = {
        'APP_ENV':'staging', 'APP_URL':STAGING, 'APP_BASE_PATH':'', 'APP_TRUSTED_PROXY_IPS':'',
        'GA4_MEASUREMENT_ID':metadata['analytics_id'], 'GA4_ENABLED':'false', 'GA4_TEST_MODE':'false',
        'ONZIL_PHONE':metadata['phone'], 'ONZIL_WHATSAPP':metadata['whatsapp'], 'ONZIL_EMAIL':metadata['email'],
        'ENQUIRY_TO':'', 'MAIL_HOST':'', 'MAIL_PORT':'587', 'MAIL_ENCRYPTION':'tls', 'MAIL_USERNAME':'',
        'MAIL_PASSWORD':'', 'MAIL_FROM_ADDRESS':'', 'MAIL_FROM_NAME':'"ONZIL LIMITED"',
    }
    return ('# Generated public staging settings; no local private .env is copied.\n'
        + '\n'.join(key+'='+value for key,value in values.items())+'\n').encode()

def verify(archive):
    archive = archive.resolve()
    archive.relative_to(RELEASES.resolve())
    manifest = json.loads(archive.with_suffix('.manifest.json').read_text())
    assert sha(archive.read_bytes()) == manifest['zip_sha256'], 'ZIP checksum mismatch'
    rows = {item['path']:item for item in manifest['files']}
    with zipfile.ZipFile(archive) as bundle:
        assert len(bundle.namelist()) == len(set(bundle.namelist())), 'Duplicate archive entries'
        assert set(bundle.namelist()) == set(rows), 'Archive/manifest entries differ'
        for item in bundle.infolist():
            assert allowed(item.filename), 'Unexpected runtime path'
            assert not stat.S_ISLNK(item.external_attr >> 16), 'Symlink in archive'
            data = bundle.read(item)
            assert len(data) == rows[item.filename]['bytes'] and sha(data) == rows[item.filename]['sha256'], 'File hash mismatch'
        assert bundle.read('.env') == staging_environment(manifest['public']), 'Staging configuration differs'
        assert bundle.read('.env.example') == bundle.read('.env'), 'Example must contain only public staging settings'
        for required in ['public/index.php','app/bootstrap.php','app/services/Analytics.php',
                         'app/pages/truck-hire.php','app/pages/planning-guide.php','.htaccess',
                         'public/.htaccess','public/assets/.htaccess','app/.htaccess','storage/.htaccess']:
            assert required in rows, 'Required runtime file missing'
    print('PASS: verified '+str(len(rows))+' runtime files, configuration, archive boundaries and SHA-256 hashes.')
    return manifest

def extract_for_test(archive):
    manifest = verify(archive)
    target = archive.parent / 'frozen/onzil'
    target.resolve().relative_to(RELEASES.resolve())
    target.mkdir(parents=True, exist_ok=False)
    with zipfile.ZipFile(archive) as bundle:
        for item in bundle.infolist():
            destination = target / item.filename
            destination.resolve().relative_to(target.resolve())
            destination.parent.mkdir(parents=True, exist_ok=True)
            destination.write_bytes(bundle.read(item))
    print('Frozen local test root: '+str(target))
    return target

def build():
    metadata = public_metadata()
    created = datetime.now(timezone(timedelta(hours=3)))
    folder = RELEASES / ('onzil-dev-'+created.strftime('%Y%m%d-%H%M%S'))
    folder.mkdir(parents=True, exist_ok=False)
    payloads = {}
    for directory in ['app','public']:
        for file in sorted((ROOT/directory).rglob('*')):
            if file.is_symlink() or (hasattr(file, 'is_junction') and file.is_junction()):
                raise RuntimeError('Release input must not contain links: '+str(file.relative_to(ROOT)))
            file.resolve().relative_to(ROOT.resolve())
            if not file.is_file():
                continue
            if file.name == '.gitkeep' and file.stat().st_size == 0:
                continue
            name = file.relative_to(ROOT).as_posix()
            if not allowed(name):
                raise RuntimeError('Unexpected runtime file: '+name)
            payloads[name] = file.read_bytes()
    for name in ['.htaccess','storage/.htaccess','storage/.gitkeep']:
        payloads[name] = (ROOT/name).read_bytes()
    payloads['.env'] = payloads['.env.example'] = staging_environment(metadata)
    archive = folder / 'ONZIL_Dev_Staging.zip'
    with zipfile.ZipFile(archive, 'x', zipfile.ZIP_DEFLATED, compresslevel=9) as bundle:
        for name,data in sorted(payloads.items()):
            item = zipfile.ZipInfo(name, date_time=created.timetuple()[:6])
            item.create_system = 3
            item.external_attr = 0o100644 << 16
            item.compress_type = zipfile.ZIP_DEFLATED
            bundle.writestr(item,data)
    commit = subprocess.check_output(['git','rev-parse','HEAD'],cwd=ROOT,text=True).strip()
    manifest = {'release_id':folder.name,'created':created.isoformat(),'staging_origin':STAGING,
        'base_commit':commit,'source':'Local working tree including uncommitted SEO increments; hashes define this release.',
        'public':metadata,'production_ready':False,
        'remaining':['Staging upload and hosted checks','Email delivery/backend and acceptance tests',
                     'Review and production backup/configuration','Live GA4 receipt','Ads/Search Console work'],
        'zip_sha256':sha(archive.read_bytes()),
        'files':[{'path':name,'bytes':len(data),'sha256':sha(data)} for name,data in sorted(payloads.items())]}
    archive.with_suffix('.manifest.json').write_text(json.dumps(manifest,indent=2)+'\n',encoding='utf-8')
    archive.with_suffix('.sha256').write_text(manifest['zip_sha256']+'  '+archive.name+'\n')
    RELEASES.mkdir(parents=True,exist_ok=True)
    (RELEASES/'current-release.txt').write_text(str(archive)+'\n')
    verify(archive)
    print('Staging ZIP: '+str(archive))
    print('ZIP bytes: '+str(archive.stat().st_size))
    extract_for_test(archive)
    return archive

if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--verify', type=Path)
    parser.add_argument('--extract-for-test', type=Path)
    args = parser.parse_args()
    if args.verify:
        verify(args.verify)
    elif args.extract_for_test:
        extract_for_test(args.extract_for_test)
    else:
        build()
