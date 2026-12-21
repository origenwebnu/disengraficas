import Link from "next/link";
import { prisma } from "@/lib/prisma";
import { ProductCard } from "@/components/product-card";

export const dynamic = "force-dynamic";

export default async function HomePage() {
  const [categories, featured] = await Promise.all([
    prisma.category.findMany({
      where: { published: true },
      orderBy: { sortOrder: "asc" },
      take: 8,
    }),
    prisma.product.findMany({
      where: { published: true },
      include: { images: { orderBy: { sortOrder: "asc" }, take: 1 } },
      orderBy: { sortOrder: "asc" },
      take: 8,
    }),
  ]);

  return (
    <div>
      <section className="bg-gradient-to-br from-brand-500 to-brand-700 text-white">
        <div className="mx-auto max-w-6xl px-4 py-16 md:py-20">
          <p className="text-brand-100 text-sm font-semibold uppercase tracking-wide">
            Empaques ecológicos
          </p>
          <h1 className="mt-2 text-4xl font-bold md:text-5xl">
            Catálogo de productos
          </h1>
          <p className="mt-4 max-w-2xl text-lg text-brand-50/95">
            Cajas, plegadizas y soluciones de empaque para tu marca. Solicita
            cotización en línea.
          </p>
          <div className="mt-8 flex flex-wrap gap-4">
            <Link
              href="/catalogo"
              className="rounded-full bg-white px-6 py-3 text-sm font-semibold text-brand-700 shadow hover:bg-brand-50"
            >
              Ver catálogo
            </Link>
            <a
              href="tel:+5714761288"
              className="rounded-full border border-white/40 px-6 py-3 text-sm font-semibold hover:bg-white/10"
            >
              (57 1) 4761288
            </a>
          </div>
        </div>
      </section>

      <section className="mx-auto max-w-6xl px-4 py-14">
        <div className="flex items-end justify-between gap-4">
          <h2 className="text-2xl font-bold text-neutral-900">Categorías</h2>
          <Link href="/catalogo" className="text-sm font-medium text-brand-600">
            Ver todo →
          </Link>
        </div>
        <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
          {categories.map((c) => (
            <Link
              key={c.id}
              href={`/catalogo?categoria=${c.slug}`}
              className="rounded-xl border border-brand-100 bg-white p-5 shadow-sm transition hover:border-brand-400"
            >
              <h3 className="font-semibold text-brand-800">{c.name}</h3>
              {c.description ? (
                <p className="mt-2 line-clamp-2 text-sm text-neutral-600">
                  {c.description}
                </p>
              ) : null}
            </Link>
          ))}
        </div>
      </section>

      <section className="bg-brand-50/80 py-14">
        <div className="mx-auto max-w-6xl px-4">
          <h2 className="text-2xl font-bold text-neutral-900">Destacados</h2>
          <div className="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {featured.map((p) => (
              <ProductCard
                key={p.id}
                slug={p.slug}
                name={p.name}
                description={p.description}
                imageUrl={p.images[0]?.url}
                price={p.price.toString()}
              />
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}