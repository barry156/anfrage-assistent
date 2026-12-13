import { useId } from 'react';
import type { SVGAttributes } from 'react';

/**
 * Logo: Sprechblase (Kundenanfrage) mit Brief-Zeilen und KI-Funke.
 * Eigenständig farbig, unabhängig von fill-/text-Klassen.
 */
export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    const gradient = useId();

    return (
        <svg
            {...props}
            viewBox="0 0 32 32"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <defs>
                <linearGradient id={gradient} x1="0" y1="0" x2="32" y2="32">
                    <stop offset="0" stopColor="#6366F1" />
                    <stop offset="1" stopColor="#A855F7" />
                </linearGradient>
            </defs>
            <rect width="32" height="32" rx="8" fill={`url(#${gradient})`} />
            <path
                d="M9 9.5h12.5a3 3 0 0 1 3 3v6.5a3 3 0 0 1-3 3H15.5L11 25.5V22H9a3 3 0 0 1-3-3v-6.5a3 3 0 0 1 3-3Z"
                fill="#fff"
            />
            <rect x="9.5" y="13" width="11" height="2" rx="1" fill="#6366F1" />
            <rect
                x="9.5"
                y="16.75"
                width="7"
                height="2"
                rx="1"
                fill="#A855F7"
            />
            <path
                d="M25 3.5l1.1 3.1 3.1 1.1-3.1 1.1L25 11.9l-1.1-3.1-3.1-1.1 3.1-1.1Z"
                fill="#FCD34D"
                stroke="#fff"
                strokeWidth="0.6"
                strokeLinejoin="round"
            />
        </svg>
    );
}
