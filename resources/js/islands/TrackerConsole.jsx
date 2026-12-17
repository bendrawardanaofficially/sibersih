import { useId, useState } from 'react';

const TYPES = {
    prm: {
        label: 'Kode PRM',
        title: 'Lacak permohonan layanan',
        field: 'Kode permohonan',
        placeholder: 'PRM-AB12CD34',
        pattern: /^PRM-[A-Z0-9]{8}$/,
        button: 'Lacak PRM',
        icon: 'dokumen',
    },
    adu: {
        label: 'Kode ADU',
        title: 'Lacak pengaduan anonim',
        field: 'Kode pengaduan',
        placeholder: 'ADU-AB12CD34',
        pattern: /^ADU-[A-Z0-9]{8}$/,
        button: 'Lacak ADU',
        icon: 'perisai',
    },
};

const STEPS = ['Diajukan', 'Diverifikasi', 'Diproses', 'Selesai'];

/**
 * Tabbed tracking console with live code-format feedback.
 * Detects the code prefix and switches to the matching tab automatically.
 *
 * @param {{ actions: { prm: string, adu: string }, reportUrl: string, icons: string }} props
 */
export default function TrackerConsole({ actions, reportUrl, icons }) {
    const uid = useId();
    const [type, setType] = useState('prm');
    const [codes, setCodes] = useState({ prm: '', adu: '' });
    const [switched, setSwitched] = useState(false);

    const conf = TYPES[type];
    const code = codes[type];
    const valid = conf.pattern.test(code);
    const typing = code.length > 0 && !valid;

    const onChange = (raw) => {
        const value = raw.toUpperCase().replace(/\s+/g, '');
        const other = type === 'prm' ? 'adu' : 'prm';
        if (value.startsWith(`${other.toUpperCase()}-`)) {
            setCodes((prev) => ({ ...prev, [other]: value }));
            setType(other);
            setSwitched(true);
            return;
        }
        setSwitched(false);
        setCodes((prev) => ({ ...prev, [type]: value }));
    };

    const onKeyDown = (e) => {
        const keys = Object.keys(TYPES);
        const i = keys.indexOf(type);
        let next = null;
        if (e.key === 'ArrowRight') next = keys[(i + 1) % keys.length];
        if (e.key === 'ArrowLeft') next = keys[(i - 1 + keys.length) % keys.length];
        if (next) {
            e.preventDefault();
            setType(next);
            setSwitched(false);
            document.getElementById(`${uid}-tab-${next}`)?.focus();
        }
    };

    return (
        <>
            <p className="tracker__kicker">Tanpa masuk akun</p>
            <h2 className="tracker__title" id="judul-pelacakan">Lacak permohonan atau pengaduan</h2>

            <div className="tracker__tabs" role="tablist" aria-label="Jenis kode">
                {Object.entries(TYPES).map(([key, t]) => (
                    <button
                        key={key}
                        type="button"
                        role="tab"
                        id={`${uid}-tab-${key}`}
                        aria-controls={`${uid}-panel`}
                        aria-selected={type === key}
                        tabIndex={type === key ? 0 : -1}
                        onClick={() => { setType(key); setSwitched(false); }}
                        onKeyDown={onKeyDown}
                    >
                        <svg aria-hidden="true"><use href={`${icons}#${t.icon}`} /></svg> {t.label}
                    </button>
                ))}
            </div>

            <div className="tracker__panel" id={`${uid}-panel`} role="tabpanel" aria-labelledby={`${uid}-tab-${type}`}>
                <form method="get" action={actions[type]} className="lookup-form">
                    <label htmlFor={`${uid}-kode`}>{conf.field}</label>
                    <div className="lookup-form__row">
                        <div className={`tracker__input${valid ? ' is-valid' : ''}${typing ? ' is-typing' : ''}`}>
                            <input
                                id={`${uid}-kode`}
                                type="text"
                                name="kode"
                                value={code}
                                onChange={(e) => onChange(e.target.value)}
                                placeholder={conf.placeholder}
                                aria-describedby={`${uid}-hint`}
                                autoCapitalize="characters"
                                autoComplete="off"
                                spellCheck="false"
                                maxLength={12}
                                required
                            />
                            {valid ? <span className="tracker__check" aria-hidden="true">✓</span> : null}
                        </div>
                        <button type="submit" className="btn">{conf.button}</button>
                    </div>
                    <p id={`${uid}-hint`} className="lookup-hint" aria-live="polite">
                        {switched
                            ? `Kode ${type.toUpperCase()} terdeteksi, tab dipindahkan otomatis.`
                            : valid
                                ? 'Format kode sudah benar. Tekan Enter untuk melacak.'
                                : typing
                                    ? `Format: ${type.toUpperCase()}- diikuti 8 huruf/angka (${Math.max(0, 12 - code.length)} karakter lagi).`
                                    : <>Format: <code>{type.toUpperCase()}-</code> + 8 huruf/angka.</>}
                        {type === 'adu' ? <> <a href={reportUrl}>Belum melapor? Kirim anonim</a></> : null}
                    </p>
                </form>
            </div>

            <ol className="tracker__steps" aria-label="Tahapan status">
                {STEPS.map((step, i) => (
                    <li key={step} className={i < 2 ? 'is-on' : ''}>{step}</li>
                ))}
            </ol>
        </>
    );
}
