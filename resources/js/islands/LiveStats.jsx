import { useEffect, useRef, useState } from 'react';

const format = new Intl.NumberFormat('id-ID');

function Counter({ value, start }) {
    const [shown, setShown] = useState(start ? 0 : value);

    useEffect(() => {
        if (!start) return undefined;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce || value === 0) {
            setShown(value);
            return undefined;
        }
        let frame = 0;
        const begin = performance.now();
        const tick = (now) => {
            const t = Math.min(1, (now - begin) / 1200);
            setShown(Math.round(value * (1 - Math.pow(1 - t, 3))));
            if (t < 1) frame = requestAnimationFrame(tick);
        };
        frame = requestAnimationFrame(tick);
        return () => cancelAnimationFrame(frame);
    }, [value, start]);

    return format.format(shown);
}

/**
 * Hero statistics that count up once they scroll into view.
 *
 * @param {{ items: { label: string, value: number, hint?: string }[] }} props
 */
export default function LiveStats({ items = [] }) {
    const ref = useRef(null);
    const [visible, setVisible] = useState(false);

    useEffect(() => {
        const node = ref.current;
        if (!node || !('IntersectionObserver' in window)) {
            setVisible(true);
            return undefined;
        }
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                setVisible(true);
                observer.disconnect();
            }
        }, { threshold: 0.3 });
        observer.observe(node);
        return () => observer.disconnect();
    }, []);

    return (
        <>
            {items.map((item, i) => (
                <div className="hero-stat" key={item.label} ref={i === 0 ? ref : undefined}>
                    <dt>{item.label}</dt>
                    <dd>{visible ? <Counter value={item.value} start /> : format.format(0)}</dd>
                    {item.hint ? <span className="hero-stat__hint">{item.hint}</span> : null}
                </div>
            ))}
        </>
    );
}
