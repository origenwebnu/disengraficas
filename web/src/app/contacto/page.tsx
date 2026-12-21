export default function ContactoPage() {
  return (
    <div className="mx-auto max-w-3xl px-4 py-14">
      <h1 className="text-3xl font-bold text-neutral-900">Contacto</h1>
      <p className="mt-4 text-neutral-700">
        Disengraficas — empaques ecológicos y soluciones gráficas.
      </p>
      <ul className="mt-8 space-y-4 text-lg">
        <li>
          <span className="font-semibold text-brand-700">Teléfono:</span>{" "}
          <a href="tel:+5714761288" className="hover:underline">
            (57 1) 4761288
          </a>
        </li>
        <li>
          <span className="font-semibold text-brand-700">Web:</span>{" "}
          <a
            href="https://www.disengraficas.com/"
            className="hover:underline"
            target="_blank"
            rel="noreferrer"
          >
            disengraficas.com
          </a>
        </li>
      </ul>
    </div>
  );
}