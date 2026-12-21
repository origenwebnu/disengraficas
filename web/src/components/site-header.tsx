import Image from "next/image";
import Link from "next/link";

const links = [
  { href: "/", label: "Inicio" },
  { href: "/catalogo", label: "Catálogo" },
  { href: "/contacto", label: "Contacto" },
];

export function SiteHeader() {
  return (
    <header className="border-b border-brand-100 bg-white shadow-sm">
      <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
        <Link href="/" className="flex items-center gap-3">
          <Image
            src="/brand/logo.png"
            alt="Disengraficas impresores"
            width={180}
            height={48}
            className="h-11 w-auto"
            priority
          />
        </Link>
        <nav className="flex flex-wrap items-center gap-6 text-sm font-medium text-neutral-700">
          {links.map((l) => (
            <Link
              key={l.href}
              href={l.href}
              className="transition hover:text-brand-600"
            >
              {l.label}
            </Link>
          ))}
          <Link
            href="/admin"
            className="rounded-full bg-brand-500 px-4 py-2 text-white transition hover:bg-brand-600"
          >
            Admin
          </Link>
        </nav>
      </div>
    </header>
  );
}