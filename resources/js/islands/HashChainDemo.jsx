import { useEffect, useMemo, useState } from 'react';
import { sha256 } from '../lib/sha256.js';

const GENESIS = '0'.repeat(64);
const short = (hash) => `${hash.slice(0, 8)}…${hash.slice(-6)}`;

function sealChain(entries) {
    let prev = GENESIS;
    return entries.map((data) => {
        const hash = sha256(`${prev}|${data}`);
        const block = { data, prev, hash };
        prev = hash;
        return block;
    });
}

/**
 * Interactive tamper-evidence demo: blocks are sealed with real SHA-256,
 * editing any sealed block makes it and every block after it fail verification.
 *
 * @param {{ entries: string[], tamperIndex?: number, tamperText?: string, editable?: boolean, compact?: boolean }} props
 */
export default function HashChainDemo({
    entries = [],
    tamperIndex = 1,
    tamperText = '',
    editable = false,
    compact = false,
}) {
    const sealed = useMemo(() => sealChain(entries), [entries]);
    const [texts, setTexts] = useState(entries);
    const [revealed, setRevealed] = useState(0);

    useEffect(() => {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) {
            setRevealed(entries.length);
            return undefined;
        }
        const timer = setInterval(() => {
            setRevealed((n) => {
                if (n >= entries.length) {
                    clearInterval(timer);
                    return n;
                }
                return n + 1;
            });
        }, 380);
        return () => clearInterval(timer);
    }, [entries.length]);

    const verified = useMemo(() => {
        let prevHash = GENESIS;
        let broken = false;
        return sealed.map((block, i) => {
            const recomputed = sha256(`${block.prev}|${texts[i]}`);
            const linkOk = block.prev === prevHash;
            const hashOk = recomputed === block.hash;
            const reason = !hashOk ? 'Isi diubah: hash tidak cocok' : !linkOk || broken ? 'Rantai putus' : null;
            if (reason) broken = true;
            prevHash = recomputed;
            return { ...block, current: texts[i], recomputed, ok: !reason, reason };
        });
    }, [sealed, texts]);

    const intact = verified.every((b) => b.ok);
    const tampered = texts.some((t, i) => t !== entries[i]);

    const tamper = () => {
        setTexts((prev) => prev.map((t, i) => (i === tamperIndex ? tamperText || `${t} (diubah)` : t)));
    };
    const restore = () => setTexts(entries);

    return (
        <div className={`chain-demo${compact ? ' chain-demo--compact' : ''}`}>
            <div className={`chain-demo__status ${intact ? 'is-ok' : 'is-bad'}`} role="status" aria-live="polite">
                <span className="chain-demo__dot" aria-hidden="true" />
                {intact ? 'Rantai utuh: semua hash cocok' : 'Manipulasi terdeteksi: rantai putus'}
                <span className="chain-demo__algo">SHA-256</span>
            </div>

            <ol className="chain-demo__list">
                {verified.map((block, i) => (
                    <li
                        key={i}
                        className={`chain-demo__block${block.ok ? '' : ' is-bad'}${i < revealed ? ' is-in' : ''}`}
                    >
                        <div className="chain-demo__head">
                            <span className="chain-demo__id">Blok #{i + 1}</span>
                            <span className="chain-demo__badge">{block.ok ? 'Terverifikasi' : block.reason}</span>
                        </div>
                        {editable ? (
                            <label className="chain-demo__field">
                                <span className="chain-demo__sr">Isi blok {i + 1}</span>
                                <input
                                    value={block.current}
                                    onChange={(e) => {
                                        const value = e.target.value;
                                        setTexts((prev) => prev.map((t, j) => (j === i ? value : t)));
                                    }}
                                />
                            </label>
                        ) : (
                            <p className="chain-demo__data">{block.current}</p>
                        )}
                        <dl className="chain-demo__hashes">
                            <div>
                                <dt>prev</dt>
                                <dd><code>{short(block.prev)}</code></dd>
                            </div>
                            <div>
                                <dt>hash</dt>
                                <dd><code>{short(block.recomputed)}</code></dd>
                            </div>
                        </dl>
                    </li>
                ))}
            </ol>

            <div className="chain-demo__actions">
                {tampered ? (
                    <button type="button" className="chain-demo__btn" onClick={restore}>
                        Pulihkan data asli
                    </button>
                ) : (
                    <button type="button" className="chain-demo__btn chain-demo__btn--warn" onClick={tamper}>
                        Simulasikan manipulasi blok #{tamperIndex + 1}
                    </button>
                )}
                <span className="chain-demo__note">Simulasi di browser · data contoh, bukan data warga</span>
            </div>
        </div>
    );
}
